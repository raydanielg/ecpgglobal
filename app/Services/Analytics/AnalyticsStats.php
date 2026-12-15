<?php

namespace App\Services\Analytics;

use App\Models\AnalyticsEvent;
use App\Models\MediaAsset;
use App\Models\NewsletterSubscriber;
use App\Models\PartnershipEnquiry;
use App\Models\Policy;
use App\Models\Post;
use App\Models\SecurityEvent;
use App\Models\SeoUrl;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\Seo\GoogleSearchConsole;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Aggregates first-party analytics events plus operational tables into
 * the metrics consumed by the Analytics & BI dashboard. Every figure is
 * computed from real records — external metrics that have no provider
 * are reported as unavailable, never as zero.
 */
class AnalyticsStats
{
    public const RANGES = ['today', 'yesterday', '7d', '30d', '90d', 'month', 'last_month', 'quarter', 'year'];

    private string $tz;

    public function __construct()
    {
        $this->tz = SiteSetting::value('analytics.timezone') ?: config('analytics.timezone', 'Africa/Dar_es_Salaam');
    }

    public function timezone(): string
    {
        return $this->tz;
    }

    /**
     * Resolve a named range to [start, end] CarbonImmutable pair.
     */
    public function range(string $range): array
    {
        $now = CarbonImmutable::now($this->tz);

        return match ($range) {
            'today' => [$now->startOfDay(), $now->endOfDay()],
            'yesterday' => [$now->subDay()->startOfDay(), $now->subDay()->endOfDay()],
            '7d' => [$now->subDays(6)->startOfDay(), $now->endOfDay()],
            '30d' => [$now->subDays(29)->startOfDay(), $now->endOfDay()],
            '90d' => [$now->subDays(89)->startOfDay(), $now->endOfDay()],
            'month' => [$now->startOfMonth(), $now->endOfDay()],
            'last_month' => [$now->subMonthNoOverflow()->startOfMonth(), $now->subMonthNoOverflow()->endOfMonth()],
            'quarter' => [$now->firstOfQuarter()->startOfDay(), $now->endOfDay()],
            'year' => [$now->startOfYear(), $now->endOfDay()],
            default => [$now->subDays(29)->startOfDay(), $now->endOfDay()],
        };
    }

    /**
     * Previous period of identical length immediately preceding [start, end].
     */
    public function previousRange(string $range): array
    {
        [$start, $end] = $this->range($range);
        $span = $start->diffInSeconds($end) + 1;

        return [$start->subSeconds($span), $start->subSecond()];
    }

    /**
     * Percentage delta between current and previous values.
     * Returns null when the previous value is zero/undefined —
     * a computed delta, never an invented one.
     */
    public function delta(int|float $current, int|float $previous): ?float
    {
        if ($previous <= 0) {
            return null;
        }

        return round(($current - $previous) / $previous * 100, 1);
    }

