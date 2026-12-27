<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CommunityPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_is_required_for_chat_actions_and_content_is_not_cached(): void
    {
        $this->postJson('/', [
            'content' => 'Temporary message',
            'expiration' => '1h',
            'password' => 'example-passphrase',
            'attachment' => UploadedFile::fake()->image('sample.jpg'),
        ])->assertOk();
        $token = Note::firstOrFail()->url_token;
        $url = '/n/'.$token;
        $this->getJson("$url/messages")->assertForbidden();
        $this->postJson("$url/messages", ['content' => 'reply'])->assertForbidden();
        $this->postJson("$url/typing")->assertForbidden();
        $this->deleteJson("$url/messages/1")->assertForbidden();
        $this->postJson("$url/messages/1/react")->assertForbidden();
        $this->deleteJson($url)->assertForbidden();

        $this->postJson("$url/reveal", ['password' => 'example-passphrase'])
            ->assertOk()->assertJsonPath('content', 'Temporary message')
            ->assertHeader('Referrer-Policy', 'no-referrer');
        $this->assertFalse(session()->has('note_pwd_'.$token));
        $this->withCredentials()->withCookie(config('session.cookie'), session()->getId());
        $this->getJson("$url/messages")->assertOk()->assertJsonPath('messages.0.content', 'Temporary message');
        foreach (['note_init_content_', 'note_init_files_', 'note_init_file_'] as $prefix) {
            $this->assertFalse(cache()->has($prefix.$token));
        }
        // Clear the in-memory store between simulated browser requests.
        session()->flush();
        $this->withCookie(config('session.cookie'), str_repeat('b', 40));
        $this->getJson("$url/messages")->assertForbidden();
    }

    public function test_three_browsers_cannot_claim_each_others_roles(): void
    {
        $this->browser('owner')->postJson('/', [
            'content' => 'Timed chat', 'expiration' => '1h', 'client_id' => 'untrusted',
        ])->assertOk();
        $note = Note::firstOrFail();
        $url = '/n/'.$note->url_token;
        $owner = $this->browser('owner')->getJson("$url/messages")->assertOk()->json('creator_id');
        $this->assertNotSame('untrusted', $owner);
        $reply = $this->browser('guest')->postJson("$url/messages", [
            'content' => 'Reply', 'sender_id' => $owner,
        ])->assertOk()->json('message');
        $this->assertNotSame($owner, $reply['sender_id']);
        $target = "$url/messages/".$reply['id'];
        $this->browser('other')->deleteJson($target, ['sender_id' => $reply['sender_id']])->assertForbidden();
        $this->browser('other')->deleteJson("$url/messages/msg_init_".$note->id, ['sender_id' => $owner])->assertForbidden();
        $this->browser('other')->deleteJson($url)->assertForbidden();
        $this->browser('guest')->deleteJson($target)->assertOk();
        $this->browser('owner')->deleteJson($url)->assertOk();
        $this->assertDatabaseCount('notes', 0);
    }

    public function test_upload_budget_is_shared_across_routes_and_resets(): void
    {
        $this->postJson('/', ['expiration' => '1h', 'content' => 'Chat'])->assertOk();
        $url = '/n/'.Note::firstOrFail()->url_token.'/messages';
        $batch = array_map(fn ($i) => UploadedFile::fake()->image("$i.jpg")->size(16384), range(1, 5));
        $this->postJson('/', ['expiration' => 'read', 'attachments' => $batch])
            ->assertUnprocessable()->assertJsonValidationErrors('attachments');
        $this->assertDatabaseCount('notes', 1);
        $key = 'media-bytes:'.hash('sha256', '127.0.0.1');
        \Illuminate\Support\Facades\RateLimiter::increment($key, 60, 128 * 1024 * 1024);
        $this->postJson($url, ['attachment' => UploadedFile::fake()->image('chat.jpg')])->assertStatus(429);
        $this->postJson('/', ['expiration' => 'read', 'attachment' => UploadedFile::fake()->image('note.jpg')])->assertStatus(429);
        $this->postJson($url, ['content' => 'Text still works'])->assertOk();
        $this->travel(61)->seconds();
        $this->postJson($url, ['attachment' => UploadedFile::fake()->image('chat.jpg')])->assertOk();
    }

    public function test_scheduled_purge_removes_expired_files_without_visits_and_keeps_live_notes(): void
    {
        $this->postJson('/', ['expiration' => 'read', 'attachment' => UploadedFile::fake()->image('once.jpg', 13, 12)])->assertOk();
        $once = Note::firstOrFail();
        $path = \App\Services\FileShredderService::resolveDiskPath($once->encrypted_file_data, $once->file_hash);
        $this->postJson('/n/'.$once->url_token.'/reveal')->assertOk();
        $this->assertFileExists($path);
        $this->postJson('/', ['expiration' => '1m', 'content' => 'Expires'])->assertOk();
        $this->postJson('/', ['expiration' => '1h', 'content' => 'Keep'])->assertOk();
        $this->travel(9)->minutes();
        $this->artisan('notes:purge-expired')->assertSuccessful();
        $this->assertDatabaseCount('notes', 1);
        $this->assertFileExists($path);
        $this->travel(61)->seconds();
        $this->artisan('notes:purge-expired')->assertSuccessful();
        $this->assertFileDoesNotExist($path);
        $this->assertDatabaseCount('attachment_downloads', 0);
        $this->assertDatabaseCount('notes', 1);
    }
}
