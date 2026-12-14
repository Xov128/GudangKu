<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Batch;
use App\Models\Penjualan;
use App\Models\PenjualanItem;
use App\Models\StokKeluar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GudangkuTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create([
            'email' => 'admin@gudangku.com',
            'nama_toko' => 'Toko Gudang Berkah',
        ]);
    }

    public function test_dashboard_page_loads_successfully_when_database_is_at_zero(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Gudang');
        $response->assertSee('Ku');
        $response->assertSee('Pilih Periode Laporan:');
        $response->assertSee('Rp 0');
    }

    public function test_dashboard_supports_period_dropdown_filtering(): void
    {
        // 1. Filter bulan ini
        $response = $this->actingAs($this->user)->get(route('dashboard', ['periode' => 'bulan_ini']));
        $response->assertStatus(200);
        $response->assertSee('Bulan Ini');

        // 2. Filter 7 hari terakhir
        $response7 = $this->actingAs($this->user)->get(route('dashboard', ['periode' => '7_hari']));
        $response7->assertStatus(200);
        $response7->assertSee('7 Hari Terakhir');

        // 3. Filter tahun ini
        $responseYear = $this->actingAs($this->user)->get(route('dashboard', ['periode' => 'tahun_ini']));
        $responseYear->assertStatus(200);
        $responseYear->assertSee('Tahun Ini');
    }

    public function test_user_can_create_new_barang_from_zero(): void
    {
        $response = $this->actingAs($this->user)->post(route('barang.store'), [
            'kode' => 'BRG-001',
            'nama' => 'Indomie Goreng Spesial',
            'kategori' => 'Makanan Instan',
            'satuan_beli' => 'Dus',
            'satuan_jual' => 'Bungkus',
            'konversi_qty' => 40,
            'harga_jual' => 3500,
            'min_stok' => 20,
            'stok_awal_beli' => 2,
            'harga_beli_awal' => 220000,
            'tgl_expired_awal' => now()->addMonths(6)->toDateString(),
        ]);

        $response->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('barangs', [
            'user_id' => $this->user->id,
            'kode' => 'BRG-001',
        ]);
        
        $barang = Barang::where('kode', 'BRG-001')->first();
        // 2 Dus * 40 = 80 bungkus
        $this->assertEquals(80, $barang->stok_total);
        $this->assertEquals(2750, $barang->average_cost); // 220.000 / 80 = 2.750
    }

    public function test_restock_with_wac_calculates_weighted_average_cost(): void
    {
        $indomie = Barang::create([
            'user_id' => $this->user->id,
            'is_active' => true,
            'kode' => 'BRG-001',
            'nama' => 'Indomie Goreng',
            'kategori' => 'Makanan Instan',
            'satuan_beli' => 'Dus',
            'satuan_jual' => 'Bungkus',
            'konversi_qty' => 40,
            'harga_jual' => 3500,
            'stok_total' => 0,
            'average_cost' => 0,
        ]);

        // Restock 1 Dus (40 bungkus) seharga Rp 120.000 (modal Rp 3.000 per bungkus)
        $response = $this->actingAs($this->user)->post(route('barang.restock', $indomie->id), [
            'qty_beli' => 1,
            'total_harga_beli' => 120000,
            'tgl_expired' => now()->addMonths(6)->toDateString(),
            'supplier' => 'Grosir Maju Jaya',
        ]);

        $response->assertSessionHas('success');
        $indomie->refresh();

        $this->assertEquals(40, $indomie->stok_total);
        $this->assertEquals(3000, $indomie->average_cost);
    }

    public function test_pos_checkout_executes_fefo_deduction(): void
    {
        $indomie = Barang::create([
            'user_id' => $this->user->id,
            'is_active' => true,
            'kode' => 'BRG-001',
            'nama' => 'Indomie Goreng',
            'kategori' => 'Makanan Instan',
            'satuan_beli' => 'Dus',
            'satuan_jual' => 'Bungkus',
            'konversi_qty' => 40,
            'harga_jual' => 3500,
            'stok_total' => 0,
            'average_cost' => 0,
        ]);

        // Batch 1: Expired dalam 10 hari (prioritas keluar) - modal 2.500
        $b1 = $indomie->batches()->create([
            'no_batch' => 'BCH-1',
            'tgl_masuk' => now()->subDays(5)->toDateString(),
            'tgl_expired' => now()->addDays(10)->toDateString(),
            'qty_masuk' => 10,
            'qty_sisa' => 10,
            'harga_beli_per_satuan' => 2500,
        ]);

        // Batch 2: Expired dalam 60 hari - modal 2.800
        $b2 = $indomie->batches()->create([
            'no_batch' => 'BCH-2',
            'tgl_masuk' => now()->toDateString(),
            'tgl_expired' => now()->addDays(60)->toDateString(),
            'qty_masuk' => 30,
            'qty_sisa' => 30,
            'harga_beli_per_satuan' => 2800,
        ]);

        $indomie->recalculateStokTotal();
        $this->assertEquals(40, $indomie->stok_total);

        // Beli 15 bungkus: FEFO harus habiskan 10 bks dari Batch 1, dan 5 bks dari Batch 2
        $response = $this->actingAs($this->user)->post(route('penjualan.checkout'), [
            'items' => [
                ['barang_id' => $indomie->id, 'qty' => 15],
            ],
            'metode_bayar' => 'tunai',
            'jumlah_bayar' => 60000,
            'nama_pelanggan' => 'Ibu RT',
        ]);

        $response->assertRedirect();
        
        $b1->refresh();
        $b2->refresh();
        $indomie->refresh();

        $this->assertEquals(0, $b1->qty_sisa);
        $this->assertEquals(25, $b2->qty_sisa);
        $this->assertEquals(25, $indomie->stok_total);

        // Verifikasi kalkulasi keuangan:
        // Jual: 15 * 3.500 = 52.500
        // Modal: (10 * 2.500) + (5 * 2.800) = 25.000 + 14.000 = 39.000
        // Untung: 52.500 - 39.000 = 13.500
        $penjualan = Penjualan::latest()->first();
        $this->assertEquals(52500, $penjualan->total_belanja);
        $this->assertEquals(39000, $penjualan->total_modal);
        $this->assertEquals(13500, $penjualan->total_keuntungan);
        $this->assertEquals(7500, $penjualan->kembalian); // 60.000 - 52.500
    }

    public function test_multi_tenant_isolation_between_different_store_accounts(): void
    {
        // Toko B milik user lain
        $userB = User::factory()->create([
            'email' => 'tokoB@gmail.com',
            'nama_toko' => 'Toko Madura Jaya',
        ]);

        // Buat barang milik Toko A ($this->user)
        $barangA = Barang::create([
            'user_id' => $this->user->id,
            'is_active' => true,
            'kode' => 'BRG-A',
            'nama' => 'Beras Pandan Wangi A',
            'kategori' => 'Sembako',
            'satuan_beli' => 'Karung',
            'satuan_jual' => 'Kg',
            'konversi_qty' => 25,
            'harga_jual' => 15000,
            'stok_total' => 25,
            'average_cost' => 12000,
        ]);

        // Buat barang milik Toko B
        $barangB = Barang::create([
            'user_id' => $userB->id,
            'is_active' => true,
            'kode' => 'BRG-B',
            'nama' => 'Minyak Bimoli B',
            'kategori' => 'Sembako',
            'satuan_beli' => 'Karton',
            'satuan_jual' => 'Pouch',
            'konversi_qty' => 12,
            'harga_jual' => 20000,
            'stok_total' => 12,
            'average_cost' => 17000,
        ]);

        // 1. User A membuka katalog barang: hanya melihat barang A, tidak melihat barang B
        $resA = $this->actingAs($this->user)->get(route('barang.index'));
        $resA->assertSee('Beras Pandan Wangi A');
        $resA->assertDontSee('Minyak Bimoli B');

        // 2. User B membuka katalog barang: hanya melihat barang B, tidak melihat barang A
        $resB = $this->actingAs($userB)->get(route('barang.index'));
        $resB->assertSee('Minyak Bimoli B');
        $resB->assertDontSee('Beras Pandan Wangi A');

        // 3. User B tidak berhak menghapus barang milik User A (Forbidden / 403)
        $resUnauthorized = $this->actingAs($userB)->delete(route('barang.destroy', $barangA->id));
        $resUnauthorized->assertStatus(403);
    }

    public function test_different_stores_can_use_the_same_item_code_or_barcode(): void
    {
        // Toko A punya barang dengan kode BRG-001
        $barangA = Barang::create([
            'user_id' => $this->user->id,
            'is_active' => true,
            'kode' => 'BRG-001',
            'nama' => 'Sanqua 600 ml',
            'kategori' => 'Minuman',
            'satuan_beli' => 'Dus',
            'satuan_jual' => 'Botol',
            'konversi_qty' => 24,
            'harga_jual' => 3000,
            'stok_total' => 24,
            'average_cost' => 2000,
        ]);

        // Toko B milik user lain
        $userB = User::factory()->create([
            'email' => 'jovangame12@gmail.com',
            'nama_toko' => 'JovanCell',
        ]);

        // Toko B memasukkan barang baru dengan kode yang sama persis: BRG-001 (Aqua Galon)
        $response = $this->actingAs($userB)->post(route('barang.store'), [
            'kode' => 'BRG-001',
            'nama' => 'Aqua Galon',
            'kategori' => 'Minuman',
            'satuan_beli' => 'Galon',
            'satuan_jual' => 'Galon',
            'konversi_qty' => 1,
            'harga_jual' => 23000,
            'min_stok' => 20,
        ]);

        $response->assertRedirect(route('barang.index'));
        $this->assertDatabaseHas('barangs', [
            'user_id' => $userB->id,
            'kode' => 'BRG-001',
            'nama' => 'Aqua Galon',
        ]);
        $this->assertDatabaseHas('barangs', [
            'user_id' => $this->user->id,
            'kode' => 'BRG-001',
            'nama' => 'Sanqua 600 ml',
        ]);
    }

    public function test_deleting_barang_with_restock_and_stok_keluar_does_not_crash(): void
    {
        $indomie = Barang::create([
            'user_id' => $this->user->id,
            'is_active' => true,
            'kode' => 'BRG-DEL',
            'nama' => 'Indomie Test Delete',
            'kategori' => 'Makanan',
            'satuan_beli' => 'Dus',
            'satuan_jual' => 'Bungkus',
            'konversi_qty' => 40,
            'harga_jual' => 3500,
            'stok_total' => 0,
            'average_cost' => 0,
        ]);
        $indomie->executeRestock(1, 100000);

        // Juga ada stok keluar (rusak)
        StokKeluar::create([
            'user_id' => $this->user->id,
            'barang_id' => $indomie->id,
            'tgl_keluar' => now(),
            'qty' => 2,
            'tipe_keluar' => 'rusak',
            'modal_per_unit' => 2500,
            'total_kerugian' => 5000,
        ]);

        $response = $this->actingAs($this->user)->delete(route('barang.destroy', $indomie->id));
        $response->assertRedirect(route('barang.index'));
        $this->assertDatabaseMissing('barangs', ['id' => $indomie->id]);
    }

    public function test_deleting_barang_already_sold_deactivates_to_protect_receipt_history(): void
    {
        $telur = Barang::create([
            'user_id' => $this->user->id,
            'is_active' => true,
            'kode' => 'BRG-TLR',
            'nama' => 'Telur Ayam 1 Kg',
            'kategori' => 'Sembako',
            'satuan_beli' => 'Peti',
            'satuan_jual' => 'Kg',
            'konversi_qty' => 15,
            'harga_jual' => 28000,
            'stok_total' => 15,
            'average_cost' => 24000,
        ]);
        $batch = $telur->batches()->create([
            'no_batch' => 'BCH-TLR',
            'tgl_masuk' => now()->toDateString(),
            'qty_masuk' => 15,
            'qty_sisa' => 15,
            'harga_beli_per_satuan' => 24000,
        ]);

        // Lakukan penjualan
        $this->actingAs($this->user)->post(route('penjualan.checkout'), [
            'items' => [['barang_id' => $telur->id, 'qty' => 2]],
            'metode_bayar' => 'tunai',
            'jumlah_bayar' => 60000,
        ]);

        // Coba hapus barang yang sudah terjual
        $resDelete = $this->actingAs($this->user)->delete(route('barang.destroy', $telur->id));
        $resDelete->assertRedirect(route('barang.index'));
<<<<<<< HEAD
        $resDelete->assertSessionHas('error');

        $telur->refresh();
        // Barang tetap tersimpan aktif di database dan ditolak penghapusannya dengan peringatan
        $this->assertTrue($telur->is_active);
        $this->assertDatabaseHas('barangs', ['id' => $telur->id]);
    }

    public function test_dashboard_supports_multi_year_custom_date_range_without_one_year_limit(): void
    {
        // Rentang 3 tahun (> 1 tahun)
        $resMultiYear = $this->actingAs($this->user)->get(route('dashboard', [
            'periode' => 'kustom',
            'tgl_mulai' => '2023-01-01',
            'tgl_akhir' => '2026-12-09',
        ]));
        $resMultiYear->assertStatus(200);
        $resMultiYear->assertSee('Thn 2023');
        $resMultiYear->assertSee('Thn 2026');

        // Rentang lintas tahun (14 bulan)
        $resCrossYear = $this->actingAs($this->user)->get(route('dashboard', [
            'periode' => 'kustom',
            'tgl_mulai' => '2025-01-01',
            'tgl_akhir' => '2026-03-31',
        ]));
        $resCrossYear->assertStatus(200);

        // Rentang terbalik (tgl_mulai > tgl_akhir) tidak error
        $resReversed = $this->actingAs($this->user)->get(route('dashboard', [
            'periode' => 'kustom',
            'tgl_mulai' => '2026-12-01',
            'tgl_akhir' => '2025-01-01',
        ]));
        $resReversed->assertStatus(200);
    }

    public function test_stok_awal_and_restock_support_eceran_mode(): void
    {
        // Buat barang dengan konversi 1 Dus = 40 Bungkus, tapi input stok awal secara ECERAN (10 bungkus, modal Rp 28.000)
        $response = $this->actingAs($this->user)->post(route('barang.store'), [
            'kode' => 'BRG-ECR',
            'nama' => 'Mie Sedap Goreng',
            'kategori' => 'Makanan Instan',
            'satuan_beli' => 'Dus',
            'satuan_jual' => 'Bungkus',
            'konversi_qty' => 40,
            'harga_jual' => 3500,
            'min_stok' => 10,
            'stok_awal_mode' => 'eceran',
            'stok_awal_beli' => 10,
            'harga_beli_awal' => 28000,
        ]);

        $response->assertRedirect(route('barang.index'));
        $barang = Barang::where('kode', 'BRG-ECR')->firstOrFail();
        $this->assertEquals(10, $barang->stok_total);
        $this->assertEquals(2800, $barang->average_cost);

        // Restock lagi secara ECERAN: 5 bungkus seharga Rp 17.000
        // Total nilai = 28.000 + 17.000 = 45.000; Total stok = 15 -> WAC = 3.000
        $resRestock = $this->actingAs($this->user)->post(route('barang.restock', $barang->id), [
            'mode_input' => 'eceran',
            'qty_beli' => 5,
            'total_harga_beli' => 17000,
            'supplier' => 'Warung Tetangga',
        ]);

        $resRestock->assertSessionHas('success');
        $barang->refresh();
        $this->assertEquals(15, $barang->stok_total);
        $this->assertEquals(3000, $barang->average_cost);
    }

    public function test_automatic_financial_pdf_report_generates_valid_pdf(): void
    {
        $response = $this->actingAs($this->user)->get(route('laporan.keuangan.pdf', [
            'periode' => 'kustom',
            'tgl_mulai' => '2024-01-01',
            'tgl_akhir' => '2026-12-09',
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
=======
        
        $telur->refresh();
        // Barang tetap tersimpan di database untuk menjaga keutuhan riwayat struk, tetapi statusnya nonaktif
        $this->assertFalse($telur->is_active);
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
    }

    public function test_user_can_delete_stok_keluar_and_restore_physical_stock(): void
    {
        $beras = Barang::create([
            'user_id' => $this->user->id,
            'is_active' => true,
            'kode' => 'BRG-BRS',
            'nama' => 'Beras Ramos 5kg',
            'kategori' => 'Sembako',
            'satuan_beli' => 'Karung',
            'satuan_jual' => 'Kg',
            'konversi_qty' => 50,
            'harga_jual' => 14000,
            'stok_total' => 50,
            'average_cost' => 12000,
        ]);

        $batch = $beras->batches()->create([
            'no_batch' => 'BCH-BRS-1',
            'tgl_masuk' => now()->toDateString(),
            'qty_masuk' => 50,
            'qty_sisa' => 50,
            'harga_beli_per_satuan' => 12000,
        ]);

        // Catat stok keluar 5 kg (rusak/bocor)
        $this->actingAs($this->user)->post(route('stok-keluar.store'), [
            'barang_id' => $beras->id,
            'batch_id' => $batch->id,
            'qty' => 5,
            'tipe_keluar' => 'rusak',
            'keterangan' => 'Plastik sobek terkena paku',
        ]);

        $batch->refresh();
        $beras->refresh();
        $this->assertEquals(45, $batch->qty_sisa);
        $this->assertEquals(45, $beras->stok_total);

        $stokKeluar = StokKeluar::where('barang_id', $beras->id)->first();
        $this->assertNotNull($stokKeluar);

        // Batalkan / hapus catatan stok keluar
        $resDel = $this->actingAs($this->user)->delete(route('stok-keluar.destroy', $stokKeluar->id));
        $resDel->assertRedirect(route('stok-keluar.index'));

        // Stok harus kembali 50 kg
        $batch->refresh();
        $beras->refresh();
        $this->assertEquals(50, $batch->qty_sisa);
        $this->assertEquals(50, $beras->stok_total);
        $this->assertDatabaseMissing('stok_keluars', ['id' => $stokKeluar->id]);
    }

    public function test_ai_assistant_endpoint_responds_per_user(): void
    {
        $response = $this->actingAs($this->user)->postJson(route('ai.query'), [
            'message' => 'berapa untung hari ini?',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['reply']);
        $this->assertStringContainsString('Untung Bersih Hari Ini', $response->json('reply'));
    }
}
