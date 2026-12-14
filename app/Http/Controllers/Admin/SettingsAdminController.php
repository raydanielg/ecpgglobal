<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingsAdminController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'settings' => SiteSetting::map(),
            'integrations' => $this->integrationStatus(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company.name' => ['nullable', 'string', 'max:160'],
            'company.tagline' => ['nullable', 'string', 'max:200'],
            'company.email' => ['nullable', 'email', 'max:160'],
            'company.phone' => ['nullable', 'string', 'max:60'],
            'brand.logo' => ['nullable', 'string', 'max:255'],
            'contact.response_note' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($data as $key => $value) {
            SiteSetting::put($key, $value);
        }

        AdminAuditLog::record('settings.updated', null, array_keys($data));

        return back()->with('status', 'Settings saved.');
    }

    private function integrationStatus(): array
    {
        return [
            'Mail transport' => [
                'configured' => config('mail.default') !== 'log',
                'detail' => 'Driver: '.config('mail.default').' · From: '.config('mail.from.address'),
            ],
            'Google Search Console' => [
                'configured' => ! empty(config('services.google.service_account_path')) || file_exists(storage_path('app/gsc-service-account.json')),
                'detail' => 'Managed in the Launch Centre',
            ],
            'IndexNow' => [
                'configured' => ! empty(config('services.indexnow.key')),
                'detail' => config('services.indexnow.key') ? 'Key configured' : 'No key configured',
            ],
            'Analytics provider' => [
                'configured' => false,
                'detail' => 'No external analytics connected — internal metrics shown on the dashboard',
            ],
            'Database backups' => [
                'configured' => is_dir(storage_path('app/backups')),
                'detail' => 'SQLite file snapshots to storage/app/backups',
            ],
        ];
    }
}
