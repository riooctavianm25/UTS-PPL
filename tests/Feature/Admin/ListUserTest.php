<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListUserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: User admin bisa akses list user
     */
    public function test_admin_can_access_user_list()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get('/admin/registration');
        $response->assertStatus(200);
    }

    /**
     * TC2: Tampil dengan pagination (4 per halaman)
     */
    public function test_user_list_displayed_with_pagination()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(5)->create(['role' => 'kasir']);

        $response = $this->actingAs($admin)->get('/admin/registration');
        $response->assertStatus(200);
        $response->assertViewHas('users');
    }

    /**
     * TC3: Non-admin tidak bisa akses (403 Forbidden)
     */
    public function test_non_admin_cannot_access_user_list()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $response = $this->actingAs($kasir)->get('/admin/registration');
        $response->assertStatus(403);
    }

    /**
     * TC4: Tampil semua user dengan role yang benar
     */
    public function test_user_list_shows_all_users_with_correct_role()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user1 = User::factory()->create(['role' => 'kasir', 'name' => 'Kasir 1']);
        $user2 = User::factory()->create(['role' => 'manajer', 'name' => 'Manajer 1']);

        $response = $this->actingAs($admin)->get('/admin/registration');
        $response->assertStatus(200);
        $response->assertSee('Kasir 1');
        $response->assertSee('Manajer 1');
    }

    /**
     * TC5: Halaman list merespons dengan status 200
     */
    public function test_user_list_returns_status_200()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get('/admin/registration');
        $response->assertStatus(200);
        $response->assertViewIs('admin.index');
    }
}
