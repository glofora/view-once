<?php

namespace App\Providers;

use App\Services\AttachmentDownloads;
use App\Services\FileShredderService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!$this->app->runningInConsole()) {
            $this->app->terminating(function () {
                // Expiry is checked on access. Reclaim expired records after the response.
                if (Cache::add('notes:cleanup', true, 60)) {
                    AttachmentDownloads::purge();
                    FileShredderService::purgeExpiredLinks();
                }
            });
        }
    }
}
