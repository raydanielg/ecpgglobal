<?php

namespace Tests\Feature;

use App\Models\NetworkLocation;
use App\Models\PartnershipEnquiry;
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
        foreach (['/', '/about', '/business', '/solutions', '/infrastructure', '/network', '/partnerships', '/partnerships/cargo-agents', '/portal', '/contact', '/insights'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_legacy_opportunities_path_redirects(): void
    {
        $this->get('/opportunities')->assertRedirect('/partnerships');
    }

    /**
     * Xerin Group is referenced on the About page only.
     */
    public function test_xerin_group_appears_on_about_page_only(): void
    {
        $this->get('/about')->assertOk()->assertSee('Xerin Group');

        foreach (['/', '/business', '/solutions', '/infrastructure', '/network', '/partnerships', '/portal', '/contact'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('Xerin', false);
        }
    }

    /**
     * Confidential operational content must never appear on the public site.
     */
    public function test_no_confidential_operational_content_in_public_pages(): void
    {
        $pages = ['/', '/about', '/business', '/solutions', '/infrastructure', '/network', '/partnerships', '/partnerships/cargo-agents', '/portal', '/contact', '/insights'];

        foreach ($pages as $path) {
            $response = $this->get($path)->assertOk();

            foreach (['MCO', 'Transom', 'TRA', 'tariff', 'revenue-shar', 'passenger', 'baggage'] as $term) {
                $response->assertDontSee($term, false);
            }
        }
    }

    public function test_homepage_follows_brief_order_and_ctas(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $hero = strpos($html, 'E-Commerce, Courier');
        $services = strpos($html, 'Choose Your Gateway Service');
        $pillars = strpos($html, 'We develop, operate and connect the infrastructure');
        $audiences = strpos($html, 'Built around the needs of trade');
        $network = strpos($html, 'Connecting Markets');

        $this->assertNotFalse($hero);
        $this->assertNotFalse($services);
        $this->assertNotFalse($pillars);
        $this->assertNotFalse($audiences);
        $this->assertNotFalse($network);
        $this->assertTrue($hero < $services && $services < $pillars && $pillars < $audiences && $audiences < $network);
        $this->assertStringContainsString('Access Service Portal', $html);
        $this->assertStringContainsString('Explore Gateway Services', $html);
        $this->assertStringContainsString('#gateway-services', $html);
        $this->assertStringContainsString('ECPG_GLOBAL_Gateway_Services_Concept.png', $html);
        $this->assertStringContainsString('Concept illustration', $html);
    }

    /**
     * Six gateway services are presented on the homepage.
     */
    public function test_homepage_lists_six_gateway_services(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        foreach ([
            'Import Gateway Processing',
            'Export Gateway Processing',
            'Collection &amp; Consolidation',
            'Courier &amp; Postal Processing',
            'Digital Shipment Coordination',
            'Onward Delivery Coordination',
        ] as $service) {
            $this->assertStringContainsString($service, $html);
        }
    }

    public function test_partnership_enquiry_stores_stakeholder_type(): void
    {
        $this->post('/partnership-enquiries', [
            'enquiry_type' => 'partnership',
            'full_name' => 'Amina Juma',
            'company_name' => 'Example Logistics',
            'country' => 'Kenya',
            'stakeholder_type' => 'Postal / Courier / Logistics',
            'email' => 'amina@example.com',
            'phone' => '+255700000001',
            'message' => 'Interested in partnership.',
            'org_website' => 'https://example.com',
            'consent' => '1',
        ])->assertRedirect();

        $enquiry = PartnershipEnquiry::where('email', 'amina@example.com')->firstOrFail();
        $this->assertSame('partnership', $enquiry->enquiry_type);
        $this->assertSame('Postal / Courier / Logistics', $enquiry->stakeholder_type);
        $this->assertSame('https://example.com', $enquiry->meta['organization_website'] ?? null);
    }

    public function test_service_request_enquiry(): void
    {
        $this->post('/partnership-enquiries', [
            'enquiry_type' => 'service_request',
            'full_name' => 'John Mushi',
            'email' => 'jm@example.com',
            'interest' => 'Import Gateway Processing',
            'shipment_origin' => 'Dubai',
            'shipment_destination' => 'Dar es Salaam',
            'message' => 'Need import processing.',
            'consent' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('partnership_enquiries', [
            'email' => 'jm@example.com',
            'enquiry_type' => 'service_request',
            'shipment_origin' => 'Dubai',
            'shipment_destination' => 'Dar es Salaam',
        ]);
    }

    public function test_contact_message_enquiry(): void
    {
        $this->post('/partnership-enquiries', [
            'enquiry_type' => 'contact_message',
            'full_name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'interest' => 'General Enquiry',
            'message' => 'Hello there.',
            'consent' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('partnership_enquiries', [
            'email' => 'jane@example.com',
            'enquiry_type' => 'contact_message',
        ]);
    }

    public function test_agent_registration_enquiry(): void
    {
        $this->post('/partnership-enquiries', [
            'enquiry_type' => 'agent_registration',
            'full_name' => 'Agent Test',
            'email' => 'agent@example.com',
            'phone' => '+255700000099',
            'country' => 'Tanzania',
            'preferred_gateway' => 'Dar es Salaam, Tanzania',
            'consent' => '1',
        ])->assertRedirect();

        $enquiry = PartnershipEnquiry::where('email', 'agent@example.com')->firstOrFail();
        $this->assertSame('agent_registration', $enquiry->enquiry_type);
        $this->assertSame('Dar es Salaam, Tanzania', $enquiry->meta['preferred_gateway'] ?? null);
    }

    public function test_portal_continue_preserves_account_type_selection(): void
    {
        $html = $this->get('/portal?account_type=airline&service=Import+Gateway+Processing')
            ->assertOk()->getContent();

        $this->assertStringContainsString('name="account_type" value="airline"', $html);
        $this->assertStringContainsString('value="airline" selected', $html);
        $this->assertStringContainsString('value="Import Gateway Processing" selected', $html);
    }

    public function test_network_page_shows_only_operational_dar_es_salaam(): void
    {
        $this->get('/network')->assertOk()
            ->assertSee('Dar es Salaam')
            ->assertDontSee('POTENTIAL')
            ->assertDontSee('IN DEVELOPMENT');
    }

    public function test_network_page_renders_cms_locations(): void
    {
        NetworkLocation::create([
            'name' => 'Test Gateway',
            'country' => 'Tanzania',
            'category' => 'flagship',
            'status' => 'live',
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
