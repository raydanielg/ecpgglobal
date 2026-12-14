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
            'corporate.statement' => 'ECPG GLOBAL is a strategic initiative of Xerin Logistics Limited, within Xerin Group Limited.',
            'corporate.xerin_group_url' => 'https://www.xeringroup.com',
            'corporate.xerin_market_url' => 'https://www.xerinmarket.com',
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
                ['Our Vision & Mission', '/about#vision'],
                ['Leadership', '/about#leadership'],
                ['Corporate Structure', '/about#structure'],
                ['Infrastructure Vision', '/infrastructure'],
            ],
            'Our Solutions' => [
                ['Airport Gateway Infrastructure', '/solutions#airport-gateway-infrastructure'],
                ['Cross-Border E-Commerce', '/solutions#cross-border-ecommerce'],
                ['Courier & Express', '/solutions#courier-express'],
                ['Postal & EMS Integration', '/solutions#postal-ems-integration'],
                ['Digital Gateway Technology', '/solutions#digital-gateway-technology'],
                ['Cargo Processing', '/solutions#cargo-processing'],
            ],
            'Partnerships' => [
                ['Strategic Partnerships', '/partnerships#strategic-partnerships'],
                ['Institutional Relations', '/partnerships#partner-categories'],
                ['Become a Partner', '/partnerships#contact'],
                ['Supplier Opportunities', '/partnerships#opportunities'],
                ['Careers', '/partnerships#opportunities'],
            ],
            'Corporate Resources' => [
                ['Corporate Profile', '/about'],
                ['Publications', '/insights'],
                ['News & Insights', '/insights'],
                ['Media Centre', '/insights?category=announcement'],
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
