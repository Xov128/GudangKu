<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('login'));
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('Gudang');
        $response->assertSee('Ku');
        $response->assertSee('Masuk ke Akun Anda');
    }

    public function test_register_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));
        $response->assertStatus(200);
        $response->assertSee('Daftarkan Toko Baru');
    }

    public function test_user_can_register_new_account(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Pemilik Baru',
            'nama_toko' => 'Toko Barokah Jaya',
            'alamat_toko' => 'Jl. Mawar No. 5',
            'no_hp' => '08123456789',
            'email' => 'toko@barokah.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'toko@barokah.com',
            'nama_toko' => 'Toko Barokah Jaya',
        ]);
    }

    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@gudangku.com',
            'password' => bcrypt('admin123'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'admin@gudangku.com',
            'password' => 'admin123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard'));
    }

    public function test_user_cannot_login_with_incorrect_password(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@gudangku.com',
            'password' => bcrypt('admin123'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'admin@gudangku.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}
