<?php

namespace App\Console\Commands;

use App\Services\Seo\GoogleSearchConsole;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class GscSyncCommand extends Command
{
    protected $signature = 'seo:gsc-sync';

    protected $description = 'Refresh cached Google Search Console data (site status, sitemaps, analytics)';

    public function handle(GoogleSearchConsole $gsc): int
    {
        if (! $gsc->isConfigured()) {
            $this->warn('No service account configured — skipping.');

            return self::SUCCESS;
        }

        Cache::put('seo.gsc.data', [
            'refreshed_at' => now()->toAtomString(),
            'site' => $gsc->siteStatus(),
            'sitemaps' => $gsc->listSitemaps(),
            'analytics' => $gsc->searchAnalytics(28),
        ], now()->addDay());

        $this->info('Search Console data refreshed.');

        return self::SUCCESS;
    }
}
