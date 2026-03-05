<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule automatic sitemap generation
Schedule::command('sitemap:schedule')->daily()->at('02:00');

// Schedule sitemap generation every 6 hours for active sites
Schedule::command('sitemap:generate')->everySixHours();
