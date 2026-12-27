<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class CountdownTimerTest extends TestCase
{
    use RefreshDatabase;

    public function test_time_based_note_renders_live_countdown_timer_in_show_view()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Time-based chat message'),
            'destroy_on_read'   => false,
            'expires_at'        => now()->addHour(),
            'skip_confirm'      => true,
        ]);

        $token = $note->url_token;

        $response = $this->get(route('notes.show', ['token' => $token]));
        $response->assertStatus(200);

        // Header countdown element
        $response->assertSee('id="countdownTimer"', false);
        $response->assertSee('Expires in', false);

        // Drawer countdown element
        $response->assertSee('id="drawerCountdownTimer"', false);

        // Live JavaScript countdown logic
        $response->assertSee('timerInitialSeconds', false);
        $response->assertSee('formatCountdownTime', false);
        $response->assertSee('startCountdownTimer()', false);
        $response->assertSee('updateCountdown()', false);
    }

    public function test_destroy_on_read_note_does_not_render_countdown_timer()
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);

        $note = Note::create([
            'encrypted_content' => Crypt::encryptString('Burn on read note'),
            'destroy_on_read'   => true,
            'expires_at'        => null,
            'skip_confirm'      => true,
        ]);

        $token = $note->url_token;

        $response = $this->get(route('notes.show', ['token' => $token]));
        $response->assertStatus(200);

        // Should show "Deleted from server"
        $response->assertSee('Deleted from server', false);

        // Should NOT render the live countdown timer element or script
        $response->assertDontSee('id="countdownTimer"', false);
        $response->assertDontSee('startCountdownTimer()', false);
    }
}
