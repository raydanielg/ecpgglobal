<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MediaLibraryController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-media');

        return view('admin.media.index', [
            'assets' => MediaAsset::orderBy('placement')->get(),
            'placements' => config('media.placements', []),
        ]);
    }

    public function edit(MediaAsset $asset): View
    {
        Gate::authorize('manage-media');

        return view('admin.media.edit', [
            'asset' => $asset,
            'placementMeta' => config("media.placements.{$asset->placement}", []),
        ]);
    }

    public function update(Request $request, MediaAsset $asset): RedirectResponse
    {
        Gate::authorize('manage-media');

        $data = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'alt_text' => ['nullable', 'string', 'max:500'],
            'source_name' => ['nullable', 'string', 'max:255'],
            'source_url' => ['nullable', 'url', 'max:500'],
            'creator' => ['nullable', 'string', 'max:255'],
            'license' => ['nullable', 'string', 'max:255'],
            'license_notes' => ['nullable', 'string', 'max:2000'],
            'downloaded_at' => ['nullable', 'date'],
            'ai_generated' => ['boolean'],
            'review_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['ai_generated'] = $request->boolean('ai_generated');
        $asset->update($data);

        return back()->with('status', 'Asset metadata updated.');
    }

    public function approve(MediaAsset $asset): RedirectResponse
    {
        Gate::authorize('manage-media');

        if (! $asset->fileExists()) {
            return back()->with('warning', 'Cannot approve — the file is missing on disk.');
        }

        $asset->update([
            'status' => MediaAsset::STATUS_APPROVED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('status', "Approved: {$asset->label}");
    }

    public function reject(Request $request, MediaAsset $asset): RedirectResponse
    {
        Gate::authorize('manage-media');

        $data = $request->validate(['review_note' => ['required', 'string', 'max:2000']]);

        $asset->update([
            'status' => MediaAsset::STATUS_REJECTED,
            'review_note' => $data['review_note'],
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return back()->with('status', "Rejected: {$asset->label}");
    }

    /**
     * Replace the file serving a placement. The upload is signature-validated,
     * stored under a safe generated name, and the placement drops to
     * "pending" until re-approved — nothing goes live unreviewed.
     */
    public function replace(Request $request, MediaAsset $asset): RedirectResponse
    {
        Gate::authorize('manage-media');

        $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $file = $request->file('file');
        $dir = public_path('images/uploads');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = str_replace('.', '-', $asset->placement).'-'.now()->format('YmdHis');
        $dest = "images/uploads/{$name}.webp";
        $absDest = public_path($dest);

        if (extension_loaded('imagick')) {
            $im = new \Imagick($file->getRealPath());
            $im->stripImage();
            $im->setImageFormat('webp');
            $im->setImageCompressionQuality(82);
            $im->writeImage($absDest);
            $asset->update([
                'width' => $im->getImageWidth(),
                'height' => $im->getImageHeight(),
            ]);
            $im->destroy();
        } else {
            // No encoder available — keep the validated original format.
            $dest = "images/uploads/{$name}.".$file->extension();
            $file->move(dirname(public_path($dest)), basename($dest));
            [$w, $h] = getimagesize(public_path($dest)) ?: [null, null];
            $asset->update(['width' => $w, 'height' => $h]);
        }

        $asset->update([
            'file_path' => $dest,
            'size_bytes' => filesize(public_path($dest)),
            'mime' => 'image/'.pathinfo($dest, PATHINFO_EXTENSION),
            'status' => MediaAsset::STATUS_PENDING,
            'approved_by' => null,
            'approved_at' => null,
            'review_note' => 'File replaced by '.auth()->user()->name.' — pending approval before going live.',
        ]);

        return back()->with('status', 'File replaced. The placement is pending re-approval before it serves on the site.');
    }
}
