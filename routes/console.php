<?php

use App\Jobs\checkFileExists;
use Illuminate\Support\Facades\Schedule;

Schedule::command('queue:work --queue=invoice --sleep=3 --tries=3 --once')
        ->everyMinute()
        ->runInBackground()
        ->appendOutputTo(storage_path('logs/queue-invoice.log'));

Schedule::command('queue:work --queue=stock_upload --sleep=3 --once')
        ->everyThreeMinutes()
        ->runInBackground()
        ->appendOutputTo(storage_path('logs/queue-stock_upload.log'));

Schedule::command('queue:work --queue=images_upload --sleep=3 --once')
        ->everyThreeMinutes()
        ->runInBackground()
        ->appendOutputTo(storage_path('logs/queue-images_upload.log'));

Schedule::job(new checkFileExists,'media_check')->everyMinute()->withoutOverlapping();

Schedule::command('queue:work --queue=media_check --sleep=3 --tries=3 --once')
        ->everyMinute()
        ->runInBackground()
        ->withoutOverlapping();
