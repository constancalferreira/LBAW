<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function (\Illuminate\Console\Command $command): void {
    $command->comment(Inspiring::quote());
});

Schedule::command('auctions:close')->everyMinute();
Schedule::command('auctions:notify-ending-soon')->everyMinute();
