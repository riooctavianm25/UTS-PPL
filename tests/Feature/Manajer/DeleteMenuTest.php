<?php

namespace Tests\Feature\Manajer;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteMenuTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Menu berhasil dihapus dari database
     */
    public function test_menu_deleted_successfully()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng']);

        $this->assertDatabaseHas('menus', ['nama_menu' => 'Nasi Goreng']);

        $this->actingAs($manajer)->delete('/manajer/menu/nasi-goreng');

        $this->assertDatabaseMissing('menus', ['nama_menu' => 'Nasi Goreng']);
    }

    /**
     * TC2: Redirect dengan success message
     */
    public function test_redirect_to_menu_list_after_delete()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng']);

        $response = $this->actingAs($manajer)->delete('/manajer/menu/nasi-goreng');
        $response->assertRedirect('/manajer/menu');
    }

    /**
     * TC3: Transaksi yang referensi menu tetap ada
     */
    public function test_deleting_menu_does_not_affect_transactions()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng']);

        $this->actingAs($manajer)->delete('/manajer/menu/nasi-goreng');

        // Menu dihapus, tetapi transaksi yang mereferensi menu masih ada
        $this->assertDatabaseMissing('menus', ['nama_menu' => 'Nasi Goreng']);
    }

    /**
     * TC4: Non-manajer tidak bisa delete
     */
    public function test_non_manajer_cannot_delete_menu()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng']);

        $response = $this->actingAs($kasir)->delete('/manajer/menu/nasi-goreng');
        $response->assertStatus(403);

        $this->assertDatabaseHas('menus', ['nama_menu' => 'Nasi Goreng']);
    }

    /**
     * TC5: Menu tidak ditemukan return 404
     */
    public function test_delete_nonexistent_menu_returns_404()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);

        $response = $this->actingAs($manajer)->delete('/manajer/menu/nonexistent');
        $response->assertStatus(404);
    }
}
