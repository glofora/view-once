<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class InPlaceRevealTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_in_place_reveal_returns_decrypted_payload_and_destroys(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $plain = "Top secret message content: *classified*";
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString($plain),
            'destroy_on_read'   => true,
            'skip_confirm'      => false,
        ]);
        $token = $note->url_token;

        // Perform AJAX reveal request with Accept: application/json
        $res = $this->postJson(route('notes.reveal', ['token' => $token]));

        $res->assertStatus(200)
            ->assertJson([
                'success'     => true,
                'content'     => $plain,
                'token'       => $token,
                'isDestroyed' => true,
            ]);

        // Note is deleted from database immediately on read
        $this->assertDatabaseMissing('notes', ['url_token' => $token]);

        // Status must be marked as read
        $statusRes = $this->getJson(route('notes.status', ['token' => $token]));
        $statusRes->assertStatus(200)
            ->assertJson([
                'status' => 'read',
            ]);
    }

    public function test_chat_conversation_back_and_forth_on_single_link_and_cascade_deletion(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        // 1. Create initial active note
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Initial secret proposal'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
            'skip_confirm'      => false,
        ]);
        $token = $note->url_token;

        // 2. Reveal note to begin chat session
        $this->post(route('notes.reveal', ['token' => $token]))->assertStatus(200);

        // 3. Recipient sends a message using the same link without creating a new link
        cache()->put('note_creator_'.$token, 'user_creator_123', 3600);
        $this->asParticipant($token, 'user_recipient_456');
        $recipientMsgRes = $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'   => 'Hi! Received the proposal loud and clear.',
            'sender_id' => 'user_recipient_456',
        ]);
        $recipientMsgRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => [
                    'content'   => 'Hi! Received the proposal loud and clear.',
                    'sender_id' => 'user_recipient_456',
                ],
            ]);

        // 4. Creator responds back on the same link
        $this->asParticipant($token, 'user_creator_123');
        $creatorMsgRes = $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'   => 'Great! Let us finalize the terms right here.',
            'sender_id' => 'user_creator_123',
        ]);
        $creatorMsgRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => [
                    'content'   => 'Great! Let us finalize the terms right here.',
                    'sender_id' => 'user_creator_123',
                ],
            ]);

        // 5. Fetch all messages in the chat room
        $messagesRes = $this->getJson(route('notes.messages.get', ['token' => $token]));
        $messagesRes->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'token',
                'messages',
                'remaining_seconds',
            ]);

        $messages = $messagesRes->json('messages');
        $this->assertCount(3, $messages); // Initial + 2 replies
        $this->assertEquals('Initial secret proposal', $messages[0]['content']);
        $this->assertEquals('Hi! Received the proposal loud and clear.', $messages[1]['content']);
        $this->assertEquals('Great! Let us finalize the terms right here.', $messages[2]['content']);

        // Check note_messages table in DB
        $this->assertDatabaseCount('note_messages', 2);

        // 6. Delete the note (or expire)
        $delRes = $this->delete(route('notes.destroy', ['token' => $token]));
        $delRes->assertStatus(200);

        // Note and all messages must be cascade deleted from database
        $this->assertDatabaseMissing('notes', ['url_token' => $token]);
        $this->assertDatabaseMissing('note_messages', ['note_id' => $note->id]);

        // Subsequent getMessages returns 404 / destroyed
        $getAfterDelRes = $this->getJson(route('notes.messages.get', ['token' => $token]));
        $getAfterDelRes->assertStatus(404)
            ->assertJson(['status' => 'destroyed']);
    }

    public function test_warning_page_contains_in_place_reveal_elements(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Hello world'),
            'destroy_on_read'   => true,
            'skip_confirm'      => false,
        ]);

        // When accessed via crawler / bot user-agent, warning preview page is served
        $res = $this->withHeaders(['User-Agent' => 'whatsapp'])
            ->get(route('notes.show', ['token' => $note->url_token]));
        $res->assertStatus(200);

        // Check for in-place reveal elements in the DOM
        $res->assertSee('id="revealForm"', false);
        $res->assertSee('id="warningMediaCard"', false);
        $res->assertSee('id="decryptedViewContainer"', false);
        $res->assertSee('id="burnCountdownBar"', false);
        $res->assertSee('id="privacyShieldOverlay"', false);
        $res->assertSee('id="inPlaceCopyBtn"', false);

        // Verify og:image is removed and curious private message preview is present
        $res->assertDontSee('og:image', false);
        $res->assertSee('🔒 You have a private message', false);
    }

    public function test_non_deleted_note_automatically_opens_chat_room(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Secret note in chat room'),
            'destroy_on_read'   => true,
            'skip_confirm'      => true,
        ]);

        $res = $this->get(route('notes.show', ['token' => $note->url_token]));
        $res->assertStatus(200);
        $res->assertViewIs('notes.show');
        $res->assertSee('Secret note in chat room');
    }

    public function test_default_view_once_shows_warning_screen_before_reveal(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Secret note awaiting confirmation'),
            'destroy_on_read'   => true,
            'skip_confirm'      => false,
        ]);

        $res = $this->get(route('notes.show', ['token' => $note->url_token]));
        $res->assertStatus(200);
        $res->assertViewIs('notes.warning');
        $res->assertSee('View Once Secret Note', false);
        $res->assertSee('You received a server-side encrypted secret message. Once you open it, it will be deleted from the server immediately.', false);
        $res->assertSee('Open Secret Message', false);
        $res->assertSee('Can only be viewed once', false);
        $res->assertSee('id="warningMenuBtn"', false);
        $res->assertSee('id="warningContextMenu"', false);
        $res->assertSee('toggleWarningMenu', false);
        $res->assertSee('setupWarningBubbleHoldAndMenu', false);
    }

    public function test_link_page_contains_qr_code_modal_and_button(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('QR Test'),
            'destroy_on_read'   => true,
        ]);

        $res = $this->get(route('notes.link', ['token' => $note->url_token]));
        $res->assertStatus(200);

        // Check for QR Code button and modal
        $res->assertSee('id="qrBtn"', false);
        $res->assertSee('id="qrModal"', false);
        $res->assertSee('qrcode.min.js', false);
        $res->assertSee('qrcodeCanvas', false);

        // Check for eager curiosity-inducing share message
        $res->assertSee('You have a private message — click here to read', false);
        $res->assertDontSee('View once note: ', false);
    }

    public function test_composer_contains_formatting_toolbar(): void
    {
        $res = $this->get(route('notes.create'));
        $res->assertStatus(200);

        // Check for formatting toolbar
        $res->assertSee('id="waFormattingToolbar"', false);
        $res->assertSee('formatSelection', false);
        $res->assertSee('insertEmoji', false);

        // Dot with circle on avatar is present, but naked pulse dot before label is removed
        $res->assertSee('border-2 border-[#202c33] rounded-full', false);
        $res->assertDontSee('w-1.5 h-1.5 rounded-full bg-[#00a884] animate-pulse', false);
    }

    public function test_one_hour_expiration_returns_remaining_seconds_and_formats_timer(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $plain = "One hour secret note";
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString($plain),
            'expires_at'        => now()->addHour(),
            'destroy_on_read'   => false,
            'skip_confirm'      => false,
        ]);
        $token = $note->url_token;

        // Warning page shows "Expires in" and formatted time, not just 60s
        $warningRes = $this->withHeaders(['User-Agent' => 'whatsapp'])->get(route('notes.show', ['token' => $token]));
        $warningRes->assertStatus(200);
        $warningRes->assertSee('Expires in', false);
        $warningRes->assertSee('formatCountdownTime', false);
        $warningRes->assertSee('warningHeaderCountdown', false);

        // AJAX reveal returns remaining_seconds around 3600 and isDestroyed: false
        $res = $this->postJson(route('notes.reveal', ['token' => $token]));
        $res->assertStatus(200)
            ->assertJson([
                'success'     => true,
                'content'     => $plain,
                'token'       => $token,
                'isDestroyed' => false,
            ]);

        $json = $res->json();
        $this->assertNotNull($json['remaining_seconds']);
        $this->assertGreaterThan(3500, $json['remaining_seconds']);
        $this->assertLessThanOrEqual(3600, $json['remaining_seconds']);

        // Time-based note must NOT be immediately deleted
        $this->assertDatabaseHas('notes', ['url_token' => $token]);
    }

    public function test_whatsapp_typing_indicator_lifecycle(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Hello world typing test'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
            'skip_confirm'      => false,
        ]);
        $token = $note->url_token;

        // Reveal note
        $this->post(route('notes.reveal', ['token' => $token]))->assertStatus(200);

        // 1. Initial state: not typing
        $getInitialRes = $this->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'user_B']));
        $getInitialRes->assertStatus(200)
            ->assertJson(['is_typing' => false]);

        $this->asParticipant($token, 'user_A');
        // 2. User A sends typing status
        $typingRes = $this->postJson(route('notes.typing', ['token' => $token]), [
            'sender_id' => 'user_A',
            'typing'    => 1,
        ]);
        $typingRes->assertStatus(200)
            ->assertJson(['success' => true]);

        // 3. User B checks messages: sees User A is typing
        $getUserBRes = $this->asParticipant($token, 'user_B')->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'user_B']));
        $getUserBRes->assertStatus(200)
            ->assertJson(['is_typing' => true]);

        // 4. User A checks messages: does NOT see themselves typing
        $getUserARes = $this->asParticipant($token, 'user_A')->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'user_A']));
        $getUserARes->assertStatus(200)
            ->assertJson(['is_typing' => false]);

        // 5. User A stops typing
        $this->postJson(route('notes.typing', ['token' => $token]), [
            'sender_id' => 'user_A',
            'typing'    => 0,
        ])->assertStatus(200);

        // 6. User B now sees is_typing is false
        $getUserBStoppedRes = $this->asParticipant($token, 'user_B')->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'user_B']));
        $getUserBStoppedRes->assertStatus(200)
            ->assertJson(['is_typing' => false]);
    }

    public function test_show_page_contains_whatsapp_typing_elements(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Hello typing elements test'),
            'destroy_on_read'   => true,
            'skip_confirm'      => true,
        ]);

        $res = $this->get(route('notes.show', ['token' => $note->url_token]));
        $res->assertStatus(200);

        // Check for typing indicator elements in the DOM
        $res->assertSee('id="chatHeaderStatusTyping"', false);
        $res->assertSee('id="waTypingBubble"', false);
        $res->assertSee('typing...', false);
    }

    public function test_link_page_contains_live_chat_and_mobile_friendly_link_without_bulky_button(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Two way chat test on link page'),
            'destroy_on_read'   => true,
        ]);

        $res = $this->get(route('notes.link', ['token' => $note->url_token]));
        $res->assertStatus(200);

        // 1. Bulky Open Chat button is removed
        $res->assertDontSee('id="openChatBtn"', false);
        $res->assertDontSee('💬 Open Chat', false);

        // 2. Chat button is removed from header
        $res->assertDontSee('id="openChatSmallLink"', false);
        $res->assertDontSee('Chat ↗', false);

        // 3. Embedded live WhatsApp chat stream and reply bar exist
        $res->assertSee('id="liveChatSection"', false);
        $res->assertSee('id="chatMessagesList"', false);
        $res->assertSee('id="waTypingBubble"', false);
        $res->assertSee('id="linkChatInput"', false);
        $res->assertSee('id="linkChatSendBtn"', false);
        $res->assertSee('id="chatHeaderStatusTyping"', false);

        // 4. Read alert banner after secret link and bottom status bar after chat input are removed
        $res->assertDontSee('id="waReadAlertBanner"', false);
        $res->assertDontSee('id="waBottomStatus"', false);
        $res->assertDontSee('id="waBottomText"', false);

        // 5. Write another secret message button is present
        $res->assertSee('Write another secret message', false);

        // 6. Dot with circle on avatar is present, but naked pulse dot before label is removed
        $res->assertSee('id="waAvatarStatusDot"', false);
        $res->assertSee('border-2 border-[#202c33] rounded-full', false);
        $res->assertDontSee('id="waStatusPulseDot"', false);
    }

    public function test_view_once_note_destroys_on_read_without_timer_and_reload_shows_destroyed(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $secretText = "Top-secret-credentials-12345";
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString($secretText),
            'destroy_on_read'   => true,
            'skip_confirm'      => false,
        ]);
        $token = $note->url_token;

        // 1. Reveal the note
        $revealRes = $this->postJson(route('notes.reveal', ['token' => $token]));
        $revealRes->assertStatus(200)
            ->assertJson([
                'success'           => true,
                'content'           => $secretText,
                'isDestroyed'       => true,
                'remaining_seconds' => null,
            ]);

        // Note is purged from the database immediately upon reveal
        $this->assertDatabaseMissing('notes', ['url_token' => $token]);

        // 2. Any subsequent reload or open of the link must NOT show the message and show destroyed
        $expiredShowRes = $this->get(route('notes.show', ['token' => $token]));
        $expiredShowRes->assertStatus(200);
        $expiredShowRes->assertViewIs('notes.destroyed');
        $expiredShowRes->assertDontSee($secretText, false);
        $expiredShowRes->assertSee('This message was deleted.', false);

        // Attempting to fetch messages also returns 404 destroyed
        $expiredMsgRes = $this->getJson(route('notes.messages.get', ['token' => $token]));
        $expiredMsgRes->assertStatus(404)
            ->assertJson(['status' => 'destroyed']);
    }

    public function test_note_creation_supports_1m_timer(): void
    {
        $res = $this->post(route('notes.store'), [
            'content'    => 'Auto destroys in 1 min',
            'expiration' => '1m',
        ]);

        $res->assertStatus(302);
        $note = Note::latest()->first();
        $this->assertNotNull($note);
        $this->assertNotNull($note->expires_at);
        $this->assertTrue($note->expires_at->diffInSeconds(now()->addMinute()) < 3);
    }

    public function test_create_page_and_direct_view_once_flow_without_timer(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        // 1. Create page has "Delete on read (View Once)" without "(1 min timer)"
        $createPage = $this->get(route('notes.create'));
        $createPage->assertStatus(200);
        $createPage->assertSee('Delete on read (View Once)', false);
        $createPage->assertDontSee('1 min timer', false);
        $createPage->assertDontSee('1m timer', false);

        // 2. Create a View Once note with direct view (skip_confirm = 1)
        $msg = 'Direct view once secret message 999';
        $createRes = $this->post(route('notes.store'), [
            'content'      => $msg,
            'expiration'   => 'read',
            'skip_confirm' => 1,
        ]);
        $createRes->assertStatus(302);
        $note = Note::latest()->first();
        $token = $note->url_token;

        // 3. First open shows decrypted message in notes.show without countdown bar
        $showRes = $this->get(route('notes.show', ['token' => $token]));
        $showRes->assertStatus(200);
        $showRes->assertViewIs('notes.show');
        $showRes->assertSee($msg, false);
        $showRes->assertDontSee('id="burnCountdownBar"', false);
        $showRes->assertSee('Deleted from server', false);

        // Note is deleted from database
        $this->assertDatabaseMissing('notes', ['url_token' => $token]);

        // 4. Page reload or opening by another person/link shows message deleted
        $reloadRes = $this->get(route('notes.show', ['token' => $token]));
        $reloadRes->assertStatus(200);
        $reloadRes->assertViewIs('notes.destroyed');
        $reloadRes->assertDontSee($msg, false);
        $reloadRes->assertSee('This message was deleted.', false);

        // 5. Link status page shows message is destroyed and read
        $linkRes = $this->get(route('notes.link', ['token' => $token]));
        $linkRes->assertStatus(200);
        $linkRes->assertViewHas('isDestroyed', true);
        $linkRes->assertViewHas('isRead', true);
    }
}
