<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class ChatScrollBehaviorTest extends TestCase
{
    use RefreshDatabase;

    public function test_link_page_has_scroll_to_bottom_button_and_scroll_preservation(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Hello world'),
            'destroy_on_read' => false,
            'sender_name' => 'Alice',
        ]);

        $response = $this->get(route('notes.link', ['token' => $note->url_token]));

        $response->assertStatus(200);
        $response->assertSee('scrollToBottomBtn');
        $response->assertSee('checkIfScrolledUp');
        $response->assertSee('isUserScrolledUp');
        $response->assertSee('lastMessagesSnapshot');
        $response->assertSee('linkChatInput');
    }

    public function test_show_page_has_scroll_to_bottom_button_and_scroll_preservation(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Secret note text'),
            'destroy_on_read' => false,
            'sender_name' => 'Bob',
            'skip_confirm' => true,
        ]);

        $response = $this->get(route('notes.show', ['token' => $note->url_token]));

        $response->assertStatus(200);
        $response->assertSee('scrollToBottomBtn');
        $response->assertSee('checkIfScrolledUp');
        $response->assertSee('isUserScrolledUp');
        $response->assertSee('lastMessagesSnapshot');
        $response->assertSee('messageInput');
    }
}
