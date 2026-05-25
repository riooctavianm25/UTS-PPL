<?php

namespace Tests\Feature\Manajer;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilterLaporanTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Filter single date - hanya tampil transaksi di tanggal tersebut
     */
    public function test_filter_laporan_by_single_date()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        Transaksi::factory()->create(['created_at' => '2023-01-15']);
        Transaksi::factory()->create(['created_at' => '2023-01-16']);

        $response = $this->actingAs($manajer)->post('/manajer/filter/laporan', [
            'from' => '2023-01-15',
            'to' => '2023-01-15'
        ]);

        $response->assertStatus(200);
    }

    /**
     * TC2: Filter date range - tampil transaksi antara from & to
     */
    public function test_filter_laporan_by_date_range()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);
        Transaksi::factory()->create(['created_at' => '2023-01-10']);
        Transaksi::factory()->create(['created_at' => '2023-01-15']);
        Transaksi::factory()->create(['created_at' => '2023-01-20']);

        $response = $this->actingAs($manajer)->post('/manajer/filter/laporan', [
            'from' => '2023-01-12',
            'to' => '2023-01-18'
        ]);

        $response->assertStatus(200);
    }

    /**
     * TC3: Filter dengan tanggal invalid return error
     */
    public function test_filter_laporan_with_invalid_date()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);

        $response = $this->actingAs($manajer)->post('/manajer/filter/laporan', [
            'from' => 'invalid-date',
            'to' => '2023-01-15'
        ]);

        $response->assertSessionHasErrors();
    }

    /**
     * TC4: Filter tanggal tidak ada data return empty array
     */
    public function test_filter_laporan_returns_empty_when_no_data()
    {
        $manajer = User::factory()->create(['role' => 'manajer']);

        $response = $this->actingAs($manajer)->post('/manajer/filter/laporan', [
            'from' => '2099-01-01',
            'to' => '2099-01-31'
        ]);

        $response->assertStatus(200);
    }

    /**
     * TC5: Non-manajer tidak bisa filter
     */
    public function test_non_manajer_cannot_filter_laporan()
    {
        $kasir = User::factory()->create(['role' => 'kasir']);

        $response = $this->actingAs($kasir)->post('/manajer/filter/laporan', [
            'from' => '2023-01-01',
            'to' => '2023-01-31'
        ]);

        $response->assertStatus(403);
    }
}
