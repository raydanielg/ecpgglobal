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
            'footer.tagline' => 'Simplifying Cross-Border Trade.',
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
            'Company' => [
                ['About Us', '/about'],
                ['Our Business', '/business'],
                ['Industries', '/solutions'],
                ['Infrastructure', '/infrastructure'],
                ['Global Network', '/network'],
                ['Partnerships', '/partnerships'],
                ['Insights', '/insights'],
                ['Contact', '/contact'],
            ],
            'Services' => [
                ['Gateway Services', '/business#gateway-services'],
                ['Access Service Portal', '/portal'],
                ['Request a Gateway Service', '/portal#service-request'],
                ['Register as a Cargo Agent', '/partnerships/cargo-agents'],
            ],
            'Partnerships' => [
                ['Institutional & Infrastructure', '/partnerships#institutional-infrastructure'],
                ['Airlines & Ground Handling', '/partnerships#airlines-ground-handling'],
                ['Postal, Courier & Logistics', '/partnerships#postal-courier-logistics'],
                ['E-Commerce & Technology', '/partnerships#ecommerce-technology'],
                ['Individual Cargo Agents', '/partnerships/cargo-agents'],
            ],
            'Resources' => [
                ['Insights & Updates', '/insights'],
                ['Route Enquiry', '/contact?type=Route%20Enquiry#contact-message'],
                ['Agent Registration', '/contact?type=Agent%20Registration#contact-message'],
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
