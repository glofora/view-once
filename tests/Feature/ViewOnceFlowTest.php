<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewOnceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_view_once_lifecycle_with_warning_and_ajax_reveal()
    {
        // 1. Create default View Once note
        $createResponse = $this->post(route('notes.store'), [
            'content'    => 'Top secret message for recipient',
            'expiration' => 'read',
        ]);

        $createResponse->assertRedirect();
        $this->assertDatabaseCount('notes', 1);

        $note = Note::first();
        $token = $note->url_token;

        $this->assertTrue((bool)$note->destroy_on_read);
        $this->assertFalse((bool)$note->skip_confirm);

        // 2. First visit by recipient: GET /n/{token}
        $firstVisit = $this->get(route('notes.show', $token));
        $firstVisit->assertOk();
        $this->assertEquals('notes.warning', $firstVisit->original->name());

        // Note is still intact in DB before reveal
        $this->assertDatabaseHas('notes', ['url_token' => $token]);

        // 3. User clicks "Open Secret Message" (AJAX POST)
        $revealResponse = $this->postJson(route('notes.reveal', $token));
        $revealResponse->assertOk();
        $revealResponse->assertJson([
            'success'     => true,
            'content'     => 'Top secret message for recipient',
            'isDestroyed' => true,
        ]);

        // Note is now deleted from DB
        $this->assertDatabaseMissing('notes', ['url_token' => $token]);

        // 4. User reloads or opens the link again: GET /n/{token}
        $secondVisit = $this->get(route('notes.show', $token));
        $secondVisit->assertOk();
        $this->assertEquals('notes.destroyed', $secondVisit->original->name());
    }

    public function test_default_view_once_lifecycle_with_form_post_reveal()
    {
        // 1. Create default View Once note
        $this->post(route('notes.store'), [
            'content'    => 'Form post secret message',
            'expiration' => 'read',
        ]);

        $note = Note::first();
        $token = $note->url_token;

        // 2. First visit by recipient: GET /n/{token} -> warning
        $firstVisit = $this->get(route('notes.show', $token));
        $firstVisit->assertOk();
        $this->assertEquals('notes.warning', $firstVisit->original->name());

        // 3. Submit form POST to reveal
        $revealResponse = $this->post(route('notes.reveal', $token));
        $revealResponse->assertOk();
        $this->assertEquals('notes.show', $revealResponse->original->name());
        $this->assertEquals('Form post secret message', $revealResponse->original->getData()['content']);

        // Note is deleted from DB
        $this->assertDatabaseMissing('notes', ['url_token' => $token]);

        // 4. User reloads or opens again: GET /n/{token} -> notes.destroyed
        $secondVisit = $this->get(route('notes.show', $token));
        $secondVisit->assertOk();
        $this->assertEquals('notes.destroyed', $secondVisit->original->name());
    }

    public function test_direct_view_view_once_note_disappears_on_reload()
    {
        // 1. Create note with skip_confirm = 1
        $this->post(route('notes.store'), [
            'content'      => 'Direct view secret note',
            'expiration'   => 'read',
            'skip_confirm' => '1',
        ]);

        $note = Note::first();
        $token = $note->url_token;

        // 2. First visit displays message directly
        $firstVisit = $this->get(route('notes.show', $token));
        $firstVisit->assertOk();
        $this->assertEquals('notes.show', $firstVisit->original->name());
        $this->assertEquals('Direct view secret note', $firstVisit->original->getData()['content']);

        // Note is deleted from DB
        $this->assertDatabaseMissing('notes', ['url_token' => $token]);

        // 3. Second visit (reload or opening again) displays notes.destroyed
        $secondVisit = $this->get(route('notes.show', $token));
        $secondVisit->assertOk();
        $this->assertEquals('notes.destroyed', $secondVisit->original->name());
    }

    public function test_view_once_revealed_note_shows_replies_disabled_footer()
    {
        $this->post(route('notes.store'), [
            'content'    => 'View once with replies disabled footer',
            'expiration' => 'read',
        ]);

        $note = Note::first();
        $token = $note->url_token;

        $revealResponse = $this->post(route('notes.reveal', $token));
        $revealResponse->assertOk();
        $revealResponse->assertSee('View Once Note — Link closed on read.', false);
        $revealResponse->assertSee('Replies are disabled.', false);
    }

    public function test_crawler_bot_does_not_destroy_skip_confirm_view_once_note()
    {
        $this->post(route('notes.store'), [
            'content'      => 'Sensitive note shared on WhatsApp',
            'expiration'   => 'read',
            'skip_confirm' => '1',
        ]);

        $note = Note::first();
        $token = $note->url_token;

        // WhatsApp link preview crawler bot arrives
        $botVisit = $this->withHeaders([
            'User-Agent' => 'WhatsApp/2.21.12.21 i',
        ])->get(route('notes.show', $token));

        $botVisit->assertOk();
        $this->assertEquals('notes.warning', $botVisit->original->name());

        // Note is preserved in DB for human recipient
        $this->assertDatabaseHas('notes', ['url_token' => $token]);
    }

    public function test_creator_link_shows_replies_disabled_when_view_once_note_read()
    {
        $this->post(route('notes.store'), [
            'content'    => 'View once secret note',
            'expiration' => 'read',
        ]);

        $note = Note::first();
        $token = $note->url_token;

        // Recipient reveals note
        $this->post(route('notes.reveal', $token));

        // Creator opens/refreshes link page
        $creatorVisit = $this->get(route('notes.link', $token));
        $creatorVisit->assertOk();
        $creatorVisit->assertSee('Replies are disabled.', false);
    }

    public function test_private_message_pages_have_anti_crawler_directives_in_head_and_headers()
    {
        $this->post(route('notes.store'), [
            'content'    => 'Private message crawler blocking test',
            'expiration' => '1h',
        ]);

        $note = Note::first();
        $token = $note->url_token;

        // 1. Recipient room / private message page
        $showRes = $this->get(route('notes.show', $token));
        $showRes->assertOk();
        $showRes->assertSee('<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">', false);
        $showRes->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');

        // 2. Creator room / private message link page
        $linkRes = $this->get(route('notes.link', $token));
        $linkRes->assertOk();
        $linkRes->assertSee('<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">', false);
        $linkRes->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');

        // 3. Warning screen for View Once
        $note->update(['destroy_on_read' => true, 'skip_confirm' => false]);
        $warnRes = $this->get(route('notes.show', $token));
        $warnRes->assertOk();
        $warnRes->assertSee('<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">', false);
        $warnRes->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');

        // 4. Destroyed notice
        $this->delete(route('notes.destroy', $token));
        $destroyedRes = $this->get(route('notes.show', $token));
        $destroyedRes->assertOk();
        $destroyedRes->assertSee('<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">', false);
        $destroyedRes->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }
}
