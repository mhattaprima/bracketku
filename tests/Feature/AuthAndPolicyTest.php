<?php

namespace Tests\Feature;

use App\Enums\TournamentStatus;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_organizer_can_register_and_logout(): void
    {
        $response = $this->post('/register', [
            'name' => 'Panitia Baru',
            'email' => 'panitia@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'panitia@example.com']);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'panitia@example.com',
            'password' => 'secret123',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'panitia@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_other_organizer_cannot_manage_foreign_tournament(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();

        $tournament = Tournament::factory()->create([
            'user_id' => $owner->id,
            'status' => TournamentStatus::Draft,
        ]);

        $this->actingAs($stranger)
            ->get("/tournaments/{$tournament->id}")
            ->assertForbidden();

        $this->actingAs($stranger)
            ->post("/tournaments/{$tournament->id}/participants", ['name' => 'Tim Liar'])
            ->assertForbidden();

        $this->actingAs($stranger)
            ->post("/tournaments/{$tournament->id}/bracket/generate")
            ->assertForbidden();

        $this->actingAs($stranger)
            ->delete("/tournaments/{$tournament->id}")
            ->assertForbidden();
    }
}
