<?php

use App\Services\AttachmentDownloads;
use App\Services\FileShredderService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('notes:purge-expired', function () {
    AttachmentDownloads::purge();
    $count = FileShredderService::purgeExpiredLinks();
    $this->info("Purged expired downloads and {$count} expired notes.");
})->purpose('Remove expired private notes and media');

Schedule::command('notes:purge-expired')->everyMinute()->withoutOverlapping(10);
