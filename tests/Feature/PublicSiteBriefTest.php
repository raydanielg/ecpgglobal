<?php

namespace Tests\Feature;

use App\Models\NetworkLocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteBriefTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Every public page required by the final brief responds successfully.
     */
    public function test_all_brief_pages_render(): void
    {
        foreach (['/', '/about', '/business', '/solutions', '/infrastructure', '/network', '/opportunities', '/contact', '/insights'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_legacy_partnerships_path_redirects(): void
    {
        $this->get('/partnerships')->assertRedirect('/opportunities');
    }

    /**
     * The public UI must not promote parent companies or leadership.
     */
    public function test_no_parent_company_or_leadership_in_public_pages(): void
    {
        foreach (['/', '/about', '/business', '/solutions', '/infrastructure', '/network', '/opportunities', '/contact'] as $path) {
            $response = $this->get($path)->assertOk();
            $response->assertDontSee('xerin', false);
            $response->assertDontSee('Leadership', false);
        }
    }

    public function test_homepage_follows_brief_order_and_ctas(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $hero = strpos($html, 'Specialized Gateways for');
        $pillars = strpos($html, 'Four business pillars');
        $sectors = strpos($html, 'Cross-Border E-Commerce');
        $network = strpos($html, 'Dar es Salaam flagship forms');

        $this->assertNotFalse($hero);
        $this->assertNotFalse($pillars);
        $this->assertNotFalse($sectors);
        $this->assertNotFalse($network);
        $this->assertTrue($hero < $pillars && $pillars < $sectors && $sectors < $network);
        $this->assertStringContainsString('Access Our Services', $html);
        $this->assertStringContainsString('Partner With Us', $html);
    }

    public function test_corporate_enquiry_stores_stakeholder_type(): void
    {
        $this->post('/partnership-enquiries', [
            'enquiry_type' => 'corporate',
            'full_name' => 'Amina Juma',
            'company_name' => 'Example Logistics',
            'country' => 'Kenya',
            'stakeholder_type' => 'Cargo or logistics company',
            'email' => 'amina@example.com',
            'phone' => '+255700000001',
            'interest' => 'Gateway operations & management',
            'message' => 'Interested in partnership.',
            'consent' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('partnership_enquiries', [
            'email' => 'amina@example.com',
            'stakeholder_type' => 'Cargo or logistics company',
        ]);
    }

    public function test_individual_enquiry_needs_no_company(): void
    {
        $this->post('/partnership-enquiries', [
            'enquiry_type' => 'individual',
            'full_name' => 'John Mushi',
            'country' => 'Tanzania',
            'email' => 'jm@example.com',
            'shipment_origin' => 'Dubai, UAE',
            'shipment_destination' => 'Dar es Salaam, Tanzania',
            'shipment_type' => 'E-commerce parcel',
            'message' => 'Need help shipping a parcel.',
            'consent' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('partnership_enquiries', [
            'email' => 'jm@example.com',
            'company_name' => 'Individual',
            'shipment_origin' => 'Dubai, UAE',
            'shipment_destination' => 'Dar es Salaam, Tanzania',
        ]);
    }

    public function test_individual_enquiry_validates_shipment_fields(): void
    {
        $this->post('/partnership-enquiries', [
            'enquiry_type' => 'individual',
            'full_name' => 'John Mushi',
            'country' => 'Tanzania',
            'email' => 'jm@example.com',
            'message' => 'Need help.',
            'consent' => '1',
        ])->assertSessionHasErrors(['shipment_origin', 'shipment_destination', 'shipment_type']);
    }

    public function test_network_page_renders_cms_locations(): void
    {
        NetworkLocation::create([
            'name' => 'Test Gateway',
            'country' => 'Tanzania',
            'category' => 'flagship',
            'status' => 'development',
            'operator_relationship' => 'group',
        ]);

        $this->get('/network')->assertOk()->assertSee('Test Gateway');
    }

    public function test_network_cms_requires_auth_and_supports_crud(): void
    {
        $this->get(route('dashboard.network.index'))->assertRedirect('/login');

        $admin = User::factory()->create();
        $this->actingAs($admin)->get(route('dashboard.network.index'))->assertOk();

        $this->actingAs($admin)->post(route('dashboard.network.store'), [
            'name' => 'New Hub',
            'country' => 'United Arab Emirates',
            'city' => 'Dubai',
            'category' => 'international_hub',
            'facility_type' => 'collection_hub',
            'status' => 'potential',
            'operator_relationship' => 'tbd',
            'is_active' => '1',
        ])->assertRedirect(route('dashboard.network.index'));

        $this->assertDatabaseHas('network_locations', ['name' => 'New Hub', 'city' => 'Dubai']);

        // Admin can edit and delete locations without developer intervention.
        $location = NetworkLocation::where('name', 'New Hub')->firstOrFail();
        $this->actingAs($admin)->put(route('dashboard.network.update', $location), [
            'name' => 'New Hub',
            'country' => 'United Arab Emirates',
            'city' => 'Dubai',
            'category' => 'international_hub',
            'facility_type' => 'collection_hub',
            'status' => 'ready',
            'operator_relationship' => 'tbd',
            'is_active' => '1',
        ])->assertRedirect(route('dashboard.network.index'));
        $this->assertSame('ready', $location->fresh()->status);

        $this->actingAs($admin)->delete(route('dashboard.network.destroy', $location))->assertRedirect();
        $this->assertDatabaseMissing('network_locations', ['name' => 'New Hub']);
    }
}
