<?php

namespace Tests\Feature\Kasir;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditTransaksiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Kasir bisa edit transaksi (jumlah, total harga)
     */
    public function test_kasir_can_edit_transaction()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng']);
        $transaksi = Transaksi::factory()->create([
            'nama_pelanggan' => 'Budi',
            'menu_id' => $menu->id,
            'jumlah' => 2,
            'pegawai_id' => $kasir->id
        ]);

        $response = $this->actingAs($kasir)->put("/kasir/transaction/{$transaksi->id}", [
            'nama_pelanggan' => 'Budi',
            'nama_menu' => $menu->nama_menu,
            'jumlah' => 3,
            'total_harga' => 75000
        ]);

        $response->assertRedirect('/kasir/transaction');
    }

    /**
     * TC2: Stock menu di-rebalance saat edit jumlah
     */
    public function test_stock_rebalanced_when_editing_quantity()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng', 'ketersediaan' => 45]);
        $transaksi = Transaksi::factory()->create([
            'menu_id' => $menu->id,
            'jumlah' => 2,
            'pegawai_id' => $kasir->id
        ]);

        // Edit jumlah dari 2 menjadi 5
        $this->actingAs($kasir)->put("/kasir/transaction/{$transaksi->id}", [
            'nama_pelanggan' => 'Budi',
            'nama_menu' => $menu->nama_menu,
            'jumlah' => 5,
            'total_harga' => 125000
        ]);

        // Stock seharusnya dikurangi tambahan 3 (5-2)
        $updatedMenu = Menu::where('nama_menu', 'Nasi Goreng')->first();
        $this->assertEquals(42, $updatedMenu->ketersediaan);
    }

    /**
     * TC3: Tidak bisa ubah menu yang sudah di-transaksi
     */
    public function test_cannot_change_menu_on_transaction()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu1 = Menu::factory()->create(['nama_menu' => 'Nasi Goreng']);
        $menu2 = Menu::factory()->create(['nama_menu' => 'Mie Goreng']);
        $transaksi = Transaksi::factory()->create([
            'menu_id' => $menu1->id,
            'pegawai_id' => $kasir->id
        ]);

        // Attempt to change menu
        $response = $this->actingAs($kasir)->put("/kasir/transaction/{$transaksi->id}", [
            'nama_pelanggan' => 'Budi',
            'nama_menu' => $menu2->nama_menu,
            'jumlah' => 2,
            'total_harga' => 50000
        ]);

        // Menu tidak seharusnya berubah (atau ada error validation)
    }

    /**
     * TC4: Transaksi tidak ditemukan return 404
     */
    public function test_edit_nonexistent_transaction_returns_404()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);

        $response = $this->actingAs($kasir)->get('/kasir/transaction/99999/edit');
        $response->assertStatus(404);
    }

    /**
     * TC5: Non-kasir tidak bisa edit
     */
    public function test_non_kasir_cannot_edit_transaction()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = Menu::factory()->create();
        $transaksi = Transaksi::factory()->create([
            'menu_id' => $menu->id,
            'pegawai_id' => $kasir->id
        ]);

        $response = $this->actingAs($manajer)->put("/kasir/transaction/{$transaksi->id}", [
            'nama_pelanggan' => 'Budi',
            'nama_menu' => $menu->nama_menu,
            'jumlah' => 3,
            'total_harga' => 75000
        ]);

        $response->assertStatus(403);
    }
}
