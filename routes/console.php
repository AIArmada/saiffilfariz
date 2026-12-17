<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('signals:aggregate-daily --days=2')->hourly();
Schedule::command('signals:process-alerts')->everyFifteenMinutes();
Schedule::command('signals:process-inbox')->everyMinute();
Schedule::command('signals:process-projections')->everyMinute();
