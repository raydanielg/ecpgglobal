<?php

namespace Database\Seeders;

use App\Models\FooterNavGroup;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    /**
     * Seed the default corporate footer content.
     */
    public function run(): void
    {
        $settings = [
            'footer.tagline' => 'Simplify Cross-Border Trade.',
            'footer.description' => 'ECPG GLOBAL is a developing strategic trade infrastructure initiative combining physical gateway development, digital technology and international logistics connectivity to support the evolution of cross-border commerce.',
            'footer.location' => 'Dar es Salaam, Tanzania | International Connectivity',
            'footer.logo' => 'brand/logo-light.png',
            'footer.copyright_name' => 'ECPG GLOBAL',
            'contact.email' => 'info@ecpgglobal.com',
            'contact.phone' => '+255 747 007 587',
            'contact.phone_tel' => '+255747007587',
            'newsletter.heading' => 'Stay Connected.',
            'newsletter.description' => 'Receive corporate announcements, development updates and insights from ECPG GLOBAL.',
            'newsletter.enabled' => '1',
            'corporate.statement' => 'ECPG GLOBAL is an independent specialized trade infrastructure initiative focused on e-commerce, courier and postal gateway development.',
            'social.facebook' => 'https://www.facebook.com/ecpgglobal',
            'social.instagram' => 'https://www.instagram.com/ecpgglobal',
            'social.tiktok' => 'https://www.tiktok.com/@ecpgglobal',
            'social.linkedin' => '',
            'social.x' => '',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $groups = [
            'About ECPG' => [
                ['Who We Are', '/about#who-we-are'],
                ['Purpose, Vision & Mission', '/about#purpose'],
                ['Core Values', '/about#values'],
                ['Infrastructure', '/infrastructure'],
            ],
            'Industries We Serve' => [
                ['Cross-Border E-Commerce', '/solutions#cross-border-ecommerce'],
                ['Courier & Express', '/solutions#courier-express'],
                ['Postal Mail & EMS', '/solutions#postal-ems-integration'],
                ['Our Business', '/business'],
            ],
            'Network & Partnerships' => [
                ['Our Global Network', '/network'],
                ['Marketplaces & Sellers', '/opportunities#marketplaces-sellers'],
                ['Courier Networks', '/opportunities#courier-express-operators'],
                ['Airline Connectivity', '/opportunities#airlines-air-cargo'],
                ['Institutional Engagement', '/opportunities#governments-airports'],
                ['Partner With Us', '/opportunities#contact'],
            ],
            'Resources' => [
                ['News & Insights', '/insights'],
                ['Access Our Services', '/contact#service-enquiry'],
                ['Get Shipment Help', '/contact#service-enquiry'],
                ['Contact Us', '/contact'],
            ],
        ];

        foreach ($groups as $title => $links) {
            $group = FooterNavGroup::firstOrCreate(
                ['title' => $title],
                ['sort_order' => array_search($title, array_keys($groups))]
            );

            foreach ($links as $i => [$label, $url]) {
                $group->links()->firstOrCreate(
                    ['label' => $label],
                    ['url' => $url, 'sort_order' => $i]
                );
            }
        }
    }
}
