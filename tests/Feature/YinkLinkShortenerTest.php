<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Services\YinkLinkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class YinkLinkShortenerTest extends TestCase
{
    use RefreshDatabase;

    public function test_link_is_shortened_via_yink_api_when_key_is_configured(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        Config::set('services.yink.api_key', 'dummy');

        Http::fake([
            'https://yink.in/api/v1/links' => Http::response([
                'success' => true,
                'data' => [
                    'short_url' => 'https://yink.in/secret99',
                ],
            ], 200),
        ]);

        $res = $this->post(route('notes.store'), [
            'content'    => 'Confidential message',
            'expiration' => 'read',
        ]);

        $res->assertStatus(302);

        $note = Note::latest('id')->first();
        $this->assertNotNull($note);
        $this->assertEquals('https://yink.in/secret99', $note->short_url);
        $this->assertEquals('https://yink.in/secret99', cache()->get('note_short_url_' . $note->url_token));

        // Verify HTTP request sent to yink with Bearer token
        Http::assertSent(function ($request) use ($note) {
            return $request->url() === 'https://yink.in/api/v1/links'
                && $request->hasHeader('Authorization', 'Bearer dummy')
                && $request['url'] === route('notes.show', ['token' => $note->url_token])
                && str_contains($request['title'], 'View Once Secret Note');
        });

        // Visit notes.link and verify short URL is displayed in the input, WhatsApp share, and QR code
        $linkRes = $this->get(route('notes.link', ['token' => $note->url_token]));
        $linkRes->assertStatus(200);
        $linkRes->assertSee('value="https://yink.in/secret99"', false);
        $linkRes->assertSee(rawurlencode('https://yink.in/secret99'), false);
        $linkRes->assertSee('"https:\/\/yink.in\/secret99"', false);
    }

    public function test_ajax_store_returns_short_url_when_yink_configured(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        Config::set('services.yink.api_key', 'dummy');

        Http::fake([
            'https://yink.in/api/v1/links' => Http::response([
                'success' => true,
                'data' => [
                    'short_url' => 'https://yink.in/ajax123',
                ],
            ], 200),
        ]);

        $res = $this->postJson(route('notes.store'), [
            'content'    => 'Ajax note',
            'expiration' => '1h',
        ]);

        $res->assertStatus(200)
            ->assertJson([
                'success'   => true,
                'short_url' => 'https://yink.in/ajax123',
            ]);
    }

    public function test_fallback_to_original_url_when_yink_key_is_missing(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        Config::set('services.yink.api_key', null);

        Http::fake();

        $res = $this->post(route('notes.store'), [
            'content'    => 'No key note',
            'expiration' => 'read',
        ]);

        $res->assertStatus(302);
        $note = Note::latest('id')->first();
        $this->assertNotNull($note);
        $this->assertNull($note->short_url);

        // No HTTP request should be sent when key is missing
        Http::assertNothingSent();

        // Visit link page and verify original URL is shown
        $linkRes = $this->get(route('notes.link', ['token' => $note->url_token]));
        $linkRes->assertStatus(200);
        $expectedUrl = route('notes.show', ['token' => $note->url_token]);
        $linkRes->assertSee('value="' . $expectedUrl . '"', false);
    }

    public function test_graceful_fallback_when_yink_api_fails(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        Config::set('services.yink.api_key', 'yink_live_invalid_key');

        Http::fake([
            'https://yink.in/api/v1/links' => Http::response([
                'message' => 'Unauthenticated.',
            ], 401),
        ]);

        $res = $this->post(route('notes.store'), [
            'content'    => 'Fallback test note',
            'expiration' => 'read',
        ]);

        $res->assertStatus(302);
        $note = Note::latest('id')->first();
        $this->assertNotNull($note);

        // Does not crash, falls back to original URL
        $linkRes = $this->get(route('notes.link', ['token' => $note->url_token]));
        $linkRes->assertStatus(200);
        $expectedUrl = route('notes.show', ['token' => $note->url_token]);
        $linkRes->assertSee('value="' . $expectedUrl . '"', false);
    }

    public function test_yink_service_shorten_method_handles_custom_slug(): void
    {
        Config::set('services.yink.api_key', 'yink_live_key');

        Http::fake([
            'https://yink.in/api/v1/links' => Http::response([
                'data' => [
                    'short_url' => 'https://yink.in/my-custom-slug',
                ],
            ], 200),
        ]);

        $service = new YinkLinkService();
        $short = $service->shorten('http://localhost/n/xyz', 'Campaign', 'my-custom-slug');

        $this->assertEquals('https://yink.in/my-custom-slug', $short);

        Http::assertSent(function ($request) {
            return $request['custom_slug'] === 'my-custom-slug';
        });
    }
}
