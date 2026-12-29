<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Rozana auto backup (time config/backup.php se, default raat 11:30).
// Server par scheduler cron chalna chahiye: * * * * * php artisan schedule:run
Schedule::command('backup:daily')->dailyAt(config('backup.daily_time', '23:30'));
