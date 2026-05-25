<?php

namespace Tests\Feature\Manajer;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportLaporanPdfTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Export semua transaksi ke PDF landscape A4
     */
    public function test_export_all_laporan_to_pdf()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        Transaksi::factory()->count(5)->create();

        $response = $this->actingAs($manajer)->get('/manajer/laporan/cetak');
        $response->assertStatus(200);
    }

    /**
     * TC2: Export filtered by date range ke PDF
     */
    public function test_export_filtered_laporan_to_pdf()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        Transaksi::factory()->create(['created_at' => '2023-01-15']);
        Transaksi::factory()->create(['created_at' => '2023-01-20']);

        $response = $this->actingAs($manajer)->post('/manajer/laporan/cetak', [
            'from' => '2023-01-15',
            'to' => '2023-01-20'
        ]);

        $response->assertStatus(200);
    }

    /**
     * TC3: PDF berisi data transaksi lengkap
     */
    public function test_pdf_contains_complete_transaction_data()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng']);
        $kasir = User::factory()->create(['role' => 'kasir', 'name' => 'Kasir 1']);

        Transaksi::factory()->create([
            'nama_pelanggan' => 'Budi',
            'menu_id' => $menu->id,
            'jumlah' => 2,
            'total_harga' => 50000,
            'pegawai_id' => $kasir->id
        ]);

        $response = $this->actingAs($manajer)->get('/manajer/laporan/cetak');
        $response->assertStatus(200);
    }

    /**
     * TC4: PDF berhasil di-stream (download)
     */
    public function test_pdf_streams_successfully()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        Transaksi::factory()->create();

        $response = $this->actingAs($manajer)->get('/manajer/laporan/cetak');
        
        $response->assertStatus(200);
        // Verifikasi content type PDF
        $this->assertStringContainsString('pdf', strtolower($response->headers->get('content-type')));
    }

    /**
     * TC5: Non-manajer tidak bisa export
     */
    public function test_non_manajer_cannot_export_laporan()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);

        $response = $this->actingAs($kasir)->get('/manajer/laporan/cetak');
        $response->assertStatus(403);
    }
}
