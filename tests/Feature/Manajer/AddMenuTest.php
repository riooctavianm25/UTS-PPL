<?php

namespace Tests\Feature\Manajer;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Storage;
use Tests\TestCase;

class AddMenuTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Validasi foto - harus image dengan format jpeg/png/jpg/gif/svg
     */
    public function test_photo_must_be_valid_image_format()
    {
        Storage::fake('public');
        $manajer = User::factory()->create(['role' => 'manajer']);

        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->actingAs($manajer)->post('/manajer/menu', [
            'nama_menu' => 'Nasi Goreng',
            'harga' => 25000,
            'desc' => 'Nasi goreng enak',
            'kategori' => 'Makanan',
            'ketersediaan' => 50,
            'foto' => $file
        ]);

        $response->assertSessionHasErrors('foto');
    }

    /**
     * TC2: Validasi foto - ukuran max 2MB
     */
    public function test_photo_size_must_not_exceed_2mb()
    {
        Storage::fake('public');
        $manajer = User::factory()->create(['role' => 'manajer']);

        $file = UploadedFile::fake()->image('menu.jpg')->size(3000);

        $response = $this->actingAs($manajer)->post('/manajer/menu', [
            'nama_menu' => 'Nasi Goreng',
            'harga' => 25000,
            'desc' => 'Nasi goreng enak',
            'kategori' => 'Makanan',
            'ketersediaan' => 50,
            'foto' => $file
        ]);

        $response->assertSessionHasErrors('foto');
    }

    /**
     * TC3: Validasi foto - minimal 200x200 px
     */
    public function test_photo_dimensions_must_be_at_least_200x200()
    {
        Storage::fake('public');
        $manajer = User::factory()->create(['role' => 'manajer']);

        $file = UploadedFile::fake()->image('menu.jpg', 100, 100);

        $response = $this->actingAs($manajer)->post('/manajer/menu', [
            'nama_menu' => 'Nasi Goreng',
            'harga' => 25000,
            'desc' => 'Nasi goreng enak',
            'kategori' => 'Makanan',
            'ketersediaan' => 50,
            'foto' => $file
        ]);

        $response->assertSessionHasErrors('foto');
    }

    /**
     * TC4: Menu berhasil disimpan + foto ter-upload
     */
    public function test_menu_created_successfully_with_photo()
    {
        Storage::fake('public');
        $manajer = User::factory()->create(['role' => 'manajer']);

        $file = UploadedFile::fake()->image('menu.jpg', 300, 300);

        $response = $this->actingAs($manajer)->post('/manajer/menu', [
            'nama_menu' => 'Nasi Goreng Spesial',
            'harga' => 35000,
            'desc' => 'Nasi goreng spesial enak',
            'kategori' => 'Makanan',
            'ketersediaan' => 50,
            'foto' => $file
        ]);

        $response->assertRedirect('/manajer/menu');
        $this->assertDatabaseHas('menus', ['nama_menu' => 'Nasi Goreng Spesial']);
    }

    /**
     * TC5: Non-manajer tidak bisa akses form
     */
    public function test_non_manajer_cannot_access_add_menu_form()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $response = $this->actingAs($kasir)->get('/manajer/menu/create');
        $response->assertStatus(403);
    }
}
