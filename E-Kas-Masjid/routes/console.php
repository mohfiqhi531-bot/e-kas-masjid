<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Audit trail: verifikasi harian dan pruning bulanan sesuai retensi.
Schedule::command('audit:verify')->dailyAt('01:30');
Schedule::command('audit:prune')->monthlyOn(1, '02:00');
