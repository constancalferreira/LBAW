<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (\Illuminate\Console\Command $command): void {
    $command->comment(Inspiring::quote());
});

