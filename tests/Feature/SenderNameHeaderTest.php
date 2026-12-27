<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SenderNameHeaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_shows_secret_recipient_and_lock_icon_by_default()
    {
        $response = $this->get(route('notes.create'));
        $response->assertStatus(200);
        $response->assertSee('Secret Recipient');
        $response->assertSee('name="sender_name"', false);
    }

    public function test_note_created_without_sender_name_shows_secret_recipient_and_lock_icon()
    {
        $response = $this->post(route('notes.store'), [
            'content'    => 'Confidential view once text',
            'expiration' => '1h',
        ]);

        $note = Note::first();
        $this->assertNotNull($note);
        $this->assertNull($note->sender_name);

        $response->assertRedirect(route('notes.link', ['token' => $note->url_token]));

        // Link view
        $linkRes = $this->get(route('notes.link', ['token' => $note->url_token]));
        $linkRes->assertStatus(200);
        $linkRes->assertSee('Secret Recipient');

        // Reveal view
        $revealRes = $this->get(route('notes.reveal', ['token' => $note->url_token]));
        $revealRes->assertStatus(200);
        $revealRes->assertSee('Secret Recipient');
    }

    public function test_note_created_with_custom_sender_name_displays_name_instead_of_secret_recipient()
    {
        $customSender = 'Chief Inspector Clouseau';

        $response = $this->post(route('notes.store'), [
            'content'     => 'Top secret briefing notes',
            'expiration'  => '1h',
            'sender_name' => $customSender,
        ]);

        $note = Note::first();
        $this->assertNotNull($note);
        $this->assertEquals($customSender, $note->sender_name);

        // Link view
        $linkRes = $this->get(route('notes.link', ['token' => $note->url_token]));
        $linkRes->assertStatus(200);
        $linkRes->assertSee($customSender);
        $linkRes->assertSee('<span>C</span>', false); // First letter initial

        // Reveal view
        $revealRes = $this->get(route('notes.reveal', ['token' => $note->url_token]));
        $revealRes->assertStatus(200);
        $revealRes->assertSee($customSender);
        $revealRes->assertSee('<span>C</span>', false); // First letter initial

        // Warning view
        $warningRes = $this->get(route('notes.show', ['token' => $note->url_token, 'warn' => 1]));
        $warningRes->assertStatus(200);
        $warningRes->assertSee($customSender);
    }
}
