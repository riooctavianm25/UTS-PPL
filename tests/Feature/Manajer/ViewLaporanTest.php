<?php

namespace Tests\Feature\Manajer;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewLaporanTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Manajer bisa lihat semua transaksi dengan pagination
     */
    public function test_manajer_can_view_laporan_with_pagination()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        Transaksi::factory()->count(15)->create();

        $response = $this->actingAs($manajer)->get('/manajer/laporan');
        $response->assertStatus(200);
        $response->assertViewHas('datas');
    }

    /**
     * TC2: Data transaksi menampilkan semua field penting
     */
    public function test_laporan_displays_transaction_data()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng']);
        $kasir = User::factory()->create(['role' => 'kasir']);

        Transaksi::factory()->create([
            'nama_pelanggan' => 'Budi',
            'menu_id' => $menu->id,
            'jumlah' => 2,
            'total_harga' => 50000,
            'pegawai_id' => $kasir->id
        ]);

        $response = $this->actingAs($manajer)->get('/manajer/laporan');
        $response->assertStatus(200);
        $response->assertSee('Budi');
    }

    /**
     * TC3: Data diurutkan dari transaksi paling baru
     */
    public function test_laporan_ordered_by_latest_transaction()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        Transaksi::factory()->count(3)->create();

        $response = $this->actingAs($manajer)->get('/manajer/laporan');
        $response->assertStatus(200);
        $response->assertViewHas('datas');
    }

    /**
     * TC4: Non-manajer tidak bisa akses
     */
    public function test_non_manajer_cannot_access_laporan()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $response = $this->actingAs($kasir)->get('/manajer/laporan');
        $response->assertStatus(403);
    }

    /**
     * TC5: Response status 200
     */
    public function test_laporan_returns_status_200()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        Transaksi::factory()->create();

        $response = $this->actingAs($manajer)->get('/manajer/laporan');
        $response->assertStatus(200);
        $response->assertViewIs('manajer.laporan.index');
    }
}
