<?php

namespace App\Console\Commands;

use App\Services\AttachmentDownloads;
use App\Services\FileShredderService;
use Illuminate\Console\Command;

class PurgeExpiredNotes extends Command
{
    protected $signature   = 'notes:purge';
    protected $description = 'Permanently delete all notes that have passed their expiration time and shred unreferenced files.';

    public function handle(): int
    {
        AttachmentDownloads::purge();
        $deleted = FileShredderService::purgeExpiredLinks();

        $this->info("Purged {$deleted} expired note(s) and shredded unreferenced files.");

        return Command::SUCCESS;
    }
}
