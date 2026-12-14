<?php

namespace App\Console\Commands;

use App\Services\Seo\LaunchChecklist;
use Illuminate\Console\Command;

class LaunchCheckCommand extends Command
{
    protected $signature = 'launch:check';

    protected $description = 'Re-run all automatic production launch checks';

    public function handle(LaunchChecklist $checklist): int
    {
        $checklist->runAutoChecks();
        $summary = $checklist->summary();

        $this->info("{$summary['required_done']}/{$summary['required']} required checks satisfied.");

        foreach ($summary['blockers'] as $blocker) {
            $this->warn("  BLOCKER [{$blocker->key}]: {$blocker->label} — {$blocker->detail}");
        }

        return self::SUCCESS;
    }
}
