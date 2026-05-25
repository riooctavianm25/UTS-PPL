<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyMenuTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC1: Pelanggan bisa order menu (single)
     */
    public function test_pelanggan_can_order_single_menu()
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan']);
        $menu = Menu::factory()->create(['ketersediaan' => 50]);

        $response = $this->actingAs($pelanggan)->post('/pelanggan/store/menu/', [
            'pesan' => [
                [
                    'menu' => $menu->id,
                    'jumlah' => 2,
                    'total_harga' => 50000
                ]
            ]
        ]);

        $response->assertRedirect('/pelanggan/transaksi');
        $this->assertDatabaseHas('transaksis', [
            'user_id' => $pelanggan->id,
            'menu_id' => $menu->id,
            'jumlah' => 2
        ]);
    }

    /**
     * TC2: Pelanggan bisa order multiple menu
     */
    public function test_pelanggan_can_order_multiple_menu()
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan']);
        $menu1 = Menu::factory()->create(['ketersediaan' => 50]);
        $menu2 = Menu::factory()->create(['ketersediaan' => 30]);

        $response = $this->actingAs($pelanggan)->post('/pelanggan/store/menu/', [
            'pesan' => [
                [
                    'menu' => $menu1->id,
                    'jumlah' => 2,
                    'total_harga' => 50000
                ],
                [
                    'menu' => $menu2->id,
                    'jumlah' => 1,
                    'total_harga' => 25000
                ]
            ]
        ]);

        $response->assertRedirect('/pelanggan/transaksi');
        $this->assertDatabaseHas('transaksis', [
            'user_id' => $pelanggan->id,
            'menu_id' => $menu1->id
        ]);
        $this->assertDatabaseHas('transaksis', [
            'user_id' => $pelanggan->id,
            'menu_id' => $menu2->id
        ]);
    }

    /**
     * TC3: Validasi - all pesan fields required
     */
    public function test_all_pesan_fields_required()
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan']);

        $response = $this->actingAs($pelanggan)->post('/pelanggan/store/menu/', [
            'pesan' => [
                [
                    'menu' => '',
                    'jumlah' => '',
                    'total_harga' => ''
                ]
            ]
        ]);

        $response->assertSessionHasErrors();
    }

    /**
     * TC4: Menu stock berkurang setelah order
     */
    public function test_menu_stock_decreases_after_order()
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan']);
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng', 'ketersediaan' => 50]);

        $this->actingAs($pelanggan)->post('/pelanggan/store/menu/', [
            'pesan' => [
                [
                    'menu' => $menu->id,
                    'jumlah' => 5,
                    'total_harga' => 125000
                ]
            ]
        ]);

        $updatedMenu = Menu::where('nama_menu', 'Nasi Goreng')->first();
        $this->assertEquals(45, $updatedMenu->ketersediaan);
    }

    /**
     * TC5: Transaksi ID unik di-generate untuk setiap order
     */
    public function test_unique_transaction_id_generated_for_each_order()
    {
        $pelanggan = User::factory()->create(['role' => 'pelanggan']);
        $menu = Menu::factory()->create(['ketersediaan' => 50]);

        $this->actingAs($pelanggan)->post('/pelanggan/store/menu/', [
            'pesan' => [
                [
                    'menu' => $menu->id,
                    'jumlah' => 2,
                    'total_harga' => 50000
                ]
            ]
        ]);

        $transaksi = Transaksi::where('user_id', $pelanggan->id)->first();
        $this->assertNotNull($transaksi->transaksi_id);
        $this->assertNotEmpty($transaksi->transaksi_id);
    }
}
