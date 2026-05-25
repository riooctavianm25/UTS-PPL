<?php

namespace Tests\Feature\Manajer;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Storage;
use Tests\TestCase;

class EditMenuTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Manajer bisa update nama_menu
     */
    public function test_manajer_can_update_menu_name()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng']);

        $response = $this->actingAs($manajer)->put('/manajer/menu/nasi-goreng', [
            'nama_menu' => 'Nasi Goreng Spesial',
            'harga' => 25000,
            'desc' => 'Nasi goreng',
            'kategori' => 'Makanan',
            'ketersediaan' => 50
        ]);

        $response->assertRedirect('/manajer/menu');
    }

    /**
     * TC2: Manajer bisa update harga
     */
    public function test_manajer_can_update_menu_price()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng', 'harga' => 25000]);

        $this->actingAs($manajer)->put('/manajer/menu/nasi-goreng', [
            'nama_menu' => 'Nasi Goreng',
            'harga' => 30000,
            'desc' => 'Nasi goreng',
            'kategori' => 'Makanan',
            'ketersediaan' => 50
        ]);

        $this->assertDatabaseHas('menus', ['nama_menu' => 'Nasi Goreng', 'harga' => 30000]);
    }

    /**
     * TC3: Manajer bisa upload foto baru + validasi
     */
    public function test_manajer_can_upload_new_photo()
    {
        Storage::fake('public');
        $manajer = User::factory()->create(['role' => 'manajer']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng']);

        $file = UploadedFile::fake()->image('menu_baru.jpg', 300, 300);

        $response = $this->actingAs($manajer)->post('/manajer/menu/nasi-goreng', [
            'nama_menu' => 'Nasi Goreng',
            'harga' => 25000,
            'desc' => 'Nasi goreng',
            'kategori' => 'Makanan',
            'ketersediaan' => 50,
            'foto' => $file,
            '_method' => 'PUT'
        ]);

        $response->assertRedirect('/manajer/menu');
    }

    /**
     * TC4: Ketersediaan bisa diupdate
     */
    public function test_manajer_can_update_availability()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng', 'ketersediaan' => 50]);

        $this->actingAs($manajer)->put('/manajer/menu/nasi-goreng', [
            'nama_menu' => 'Nasi Goreng',
            'harga' => 25000,
            'desc' => 'Nasi goreng',
            'kategori' => 'Makanan',
            'ketersediaan' => 100
        ]);

        $this->assertDatabaseHas('menus', ['nama_menu' => 'Nasi Goreng', 'ketersediaan' => 100]);
    }

    /**
     * TC5: Menu tidak ditemukan return 404
     */
    public function test_edit_nonexistent_menu_returns_404()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);

        $response = $this->actingAs($manajer)->get('/manajer/menu/nonexistent/edit');
        $response->assertStatus(404);
    }
}
