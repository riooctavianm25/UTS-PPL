<?php

namespace Tests\Feature\Kasir;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateTransaksiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Kasir bisa buat transaksi dengan menu tersedia
     */
    public function test_kasir_can_create_transaction()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = Menu::factory()->create(['ketersediaan' => 50]);

        $response = $this->actingAs($kasir)->post('/kasir/transaction', [
            'nama_pelanggan' => 'Budi',
            'nama_menu' => $menu->nama_menu,
            'jumlah' => 2,
            'total_harga' => 50000
        ]);

        $response->assertRedirect('/kasir/transaction');
        $this->assertDatabaseHas('transaksis', ['nama_pelanggan' => 'Budi']);
    }

    /**
     * TC2: Ketersediaan menu berkurang sesuai jumlah order
     */
    public function test_menu_availability_decreases_after_transaction()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng', 'ketersediaan' => 50]);

        $this->actingAs($kasir)->post('/kasir/transaction', [
            'nama_pelanggan' => 'Budi',
            'nama_menu' => $menu->nama_menu,
            'jumlah' => 5,
            'total_harga' => 125000
        ]);

        $updatedMenu = Menu::where('nama_menu', 'Nasi Goreng')->first();
        $this->assertEquals(45, $updatedMenu->ketersediaan);
    }

    /**
     * TC3: Validasi - jumlah tidak boleh melebihi ketersediaan menu
     */
    public function test_quantity_cannot_exceed_menu_availability()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = Menu::factory()->create(['ketersediaan' => 10]);

        // Validasi dilakukan di controller/request, adjust berdasarkan implementasi
        $response = $this->actingAs($kasir)->post('/kasir/transaction', [
            'nama_pelanggan' => 'Budi',
            'nama_menu' => $menu->nama_menu,
            'jumlah' => 15, // Lebih besar dari ketersediaan
            'total_harga' => 375000
        ]);

        // Bisa menjadi error atau redirect dengan error message
        // Adjust assertion berdasarkan actual implementation
    }

    /**
     * TC4: Transaksi disimpan dengan pegawai_id = kasir yang login
     */
    public function test_transaction_saved_with_correct_kasir_id()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = Menu::factory()->create(['ketersediaan' => 50]);

        $this->actingAs($kasir)->post('/kasir/transaction', [
            'nama_pelanggan' => 'Ahmad',
            'nama_menu' => $menu->nama_menu,
            'jumlah' => 2,
            'total_harga' => 50000
        ]);

        $this->assertDatabaseHas('transaksis', [
            'nama_pelanggan' => 'Ahmad',
            'pegawai_id' => $kasir->id
        ]);
    }

    /**
     * TC5: Berhasil redirect dengan success message
     */
    public function test_redirect_with_success_message_after_create()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = Menu::factory()->create(['ketersediaan' => 50]);

        $response = $this->actingAs($kasir)->post('/kasir/transaction', [
            'nama_pelanggan' => 'Siti',
            'nama_menu' => $menu->nama_menu,
            'jumlah' => 1,
            'total_harga' => 25000
        ]);

        $response->assertRedirect('/kasir/transaction');
        $response->assertSessionHas('success');
    }
}
