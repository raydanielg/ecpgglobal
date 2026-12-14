<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// SEO & launch maintenance
Schedule::command('seo:audit')->dailyAt('02:00')->withoutOverlapping();
Schedule::command('launch:check')->dailyAt('02:30')->withoutOverlapping();
Schedule::command('seo:gsc-sync')->dailyAt('03:00')->withoutOverlapping();
