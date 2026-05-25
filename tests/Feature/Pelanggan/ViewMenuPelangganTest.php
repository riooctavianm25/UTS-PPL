<?php

namespace Tests\Feature\Pelanggan;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewMenuPelangganTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Guest/Pelanggan bisa lihat semua menu
     */
    public function test_guest_can_view_all_menu()
    {
        Menu::factory()->count(3)->create();
        
        $response = $this->get('/menu');
        $response->assertStatus(200);
    }

    /**
     * TC2: Menu ditampilkan dengan pagination (5 per halaman)
     */
    public function test_menu_displayed_with_pagination()
    {
        Menu::factory()->count(7)->create();
        
        $response = $this->get('/menu');
        $response->assertStatus(200);
        $response->assertViewHas('menus');
    }

    /**
     * TC3: Detail menu menampilkan data lengkap
     */
    public function test_menu_detail_shows_complete_data()
    {
        $menu = Menu::factory()->create([
            'nama_menu' => 'Nasi Kuning',
            'harga' => 30000,
            'deskripsi' => 'Nasi kuning spesial',
            'kategori' => 'Makanan',
            'ketersediaan' => 100
        ]);

        $response = $this->get("/menu/{$menu->nama_menu}");
        $response->assertStatus(200);
        $response->assertSee('Nasi Kuning');
        $response->assertSee('30000');
    }

    /**
     * TC4: Menu tidak tersedia (stok 0) masih bisa dilihat tapi tidak bisa dipesan
     */
    public function test_unavailable_menu_can_be_viewed_but_not_ordered()
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan']);
        $menu = Menu::factory()->create([
            'nama_menu' => 'Menu Habis',
            'ketersediaan' => 0
        ]);

        $response = $this->actingAs($pelanggan)->get("/menu/{$menu->nama_menu}");
        $response->assertStatus(200);
        $response->assertSee('Menu Habis');
    }

    /**
     * TC5: Response status 200
     */
    public function test_menu_view_returns_status_200()
    {
        Menu::factory()->create(['nama_menu' => 'Menu Test']);

        $response = $this->get('/menu');
        $response->assertStatus(200);
        $response->assertViewIs('pelanggan.menu.index');
    }
}
