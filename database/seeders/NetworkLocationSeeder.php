<?php

namespace Database\Seeders;

use App\Models\NetworkLocation;
use Illuminate\Database\Seeder;

class NetworkLocationSeeder extends Seeder
{
    /**
     * Only verified, operating locations are published publicly.
     * Unverified directions stay in the CMS as inactive records until
     * management confirms them — they never render on the public site.
     */
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Dar es Salaam Flagship Gateway',
                'country' => 'Tanzania',
                'city' => 'Dar es Salaam',
                'category' => NetworkLocation::CATEGORY_FLAGSHIP,
                'facility_type' => 'gateway',
                'status' => 'live',
                'operator_relationship' => 'group',
                'services' => 'Receiving, Processing, Sorting, Documented handover',
                'description' => 'Gateway services are available now in Dar es Salaam, Tanzania.',
                'cta_label' => 'Access Service Portal',
                'cta_url' => '/portal',
                'sort_order' => 0,
                'is_active' => true,
            ],
            [
                'name' => 'East Africa Gateway',
                'country' => 'East Africa',
                'city' => null,
                'category' => NetworkLocation::CATEGORY_FUTURE_AFRICAN,
                'facility_type' => 'gateway',
                'status' => 'potential',
                'operator_relationship' => 'tbd',
                'description' => 'Future gateway evaluation subject to market demand, infrastructure feasibility, partner readiness and regulatory requirements.',
                'sort_order' => 10,
                'is_active' => false,
            ],
            [
                'name' => 'UAE Origin Hub',
                'country' => 'United Arab Emirates',
                'city' => 'Dubai',
                'category' => NetworkLocation::CATEGORY_INTERNATIONAL_HUB,
                'facility_type' => 'collection_hub',
                'status' => 'potential',
                'operator_relationship' => 'tbd',
                'description' => 'Strategic direction for collection and consolidation connectivity, subject to verified hub and partner arrangements.',
                'sort_order' => 20,
                'is_active' => false,
            ],
            [
                'name' => 'China Origin Hub',
                'country' => 'China',
                'city' => null,
                'category' => NetworkLocation::CATEGORY_INTERNATIONAL_HUB,
                'facility_type' => 'collection_hub',
                'status' => 'potential',
                'operator_relationship' => 'tbd',
                'description' => 'Strategic direction for collection and consolidation connectivity, subject to verified hub and partner arrangements.',
                'sort_order' => 30,
                'is_active' => false,
            ],
        ];

        foreach ($locations as $location) {
            NetworkLocation::updateOrCreate(
                ['name' => $location['name']],
                $location
            );
        }

        // Hide previously seeded speculative locations that were published
        // before the verified-locations-only direction.
        NetworkLocation::whereIn('name', [
            'Southern Africa Gateway',
            'West Africa Gateway',
            'Central Africa Gateway',
            'Additional Origin Markets',
        ])->update(['is_active' => false]);
    }
}
