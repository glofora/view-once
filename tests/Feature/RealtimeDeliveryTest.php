<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class RealtimeDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_three_chat_participants_can_send_after_repeated_polls_on_one_network(): void
    {
        $this->browser('alice')->postJson(route('notes.store'), [
            'content' => 'Welcome', 'expiration' => '1h', 'client_id' => 'alice',
        ])->assertOk();
        $token = Note::firstOrFail()->url_token;
        $participants = ['alice', 'bob', 'carol'];
        $client = fn ($id) => $this->browser($id);
        $poll = fn ($id) => $client($id)->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => $id]));
        foreach ($participants as $id) {
            $client($id)->postJson(route('notes.reveal', $token))->assertOk();
        }
        for ($round = 0; $round < 21; $round++) {
            foreach ($participants as $id) {
                $poll($id)->assertOk()->assertJsonCount(1, 'messages');
            }
        }
        foreach ($participants as $id) {
            $client($id)->postJson(route('notes.messages.send', $token), [
                'sender_id' => $id, 'content' => 'From '.$id,
            ])->assertOk();
        }
        $messages = $poll('alice')->assertOk()->assertJsonCount(4, 'messages')->json('messages');
        $this->assertCount(3, array_unique(array_column($messages, 'sender_id')));
        $ids = array_column($messages, 'id');
        $this->assertCount(4, array_unique($ids));
        foreach ($participants as $id) {
            $this->assertSame($ids, array_column($poll($id)->assertOk()->json('messages'), 'id'));
        }
    }

    public function test_realtime_status_lifecycle(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        // 1. Create a note
        $response = $this->post(route('notes.store'), [
            'content'      => 'Classified message',
            'expiration'   => '1h',
            'skip_confirm' => 0,
        ]);

        $note = Note::first();
        $this->assertNotNull($note);
        $token = $note->url_token;

        // 2. Initial state: status should be 'waiting'
        $statusRes = $this->getJson(route('notes.status', ['token' => $token]));
        $statusRes->assertStatus(200)
            ->assertJson([
                'status'  => 'waiting',
                'message' => 'Waiting for recipient',
            ]);

        // 3. Recipient opens the link (automatically opens chat room and marks as read)
        $showRes = $this->withHeaders(['User-Agent' => 'Mozilla/5.0 Chrome/120.0.0.0'])
            ->get(route('notes.show', ['token' => $token]));
        $showRes->assertStatus(200);
        $showRes->assertViewIs('notes.show');

        // Note remains in DB for active WhatsApp chat until deleted or expired
        $this->assertDatabaseHas('notes', ['url_token' => $token]);

        // Status transitions to 'read'
        $statusReadRes = $this->getJson(route('notes.status', ['token' => $token]));
        $statusReadRes->assertStatus(200)
            ->assertJson([
                'status'  => 'read',
                'message' => 'Read & permanently destroyed',
            ]);
        $this->assertNotNull($statusReadRes->json('read_time'));
        $this->assertStringContainsString('Today, ', $statusReadRes->json('read_time'));

        // 5. Creator visits link page while chat is active
        $linkRes = $this->get(route('notes.link', ['token' => $token]));
        $linkRes->assertStatus(200);
        $linkRes->assertViewHas('isDestroyed', false);
        $linkRes->assertViewHas('deliveredAt');
        $linkRes->assertViewHas('sentAt');

        // 6. Delete the note (or expire)
        $delRes = $this->delete(route('notes.destroy', ['token' => $token]));
        $delRes->assertStatus(200);
        $this->assertDatabaseMissing('notes', ['url_token' => $token]);

        // Link page should now show destroyed state
        $linkDestroyedRes = $this->get(route('notes.link', ['token' => $token]));
        $linkDestroyedRes->assertStatus(200);
        $linkDestroyedRes->assertViewHas('isDestroyed', true);
        $linkDestroyedRes->assertDontSee('id="waStatusPulseDot" class="inline-block w-1.5 h-1.5 rounded-full bg-[#ef4444]"', false);
    }

    public function test_manual_deletion_status(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Test note content'),
            'destroy_on_read'   => true,
        ]);
        $token = $note->url_token;

        cache()->put('note_creator_'.$token, 'owner', 3600);
        $this->asParticipant($token, 'owner');
        // Delete note
        $delRes = $this->delete(route('notes.destroy', ['token' => $token]));
        $delRes->assertStatus(200);

        // Status should be 'deleted'
        $statusRes = $this->getJson(route('notes.status', ['token' => $token]));
        $statusRes->assertStatus(200)
            ->assertJson([
                'status'  => 'deleted',
                'message' => 'Deleted by creator',
            ]);
    }

    public function test_two_way_chat_between_creator_and_recipient(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        // 1. Creator creates note
        $createRes = $this->post(route('notes.store'), [
            'content'    => 'Initial secret message from creator',
            'expiration' => '1h',
            'client_id'  => 'creator_123',
        ]);
        $note = Note::first();
        $this->assertNotNull($note);
        $token = $note->url_token;

        $creator = cache()->get('note_creator_'.$token);
        $this->asParticipant($token, 'recipient_456');
        // 2. Recipient reveals the note
        $revealRes = $this->post(route('notes.reveal', ['token' => $token]));
        $revealRes->assertStatus(200);

        // 3. Recipient sends a message
        $recipientMsgRes = $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'   => 'Hi! I received your secret note.',
            'sender_id' => 'recipient_456',
        ]);
        $recipientMsgRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => [
                    'content'   => 'Hi! I received your secret note.',
                    'sender_id' => 'recipient_456',
                ],
            ]);

        // 4. Creator on link page polls messages and sees recipient's message
        $creatorPollRes = $this->asParticipant($token, $creator)->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'creator_123']));
        $creatorPollRes->assertStatus(200);
        $messages = $creatorPollRes->json('messages');
        $this->assertCount(2, $messages); // initial + recipient message
        $this->assertEquals('Hi! I received your secret note.', $messages[1]['content']);
        $this->assertEquals('recipient_456', $messages[1]['sender_id']);

        // 5. Creator replies from link page while recipient has not yet polled
        $creatorReplyRes = $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'   => 'Awesome, this two-way WhatsApp chat is working!',
            'sender_id' => 'creator_123',
        ]);
        $creatorReplyRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => [
                    'content'   => 'Awesome, this two-way WhatsApp chat is working!',
                    'sender_id' => $creator,
                    'is_read'   => false,
                ],
            ]);

        // Before recipient opens/polls chat, creator's message is marked UNREAD
        $creatorCheckUnread = $this->asParticipant($token, $creator)->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'creator_123']));
        $creatorCheckUnread->assertStatus(200);
        $creatorMsgs = $creatorCheckUnread->json('messages');
        $this->assertFalse($creatorMsgs[2]['is_read'], 'Creator message should be unread before recipient enters chat');

        // 6. Recipient now enters/polls the chat
        $recipientPollRes = $this->asParticipant($token, 'recipient_456')->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'recipient_456']));
        $recipientPollRes->assertStatus(200);
        $allMessages = $recipientPollRes->json('messages');
        $this->assertCount(3, $allMessages); // initial + recipient message + creator reply
        $this->assertEquals('Awesome, this two-way WhatsApp chat is working!', $allMessages[2]['content']);
        $this->assertEquals($creator, $allMessages[2]['sender_id']);

        // 7. Now creator polls: message receipt has dynamically transitioned to READ!
        $creatorCheckRead = $this->asParticipant($token, $creator)->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'creator_123']));
        $creatorCheckRead->assertStatus(200);
        $creatorMsgsRead = $creatorCheckRead->json('messages');
        $this->assertTrue($creatorMsgsRead[2]['is_read'], 'Creator message should be marked read after recipient enters chat');
        $this->assertNotNull($creatorMsgsRead[2]['read_at']);
    }

    public function test_message_read_receipt_marked_only_when_other_user_opens_chat(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        // 1. Creator creates note
        $this->post(route('notes.store'), [
            'content'    => 'Initial confidential note',
            'expiration' => '1h',
            'client_id'  => 'creator_abc',
        ]);
        $note = Note::first();
        $token = $note->url_token;

        // Creator checks messages: initial message is UNREAD because recipient is not in chat
        $check1 = $this->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'creator_abc']));
        $check1->assertStatus(200);
        $this->assertFalse($check1->json('messages.0.is_read'));

        // Creator posts a chat message before recipient opens chat
        $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'   => 'Are you there?',
            'sender_id' => 'creator_abc',
        ]);

        // Both messages must be UNREAD
        $check2 = $this->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'creator_abc']));
        $this->assertFalse($check2->json('messages.0.is_read'));
        $this->assertFalse($check2->json('messages.1.is_read'));

        // Crawler generates link preview when link is shared in chat app (still has NOT entered chat)
        $this->withHeaders(['User-Agent' => 'whatsapp'])->get(route('notes.show', ['token' => $token]));
        $check3 = $this->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'creator_abc']));
        $this->assertFalse($check3->json('messages.0.is_read'));
        $this->assertFalse($check3->json('messages.1.is_read'));

        $creator = cache()->get('note_creator_'.$token);
        $this->asParticipant($token, 'recipient_xyz');
        // Recipient opens link and enters the chat
        $this->get(route('notes.show', ['token' => $token]));
        $this->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'recipient_xyz']));

        // Now creator sees both messages are marked READ!
        $check4 = $this->asParticipant($token, $creator)->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'creator_abc']));
        $this->assertTrue($check4->json('messages.0.is_read'));
        $this->assertTrue($check4->json('messages.1.is_read'));
    }

    public function test_recipient_message_read_receipt_marked_only_when_creator_polls(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        // 1. Creator creates note
        $this->post(route('notes.store'), [
            'content'    => 'Hello from creator',
            'expiration' => '1h',
            'client_id'  => 'creator_111',
        ]);
        $note = Note::first();
        $token = $note->url_token;

        $creator = cache()->get('note_creator_'.$token);
        $this->asParticipant($token, 'recipient_222');
        // 2. Recipient reveals note
        $this->post(route('notes.reveal', ['token' => $token]));

        // 3. Recipient sends a message while creator is NOT actively in chat
        $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'   => 'Recipient reply message',
            'sender_id' => 'recipient_222',
        ]);

        // Recipient polls chat: their own message must be UNREAD
        $recCheck1 = $this->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'recipient_222']));
        $recCheck1->assertStatus(200);
        $this->assertFalse($recCheck1->json('messages.1.is_read'), 'Recipient message must stay unread until creator opens chat');

        // 4. Creator now opens/polls the chat
        $creatorPoll = $this->asParticipant($token, $creator)->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'creator_111']));
        $creatorPoll->assertStatus(200);

        // 5. Recipient polls again: their message is now marked READ!
        $recCheck2 = $this->asParticipant($token, 'recipient_222')->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'recipient_222']));
        $recCheck2->assertStatus(200);
        $this->assertTrue($recCheck2->json('messages.1.is_read'), 'Recipient message must be marked read after creator opens chat');
        $this->assertNotNull($recCheck2->json('messages.1.read_at'));
    }

    public function test_two_way_chat_message_reply_and_quote(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        // 1. Creator creates note
        $this->post(route('notes.store'), [
            'content'    => 'Initial confidential note from Alice',
            'expiration' => '1h',
            'client_id'  => 'creator_alice',
        ]);
        $note = Note::first();
        $token = $note->url_token;

        // 2. Recipient reveals note
        $this->post(route('notes.reveal', ['token' => $token]));

        // 3. Recipient replies quoting the initial note
        $reply1 = $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'          => 'I got your note Alice, will keep it confidential.',
            'sender_id'        => 'recipient_bob',
            'reply_to_id'      => 'msg_init_' . $note->id,
            'reply_to_sender'  => 'Secret Sender',
            'reply_to_snippet' => 'Initial confidential note from Alice',
        ]);
        $reply1->assertStatus(200);
        $this->assertEquals('msg_init_' . $note->id, $reply1->json('message.reply.id'));
        $this->assertEquals('Secret Sender', $reply1->json('message.reply.sender'));
        $this->assertEquals('Initial confidential note from Alice', $reply1->json('message.reply.snippet'));

        $msg1Id = $reply1->json('message.id');

        // 4. Creator quotes Bob\'s reply
        $reply2 = $this->postJson(route('notes.messages.send', ['token' => $token]), [
            'content'          => 'Thanks Bob!',
            'sender_id'        => 'creator_alice',
            'reply_to_id'      => $msg1Id,
            'reply_to_sender'  => 'Secret Recipient',
            'reply_to_snippet' => 'I got your note Alice, will keep it confidential.',
        ]);
        $reply2->assertStatus(200);
        $this->assertEquals($msg1Id, $reply2->json('message.reply.id'));

        // 5. Polling messages includes decrypted reply data
        $poll = $this->getJson(route('notes.messages.get', ['token' => $token, 'client_id' => 'creator_alice']));
        $poll->assertStatus(200);
        $messages = $poll->json('messages');
        $this->assertCount(3, $messages);
        $this->assertEquals('msg_init_' . $note->id, $messages[1]['reply']['id']);
        $this->assertEquals('Secret Sender', $messages[1]['reply']['sender']);
        $this->assertEquals($msg1Id, $messages[2]['reply']['id']);
        $this->assertEquals('Secret Recipient', $messages[2]['reply']['sender']);
    }
}
