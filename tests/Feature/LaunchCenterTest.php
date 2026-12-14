<?php

namespace Tests\Feature;

use App\Models\LaunchChecklistItem;
use App\Models\Policy;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\User;
use App\Notifications\PageReadyForIndexing;
use App\Services\Seo\CanonicalUrl;
use App\Services\Seo\IndexNow;
use App\Services\Seo\LaunchChecklist;
use App\Services\Seo\PageAuditor;
use App\Services\Seo\SitemapBuilder;
use Database\Seeders\SeoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LaunchCenterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SeoSeeder::class);
    }

    public function test_guest_is_redirected_from_launch_center(): void
    {
        $this->get('/dashboard/launch')->assertRedirect();
    }

    public function test_verified_user_can_view_launch_center(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->get('/dashboard/launch')
            ->assertOk()
            ->assertSee('Website Launch &amp; Google Indexing Center', false)
            ->assertSee('Production Launch Checklist');
    }

    public function test_sitemap_returns_dynamic_xml_with_public_pages(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();
        $response->assertHeader('content-type', 'application/xml; charset=UTF-8');

        $xml = $response->getContent();
        $this->assertStringContainsString('/about', $xml);
        $this->assertStringContainsString('/solutions', $xml);
        $this->assertStringContainsString('/legal', $xml);
        $this->assertStringNotContainsString('/dashboard', $xml);
        $this->assertStringNotContainsString('/newsletter', $xml);
        $this->assertStringNotContainsString('/login', $xml);
    }

    public function test_sitemap_includes_published_policies_and_posts_only(): void
    {
        Policy::create([
            'slug' => 'terms-of-use',
            'title' => 'Terms of Use',
            'category' => 'Terms',
            'group' => 'terms',
            'content' => 'Terms content.',
            'status' => Policy::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        Policy::create([
            'slug' => 'internal-draft',
            'title' => 'Secret Draft',
            'category' => 'Policies',
            'group' => 'policies',
            'content' => 'Draft content.',
            'status' => Policy::STATUS_DRAFT,
        ]);
        Post::create([
            'title' => 'Gateway Progress Update',
            'body' => 'Body',
            'published_at' => now(),
        ]);
        Post::create([
            'title' => 'Unpublished Draft Post',
            'body' => 'Body',
            'published_at' => null,
        ]);

        SitemapBuilder::flushCache();
        $xml = (new SitemapBuilder)->xml();

        $this->assertStringContainsString('/terms-of-use', $xml);
        $this->assertStringNotContainsString('internal-draft', $xml);
        $this->assertStringNotContainsString('Unpublished Draft Post', $xml);
        $post = Post::where('title', 'Gateway Progress Update')->first();
        $this->assertStringContainsString('/insights/'.$post->slug, $xml);
    }

    public function test_homepage_renders_canonical_tag_and_structured_data(): void
    {
        SiteSetting::put('seo.canonical_domain', 'www.ecpgglobal.com');
        SiteSetting::put('seo.canonical_scheme', 'https');

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="https://www.ecpgglobal.com/"', $html);
        $this->assertStringContainsString('"@type":"Organization"', $html);
        $this->assertStringContainsString('"@type":"WebSite"', $html);
        $this->assertStringContainsString('"@type":"WebPage"', $html);
        $this->assertStringContainsString('ECPG GLOBAL', $html);
    }

    public function test_noindex_pages_are_excluded_and_marked(): void
    {
        $html = $this->get('/newsletter/unsubscribe')->assertOk()->getContent();
        $this->assertStringContainsString('noindex', $html);
    }

    public function test_domain_settings_persist_and_enforcement_gate(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)->put('/dashboard/launch/domain', [
            'canonical_domain' => 'WWW.ECPGGLOBAL.COM',
            'canonical_scheme' => 'https',
            'domain_confirmed' => '1',
            'enforce_canonical' => '1',
        ])->assertRedirect();

        $this->assertSame('www.ecpgglobal.com', SiteSetting::value('seo.canonical_domain'));
        $this->assertTrue(CanonicalUrl::isConfirmed());
        $this->assertTrue(CanonicalUrl::enforcementEnabled());
    }

    public function test_canonical_redirect_does_not_fire_on_localhost(): void
    {
        SiteSetting::put('seo.canonical_domain', 'www.ecpgglobal.com');
        SiteSetting::put('seo.domain_confirmed', '1');
        SiteSetting::put('seo.enforce_canonical', '1');

        $this->get('http://localhost/about')->assertOk();
    }

    public function test_canonical_redirect_fires_for_non_canonical_host(): void
    {
        SiteSetting::put('seo.canonical_domain', 'www.ecpgglobal.com');
        SiteSetting::put('seo.domain_confirmed', '1');
        SiteSetting::put('seo.enforce_canonical', '1');

        // apex domain → www canonical
        $this->get('http://ecpgglobal.com/about')
            ->assertRedirect('https://www.ecpgglobal.com/about');

        // enforcement off → no redirect
        SiteSetting::put('seo.enforce_canonical', '0');
        $this->get('http://ecpgglobal.com/about')->assertOk();
    }

    public function test_indexnow_key_file_route(): void
    {
        $key = (new IndexNow)->key();
        $this->assertMatchesRegularExpression('/^[0-9a-f]{32}$/', $key);

        $this->get('/'.$key.'.txt')->assertOk()->assertSeeText($key);
        $this->get('/'.str_repeat('a', 32).'.txt')->assertNotFound();
    }

    public function test_checklist_items_sync_and_only_done_when_verified(): void
    {
        (new LaunchChecklist)->sync();
        $this->assertGreaterThan(10, LaunchChecklistItem::count());

        $domainConfirmed = LaunchChecklistItem::where('key', 'domain.confirmed')->first();
        $this->assertFalse($domainConfirmed->isDone());

        $user = User::factory()->create();
        (new LaunchChecklist)->confirm('domain.confirmed', $user->id);
        $this->assertTrue($domainConfirmed->fresh()->isDone());
    }

    public function test_auto_checks_record_honest_failures(): void
    {
        config(['mail.default' => 'log']); // simulate the un-configured mailer
        (new LaunchChecklist)->runAutoChecks();

        // No GSC connection / log mailer — these must NOT report success.
        $this->assertSame('failed', LaunchChecklistItem::where('key', 'gsc.verified')->first()->status);
        $this->assertSame('failed', LaunchChecklistItem::where('key', 'email.deliverable')->first()->status);
        // Sitemap generation and robots.txt do work.
        $this->assertSame('passed', LaunchChecklistItem::where('key', 'seo.sitemap')->first()->status);
        $this->assertSame('passed', LaunchChecklistItem::where('key', 'seo.robots')->first()->status);
    }

    public function test_page_auditor_parses_html_and_flags_issues(): void
    {
        $auditor = new PageAuditor;
        $html = '<html><head>
            <title>Test Page | ECPG GLOBAL</title>
            <meta name="description" content="A valid description.">
            <link rel="canonical" href="https://www.ecpgglobal.com/about">
            <script type="application/ld+json">{"@type":"Organization"}</script>
        </head><body><h1>About</h1></body></html>';

        $parsed = $auditor->parseHtml($html);
        $this->assertSame('Test Page | ECPG GLOBAL', $parsed['title']);
        $this->assertSame('A valid description.', $parsed['meta_description']);
        $this->assertSame('https://www.ecpgglobal.com/about', $parsed['canonical_url']);
        $this->assertFalse($parsed['noindex']);
        $this->assertSame(1, $parsed['jsonld_count']);
        $this->assertSame(1, $parsed['h1_count']);

        $bad = $auditor->parseHtml('<html><head><meta name="robots" content="noindex"></head><body></body></html>');
        $this->assertTrue($bad['noindex']);
        $this->assertNull($bad['title']);
    }

    public function test_admin_is_notified_when_post_is_published(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'editor']);

        $post = Post::create(['title' => 'New Announcement', 'body' => 'Body', 'published_at' => null]);
        $post->update(['published_at' => now()]);

        Notification::assertSentTo($admin, PageReadyForIndexing::class);
        Notification::assertCount(1);
    }

    public function test_launch_center_domain_update_requires_valid_domain(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)->put('/dashboard/launch/domain', [
            'canonical_domain' => 'not a domain!!',
            'canonical_scheme' => 'https',
        ])->assertSessionHasErrors('canonical_domain');
    }
}
