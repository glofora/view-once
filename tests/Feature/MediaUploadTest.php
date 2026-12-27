<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Tests\TestCase;

class MediaUploadTest extends TestCase
{
    use RefreshDatabase;

    private function fixture(string $source, string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, file_get_contents(__DIR__.'/../Fixtures/'.$source));
    }

    public function test_voice_recordings_from_streaming_containers_are_audio_only(): void
    {
        foreach (['recording.webm' => 'audio/webm', 'recording.m4a' => 'audio/mp4'] as $file => $mime) {
            $this->postJson(route('notes.store'), [
                'expiration' => 'read', 'attachment' => $this->fixture($file, str_replace('recording.', 'Voice-Note-1700000000000.', $file)),
            ])->assertOk();
            $note = Note::firstOrFail();
            $this->postJson(route('notes.reveal', $note->url_token))->assertOk()
                ->assertJsonPath('file.mime', $mime)->assertJsonMissingPath('file.data');
            $this->withCredentials()->withCookie(config('session.cookie'), session()->getId());
            $this->deleteJson(route('notes.destroy', $note->url_token))->assertOk();
            $this->assertDatabaseCount('attachment_downloads', 0);
        }
    }

    public function test_password_protected_images_and_voice_notes_download_on_demand(): void
    {
        $photo = UploadedFile::fake()->image('photo.jpg');
        $voice = $this->fixture('silence.webm', 'Voice-Note-1700000000000.webm');
        $this->postJson(route('notes.store'), [
            'expiration' => 'read', 'password' => 'test-pass',
            'attachments' => [$photo, $voice], 'attachment_count' => 2,
        ])->assertOk();
        $token = Note::firstOrFail()->url_token;
        $response = $this->postJson(route('notes.reveal', $token), ['password' => 'test-pass'])
            ->assertOk()->assertJsonCount(2, 'files')
            ->assertJsonPath('files.0.mime', 'image/jpeg')->assertJsonPath('files.1.mime', 'audio/webm')
            ->assertJsonMissingPath('files.0.data')->assertJsonMissingPath('files.1.data');
        $this->assertDatabaseCount('notes', 0);
        $this->assertStringStartsWith('data:image/jpeg;base64,', $response->json('files.0.thumbnail'));
        $this->assertNull($response->json('files.1.thumbnail'));
        $preview = $response->json('files.0.url').'?preview=1';
        $reader = session()->getId();
        $url = $response->json('files.1.url');
        $this->withCookie(config('session.cookie'), str_repeat('x', 40))->get($url)->assertNotFound();
        $this->get($preview)->assertNotFound();
        $this->withCookie(config('session.cookie'), $reader);
        $this->get($preview)->assertOk()->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('Content-Disposition', 'inline')->assertContent($photo->get());
        $this->get($url.'?preview=1')->assertOk()->assertHeader('Content-Type', 'audio/webm')
            ->assertContent($voice->get());
        $this->assertSame($photo->get(), $this->get($response->json('files.0.url'))->streamedContent());
        $this->assertSame($voice->get(), $this->get($url)->assertDownload('Voice-Note-1700000000000.webm')->streamedContent());
        $this->travel(10)->minutes();
        $this->get($url)->assertNotFound();
        $this->get($preview)->assertNotFound();
        \App\Services\AttachmentDownloads::purge();
        $this->assertDatabaseCount('attachment_downloads', 0);
    }

    public function test_album_only_includes_four_small_thumbnails_and_no_originals(): void
    {
        $photos = [];
        foreach (range(1, 7) as $i) {
            $photos[] = UploadedFile::fake()->image("photo-$i.jpg", 1000 + $i, 700);
        }
        $this->postJson(route('notes.store'), ['expiration' => 'read', 'attachments' => $photos])->assertOk();
        $note = Note::firstOrFail();
        $this->assertStringNotContainsString('data:image', $note->encrypted_gallery);
        $response = $this->postJson(route('notes.reveal', $note->url_token))->assertOk()->assertJsonCount(7, 'files');
        foreach ($response->json('files') as $index => $file) {
            $this->assertArrayNotHasKey('data', $file);
            $this->assertSame($photos[$index]->getClientOriginalName(), $file['name']);
            if ($index < 4) {
                $jpeg = base64_decode(explode(',', $file['thumbnail'])[1]);
                $this->assertSame(360, getimagesizefromstring($jpeg)[0]);
            } else {
                $this->assertNull($file['thumbnail']);
            }
        }
    }

    public function test_chat_accepts_audio_and_images_but_rejects_renamed_videos_and_mixed_batches(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Chat'),
            'destroy_on_read' => false, 'expires_at' => now()->addHour(),
        ]);
        $chat = route('notes.messages.send', $note->url_token);
        foreach ([route('notes.store'), $chat] as $url) {
            foreach ([
                $this->fixture('blank.webm', 'Voice-Note-1700000000000.webm'),
                $this->fixture('blank.mp4', 'Voice-Note-1700000000000.m4a'),
                $this->fixture('recording.mp4', 'Voice-Note-1700000000000.m4a'),
                $this->fixture('silence.m4a', 'song.m4a'),
                $this->fixture('silence.webm', 'sound.webm'),
                UploadedFile::fake()->createWithContent('photo.jpg', '%PDF-1.4'),
                UploadedFile::fake()->createWithContent('note.svg', '<svg></svg>'),
            ] as $file) {
                $this->postJson($url, [
                    'content' => 'Caption', 'expiration' => 'read', 'is_document' => '1',
                    'attachments' => [UploadedFile::fake()->image('ok.png'), $file],
                ])->assertUnprocessable()->assertJsonValidationErrors('attachments.1');
            }
        }
        $this->assertDatabaseCount('notes', 1);
        $this->assertDatabaseCount('note_messages', 0);
        $this->postJson($chat, ['attachments' => [
            $this->fixture('silence.m4a', 'Voice-Note-1700000000000.m4a'), UploadedFile::fake()->image('ok.png'),
        ]])->assertOk()->assertJsonPath('messages.0.file.mime', 'audio/mp4')
            ->assertJsonPath('messages.1.file.mime', 'image/png');
    }

    public function test_unsupported_files_are_rejected_even_with_valid_text_or_unexpected_field_names(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Chat'),
            'destroy_on_read' => false,
            'expires_at' => now()->addHour(),
        ]);
        foreach ([route('notes.store'), route('notes.messages.send', $note->url_token)] as $url) {
            foreach ([
                'attachment' => UploadedFile::fake()->create('Voice-Note-1700000000000.webm', 1, 'audio/webm'),
                'attachments' => [UploadedFile::fake()->create('photo.jpg')],
                'other' => UploadedFile::fake()->create('file.txt'),
                'attachment_count' => 1,
            ] as $field => $value) {
                $this->post($url, ['content' => 'Caption', 'expiration' => 'read', $field => $value],
                    ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors(
                        in_array($field, ['attachment', 'attachments']) ? 'attachments.0' : 'attachments'
                    );
            }
            $this->postJson($url, ['expiration' => 'read'])->assertJsonValidationErrors('content');
        }
        $this->assertDatabaseCount('notes', 1);
        $this->assertDatabaseCount('note_messages', 0);
        $this->assertDatabaseCount('attachment_downloads', 0);
    }

    public function test_old_documents_are_never_served_or_inlined(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Legacy text'),
            'encrypted_file_data' => Crypt::encryptString(base64_encode('old bytes')),
            'encrypted_file_name' => Crypt::encryptString('legacy-file.bin'),
            'destroy_on_read' => false,
            'expires_at' => now()->addHour(),
        ]);
        $token = $note->url_token;
        $this->get("/n/$token/downloads/".Str::uuid())->assertNotFound();
        $this->getJson(route('notes.messages.get', $token))->assertOk()
            ->assertJsonPath('messages.0.file', null)->assertJsonPath('messages.0.files', []);
        foreach ([route('notes.create'), route('notes.show', $token), route('notes.link', $token)] as $url) {
            $this->get($url)->assertOk()->assertDontSee('pickDocument()', false)
                ->assertDontSee('accept="*/*"', false)->assertDontSee('legacy-file.bin');
        }
    }
}
