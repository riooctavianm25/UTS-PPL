<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditUserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Admin bisa akses form edit user
     */
    public function test_admin_can_access_edit_user_form()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['username' => 'kasir123']);

        $response = $this->actingAs($admin)->get('/admin/registration/kasir123/edit');
        $response->assertStatus(200);
        $response->assertViewIs('admin.edit');
    }

    /**
     * TC2: Update data user berhasil + redirect
     */
    public function test_user_data_updated_successfully()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['username' => 'kasir123', 'name' => 'Kasir Lama']);

        $response = $this->actingAs($admin)->put('/admin/registration/kasir123', [
            'name' => 'Kasir Baru',
            'username' => 'kasir123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
            'role' => 'manajer'
        ]);

        $response->assertRedirect('/admin/registration');
        $this->assertDatabaseHas('users', ['username' => 'kasir123', 'name' => 'Kasir Baru', 'role' => 'manajer']);
    }

    /**
     * TC3: Validasi - username unik (tidak bisa ada duplikat)
     */
    public function test_username_must_be_unique_on_update()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user1 = User::factory()->create(['username' => 'user1']);
        $user2 = User::factory()->create(['username' => 'user2']);

        $response = $this->actingAs($admin)->put('/admin/registration/user2', [
            'name' => 'User 1 Updated',
            'username' => 'user1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'kasir'
        ]);

        $response->assertSessionHasErrors('username');
    }

    /**
     * TC4: Password ter-hash setelah update
     */
    public function test_password_is_hashed_after_update()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['username' => 'kasir123']);

        $this->actingAs($admin)->put('/admin/registration/kasir123', [
            'name' => 'Kasir Updated',
            'username' => 'kasir123',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
            'role' => 'kasir'
        ]);

        $updatedUser = User::where('username', 'kasir123')->first();
        $this->assertNotEquals('newpass123', $updatedUser->password);
    }

    /**
     * TC5: User tidak ditemukan return 404
     */
    public function test_edit_nonexistent_user_returns_404()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/registration/nonexistent/edit');
        $response->assertStatus(404);
    }
}
