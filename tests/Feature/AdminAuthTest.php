<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    // 1. Tamu (belum login) yang membuka /admin/dashboard harus diarahkan ke /login
    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    // 2. Admin bisa login dengan email & password yang benar
    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@pascasarjana.ac.id',
            'role' => 'admin',
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@pascasarjana.ac.id',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    // 3. Login gagal jika password salah
    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'admin@pascasarjana.ac.id',
            'role' => 'admin',
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@pascasarjana.ac.id',
            'password' => 'salah123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    // 4. Editor DITOLAK (403 Forbidden) saat membuka halaman khusus admin (/admin/users)
    public function test_editor_cannot_access_admin_only_users_page(): void
    {
        $editor = User::factory()->create([
            'role' => 'editor',
        ]);

        $response = $this->actingAs($editor)->get('/admin/users');

        $response->assertStatus(403);
    }

    // 5. Admin DIIZINKAN (200 OK) membuka halaman khusus admin (/admin/users)
    public function test_admin_can_access_admin_only_users_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertStatus(200);
    }
}