<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class EndToEndWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_view_once_workflow_with_warning_and_reveal(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        // 1. Create a View Once note
        $secretMessage = "Top secret credentials: User=admin Pass=Secret99!";
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString($secretMessage),
            'destroy_on_read'   => true,
            'skip_confirm'      => false,
        ]);
        $token = $note->url_token;

        // 2. Creator opens /link page
        $linkRes = $this->get(route('notes.link', ['token' => $token]));
        $linkRes->assertStatus(200)
            ->assertSee('One-Time Secret Link')
            ->assertSee('Waiting for recipient');

        // Status endpoint before visit should be waiting
        $statusRes = $this->getJson(route('notes.status', ['token' => $token]));
        $statusRes->assertStatus(200)
            ->assertJson(['status' => 'waiting']);

        // 3. Recipient visits /n/{token}
        $visitRes = $this->get(route('notes.show', ['token' => $token]));
        // Must show notes.warning screen, NOT destroy the note
        $visitRes->assertStatus(200)
            ->assertSee('Open Secret Message')
            ->assertSee('View Once Secret Note');

        // Status endpoint after recipient visits must be 'visited' (Delivered)
        $statusResAfterVisit = $this->getJson(route('notes.status', ['token' => $token]));
        $statusResAfterVisit->assertStatus(200)
            ->assertJson(['status' => 'visited']);

        // 4. Recipient clicks Open Secret Message (POST /n/{token}/reveal)
        $revealRes = $this->post(route('notes.reveal', ['token' => $token]));
        // Must render notes.show with decrypted message
        $revealRes->assertStatus(200)
            ->assertSee($secretMessage);

        // Status endpoint after reveal must be 'read'
        $statusResAfterReveal = $this->getJson(route('notes.status', ['token' => $token]));
        $statusResAfterReveal->assertStatus(200)
            ->assertJson(['status' => 'read']);

        // 5. Subsequent visit from an external session without the unlocked token must show notes.destroyed
        // Flush session to simulate external visitor
        $externalRes = $this->flushSession()->get(route('notes.show', ['token' => $token]));
        $externalRes->assertStatus(200)
            ->assertSee('Note Destroyed');
    }

    public function test_time_based_note_allows_realtime_2way_chat(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        // 1. Create a 1-hour active chat note
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Hello, let us chat securely!'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
            'skip_confirm'      => false,
        ]);
        $token = $note->url_token;

        // 2. Reveal note to open room
        $this->post(route('notes.reveal', ['token' => $token]))->assertStatus(200);

        // 3. Recipient sends a message
        $sendRes = $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'   => 'Received! Can you hear me?',
            'sender_id' => 'recip_12345',
        ]);
        $sendRes->assertStatus(200)->assertJson(['success' => true]);

        // 4. Creator sends reply
        $creatorRes = $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'   => 'Yes, loud and clear!',
            'sender_id' => 'creator',
        ]);
        $creatorRes->assertStatus(200)->assertJson(['success' => true]);

        // 5. Retrieve messages
        $getRes = $this->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'recip_12345']));
        $getRes->assertStatus(200)
            ->assertJsonPath('messages.1.content', 'Received! Can you hear me?')
            ->assertJsonPath('messages.2.content', 'Yes, loud and clear!');
    }
}
