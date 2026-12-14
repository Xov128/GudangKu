<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Batch;
use App\Models\Penjualan;
use App\Models\PenjualanItem;
use App\Models\StokKeluar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AiAssistantController extends Controller
{
    public function query(Request $request)
    {
        $prompt = strtolower(trim($request->input('message', '')));

        if (empty($prompt)) {
            return response()->json([
                'reply' => 'Halo! Saya asisten pintar Gudang Ku. Anda bisa bertanya tentang stok barang, untung hari ini, barang yang mau expired, atau barang terlaris.',
            ]);
        }

        $userId = Auth::id();
        $reply = $this->processQuery($prompt, $userId);

        return response()->json([
            'reply' => $reply,
        ]);
    }

    private function processQuery(string $prompt, int $userId): string
    {
        $today = Carbon::today();

        // 1. Tanya untung / profit / laba
        if (str_contains($prompt, 'untung') || str_contains($prompt, 'laba') || str_contains($prompt, 'profit')) {
            $untung = Penjualan::where('user_id', $userId)
                ->whereDate('tgl_transaksi', $today)
                ->where('status_transaksi', 'selesai')
                ->sum('total_keuntungan');
            
            $omzet = Penjualan::where('user_id', $userId)
                ->whereDate('tgl_transaksi', $today)
                ->where('status_transaksi', 'selesai')
                ->sum('total_belanja');

            return "💰 **Laba/Untung Bersih Hari Ini:**\n"
                 . "Untung kotor hari ini tercatat sebesar **Rp " . number_format($untung, 0, ',', '.') . "** "
                 . "dari total penjualan/omzet **Rp " . number_format($omzet, 0, ',', '.') . "**.\n"
                 . "(Dihitung riil dari selisih harga jual dikurangi modal per batch FEFO).";
        }

        // 2. Tanya penjualan / omzet
        if (str_contains($prompt, 'penjualan') || str_contains($prompt, 'omzet') || str_contains($prompt, 'laku')) {
            $count = Penjualan::where('user_id', $userId)
                ->whereDate('tgl_transaksi', $today)
                ->where('status_transaksi', 'selesai')
                ->count();

            $omzet = Penjualan::where('user_id', $userId)
                ->whereDate('tgl_transaksi', $today)
                ->where('status_transaksi', 'selesai')
                ->sum('total_belanja');

            return "🛒 **Penjualan Hari Ini:**\n"
                 . "Ada total **{$count} transaksi** selesai dengan total pemasukan **Rp " . number_format($omzet, 0, ',', '.') . "**.";
        }

        // 3. Tanya barang expired / kedaluwarsa
        if (str_contains($prompt, 'expired') || str_contains($prompt, 'kadaluarsa') || str_contains($prompt, 'basi') || str_contains($prompt, 'rusak')) {
            $batches = Batch::whereHas('barang', fn($q) => $q->where('user_id', $userId)->where('is_active', true))
                ->with('barang')
                ->where('qty_sisa', '>', 0)
                ->whereNotNull('tgl_expired')
                ->where('tgl_expired', '<=', Carbon::now()->addDays(30)->toDateString())
                ->orderBy('tgl_expired', 'asc')
                ->take(5)
                ->get();

            if ($batches->isEmpty()) {
                return "✅ **Kabar Baik!**\nSaat ini tidak ada barang yang mendekati tanggal kedaluwarsa dalam 30 hari ke depan.";
            }

            $list = "⚠️ **Daftar Barang Mendekati Expired (< 30 hari):**\n";
            foreach ($batches as $b) {
                $days = Carbon::now()->startOfDay()->diffInDays(Carbon::parse($b->tgl_expired)->startOfDay(), false);
                $statusText = $days < 0 ? "LEWAT EXPIRED!" : "{$days} hari lagi ({$b->tgl_expired->format('d/m/Y')})";
                $list .= "- **{$b->barang->nama}**: Sisa {$b->qty_sisa} {$b->barang->satuan_jual} [{$statusText}]\n";
            }
            $list .= "\n💡 *Saran*: Utamakan jual barang ini lebih dulu atau berikan promo bundle ke pelanggan!";
            return $list;
        }

        // 4. Tanya barang menipis / habis
        if (str_contains($prompt, 'menipis') || str_contains($prompt, 'habis') || str_contains($prompt, 'stok sedikit') || str_contains($prompt, 'kurang')) {
            $barangs = Barang::where('user_id', $userId)
                ->where('is_active', true)
                ->whereColumn('stok_total', '<=', 'min_stok')
                ->orderBy('stok_total', 'asc')
                ->take(6)
                ->get();

            if ($barangs->isEmpty()) {
                return "📦 **Stok Aman!**\nSemua barang saat ini stoknya masih di atas batas minimum.";
            }

            $list = "🚨 **Barang yang Perlu Segera Direstock:**\n";
            foreach ($barangs as $b) {
                $list .= "- **{$b->nama}**: Sisa {$b->stok_total} {$b->satuan_jual} (Batas min: {$b->min_stok} {$b->satuan_jual})\n";
            }
            $list .= "\n💡 *Saran*: Segera buat pesanan ke supplier sebelum stok kehabisan saat pelanggan mencari.";
            return $list;
        }

        // 5. Tanya barang terlaris
        if (str_contains($prompt, 'terlaris') || str_contains($prompt, 'paling laku') || str_contains($prompt, 'populer')) {
            $top = PenjualanItem::select('barang_id', DB::raw('SUM(qty) as total_qty'))
                ->whereHas('penjualan', function ($q) use ($userId) {
                    $q->where('user_id', $userId)
                      ->where('status_transaksi', 'selesai');
                })
                ->groupBy('barang_id')
                ->orderByDesc('total_qty')
                ->with('barang')
                ->take(5)
                ->get();

            if ($top->isEmpty()) {
                return "Belum ada transaksi penjualan yang tercatat di toko Anda.";
            }

            $list = "🔥 **5 Barang Paling Laris:**\n";
            $no = 1;
            foreach ($top as $t) {
                $nama = $t->barang ? $t->barang->nama : 'Barang Terhapus';
                $satuan = $t->barang ? $t->barang->satuan_jual : 'Unit';
                $list .= "{$no}. **{$nama}** — Terjual {$t->total_qty} {$satuan}\n";
                $no++;
            }
            return $list;
        }

        // 6. Tanya spesifik stok suatu barang
        $allBarangs = Barang::where('user_id', $userId)->where('is_active', true)->get();
        foreach ($allBarangs as $b) {
            $namaLower = strtolower($b->nama);
            $keywords = explode(' ', $namaLower);
            
            $match = false;
            foreach ($keywords as $kw) {
                if (strlen($kw) >= 4 && str_contains($prompt, $kw)) {
                    $match = true;
                    break;
                }
            }

            if ($match) {
                $detailBatch = "";
                $activeBatches = $b->activeBatches;
                if ($activeBatches->count() > 0) {
                    $detailBatch = "\n*Rincian Batch:*";
                    foreach ($activeBatches as $batch) {
                        $exp = $batch->tgl_expired ? $batch->tgl_expired->format('d/m/Y') : 'Tanpa Exp';
                        $detailBatch .= "\n- Batch {$batch->no_batch}: {$batch->qty_sisa} {$b->satuan_jual} (Exp: {$exp}, Modal: Rp " . number_format($batch->harga_beli_per_satuan, 0, ',', '.') . ")";
                    }
                }

                return "📦 **Informasi {$b->nama}:**\n"
                     . "• **Total Stok:** {$b->stok_total} {$b->satuan_jual}\n"
                     . "• **Harga Jual Ecer:** Rp " . number_format($b->harga_jual, 0, ',', '.') . " per {$b->satuan_jual}\n"
                     . "• **Modal Rata-rata (WAC):** Rp " . number_format($b->average_cost, 0, ',', '.') . " per {$b->satuan_jual}\n"
                     . "• **Satuan Beli:** 1 {$b->satuan_beli} = {$b->konversi_qty} {$b->satuan_jual}"
                     . $detailBatch;
            }
        }

        // Default response jika pertanyaan umum
        return "👋 **Asisten Gudang Ku:**\n"
             . "Saya dapat menjawab pertanyaan seperti:\n"
             . "• *\"Berapa untung hari ini?\"*\n"
             . "• *\"Barang apa yang hampir expired?\"*\n"
             . "• *\"Barang apa saja yang stoknya menipis?\"*\n"
             . "• *\"Stok indomie sisa berapa?\"*\n"
             . "• *\"Apa barang paling laris?\"*";
    }
}
