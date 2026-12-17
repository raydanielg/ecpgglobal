<?php

namespace Database\Seeders;

use App\Models\NetworkLocation;
use Illuminate\Database\Seeder;

class NetworkLocationSeeder extends Seeder
{
    /**
     * Seed the public network page with verified-status-safe defaults.
     * Nothing here claims a live or ready facility.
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
                'status' => 'development',
                'operator_relationship' => 'group',
                'services' => 'Receiving, Processing, Sorting, Documented handover',
                'description' => 'The starting point for our specialized gateway network, designed to support e-commerce, courier and postal trade flows.',
                'cta_label' => 'Discuss flagship engagement',
                'cta_url' => '/opportunities#contact',
                'sort_order' => 0,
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
            ],
            [
                'name' => 'Southern Africa Gateway',
                'country' => 'Southern Africa',
                'city' => null,
                'category' => NetworkLocation::CATEGORY_FUTURE_AFRICAN,
                'facility_type' => 'gateway',
                'status' => 'potential',
                'operator_relationship' => 'tbd',
                'description' => 'Future gateway evaluation subject to market demand, infrastructure feasibility, partner readiness and regulatory requirements.',
                'sort_order' => 20,
            ],
            [
                'name' => 'West Africa Gateway',
                'country' => 'West Africa',
                'city' => null,
                'category' => NetworkLocation::CATEGORY_FUTURE_AFRICAN,
                'facility_type' => 'gateway',
                'status' => 'potential',
                'operator_relationship' => 'tbd',
                'description' => 'Future gateway evaluation subject to market demand, infrastructure feasibility, partner readiness and regulatory requirements.',
                'sort_order' => 30,
            ],
            [
                'name' => 'Central Africa Gateway',
                'country' => 'Central Africa',
                'city' => null,
                'category' => NetworkLocation::CATEGORY_FUTURE_AFRICAN,
                'facility_type' => 'gateway',
                'status' => 'potential',
                'operator_relationship' => 'tbd',
                'description' => 'Future gateway evaluation subject to market demand, infrastructure feasibility, partner readiness and regulatory requirements.',
                'sort_order' => 40,
            ],
            [
                'name' => 'UAE Origin Hub',
                'country' => 'United Arab Emirates',
                'city' => 'Dubai',
                'category' => NetworkLocation::CATEGORY_INTERNATIONAL_HUB,
                'facility_type' => 'collection_hub',
                'status' => 'potential',
                'operator_relationship' => 'tbd',
                'services' => 'Collect, Register, Consolidate, Dispatch',
                'description' => 'Strategic direction for collection and consolidation connectivity, subject to verified hub and partner arrangements.',
                'sort_order' => 10,
            ],
            [
                'name' => 'China Origin Hub',
                'country' => 'China',
                'city' => null,
                'category' => NetworkLocation::CATEGORY_INTERNATIONAL_HUB,
                'facility_type' => 'collection_hub',
                'status' => 'potential',
                'operator_relationship' => 'tbd',
                'services' => 'Collect, Register, Consolidate, Dispatch',
                'description' => 'Strategic direction for collection and consolidation connectivity, subject to verified hub and partner arrangements.',
                'sort_order' => 20,
            ],
            [
                'name' => 'Additional Origin Markets',
                'country' => 'Approved international markets',
                'city' => null,
                'category' => NetworkLocation::CATEGORY_INTERNATIONAL_HUB,
                'facility_type' => 'collection_hub',
                'status' => 'potential',
                'operator_relationship' => 'tbd',
                'description' => 'Further international origin markets will be evaluated against trade demand and verified partner arrangements.',
                'sort_order' => 30,
            ],
        ];

        foreach ($locations as $location) {
            NetworkLocation::updateOrCreate(
                ['name' => $location['name']],
                [...$location, 'is_active' => true]
            );
        }
    }
}
