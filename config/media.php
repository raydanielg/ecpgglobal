<?php

/*
|--------------------------------------------------------------------------
| Media Placement Map
|--------------------------------------------------------------------------
|
| Central image mapping — the single place that defines which asset file
| serves which website placement. Components reference placements by key
| (e.g. Media::get('solutions.03')) so images can be re-mapped or replaced
| in the admin Media Library without touching page templates.
|
| Any file_path set on an approved media_assets row overrides the file
| defined here — the database is the live registry, this is the fallback.
|
*/

return [
    'placements' => [
        'home.hero' => [
            'file' => 'images/homepage/01-homepage-hero.webp',
            'alt' => 'Unbranded cargo freighter being loaded with palletised freight on an airport apron at sunrise, cargo terminal behind',
            'width' => 1672,
            'height' => 941,
            'label' => 'Homepage Hero',
            'original' => 'images/originals/Sunrise Cargo Loading on the Airport Apron.png',
        ],
        'home.hero.mobile' => [
            'file' => 'images/homepage/01-homepage-hero-mobile.webp',
            'alt' => 'Unbranded cargo freighter being loaded on an airport apron at sunrise',
            'width' => 900,
            'height' => 762,
            'label' => 'Homepage Hero (mobile crop)',
            'original' => 'images/originals/Sunrise Cargo Loading on the Airport Apron.png',
        ],
        'infrastructure.concept' => [
            'file' => 'images/infrastructure/02-infrastructure-concept.webp',
            'alt' => 'Proposed airport cargo terminal concept — landside facility with docks, palletised cargo tug and control tower',
            'width' => 1600,
            'height' => 900,
            'label' => 'Infrastructure Concept Reference',
            'original' => 'images/originals/Airport Cargo Apron Operations.png',
        ],
        'solutions.03' => [
            'file' => 'images/solutions/03-ecommerce-processing.webp',
            'alt' => 'Parcels moving along a fulfilment conveyor through an e-commerce processing centre',
            'width' => 1200,
            'height' => 675,
            'label' => 'Service Card — E-Commerce Processing',
            'original' => 'images/originals/Warehouse Barcode Sorting Operation.png (cropped)',
        ],
        'solutions.04' => [
            'file' => 'images/solutions/04-courier-express.webp',
            'alt' => 'Express parcels on air freight pallets being loaded into a cargo aircraft at a cargo terminal',
            'width' => 1200,
            'height' => 675,
            'label' => 'Service Card — Courier & Express',
            'original' => 'images/originals/Sunset Cargo Terminal Operations.png',
        ],
        'solutions.05' => [
            'file' => 'images/solutions/05-postal-ems.webp',
            'alt' => 'Postal worker scanning mail items into sorting trays at a postal and EMS facility',
            'width' => 1200,
            'height' => 675,
            'label' => 'Service Card — Postal & EMS',
            'original' => 'images/originals/Efficient Mail Sorting Facility.png',
        ],
        'solutions.06' => [
            'file' => 'images/solutions/06-airport-gateway-infrastructure.webp',
            'alt' => 'Airport cargo terminal with docks, ULD dollies and ground handling equipment on the apron',
            'width' => 1200,
            'height' => 675,
            'label' => 'Service Card — Airport Gateway Infrastructure',
            'original' => 'images/originals/Airport Cargo Apron Operations.png',
        ],
        'solutions.07' => [
            'file' => 'images/solutions/07-collection-consolidation.webp',
            'alt' => 'Logistics operator reviewing consolidated shipment movements on tracking displays',
            'width' => 1200,
            'height' => 675,
            'label' => 'Service Card — Collection & Consolidation (interim)',
            'original' => 'images/originals/Logistics Control Room Operations-3.png',
        ],
        'solutions.08' => [
            'file' => 'images/solutions/08-sorting-automation.webp',
            'alt' => 'Parcels passing through an automated scanning tunnel on a sorting conveyor line',
            'width' => 1200,
            'height' => 675,
            'label' => 'Service Card — Sorting & Automation',
            'original' => 'images/originals/Warehouse Conveyor Sorting Line.png',
        ],
        'solutions.09' => [
            'file' => 'images/solutions/09-import-export-processing.webp',
            'alt' => 'Customs officers checking documentation against parcels at a cargo inspection point',
            'width' => 1200,
            'height' => 675,
            'label' => 'Service Card — Import & Export Processing',
            'original' => 'images/originals/Customs Inspection at Cargo Port.png',
        ],
        'solutions.10' => [
            'file' => 'images/solutions/10-digital-gateway-technology.webp',
            'alt' => 'Operations control room with logistics dashboards tracking cargo movements',
            'width' => 1200,
            'height' => 675,
            'label' => 'Service Card — Digital Gateway Technology',
            'original' => 'images/originals/Global Cargo Operations Control Room.png',
        ],
        'solutions.11' => [
            'file' => 'images/solutions/11-shipment-visibility-tracking.webp',
            'alt' => 'Courier scanning a parcel label with a handheld barcode scanner while loading shipments',
            'width' => 1200,
            'height' => 675,
            'label' => 'Service Card — Shipment Visibility & Tracking',
            'original' => 'images/originals/Parcel Loading Team at Work.png',
        ],
        'solutions.12' => [
            'file' => 'images/solutions/12-distribution-last-mile.webp',
            'alt' => 'Courier handing a parcel to a customer beside an unbranded delivery van',
            'width' => 1200,
            'height' => 675,
            'label' => 'Service Card — Distribution & Last-Mile',
            'original' => 'images/originals/Friendly Package Handoff.png',
        ],
    ],
];
