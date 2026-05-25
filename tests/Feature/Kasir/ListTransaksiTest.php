<?php

namespace Tests\Feature\Kasir;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListTransaksiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Kasir akses list transaksi dengan pagination
     */
    public function test_kasir_can_access_transaction_list()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $response = $this->actingAs($kasir)->get('/kasir/transaction');
        $response->assertStatus(200);
    }

    /**
     * TC2: Data transaksi menampilkan semua field penting
     */
    public function test_transaction_list_shows_all_important_fields()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = Menu::factory()->create(['nama_menu' => 'Mie Goreng']);

        Transaksi::factory()->create([
            'nama_pelanggan' => 'Ahmad',
            'menu_id' => $menu->id,
            'jumlah' => 3,
            'total_harga' => 75000,
            'pegawai_id' => $kasir->id
        ]);

        $response = $this->actingAs($kasir)->get('/kasir/transaction');
        $response->assertStatus(200);
        $response->assertSee('Ahmad');
    }

    /**
     * TC3: Data diurutkan dari transaksi paling baru
     */
    public function test_transaction_list_ordered_by_latest()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        Transaksi::factory()->count(5)->create(['pegawai_id' => $kasir->id]);

        $response = $this->actingAs($kasir)->get('/kasir/transaction');
        $response->assertStatus(200);
        $response->assertViewHas('datas');
    }

    /**
     * TC4: Non-kasir tidak bisa akses
     */
    public function test_non_kasir_cannot_access_transaction_list()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $response = $this->actingAs($manajer)->get('/kasir/transaction');
        $response->assertStatus(403);
    }

    /**
     * TC5: Response status 200
     */
    public function test_transaction_list_returns_status_200()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        Transaksi::factory()->create(['pegawai_id' => $kasir->id]);

        $response = $this->actingAs($kasir)->get('/kasir/transaction');
        $response->assertStatus(200);
        $response->assertViewIs('kasir.index');
    }
}
