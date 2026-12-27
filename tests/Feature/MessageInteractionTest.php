<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\NoteMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class MessageInteractionTest extends TestCase
{
    use RefreshDatabase;

    public function test_message_react_and_toggle(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Secret meeting at 5'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
        ]);
        $token = $note->url_token;

        $msg = NoteMessage::create([
            'note_id'           => $note->id,
            'sender_id'         => 'alice_123',
            'encrypted_content' => Crypt::encryptString('I will be there'),
        ]);

        // 1. Add reaction ❤️
        $reactRes = $this->postJson(route('notes.messages.react', ['token' => $token, 'messageId' => $msg->id]), [
            'reaction' => '❤️',
        ]);
        $reactRes->assertStatus(200)
            ->assertJson([
                'success'  => true,
                'reaction' => '❤️',
            ]);

        $this->assertEquals('❤️', $msg->fresh()->reaction);

        // 2. Toggle same reaction off
        $toggleRes = $this->postJson(route('notes.messages.react', ['token' => $token, 'messageId' => $msg->id]), [
            'reaction' => '❤️',
        ]);
        $toggleRes->assertStatus(200)
            ->assertJson([
                'success'  => true,
                'reaction' => null,
            ]);

        $this->assertNull($msg->fresh()->reaction);

        // 3. React to initial message
        $initReactRes = $this->postJson(route('notes.messages.react', ['token' => $token, 'messageId' => 'msg_init_' . $note->id]), [
            'reaction' => '👍',
        ]);
        $initReactRes->assertStatus(200)
            ->assertJson([
                'success'  => true,
                'reaction' => '👍',
            ]);

        $getRes = $this->getJson(route('notes.messages.get', ['token' => $token]));
        $getRes->assertStatus(200);
        $messages = $getRes->json('messages');
        $this->assertEquals('👍', $messages[0]['reaction']);
    }

    public function test_delete_message_for_everyone(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Classified note'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
        ]);
        $token = $note->url_token;
        cache()->put('note_creator_' . $token, 'creator_999', 86400);

        $msg = NoteMessage::create([
            'note_id'           => $note->id,
            'sender_id'         => 'bob_456',
            'encrypted_content' => Crypt::encryptString('Sensitive data to delete'),
        ]);

        // Unauthorized deletion attempt
        $failDel = $this->deleteJson(route('notes.messages.delete', ['token' => $token, 'messageId' => $msg->id]), [
            'sender_id' => 'eve_hacker',
        ]);
        $failDel->assertStatus(403);

        $this->asParticipant($token, 'bob_456');
        // Authorized deletion by author
        $delRes = $this->deleteJson(route('notes.messages.delete', ['token' => $token, 'messageId' => $msg->id]), [
            'sender_id' => 'bob_456',
        ]);
        $delRes->assertStatus(200)
            ->assertJson([
                'success'    => true,
                'is_deleted' => true,
            ]);

        // Verify soft deleted and content wiped
        $this->assertSoftDeleted('note_messages', ['id' => $msg->id]);

        // Fetch messages to verify placeholder
        $getRes = $this->getJson(route('notes.messages.get', ['token' => $token]));
        $getRes->assertStatus(200);
        $msgs = $getRes->json('messages');
        $found = collect($msgs)->firstWhere('id', (string) $msg->id);
        $this->assertTrue($found['is_deleted']);
        $this->assertEquals('This message was deleted', $found['content']);
    }

    public function test_delete_initial_note_message_and_attachment(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $note = Note::create([
            'encrypted_content'   => Crypt::encryptString('Initial top-secret message'),
            'encrypted_file_data' => Crypt::encryptString(base64_encode('dummy file content')),
            'encrypted_file_name' => Crypt::encryptString('secret.pdf'),
            'encrypted_file_mime' => Crypt::encryptString('application/pdf'),
            'destroy_on_read'     => false,
            'expires_at'          => now()->addHour(),
        ]);
        $token = $note->url_token;
        cache()->put('note_creator_' . $token, 'creator_test_id', 86400);

        $this->asParticipant($token, 'creator_test_id');
        // Delete initial message using normalized ID 'msg_init_' . $note->id
        $delRes = $this->deleteJson(route('notes.messages.delete', ['token' => $token, 'messageId' => 'msg_init_' . $note->id]), [
            'sender_id' => 'creator_test_id',
        ]);
        $delRes->assertStatus(200)
            ->assertJson([
                'success'    => true,
                'is_deleted' => true,
            ]);

        // Verify initial note content & attachment are wiped on database
        $fresh = $note->fresh();
        $this->assertNull($fresh->encrypted_file_data);

        // Fetch messages to verify placeholder for initial note
        $getRes = $this->getJson(route('notes.messages.get', ['token' => $token]));
        $getRes->assertStatus(200);
        $msgs = $getRes->json('messages');
        $initMsg = collect($msgs)->firstWhere('is_initial', true);
        $this->assertNotNull($initMsg);
        $this->assertTrue($initMsg['is_deleted']);
        $this->assertEquals('This message was deleted', $initMsg['content']);
        $this->assertNull($initMsg['file']);
    }

    public function test_views_contain_search_send_and_delete_features(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Test chat note content'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
        ]);
        $token = $note->url_token;

        // 1. Check notes.show view
        $showRes = $this->get(route('notes.show', ['token' => $token]));
        $showRes->assertStatus(200);
        $showRes->assertSee('Search messages');
        $showRes->assertSee('id="inChatSearchBar"', false);
        $showRes->assertSee('id="chatSearchInput"', false);
        $showRes->assertSee('id="micBtn"', false);
        $showRes->assertSee('id="sendBtn"', false);
        $showRes->assertSee('updateSendButtonVisibility', false);
        $showRes->assertSee('id="ctxDeleteLabel"', false);
        $showRes->assertSee('id="deleteMsgModalDesc"', false);
        $showRes->assertSee('jumpSearchMatch', false);
        $showRes->assertSee('id="reactionEmojiModal"', false);
        $showRes->assertSee('id="reactionEmojiSearch"', false);
        $showRes->assertSee('id="quickReactionBar"', false);
        $showRes->assertSee('openReactionModal', false);
        $showRes->assertSee('openMsgReact', false);
        $showRes->assertSee('msg-react-btn', false);

        // 2. Check notes.link view
        $linkRes = $this->get(route('notes.link', ['token' => $token]));
        $linkRes->assertStatus(200);
        $linkRes->assertSee('Search messages');
        $linkRes->assertSee('id="inChatSearchBar"', false);
        $linkRes->assertSee('id="chatSearchInput"', false);
        $linkRes->assertDontSee('id="micBtn"', false);
        $linkRes->assertSee('id="linkChatSendBtn"', false);
        $linkRes->assertSee('id="ctxDeleteLabel"', false);
        $linkRes->assertSee('id="deleteMsgModalDesc"', false);
        $linkRes->assertSee('jumpSearchMatch', false);
        $linkRes->assertSee('id="reactionEmojiModal"', false);
        $linkRes->assertSee('id="reactionEmojiSearch"', false);
        $linkRes->assertSee('id="quickReactionBar"', false);
        $linkRes->assertSee('openReactionModal', false);
        $linkRes->assertSee('openMsgReact', false);
        $linkRes->assertSee('msg-react-btn', false);
    }

    public function test_message_sender_name_encryption_and_retrieval(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Mission briefing'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
            'sender_name'       => 'Morpheus',
        ]);
        $token = $note->url_token;

        // Post message with custom sender_name
        $res = $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'     => 'I believe in him',
            'sender_id'   => 'trinity_99',
            'sender_name' => 'Trinity',
        ]);

        $res->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => [
                    'sender_name' => 'Trinity',
                ],
            ]);

        // Verify stored in DB encrypted, not plain text
        $rawMsg = NoteMessage::where('note_id', $note->id)->first();
        $this->assertNotNull($rawMsg);
        $this->assertNotNull($rawMsg->encrypted_sender_name);
        $this->assertStringNotContainsString('Trinity', $rawMsg->encrypted_sender_name);
        $this->assertEquals('Trinity', Crypt::decryptString($rawMsg->encrypted_sender_name));

        // Fetch messages and verify decrypted sender_name returned
        $getRes = $this->getJson(route('notes.messages.get', [
            'token'       => $token,
            'client_id'   => 'creator',
            'client_name' => 'Morpheus',
        ]));

        $getRes->assertStatus(200)
            ->assertJsonFragment([
                'sender_name' => 'Trinity',
            ])
            ->assertJson([
                'creator_name' => 'Morpheus',
            ]);
    }

    public function test_client_nickname_registration_and_burn_chat(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Top secret file'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
            'sender_name'       => 'Commander',
        ]);
        $token = $note->url_token;

        // Register recipient nickname via getMessages
        $getRes = $this->getJson(route('notes.messages.get', [
            'token'       => $token,
            'client_id'   => 'recip_123',
            'client_name' => 'Lieutenant Dan',
        ]));

        $getRes->assertStatus(200)
            ->assertJson([
                'creator_name'   => 'Commander',
                'recipient_name' => 'Lieutenant Dan',
            ]);

        cache()->put('note_creator_'.$token, 'owner', 3600);
        $this->deleteJson(route('notes.destroy', $token))->assertForbidden();
        $this->asParticipant($token, 'owner');
        // Burn chat via DELETE /n/{token}
        $burnRes = $this->deleteJson(route('notes.destroy', ['token' => $token]));
        $burnRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status'  => 'deleted',
            ]);

        $this->assertNull(Note::where('url_token', $token)->first());
    }

    public function test_rich_chat_ui_elements_present_in_views(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Encrypted secret'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
            'sender_name'       => 'Chief',
        ]);
        $token = $note->url_token;

        // 1. Link view UI elements
        $linkRes = $this->get(route('notes.link', ['token' => $token]));
        $linkRes->assertStatus(200);
        $linkRes->assertSee('id="nicknameModal"', false);
        $linkRes->assertSee('id="burnConfirmModal"', false);
        $linkRes->assertSee('id="burnChatOverlay"', false);
        $linkRes->assertSee('id="privacyShieldOverlay"', false);
        $linkRes->assertDontSee('id="dragDropOverlay"', false);
        $linkRes->assertDontSee('id="attachedFileThumbnail"', false);
        $linkRes->assertDontSee('id="attachedFileSize"', false);
        $linkRes->assertSee('Change my nickname');
        $linkRes->assertSee('Burn chat now');
        $linkRes->assertSee('playSound', false);

        // 2. Show view UI elements
        $showRes = $this->get(route('notes.show', ['token' => $token]));
        $showRes->assertStatus(200);
        $showRes->assertSee('id="nicknameModal"', false);
        $showRes->assertSee('id="burnConfirmModal"', false);
        $showRes->assertSee('id="burnChatOverlay"', false);
        $showRes->assertSee('id="privacyShieldOverlay"', false);
        $showRes->assertSee('id="dragDropOverlay"', false);
        $showRes->assertSee('id="attachedFileThumbnail"', false);
        $showRes->assertSee('id="attachedFileSize"', false);
        $showRes->assertSee('Change my nickname');
        $linkRes->assertSee('Burn chat now');
        $showRes->assertSee('playSound', false);
    }

    public function test_all_chat_input_sections_have_formatting_toolbar_and_maximized_typing_space(): void
    {
        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('UI consistency test'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
        ]);
        $token = $note->url_token;

        // 1. Create page (http://localhost:8000/)
        $createRes = $this->get(route('notes.create'));
        $createRes->assertStatus(200);
        $createRes->assertSee('id="waFormattingToolbar"', false);
        $createRes->assertSee("formatSelection('*', '*')", false);
        $createRes->assertSee("formatSelection('_', '_')", false);
        $createRes->assertSee("formatSelection('~', '~')", false);
        $createRes->assertDontSee("toggleEmojiPicker()", false);
        $createRes->assertSee("insertEmoji('🔒')", false);
        // On create page only: View Once settings button exists before send
        $createRes->assertSee('toggleWaOptions(true)', false);

        // 2. Show page (Recipient room)
        $showRes = $this->get(route('notes.show', ['token' => $token]));
        $showRes->assertStatus(200);
        $showRes->assertSee('id="waFormattingToolbar"', false);
        $showRes->assertSee("formatSelection('*', '*')", false);
        $showRes->assertSee("formatSelection('_', '_')", false);
        $showRes->assertSee("formatSelection('~', '~')", false);
        $showRes->assertDontSee("toggleEmojiPicker()", false);
        $showRes->assertSee("insertEmoji('🔒')", false);
        // On show page: NO View Once settings button in the input footer
        $showRes->assertDontSee('toggleWaOptions(true)', false);

        // 3. Link page (Creator room)
        $linkRes = $this->get(route('notes.link', ['token' => $token]));
        $linkRes->assertStatus(200);
        $linkRes->assertSee('id="waFormattingToolbar"', false);
        $linkRes->assertSee("formatSelection('*', '*')", false);
        $linkRes->assertSee("formatSelection('_', '_')", false);
        $linkRes->assertSee("formatSelection('~', '~')", false);
        $linkRes->assertDontSee("toggleEmojiPicker()", false);
        $linkRes->assertSee("insertEmoji('🔒')", false);
        // On link page: NO View Once settings button in the input footer
        $linkRes->assertDontSee('toggleWaOptions(true)', false);
    }
}
