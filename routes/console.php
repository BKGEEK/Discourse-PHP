<?php

use App\Services\StatsService;
use Illuminate\Support\Facades\Artisan;

Artisan::command('stats:online', function () {
    $count = app(StatsService::class)->getOnlineUserCount();
    $this->info("Online users: {$count}");
})->purpose('Display current online user count');

Artisan::command('app:health', function () {
    $this->info('Discourse PHP is running.');
})->purpose('Basic health check');