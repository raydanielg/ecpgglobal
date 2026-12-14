<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\View\Composers\FooterComposer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FooterSettingsController extends Controller
{
    /**
     * Settings keys managed from the footer admin screen.
     */
    private const KEYS = [
        'footer.tagline',
        'footer.description',
        'footer.location',
        'footer.logo',
        'footer.copyright_name',
        'contact.email',
        'contact.phone',
        'contact.phone_tel',
        'newsletter.heading',
        'newsletter.description',
        'newsletter.enabled',
        'corporate.statement',
        'corporate.xerin_group_url',
        'corporate.xerin_market_url',
        'social.facebook',
        'social.instagram',
        'social.tiktok',
        'social.linkedin',
        'social.x',
    ];

    public function edit(): View
    {
        return view('admin.footer.edit', [
            'settings' => SiteSetting::map(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'footer_tagline' => ['required', 'string', 'max:160'],
            'footer_description' => ['required', 'string', 'max:600'],
            'footer_location' => ['required', 'string', 'max:160'],
            'copyright_name' => ['required', 'string', 'max:120'],
            'contact_email' => ['required', 'email:rfc', 'max:190'],
            'contact_phone' => ['required', 'string', 'max:40'],
            'contact_phone_tel' => ['required', 'string', 'regex:/^\+?[0-9\-() ]{6,25}$/', 'max:40'],
            'newsletter_heading' => ['required', 'string', 'max:120'],
            'newsletter_description' => ['required', 'string', 'max:400'],
            'newsletter_enabled' => ['nullable', 'boolean'],
            'corporate_statement' => ['required', 'string', 'max:400'],
            'xerin_group_url' => ['nullable', 'url', 'max:255'],
            'xerin_market_url' => ['nullable', 'url', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_tiktok' => ['nullable', 'url', 'max:255'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_x' => ['nullable', 'url', 'max:255'],
            'footer_logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
        ]);

        SiteSetting::put('footer.tagline', $validated['footer_tagline']);
        SiteSetting::put('footer.description', $validated['footer_description']);
        SiteSetting::put('footer.location', $validated['footer_location']);
        SiteSetting::put('footer.copyright_name', $validated['copyright_name']);
        SiteSetting::put('contact.email', $validated['contact_email']);
        SiteSetting::put('contact.phone', $validated['contact_phone']);
        SiteSetting::put('contact.phone_tel', $validated['contact_phone_tel']);
        SiteSetting::put('newsletter.heading', $validated['newsletter_heading']);
        SiteSetting::put('newsletter.description', $validated['newsletter_description']);
        SiteSetting::put('newsletter.enabled', $request->boolean('newsletter_enabled') ? '1' : '0');
        SiteSetting::put('corporate.statement', $validated['corporate_statement']);
        SiteSetting::put('corporate.xerin_group_url', $validated['xerin_group_url'] ?? '');
        SiteSetting::put('corporate.xerin_market_url', $validated['xerin_market_url'] ?? '');
        SiteSetting::put('social.facebook', $validated['social_facebook'] ?? '');
        SiteSetting::put('social.instagram', $validated['social_instagram'] ?? '');
        SiteSetting::put('social.tiktok', $validated['social_tiktok'] ?? '');
        SiteSetting::put('social.linkedin', $validated['social_linkedin'] ?? '');
        SiteSetting::put('social.x', $validated['social_x'] ?? '');

        if ($request->hasFile('footer_logo')) {
            $path = $request->file('footer_logo')->store('brand', 'public');
            SiteSetting::put('footer.logo', 'storage/'.$path);
        }

        FooterComposer::flush();

        return back()->with('status', 'Footer settings updated.');
    }
}
