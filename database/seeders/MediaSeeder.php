<?php

namespace Database\Seeders;

use App\Models\MediaAsset;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    /**
     * Seed the media asset register from the placement map.
     * Assets are AI-generated illustrative images — recorded honestly
     * (not presented as photographs of real facilities).
     */
    public function run(): void
    {
        $now = now();
        $placements = config('media.placements');

        $notes = [
            'solutions.07' => 'Interim placement — a dedicated "workers consolidating cartons on air freight pallets" asset should be sourced/regenerated before launch.',
            'solutions.03' => 'Derivative of the warehouse barcode-sorting original; left portion containing a third-party (GEODIS) vest logo was cropped out.',
        ];

        foreach ($placements as $placement => $meta) {
            $file = public_path($meta['file']);
            MediaAsset::updateOrCreate(['placement' => $placement], [
                'label' => $meta['label'],
                'file_path' => $meta['file'],
                'original_file' => $meta['original'] ?? null,
                'alt_text' => $meta['alt'],
                'width' => $meta['width'],
                'height' => $meta['height'],
                'size_bytes' => is_file($file) ? filesize($file) : null,
                'mime' => 'image/webp',
                'source_name' => 'AI-generated (internal)',
                'source_url' => null,
                'creator' => 'ECPG GLOBAL design asset generation',
                'license' => 'AI-generated illustrative asset — internal use, pending licensed-photography review',
                'license_notes' => 'Illustrative image, not a photograph of an actual ECPG facility or operation. Replace or licence-verify before public deployment if required by management.',
                'downloaded_at' => $now->toDateString(),
                'ai_generated' => true,
                'status' => MediaAsset::STATUS_APPROVED,
                'review_note' => $notes[$placement] ?? null,
            ]);
        }

        // Register the rejected source asset for the record — contains a
        // visible third-party company logo and must not be published.
        MediaAsset::updateOrCreate(['placement' => 'unplaced.barcode-sorting-original'], [
            'label' => 'Warehouse Barcode Sorting Operation (original)',
            'file_path' => 'images/originals/Warehouse Barcode Sorting Operation.png',
            'alt_text' => 'Worker scanning parcels on a sorting conveyor',
            'mime' => 'image/png',
            'size_bytes' => is_file(public_path('images/originals/Warehouse Barcode Sorting Operation.png'))
                ? filesize(public_path('images/originals/Warehouse Barcode Sorting Operation.png')) : null,
            'source_name' => 'AI-generated (internal)',
            'license' => 'AI-generated illustrative asset — internal use, pending licensed-photography review',
            'ai_generated' => true,
            'downloaded_at' => $now->toDateString(),
            'status' => MediaAsset::STATUS_REJECTED,
            'review_note' => 'Rejected for publication — contains a visible third-party company logo (GEODIS) on a worker vest, contrary to the image policy. The cropped derivative at solutions.03 is used instead.',
        ]);
    }
}
