<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Batch;
use App\Models\Penjualan;
use App\Models\PenjualanItem;
use App\Models\StokKeluar;
use App\Models\RestockLog;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class GudangkuSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'kode' => 'BRG-001',
                'nama' => 'Indomie Goreng Spesial 85g',
                'kategori' => 'Makanan Instan',
                'satuan_beli' => 'Dus',
                'satuan_jual' => 'Bungkus',
                'konversi_qty' => 40,
                'harga_jual' => 3500,
                'min_stok' => 25,
                'keterangan' => '1 Dus isi 40 bungkus',
                'batches' => [
                    [
                        'no_batch' => 'BCH-IND-01',
                        'tgl_masuk' => Carbon::now()->subDays(25)->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(8)->toDateString(), // Kritis! FEFO duluan
                        'qty_masuk' => 40,
                        'qty_sisa' => 12,
                        'harga_beli' => 2800,
                    ],
                    [
                        'no_batch' => 'BCH-IND-02',
                        'tgl_masuk' => Carbon::now()->subDays(3)->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(150)->toDateString(), // Aman
                        'qty_masuk' => 80,
                        'qty_sisa' => 80,
                        'harga_beli' => 2900,
                    ],
                ]
            ],
            [
                'kode' => 'BRG-002',
                'nama' => 'Beras Rojolele Super 5kg',
                'kategori' => 'Sembako',
                'satuan_beli' => 'Karung 50kg',
                'satuan_jual' => 'Sak 5kg',
                'konversi_qty' => 10,
                'harga_jual' => 78000,
                'min_stok' => 5,
                'keterangan' => '1 Karung 50kg dibagi jadi 10 sak 5kg',
                'batches' => [
                    [
                        'no_batch' => 'BCH-BRS-01',
                        'tgl_masuk' => Carbon::now()->subDays(10)->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(90)->toDateString(),
                        'qty_masuk' => 20,
                        'qty_sisa' => 8,
                        'harga_beli' => 68000,
                    ]
                ]
            ],
            [
                'kode' => 'BRG-003',
                'nama' => 'Minyak Goreng Tropical 2 Liter',
                'kategori' => 'Sembako',
                'satuan_beli' => 'Dus',
                'satuan_jual' => 'Pouch',
                'konversi_qty' => 6,
                'harga_jual' => 39000,
                'min_stok' => 8,
                'keterangan' => '1 Dus isi 6 pouch 2L',
                'batches' => [
                    [
                        'no_batch' => 'BCH-MYK-01',
                        'tgl_masuk' => Carbon::now()->subDays(40)->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(12)->toDateString(), // Kritis!
                        'qty_masuk' => 12,
                        'qty_sisa' => 4,
                        'harga_beli' => 33000,
                    ],
                    [
                        'no_batch' => 'BCH-MYK-02',
                        'tgl_masuk' => Carbon::now()->subDays(2)->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(240)->toDateString(),
                        'qty_masuk' => 18,
                        'qty_sisa' => 18,
                        'harga_beli' => 34500,
                    ]
                ]
            ],
            [
                'kode' => 'BRG-004',
                'nama' => 'Telur Ayam Negeri Fresh',
                'kategori' => 'Sembako',
                'satuan_beli' => 'Peti 15kg',
                'satuan_jual' => 'Kg',
                'konversi_qty' => 15,
                'harga_jual' => 30000,
                'min_stok' => 10,
                'keterangan' => 'Per kg sekitar 16 butir',
                'batches' => [
                    [
                        'no_batch' => 'BCH-TLR-01',
                        'tgl_masuk' => Carbon::now()->subDays(8)->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(5)->toDateString(), // Kritis!
                        'qty_masuk' => 15,
                        'qty_sisa' => 4,
                        'harga_beli' => 26000,
                    ],
                    [
                        'no_batch' => 'BCH-TLR-02',
                        'tgl_masuk' => Carbon::now()->subDay()->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(18)->toDateString(),
                        'qty_masuk' => 30,
                        'qty_sisa' => 28,
                        'harga_beli' => 26500,
                    ]
                ]
            ],
            [
                'kode' => 'BRG-005',
                'nama' => 'Kopi Kapal Api Spesial Mix',
                'kategori' => 'Minuman',
                'satuan_beli' => 'Renceng',
                'satuan_jual' => 'Sachet',
                'konversi_qty' => 10,
                'harga_jual' => 2000,
                'min_stok' => 30,
                'keterangan' => '1 Renceng isi 10 sachet',
                'batches' => [
                    [
                        'no_batch' => 'BCH-KPI-01',
                        'tgl_masuk' => Carbon::now()->subDays(15)->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(180)->toDateString(),
                        'qty_masuk' => 100,
                        'qty_sisa' => 65,
                        'harga_beli' => 1500,
                    ]
                ]
            ],
            [
                'kode' => 'BRG-006',
                'nama' => 'Rokok Sampoerna A Mild 16',
                'kategori' => 'Rokok',
                'satuan_beli' => 'Slop',
                'satuan_jual' => 'Bungkus',
                'konversi_qty' => 10,
                'harga_jual' => 34500,
                'min_stok' => 15,
                'keterangan' => '1 Slop isi 10 bungkus',
                'batches' => [
                    [
                        'no_batch' => 'BCH-RKK-01',
                        'tgl_masuk' => Carbon::now()->subDays(7)->toDateString(),
                        'tgl_expired' => null, // Rokok tanpa tanggal expired
                        'qty_masuk' => 30,
                        'qty_sisa' => 14, // Stok menipis (< min_stok 15)
                        'harga_beli' => 31000,
                    ]
                ]
            ],
            [
                'kode' => 'BRG-007',
                'nama' => 'Tepung Terigu Segitiga Biru 1kg',
                'kategori' => 'Sembako',
                'satuan_beli' => 'Dus',
                'satuan_jual' => 'Bungkus',
                'konversi_qty' => 12,
                'harga_jual' => 13500,
                'min_stok' => 10,
                'keterangan' => '1 Dus isi 12 bungkus',
                'batches' => [
                    [
                        'no_batch' => 'BCH-TRG-01',
                        'tgl_masuk' => Carbon::now()->subDays(20)->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(11)->toDateString(), // Kritis
                        'qty_masuk' => 12,
                        'qty_sisa' => 5,
                        'harga_beli' => 10800,
                    ],
                    [
                        'no_batch' => 'BCH-TRG-02',
                        'tgl_masuk' => Carbon::now()->subDays(2)->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(140)->toDateString(),
                        'qty_masuk' => 24,
                        'qty_sisa' => 24,
                        'harga_beli' => 11000,
                    ]
                ]
            ],
            [
                'kode' => 'BRG-008',
                'nama' => 'Gula Pasir Gulaku Kuning 1kg',
                'kategori' => 'Sembako',
                'satuan_beli' => 'Karung 50kg',
                'satuan_jual' => 'Kg',
                'konversi_qty' => 50,
                'harga_jual' => 18500,
                'min_stok' => 20,
                'keterangan' => 'Kemasan 1 kg eceran',
                'batches' => [
                    [
                        'no_batch' => 'BCH-GLA-01',
                        'tgl_masuk' => Carbon::now()->subDays(12)->toDateString(),
                        'tgl_expired' => Carbon::now()->addDays(300)->toDateString(),
                        'qty_masuk' => 50,
                        'qty_sisa' => 38,
                        'harga_beli' => 15500,
                    ]
                ]
            ],
        ];

        foreach ($products as $pData) {
            $batches = $pData['batches'];
            unset($pData['batches']);

            $totalSisa = 0;
            $totalNilai = 0;

            foreach ($batches as $b) {
                $totalSisa += $b['qty_sisa'];
                $totalNilai += ($b['qty_sisa'] * $b['harga_beli']);
            }

            $pData['stok_total'] = $totalSisa;
            $pData['average_cost'] = $totalSisa > 0 ? round($totalNilai / $totalSisa, 2) : 0;

            $barang = Barang::create($pData);

            foreach ($batches as $bData) {
                Batch::create([
                    'barang_id' => $barang->id,
                    'no_batch' => $bData['no_batch'],
                    'tgl_masuk' => $bData['tgl_masuk'],
                    'tgl_expired' => $bData['tgl_expired'],
                    'qty_masuk' => $bData['qty_masuk'],
                    'qty_sisa' => $bData['qty_sisa'],
                    'harga_beli_per_satuan' => $bData['harga_beli'],
                ]);
            }
        }

        // Buat beberapa transaksi sampel hari ini untuk dashboard
        $penjualan1 = Penjualan::create([
            'no_nota' => 'GK-' . date('Ymd') . '-0001',
            'tgl_transaksi' => Carbon::now()->subHours(4),
            'total_belanja' => 53500,
            'total_modal' => 43100,
            'total_keuntungan' => 10400,
            'metode_bayar' => 'tunai',
            'jumlah_bayar' => 60000,
            'kembalian' => 6500,
            'nama_pelanggan' => 'Bu Ani (Tetangga)',
            'status_pembayaran' => 'lunas',
            'status_transaksi' => 'selesai',
            'catatan' => 'Beli sembako pagi',
        ]);

        $indomie = Barang::where('kode', 'BRG-001')->first();
        $batchIndo = $indomie->batches()->first();
        PenjualanItem::create([
            'penjualan_id' => $penjualan1->id,
            'barang_id' => $indomie->id,
            'batch_id' => $batchIndo->id,
            'qty' => 5,
            'harga_jual' => 3500,
            'modal_per_unit' => 2800,
            'subtotal_jual' => 17500,
            'subtotal_modal' => 14000,
            'subtotal_untung' => 3500,
        ]);

        $telur = Barang::where('kode', 'BRG-004')->first();
        $batchTelur = $telur->batches()->first();
        PenjualanItem::create([
            'penjualan_id' => $penjualan1->id,
            'barang_id' => $telur->id,
            'batch_id' => $batchTelur->id,
            'qty' => 1,
            'harga_jual' => 30000,
            'modal_per_unit' => 26000,
            'subtotal_jual' => 30000,
            'subtotal_modal' => 26000,
            'subtotal_untung' => 4000,
        ]);

        $kopi = Barang::where('kode', 'BRG-005')->first();
        $batchKopi = $kopi->batches()->first();
        PenjualanItem::create([
            'penjualan_id' => $penjualan1->id,
            'barang_id' => $kopi->id,
            'batch_id' => $batchKopi->id,
            'qty' => 3,
            'harga_jual' => 2000,
            'modal_per_unit' => 1500,
            'subtotal_jual' => 6000,
            'subtotal_modal' => 4500,
            'subtotal_untung' => 1500,
        ]);

        // Transaksi 2 (QRIS)
        $minyak = Barang::where('kode', 'BRG-003')->first();
        $batchMinyak = $minyak->batches()->first();
        $penjualan2 = Penjualan::create([
            'no_nota' => 'GK-' . date('Ymd') . '-0002',
            'tgl_transaksi' => Carbon::now()->subHours(2),
            'total_belanja' => 78000,
            'total_modal' => 66000,
            'total_keuntungan' => 12000,
            'metode_bayar' => 'qris',
            'jumlah_bayar' => 78000,
            'kembalian' => 0,
            'nama_pelanggan' => 'Mas Doni',
            'status_pembayaran' => 'lunas',
            'status_transaksi' => 'selesai',
            'catatan' => 'Bayar pakai QRIS Gopay',
        ]);

        PenjualanItem::create([
            'penjualan_id' => $penjualan2->id,
            'barang_id' => $minyak->id,
            'batch_id' => $batchMinyak->id,
            'qty' => 2,
            'harga_jual' => 39000,
            'modal_per_unit' => 33000,
            'subtotal_jual' => 78000,
            'subtotal_modal' => 66000,
            'subtotal_untung' => 12000,
        ]);

        // Sample pencatatan kerugian & pemakaian pribadi
        StokKeluar::create([
            'barang_id' => $telur->id,
            'batch_id' => $batchTelur->id,
            'tgl_keluar' => Carbon::now()->subDays(1),
            'qty' => 1,
            'tipe_keluar' => 'rusak',
            'modal_per_unit' => 26000,
            'total_kerugian' => 26000,
            'keterangan' => 'Pecah saat bongkar muatan dari peti',
        ]);

        StokKeluar::create([
            'barang_id' => $indomie->id,
            'batch_id' => $batchIndo->id,
            'tgl_keluar' => Carbon::now()->subHours(5),
            'qty' => 3,
            'tipe_keluar' => 'dipakai_sendiri',
            'modal_per_unit' => 2800,
            'total_kerugian' => 8400,
            'keterangan' => 'Dimasak untuk sarapan keluarga pemilik',
        ]);
    }
}
