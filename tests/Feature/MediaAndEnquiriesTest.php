<?php

namespace Tests\Feature;

use App\Models\MediaAsset;
use App\Models\PartnershipEnquiry;
use App\Models\User;
use App\Support\Media;
use Database\Seeders\MediaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MediaAndEnquiriesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MediaSeeder::class);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'email_verified_at' => now()]);
    }

    private function member(): User
    {
        return User::factory()->create(['role' => 'member', 'email_verified_at' => now()]);
    }

    public function test_security_headers_present_on_public_pages(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Content-Security-Policy');
        // HSTS must not be sent over plain HTTP.
        $response->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_hsts_is_sent_over_https(): void
    {
        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security');
    }

    public function test_homepage_renders_master_brief_image_placements(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $placements = config('media.placements');
        foreach (['home.hero', 'home.hero.mobile', 'solutions.03', 'solutions.04', 'solutions.05', 'infrastructure.concept'] as $placement) {
            $this->assertStringContainsString($placements[$placement]['file'], $html, "Missing {$placement}");
        }
    }

    public function test_solutions_page_renders_three_core_sector_images(): void
    {
        $html = $this->get('/solutions')->assertOk()->getContent();

        $placements = config('media.placements');
        foreach (['solutions.03', 'solutions.04', 'solutions.05'] as $placement) {
            $this->assertStringContainsString($placements[$placement]['file'], $html, "Missing {$placement}");
        }
        $this->assertEquals(3, substr_count($html, 'images/solutions/'));
    }

    public function test_media_helper_falls_back_to_config_for_unapproved_asset(): void
    {
        MediaAsset::where('placement', 'home.hero')->update(['status' => MediaAsset::STATUS_REJECTED]);

        $this->assertStringContainsString(
            config('media.placements')['home.hero']['file'],
            Media::src('home.hero')
        );
    }

    public function test_media_library_requires_authorisation(): void
    {
        $this->get('/dashboard/media')->assertRedirect();

        $this->actingAs($this->member())->get('/dashboard/media')->assertForbidden();
        $this->actingAs($this->admin())->get('/dashboard/media')->assertOk();
    }

    public function test_admin_can_update_media_metadata_and_licence(): void
    {
        $asset = MediaAsset::where('placement', 'solutions.05')->firstOrFail();

        $this->actingAs($this->admin())->put("/dashboard/media/{$asset->id}", [
            'label' => 'Postal & EMS',
            'alt_text' => 'Mail sorting',
            'source_name' => 'Pexels',
            'source_url' => 'https://www.pexels.com/photo/123',
            'creator' => 'Jane Doe',
            'license' => 'Pexels License',
            'downloaded_at' => '2026-12-14',
            'ai_generated' => '0',
        ])->assertRedirect();

        $asset->refresh();
        $this->assertSame('Pexels', $asset->source_name);
        $this->assertSame('https://www.pexels.com/photo/123', $asset->source_url);
        $this->assertFalse($asset->ai_generated);
    }

    public function test_admin_can_approve_and_reject_assets(): void
    {
        $admin = $this->admin();
        $asset = MediaAsset::where('placement', 'solutions.08')->firstOrFail();
        $asset->update(['status' => MediaAsset::STATUS_PENDING]);

        $this->actingAs($admin)->post("/dashboard/media/{$asset->id}/approve")->assertRedirect();
        $this->assertTrue($asset->refresh()->isApproved());
        $this->assertSame($admin->id, $asset->approved_by);

        $this->actingAs($admin)->post("/dashboard/media/{$asset->id}/reject", [
            'review_note' => 'Contains third-party branding',
        ])->assertRedirect();
        $this->assertSame(MediaAsset::STATUS_REJECTED, $asset->refresh()->status);
    }

    public function test_reject_requires_a_reason(): void
    {
        $asset = MediaAsset::firstOrFail();
        $this->actingAs($this->admin())
            ->post("/dashboard/media/{$asset->id}/reject", ['review_note' => ''])
            ->assertSessionHasErrors('review_note');
    }

    public function test_replacing_file_validates_and_drops_placement_to_pending(): void
    {
        $asset = MediaAsset::where('placement', 'solutions.04')->firstOrFail();
        $file = UploadedFile::fake()->image('new.jpg', 800, 600);

        $this->actingAs($this->admin())->post("/dashboard/media/{$asset->id}/replace", [
            'file' => $file,
        ])->assertRedirect();

        $asset->refresh();
        $this->assertSame(MediaAsset::STATUS_PENDING, $asset->status);
        $this->assertStringStartsWith('images/uploads/', $asset->file_path);
        $this->assertFileExists(public_path($asset->file_path));

        // Rejected/non-image uploads are refused.
        $this->actingAs($this->admin())->post("/dashboard/media/{$asset->id}/replace", [
            'file' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('file');
    }

    public function test_enquiries_require_authorisation(): void
    {
        $this->get('/dashboard/enquiries')->assertRedirect();
        $this->actingAs($this->member())->get('/dashboard/enquiries')->assertForbidden();
        $this->actingAs($this->admin())->get('/dashboard/enquiries')->assertOk();
    }

    public function test_enquiry_manager_role_can_access_enquiries(): void
    {
        $manager = User::factory()->create(['role' => 'enquiry_manager', 'email_verified_at' => now()]);
        $this->actingAs($manager)->get('/dashboard/enquiries')->assertOk();
        // ... but not the media library (least privilege).
        $this->actingAs($manager)->get('/dashboard/media')->assertForbidden();
    }

    public function test_admin_can_update_enquiry_status_notes_and_assignee(): void
    {
        $admin = $this->admin();
        $enquiry = PartnershipEnquiry::create([
            'full_name' => 'Amina Juma', 'company_name' => 'Example Logistics',
            'country' => 'Kenya', 'email' => 'amina@example.com', 'phone' => '+255700000001',
            'interest' => 'Airport Infrastructure', 'message' => 'Interested in partnership.',
        ]);

        $this->actingAs($admin)->put("/dashboard/enquiries/{$enquiry->id}", [
            'status' => 'contacted',
            'assigned_to' => $admin->id,
            'internal_notes' => 'Called on 14 Dec; follow up next week.',
        ])->assertRedirect();

        $enquiry->refresh();
        $this->assertSame('contacted', $enquiry->status);
        $this->assertSame($admin->id, $enquiry->assigned_to);
        $this->assertNotNull($enquiry->handled_at);
    }

    public function test_enquiry_export_returns_csv(): void
    {
        PartnershipEnquiry::create([
            'full_name' => 'John Mushi', 'company_name' => 'TZ Freight',
            'country' => 'Tanzania', 'email' => 'jm@example.com', 'phone' => '+255700000002',
            'interest' => 'E-Commerce', 'message' => 'Hello',
        ]);

        $response = $this->actingAs($this->admin())->get('/dashboard/enquiries/export');
        $response->assertOk();
        $this->assertStringContainsString('John Mushi', $response->streamedContent());
        $this->assertStringContainsString('full_name', $response->streamedContent());
    }
}
