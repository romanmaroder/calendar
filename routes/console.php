<?php

use App\Console\Commands\ApplyScheduledPrices;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('prices:apply-scheduled')
    ->dailyAt('18:42')
    ->withoutOverlapping();