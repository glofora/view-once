<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\NoteMessage;
use App\Services\FileShredderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class FileShreddingTest extends TestCase
{
    use RefreshDatabase;

    public function test_shreds_associated_expired_links_and_shreds_file_when_no_active_links_remain(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $sharedContent = 'Confidential memo ' . uniqid();
        $fileHash = hash('sha256', $sharedContent);
        $diskPath = FileShredderService::getFilePath($fileHash);

        FileShredderService::storeEncryptedBlob($fileHash, Crypt::encryptString(base64_encode($sharedContent)));
        $this->assertFileExists($diskPath);

        // Active Note 1
        $note1 = Note::create([
            'encrypted_content'   => Crypt::encryptString('Note 1'),
            'file_hash'           => $fileHash,
            'encrypted_file_data' => Crypt::encryptString(base64_encode($sharedContent)),
            'destroy_on_read'     => true,
        ]);

        // Expired Note 2 (associated with the same file, expired 10 minutes ago)
        $note2 = Note::create([
            'encrypted_content'   => Crypt::encryptString('Note 2'),
            'file_hash'           => $fileHash,
            'encrypted_file_data' => Crypt::encryptString(base64_encode($sharedContent)),
            'expires_at'          => now()->subMinutes(10),
            'destroy_on_read'     => false,
        ]);

        // When Note 1 is shredded:
        // Note 2 is expired, so it must ALSO be shredded with Note 1!
        FileShredderService::shredNoteAndAssociatedFiles($note1);

        // Assert Note 1 is shredded
        $this->assertNull(Note::find($note1->id));

        // Assert expired Note 2 is also shredded with that
        $this->assertNull(Note::find($note2->id), 'Expired note must be shredded alongside the shredded link');

        // Since no active links remain, the file on server must be shredded!
        $this->assertFileDoesNotExist($diskPath);
    }

    public function test_purge_command_shreds_expired_notes_and_files(): void
    {
        $content = 'Old expired data ' . uniqid();
        $fileHash = hash('sha256', $content);
        $diskPath = FileShredderService::getFilePath($fileHash);

        FileShredderService::storeEncryptedBlob($fileHash, 'encrypted_blob');
        $this->assertFileExists($diskPath);

        $expiredNote = Note::create([
            'encrypted_content' => Crypt::encryptString('Old note'),
            'file_hash'         => $fileHash,
            'expires_at'        => now()->subHour(),
        ]);

        $this->artisan('notes:purge')
            ->expectsOutputToContain('Purged 1 expired note(s)')
            ->assertExitCode(0);

        $this->assertNull(Note::find($expiredNote->id));
        $this->assertFileDoesNotExist($diskPath);
    }
}
