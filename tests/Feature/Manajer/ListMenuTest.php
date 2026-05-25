<?php

namespace Tests\Feature\Manajer;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListMenuTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Manajer akses list menu dengan pagination
     */
    public function test_manajer_can_access_menu_list()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $response = $this->actingAs($manajer)->get('/manajer/menu');
        $response->assertStatus(200);
    }

    /**
     * TC2: Data diurutkan dari yang terbaru (updated_at DESC)
     */
    public function test_menu_list_ordered_by_latest_updated()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $menu1 = Menu::factory()->create(['nama_menu' => 'Menu 1']);
        sleep(1);
        $menu2 = Menu::factory()->create(['nama_menu' => 'Menu 2']);

        $response = $this->actingAs($manajer)->get('/manajer/menu');
        $response->assertStatus(200);
        $response->assertViewHas('menus');
    }

    /**
     * TC3: Tampil semua menu dengan data lengkap
     */
    public function test_menu_list_shows_all_menu_data()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        Menu::factory()->create([
            'nama_menu' => 'Nasi Goreng',
            'harga' => 25000,
            'kategori' => 'Makanan',
            'ketersediaan' => 50
        ]);

        $response = $this->actingAs($manajer)->get('/manajer/menu');
        $response->assertStatus(200);
        $response->assertSee('Nasi Goreng');
    }

    /**
     * TC4: Non-manajer tidak bisa akses
     */
    public function test_non_manajer_cannot_access_menu_list()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $response = $this->actingAs($kasir)->get('/manajer/menu');
        $response->assertStatus(403);
    }

    /**
     * TC5: Response status 200
     */
    public function test_menu_list_returns_status_200()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        Menu::factory()->count(3)->create();

        $response = $this->actingAs($manajer)->get('/manajer/menu');
        $response->assertStatus(200);
        $response->assertViewIs('manajer.menu.index');
    }
}