    public function kpis(string $range): array
    {
        [$start, $end] = $this->range($range);
        [$pStart, $pEnd] = $this->previousRange($range);

        $cur = $this->webMetrics($start, $end);
        $prev = $this->webMetrics($pStart, $pEnd);
        $enq = $this->enquiryMetrics($start, $end);
        $enqPrev = $this->enquiryMetrics($pStart, $pEnd);

        $card = fn (string $label, $value, $prevValue, string $key, bool $invert = false, ?string $hint = null) => [
            'label' => $label, 'value' => $value, 'prev' => $prevValue,
            'delta' => $prevValue === null ? null : $this->delta((float) $value, (float) $prevValue),
            'key' => $key, 'invert' => $invert, 'hint' => $hint,
        ];

        return [
            'website' => [
                $card('Total visitors', $cur['visitors'], $prev['visitors'], 'visitors', false, 'Unique anonymous sessions (daily-rotating ID).'),
                $card('Total page views', $cur['page_views'], $prev['page_views'], 'page_views'),
                $card('Engaged sessions', $cur['engaged'], $prev['engaged'], 'engaged', false, 'Sessions with two or more recorded events.'),
                $card('Engagement rate', $cur['engagement_rate'], $prev['engagement_rate'], 'engagement_rate', false, 'Share of sessions that engaged — lower is worse.'),
            ],
            'partnership' => [
                $card('Total enquiries', $enq['total'], $enqPrev['total'], 'enq_total'),
                $card('New enquiries', $enq['new'], $enqPrev['new'], 'enq_new'),
                $card('Under review', $enq['under_review'], $enqPrev['under_review'], 'enq_review'),
                $card('Qualified leads', $enq['qualified'], $enqPrev['qualified'], 'enq_qualified', false, 'Enquiries reaching In Discussion or Completed.'),
                $card('Active discussions', $enq['discussions'], $enqPrev['discussions'], 'enq_discussions'),
                $card('Completed', $enq['completed'], $enqPrev['completed'], 'enq_completed'),
            ],
            'conversion' => [
                $card('Visitor → enquiry rate', $enq['conversion_rate'], $enqPrev['conversion_rate'], 'conv_rate', false, 'Enquiries per unique visitor session.'),
                $card('Form completion rate', $enq['form_completion'], $enqPrev['form_completion'], 'form_rate', false, 'Form submissions per form start.'),
                $card('CTA clicks', $cur['cta_clicks'], $prev['cta_clicks'], 'cta'),
                $card('Avg first response (hrs)', $enq['response_hours'], $enqPrev['response_hours'], 'response', true, 'Enquiry received → first handled.'),
            ],
        ];
    }

    /**
     * Core first-party web metrics for a period.
     */
    public function webMetrics(CarbonImmutable $start, CarbonImmutable $end): array
    {
        $events = AnalyticsEvent::whereBetween('created_at', [$start->utc(), $end->utc()]);

        $pageViews = (clone $events)->where('event', 'page_view')->count();
        $visitors = (clone $events)->where('event', 'page_view')->distinct()->count('session_id');
        $sessionCounts = (clone $events)->selectRaw('session_id, count(*) as n')->groupBy('session_id')->pluck('n');
        $engaged = $sessionCounts->filter(fn ($n) => $n >= 2)->count();
        $sessions = max(1, $sessionCounts->count());

        return [
            'visitors' => $visitors,
            'page_views' => $pageViews,
            'sessions' => $sessionCounts->count(),
            'engaged' => $engaged,
            'engagement_rate' => $sessionCounts->count() ? round($engaged / $sessions * 100, 1) : null,
            'cta_clicks' => (clone $events)->where('event', 'cta_click')->count(),
            'form_starts' => (clone $events)->where('event', 'form_start')->count(),
            'form_submits' => (clone $events)->where('event', 'form_submit')->count(),
            'form_errors' => (clone $events)->where('event', 'form_error')->count(),
        ];
    }

    public function enquiryMetrics(CarbonImmutable $start, CarbonImmutable $end): array
    {
        $q = fn () => PartnershipEnquiry::whereBetween('created_at', [$start, $end]);
        $statusIn = fn (array $s) => PartnershipEnquiry::whereBetween('created_at', [$start, $end])->whereIn('status', $s)->count();

        $responseHrs = PartnershipEnquiry::whereBetween('created_at', [$start, $end])
            ->whereNotNull('handled_at')
            ->selectRaw('avg((julianday(handled_at) - julianday(created_at)) * 24.0) as hrs')
            ->value('hrs');

        $web = $this->webMetrics($start, $end);

        return [
            'total' => $q()->count(),
            'new' => $statusIn(['new']),
            'under_review' => $statusIn(['under_review']),
            'qualified' => $statusIn(['in_discussion', 'completed']),
            'discussions' => $statusIn(['in_discussion', 'contacted', 'follow_up']),
            'completed' => $statusIn(['completed', 'closed']),
            'conversion_rate' => $web['visitors'] > 0 ? round($q()->count() / $web['visitors'] * 100, 2) : null,
            'form_completion' => $web['form_starts'] > 0 ? round($web['form_submits'] / $web['form_starts'] * 100, 1) : null,
            'response_hours' => $responseHrs !== null ? round((float) $responseHrs, 1) : null,
        ];
    }

