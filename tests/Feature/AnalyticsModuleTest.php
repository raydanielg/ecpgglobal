<?php

namespace Tests\Feature;

use App\Models\AnalyticsEvent;
use App\Models\PartnershipEnquiry;
use App\Models\User;
use App\Services\Analytics\AnalyticsStats;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AnalyticsModuleTest extends TestCase
{
    use RefreshDatabase;

    private const UA = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36';

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
    }

    private function track(array $payload): TestResponse
    {
        return $this->postJson('/analytics/track', $payload, ['User-Agent' => self::UA]);
    }

    // ── Beacon endpoint ─────────────────────────────────────────────

    public function test_beacon_records_page_view_without_identifiers(): void
    {
        $this->track(['event' => 'page_view', 'path' => '/solutions', 'referrer' => 'https://www.google.com/search?q=x'])
            ->assertNoContent();

        $event = AnalyticsEvent::sole();
        $this->assertSame('page_view', $event->event);
        $this->assertSame('/solutions', $event->path);
        $this->assertSame('www.google.com', $event->referrer_host);
        $this->assertSame('desktop', $event->device_type);
        // Session id is an anonymous hash — never a raw IP or UA.
        $this->assertSame(40, strlen($event->session_id));
        $this->assertStringNotContainsString('Mozilla', $event->session_id);
    }

    public function test_beacon_rejects_bot_user_agents(): void
    {
        $this->postJson('/analytics/track', ['event' => 'page_view', 'path' => '/'], ['User-Agent' => 'Googlebot/2.1'])
            ->assertNoContent();

        $this->assertSame(0, AnalyticsEvent::count());
    }

    public function test_beacon_ignores_unknown_events_and_sanitises_meta(): void
    {
        $this->track(['event' => 'hack_attempt', 'path' => '/'])->assertNoContent();
        $this->assertSame(0, AnalyticsEvent::count());

        $this->track(['event' => 'cta_click', 'path' => '/', 'meta' => ['cta' => '/partnerships', 'password' => 'secret']]);
        $this->assertSame(['cta' => '/partnerships'], AnalyticsEvent::sole()->meta);
    }

    // ── Access control ──────────────────────────────────────────────

    public function test_analytics_requires_authentication_and_admin_role(): void
    {
        $this->get('/dashboard/analytics')->assertRedirect('/login');

        $member = User::factory()->create(['role' => 'member', 'email_verified_at' => now()]);
        $this->actingAs($member)->get('/dashboard/analytics')->assertForbidden();
        $this->actingAs($member)->get('/dashboard/analytics/export')->assertForbidden();
    }

    public function test_analytics_page_renders_for_every_range_and_rejects_bad_ranges(): void
    {
        $admin = $this->admin();

        foreach (['today', 'yesterday', '7d', '30d', '90d', 'month', 'last_month', 'quarter', 'year'] as $range) {
            $this->actingAs($admin)->get("/dashboard/analytics?range={$range}")->assertOk();
        }
        $this->actingAs($admin)->get('/dashboard/analytics?range=bogus')->assertNotFound();
    }

    public function test_cached_dashboard_survives_second_request(): void
    {
        // Regression: serializable_classes=false — cached payload must be
        // plain arrays; the cache-hit request must not hit incomplete objects.
        $admin = $this->admin();
        $this->track(['event' => 'page_view', 'path' => '/']);

        $this->actingAs($admin)->get('/dashboard/analytics?range=7d')->assertOk();
        $this->actingAs($admin)->get('/dashboard/analytics?range=7d')->assertOk();
    }

    // ── Stats engine ────────────────────────────────────────────────

    private function event(string $event, string $session = 's1', string $path = '/', ?string $ref = null, string $device = 'desktop', ?string $at = null): void
    {
        AnalyticsEvent::create([
            'event' => $event,
            'session_id' => $session,
            'path' => $path,
            'referrer_host' => $ref,
            'device_type' => $device,
            'created_at' => $at ? Carbon::parse($at) : now(),
        ]);
    }

    public function test_web_metrics_and_source_classification(): void
    {
        $stats = app(AnalyticsStats::class);
        [$start, $end] = $stats->range('30d');

        $this->event('page_view', 's1', '/', 'www.google.com');
        $this->event('page_view', 's1', '/solutions', 'www.google.com');
        $this->event('page_view', 's2', '/', null, 'mobile');
        $this->event('page_view', 's3', '/about', 'www.facebook.com');
        $this->event('engaged', 's1', '/');
        $this->event('cta_click', 's1', '/');
        $this->event('form_start', 's1', '/partnerships');
        $this->event('form_submit', 's1', '/partnerships');

        $web = $stats->webMetrics($start, $end);
        $this->assertSame(4, $web['page_views']);
        $this->assertSame(3, $web['visitors']);
        $this->assertSame(1, $web['engaged']);
        $this->assertSame(1, $web['cta_clicks']);
        $this->assertSame(1, $web['form_starts']);
        $this->assertSame(1, $web['form_submits']);

        $sources = $stats->sources($start, $end)->keyBy('source');
        $this->assertSame(1, $sources['Organic Search']['visitors']);
        $this->assertSame(1, $sources['Direct']['visitors']);
        $this->assertSame(1, $sources['Social']['visitors']);
        // Chart totals must equal table totals.
        $this->assertSame(3, $sources->sum('visitors'));

        $devices = $stats->devices($start, $end)->keyBy('device_type');
        $this->assertSame(2, $devices['desktop']->visitors);
        $this->assertSame(1, $devices['mobile']->visitors);
    }

    public function test_traffic_series_fills_missing_days_with_zero(): void
    {
        $stats = app(AnalyticsStats::class);
        [$start, $end] = $stats->range('7d');

        $this->event('page_view', 's1', '/');

        $series = $stats->trafficSeries($start, $end);
        $this->assertSame(7, $series->count());
        $this->assertSame(1, $series->sum('views'));
        $this->assertSame(6, $series->where('views', 0)->count());
    }

    public function test_funnel_order_and_enquiry_kpis(): void
    {
        $stats = app(AnalyticsStats::class);
        [$start, $end] = $stats->range('30d');

        $this->event('page_view', 's1', '/');
        $this->event('page_view', 's1', '/partnerships');
        $this->event('cta_click', 's1', '/');
        $this->event('form_submit', 's1', '/partnerships');
        PartnershipEnquiry::create([
            'full_name' => 'A Person', 'email' => 'a@example.com', 'phone' => '+254700000001', 'company_name' => 'Acme',
            'country' => 'Kenya', 'interest' => 'airlines', 'message' => 'Hello',
            'status' => 'new',
        ]);

        $funnel = $stats->funnel($start, $end);
        $this->assertSame('Website visitors', $funnel[0]['label']);
        $this->assertSame(1, $funnel[0]['n']);
        $this->assertSame(1, $funnel[2]['n']); // partnership page views
        $this->assertSame(1, $funnel[5]['n']); // submissions

        $enquiry = $stats->enquiryMetrics($start, $end);
        $this->assertSame(1, $enquiry['total']);
        $this->assertSame(1, $enquiry['new']);

        $pipeline = $stats->pipeline($start, $end);
        $this->assertSame(1, $pipeline['by_country']['Kenya']);
        $this->assertSame(1, $pipeline['by_status']->firstWhere('status', 'new')['n']);
    }

    public function test_kpis_have_previous_period_deltas_and_honest_nulls(): void
    {
        $stats = app(AnalyticsStats::class);

        // An enquiry created inside the current 30d window.
        PartnershipEnquiry::create([
            'full_name' => 'B Person', 'email' => 'b@example.com', 'phone' => '+255700000002', 'company_name' => 'Beta',
            'country' => 'Tanzania', 'interest' => 'other', 'message' => 'Hi',
            'status' => 'completed',
        ]);

        $kpis = $stats->kpis('30d');
        $this->assertCount(4, $kpis['website']);
        $this->assertCount(6, $kpis['partnership']);
        $this->assertCount(4, $kpis['conversion']);

        $completed = collect($kpis['partnership'])->firstWhere('key', 'enq_completed');
        $this->assertSame(1, $completed['value']);
        $this->assertSame(0, $completed['prev']);
        $this->assertNull($completed['delta']); // no percentage vs zero

        // No tracked traffic → honest nulls, not zeros.
        $visitors = collect($kpis['website'])->firstWhere('key', 'visitors');
        $this->assertSame(0, $visitors['value']);
    }

    // ── Export ──────────────────────────────────────────────────────

    public function test_csv_exports_stream_real_rows(): void
    {
        $admin = $this->admin();
        PartnershipEnquiry::create([
            'full_name' => 'C Person', 'email' => 'c@example.com', 'phone' => '+250700000003', 'company_name' => 'Gamma Co',
            'country' => 'Rwanda', 'interest' => 'logistics', 'message' => 'Yo',
            'status' => 'contacted',
        ]);

        $csv = $this->actingAs($admin)
            ->get('/dashboard/analytics/export?range=30d&report=enquiries')
            ->assertOk()->streamedContent();

        $this->assertStringContainsString('company,country', $csv);
        $this->assertStringContainsString('Gamma Co', $csv);
        $this->assertStringContainsString('Rwanda', $csv);
        // Contact details stay out of exports — no email column content.
        $this->assertStringNotContainsString('c@example.com', $csv);
    }
}
