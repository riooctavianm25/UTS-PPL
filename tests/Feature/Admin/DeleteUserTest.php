<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteUserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: User berhasil dihapus
     */
    public function test_user_deleted_successfully()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['username' => 'kasir123']);

        $this->assertDatabaseHas('users', ['username' => 'kasir123']);

        $response = $this->actingAs($admin)->delete('/admin/registration/kasir123');

        $this->assertDatabaseMissing('users', ['username' => 'kasir123']);
    }

    /**
     * TC2: Redirect ke list user dengan success message
     */
    public function test_redirect_to_user_list_after_delete()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['username' => 'kasir123']);

        $response = $this->actingAs($admin)->delete('/admin/registration/kasir123');
        $response->assertRedirect('/admin/registration');
    }

    /**
     * TC3: Data user sudah tidak ada di database
     */
    public function test_user_data_completely_removed()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['username' => 'kasir123', 'name' => 'Kasir Test']);

        $this->actingAs($admin)->delete('/admin/registration/kasir123');

        $this->assertDatabaseMissing('users', ['username' => 'kasir123', 'name' => 'Kasir Test']);
    }

    /**
     * TC4: Non-admin tidak bisa delete
     */
    public function test_non_admin_cannot_delete_user()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $user = User::factory()->create(['username' => 'user123']);

        $response = $this->actingAs($kasir)->delete('/admin/registration/user123');
        $response->assertStatus(403);
        
        $this->assertDatabaseHas('users', ['username' => 'user123']);
    }

    /**
     * TC5: User tidak ditemukan return 404
     */
    public function test_delete_nonexistent_user_returns_404()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->delete('/admin/registration/nonexistent');
        $response->assertStatus(404);
    }
}