    /**
     * Daily traffic series for the chart.
     */
    public function trafficSeries(CarbonImmutable $start, CarbonImmutable $end): Collection
    {
        $views = AnalyticsEvent::where('event', 'page_view')
            ->whereBetween('created_at', [$start->utc(), $end->utc()])
            ->selectRaw('date(created_at) as day, count(*) as views, count(distinct session_id) as visitors')
            ->groupBy('day')->orderBy('day')->get()->keyBy('day');

        $days = max(1, (int) $start->diffInDays($end) + 1);
        $series = collect();
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = CarbonImmutable::now($this->tz)->subDays($i)->toDateString();
            $series->push([
                'day' => $d,
                'views' => (int) ($views[$d]->views ?? 0),
                'visitors' => (int) ($views[$d]->visitors ?? 0),
            ]);
        }

        return $series;
    }

    /**
     * Traffic source classification from referrer_host — honest buckets only.
     */
    public function sources(CarbonImmutable $start, CarbonImmutable $end): Collection
    {
        $hosts = AnalyticsEvent::where('event', 'page_view')
            ->whereBetween('created_at', [$start->utc(), $end->utc()])
            ->selectRaw('referrer_host, count(distinct session_id) as visitors, count(*) as views')
            ->groupBy('referrer_host')->get();

        $bucket = function (?string $host): string {
            if (! $host) {
                return 'Direct';
            }

            return match (true) {
                str_contains($host, 'google.'), str_contains($host, 'bing.'), str_contains($host, 'duckduckgo'), str_contains($host, 'yahoo.'), str_contains($host, 'baidu') => 'Organic Search',
                str_contains($host, 'facebook.'), str_contains($host, 't.co'), str_contains($host, 'twitter.'), str_contains($host, 'linkedin.'), str_contains($host, 'instagram.'), str_contains($host, 'tiktok.') => 'Social',
                str_contains($host, 'mail.'), str_contains($host, 'newsletter'), str_contains($host, 'campaign') => 'Email',
                default => 'Referral',
            };
        };

        return $hosts->groupBy(fn ($r) => $bucket($r->referrer_host))
            ->map(fn ($rows, $source) => ['source' => $source, 'visitors' => $rows->sum('visitors'), 'views' => $rows->sum('views')])
            ->sortByDesc('visitors')->values();
    }

    public function devices(CarbonImmutable $start, CarbonImmutable $end): Collection
    {
        return AnalyticsEvent::where('event', 'page_view')
            ->whereBetween('created_at', [$start->utc(), $end->utc()])
            ->selectRaw('device_type, count(distinct session_id) as visitors, count(*) as views')
            ->groupBy('device_type')->orderByDesc('visitors')->get();
    }

    public function topPages(CarbonImmutable $start, CarbonImmutable $end, int $limit = 12): Collection
    {
        return AnalyticsEvent::where('event', 'page_view')
            ->whereBetween('created_at', [$start->utc(), $end->utc()])
            ->selectRaw('path, count(*) as views, count(distinct session_id) as visitors')
            ->groupBy('path')->orderByDesc('views')->take($limit)->get();
    }

    /**
     * Enquiry funnel: visitors → engaged → partnership views → CTA → form start → submit.
     */
    public function funnel(CarbonImmutable $start, CarbonImmutable $end): array
    {
        $web = $this->webMetrics($start, $end);
        $partnerViews = AnalyticsEvent::where('event', 'page_view')
            ->whereBetween('created_at', [$start->utc(), $end->utc()])
            ->where(fn ($q) => $q->where('path', 'like', '%opportunities%')->orWhere('path', 'like', '%partnership%'))
            ->distinct()->count('session_id');

        return [
            ['label' => 'Website visitors', 'n' => $web['visitors']],
            ['label' => 'Engaged visitors', 'n' => $web['engaged']],
            ['label' => 'Partnership page views', 'n' => $partnerViews],
            ['label' => 'CTA clicks', 'n' => $web['cta_clicks']],
            ['label' => 'Form starts', 'n' => $web['form_starts']],
            ['label' => 'Form submissions', 'n' => $web['form_submits']],
        ];
    }

    /**
     * Partnership pipeline detail — status funnel, country, category, table.
     */
    public function pipeline(CarbonImmutable $start, CarbonImmutable $end): array
    {
        $statusOrder = ['new', 'under_review', 'contacted', 'follow_up', 'in_discussion', 'in_progress', 'completed', 'closed', 'archived'];
        $byStatus = PartnershipEnquiry::whereBetween('created_at', [$start, $end])
            ->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return [
            'by_status' => collect($statusOrder)->map(fn ($s) => [
                'status' => $s,
                'label' => PartnershipEnquiry::STATUS_LABELS[$s] ?? ucfirst(str_replace('_', ' ', $s)),
                'n' => (int) ($byStatus[$s] ?? 0),
            ])->filter(fn ($s) => $s['n'] > 0)->values(),
            'by_country' => PartnershipEnquiry::whereBetween('created_at', [$start, $end])
                ->selectRaw('country, count(*) as n')->groupBy('country')->orderByDesc('n')->take(10)->pluck('n', 'country'),
            'by_interest' => PartnershipEnquiry::whereBetween('created_at', [$start, $end])
                ->selectRaw('interest, count(*) as n')->groupBy('interest')->orderByDesc('n')->pluck('n', 'interest'),
            'recent' => PartnershipEnquiry::with('assignee')->whereBetween('created_at', [$start, $end])->latest('created_at')->take(10)->get(),
        ];
    }

    public function security(CarbonImmutable $start, CarbonImmutable $end): array
    {
        $ev = SecurityEvent::whereBetween('created_at', [$start, $end]);

        return [
            'logins_ok' => (clone $ev)->where('type', SecurityEvent::TYPE_LOGIN)->count(),
            'logins_failed' => (clone $ev)->where('type', SecurityEvent::TYPE_LOGIN_FAILED)->count(),
            'by_type' => (clone $ev)->selectRaw('type, result, count(*) as n')->groupBy('type', 'result')->orderByDesc('n')->get(),
            'admins_total' => User::whereIn('role', [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN, User::ROLE_EDITOR])->count(),
            'admins_mfa' => User::whereNotNull('two_factor_secret')->count(),
        ];
    }

    /**
     * Technical health from the real audit registry — not invented.
     */
    public function health(): array
    {
        $urls = SeoUrl::query()->get();
        $checked = $urls->filter(fn ($u) => $u->checked_at)->count();
        $ok = $urls->filter(fn ($u) => $u->checked_at && $u->http_status === 200)->count();

        return [
            'audited_urls' => $urls->count(),
            'urls_ok' => $ok,
            'urls_failing' => $checked - $ok,
            'availability' => $checked ? round($ok / $checked * 100, 1) : null,
            'last_audit' => $urls->max('checked_at'),
        ];
    }

    public function seoState(): array
    {
        return [
            'gsc_configured' => app(GoogleSearchConsole::class)->isConfigured(),
            'domain' => SiteSetting::value('seo.canonical_domain'),
            'subscribers' => NewsletterSubscriber::whereNull('unsubscribed_at')->count(),
            'posts_published' => Post::whereNotNull('published_at')->count(),
            'policies_published' => Policy::where('status', 'published')->count(),
            'media_pending' => MediaAsset::where('status', 'pending')->count(),
        ];
    }
}
