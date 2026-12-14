<?php

namespace App\Console\Commands;

use App\Models\SeoUrl;
use App\Services\Seo\PageAuditor;
use App\Services\Seo\SitemapBuilder;
use Illuminate\Console\Command;

class SeoAuditCommand extends Command
{
    protected $signature = 'seo:audit';

    protected $description = 'Audit every indexable public URL (HTTP status + on-page SEO metadata) and refresh the sitemap cache';

    public function handle(PageAuditor $auditor): int
    {
        SitemapBuilder::flushCache();

        $count = $auditor->auditAll();
        $this->info("Audited {$count} URLs.");

        $unhealthy = SeoUrl::whereNotNull('checked_at')->get()->reject->isHealthy();
        foreach ($unhealthy as $url) {
            $this->warn("  {$url->path}: ".implode('; ', $url->issues ?: [$url->fetch_error ?? 'HTTP '.$url->http_status]));
        }

        return self::SUCCESS;
    }
}
