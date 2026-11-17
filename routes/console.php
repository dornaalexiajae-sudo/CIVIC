<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// RA 10173 data retention: erase old submitter IPs and closed reports' resident contact details.
Schedule::command('reports:prune-personal-data')->daily();
