<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_user_can_register_and_password_is_hashed(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Amal Silva',
            'email' => 'amal@example.com',
            'password' => 'SecretPass123',
            'password_confirmation' => 'SecretPass123',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'amal@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotEquals('SecretPass123', $user->password);
        $this->assertTrue(Hash::check('SecretPass123', $user->password));
    }

    public function test_registration_fails_when_email_already_exists(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Duplicate User',
            'email' => 'existing@example.com',
            'password' => 'SecretPass123',
            'password_confirmation' => 'SecretPass123',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'kasun@example.com',
            'password' => Hash::make('MySecurePass1'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'kasun@example.com',
            'password' => 'MySecurePass1',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'kasun@example.com',
            'password' => Hash::make('MySecurePass1'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'kasun@example.com',
            'password' => 'WrongPassword',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout_and_loses_access_to_protected_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->get(route('properties.index'))->assertRedirect(route('login'));
        $this->get(route('properties.my'))->assertRedirect(route('login'));
        $this->get(route('properties.create'))->assertRedirect(route('login'));
    }

    public function test_guests_cannot_access_protected_listing_routes(): void
    {
        $this->get(route('properties.index'))->assertRedirect(route('login'));
        $this->get(route('properties.my'))->assertRedirect(route('login'));
        $this->get(route('properties.create'))->assertRedirect(route('login'));
    }
}
