<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Services\Seo\IndexNow;
use App\Services\Seo\LaunchChecklist;
use Illuminate\Database\Seeder;

class SeoSeeder extends Seeder
{
    /**
     * Safe SEO/launch defaults — the domain is pre-filled from the
     * corporate site's declared canonical domain but is deliberately
     * NOT confirmed and NOT enforced until management approves it.
     */
    public function run(): void
    {
        $defaults = [
            'seo.canonical_domain' => 'www.ecpgglobal.com',
            'seo.canonical_scheme' => 'https',
            'seo.domain_confirmed' => '0',
            'seo.enforce_canonical' => '0',
            'gsc.property_url' => 'sc-domain:ecpgglobal.com',
            'gsc.verification_token' => '',
            'bing.verification_token' => '',
        ];

        foreach ($defaults as $key => $value) {
            if (SiteSetting::where('key', $key)->doesntExist()) {
                SiteSetting::put($key, $value);
            }
        }

        // Generate the IndexNow key once.
        (new IndexNow)->key();

        // Create checklist rows for every defined check.
        (new LaunchChecklist)->sync();
    }
}
