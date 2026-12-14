<?php

namespace Tests\Feature;

use App\Models\FooterNavGroup;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FooterAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_guests_cannot_manage_the_footer(): void
    {
        $this->get(route('dashboard.footer.edit'))->assertRedirect('/login');
    }

    public function test_admin_footer_pages_render(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('dashboard.footer.edit'))->assertOk();
        $this->actingAs($admin)->get(route('dashboard.footer.nav.index'))->assertOk();
        $this->actingAs($admin)->get(route('dashboard.footer.subscribers.index'))->assertOk();
    }

    public function test_admin_can_update_footer_settings(): void
    {
        $response = $this->actingAs($this->admin())->put(route('dashboard.footer.update'), [
            'footer_tagline' => 'Simplify Cross-Border Trade.',
            'footer_description' => 'A developing trade gateway.',
            'footer_location' => 'Dar es Salaam, Tanzania',
            'copyright_name' => 'ECPG GLOBAL',
            'contact_email' => 'info@ecpgglobal.com',
            'contact_phone' => '+255 747 007 587',
            'contact_phone_tel' => '+255747007587',
            'newsletter_heading' => 'Stay Connected.',
            'newsletter_description' => 'Corporate updates.',
            'corporate_statement' => 'A Xerin Logistics initiative.',
            'xerin_group_url' => 'https://www.xeringroup.com',
            'xerin_market_url' => 'https://www.xerinmarket.com',
        ]);

        $response->assertRedirect();
        $this->assertEquals('A developing trade gateway.', SiteSetting::value('footer.description'));
        $this->assertEquals('+255747007587', SiteSetting::value('contact.phone_tel'));
    }

    public function test_admin_can_manage_nav_groups_and_links(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('dashboard.footer.nav.groups.store'), [
            'title' => 'Test Group',
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect();

        $group = FooterNavGroup::where('title', 'Test Group')->firstOrFail();

        $this->actingAs($admin)->post(route('dashboard.footer.nav.links.store'), [
            'footer_nav_group_id' => $group->id,
            'label' => 'Who We Are',
            'url' => '/about#who-we-are',
            'sort_order' => 0,
            'is_active' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('footer_nav_links', [
            'footer_nav_group_id' => $group->id,
            'label' => 'Who We Are',
            'url' => '/about#who-we-are',
        ]);
    }

    public function test_admin_can_remove_a_subscriber(): void
    {
        $subscriber = NewsletterSubscriber::create([
            'email' => 'member@example.com',
            'consented_at' => now(),
            'subscribed_at' => now(),
        ]);

        $this->actingAs($this->admin())
            ->delete(route('dashboard.footer.subscribers.destroy', $subscriber))
            ->assertRedirect();

        $this->assertDatabaseMissing('newsletter_subscribers', ['id' => $subscriber->id]);
    }

    public function test_inactive_links_do_not_render_in_the_footer(): void
    {
        $group = FooterNavGroup::create(['title' => 'Hidden Group', 'sort_order' => 0, 'is_active' => true]);
        $group->links()->create(['label' => 'Visible Link', 'url' => '/about', 'sort_order' => 0, 'is_active' => true]);
        $group->links()->create(['label' => 'Secret Link', 'url' => '/secret', 'sort_order' => 1, 'is_active' => false]);

        $this->get('/')->assertOk()->assertSee('Visible Link')->assertDontSee('Secret Link');
    }
}
