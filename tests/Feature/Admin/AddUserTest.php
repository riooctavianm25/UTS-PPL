<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AddUserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Admin bisa akses form tambah user
     */
    public function test_admin_can_access_add_user_form()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get('/admin/registration/create');
        $response->assertStatus(200);
        $response->assertViewIs('admin.create');
    }

    /**
     * TC2: Validasi - username harus unik
     */
    public function test_username_must_be_unique()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['username' => 'kasir123']);

        $response = $this->actingAs($admin)->post('/admin/registration', [
            'name' => 'Kasir Baru',
            'username' => 'kasir123',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'kasir'
        ]);

        $response->assertSessionHasErrors('username');
    }

    /**
     * TC3: Validasi - all fields required
     */
    public function test_all_fields_required_when_adding_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/admin/registration', []);
        $response->assertSessionHasErrors(['name', 'username', 'password', 'role']);
    }

    /**
     * TC4: Berhasil simpan user baru + redirect dengan success message
     */
    public function test_user_created_successfully_with_redirect()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/admin/registration', [
            'name' => 'User Baru',
            'username' => 'userbaru123',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'kasir'
        ]);

        $response->assertRedirect('/admin/registration');
        $this->assertDatabaseHas('users', ['username' => 'userbaru123', 'name' => 'User Baru']);
    }

    /**
     * TC5: Non-admin tidak bisa akses (403 Forbidden)
     */
    public function test_non_admin_cannot_access_add_user_form()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $response = $this->actingAs($kasir)->get('/admin/registration/create');
        $response->assertStatus(403);
    }
}
