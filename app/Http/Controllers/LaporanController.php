<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Penjualan;
use App\Models\PenjualanItem;
use App\Models\RestockLog;
use App\Models\StokKeluar;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function keuanganPdf(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;
        $periode = $request->input('periode', 'bulan_ini');

        switch ($periode) {
            case 'hari_ini':
                $startDate = Carbon::today()->startOfDay();
                $endDate = Carbon::today()->endOfDay();
                $labelPeriode = 'Hari Ini (' . Carbon::today()->translatedFormat('d M Y') . ')';
                break;

            case 'kemarin':
                $startDate = Carbon::yesterday()->startOfDay();
                $endDate = Carbon::yesterday()->endOfDay();
                $labelPeriode = 'Kemarin (' . Carbon::yesterday()->translatedFormat('d M Y') . ')';
                break;

            case '7_hari':
                $startDate = Carbon::today()->subDays(6)->startOfDay();
                $endDate = Carbon::today()->endOfDay();
                $labelPeriode = '7 Hari Terakhir (' . $startDate->translatedFormat('d M Y') . ' - ' . $endDate->translatedFormat('d M Y') . ')';
                break;

            case 'bulan_lalu':
                $startDate = Carbon::now()->subMonth()->startOfMonth()->startOfDay();
                $endDate = Carbon::now()->subMonth()->endOfMonth()->endOfDay();
                $labelPeriode = 'Bulan Lalu (' . Carbon::now()->subMonth()->translatedFormat('F Y') . ')';
                break;

            case 'tahun_ini':
                $startDate = Carbon::now()->startOfYear()->startOfDay();
                $endDate = Carbon::now()->endOfYear()->endOfDay();
                $labelPeriode = 'Tahun Ini (' . Carbon::now()->year . ')';
                break;

            case 'semua':
                $firstTrxDate = Penjualan::where('user_id', $userId)
                    ->where('status_transaksi', 'selesai')
                    ->min('tgl_transaksi');
                $lastTrxDate = Penjualan::where('user_id', $userId)
                    ->where('status_transaksi', 'selesai')
                    ->max('tgl_transaksi');
                $startDate = $firstTrxDate
                    ? Carbon::parse($firstTrxDate)->startOfDay()
                    : Carbon::now()->startOfYear()->startOfDay();
                $endDate = $lastTrxDate && Carbon::parse($lastTrxDate)->gt(Carbon::now())
                    ? Carbon::parse($lastTrxDate)->endOfDay()
                    : Carbon::now()->endOfDay();
                $labelPeriode = 'Semua Waktu (' . $startDate->translatedFormat('d M Y') . ' - ' . $endDate->translatedFormat('d M Y') . ')';
                break;

            case 'kustom':
                try {
                    $tglMulai = $request->filled('tgl_mulai')
                        ? Carbon::parse($request->input('tgl_mulai'))->startOfDay()
                        : Carbon::today()->subDays(30)->startOfDay();
                } catch (\Throwable $e) {
                    $tglMulai = Carbon::today()->subDays(30)->startOfDay();
                }

                try {
                    $tglAkhir = $request->filled('tgl_akhir')
                        ? Carbon::parse($request->input('tgl_akhir'))->endOfDay()
                        : Carbon::today()->endOfDay();
                } catch (\Throwable $e) {
                    $tglAkhir = Carbon::today()->endOfDay();
                }

                if ($tglMulai->gt($tglAkhir)) {
                    $temp = $tglAkhir->copy()->startOfDay();
                    $tglAkhir = $tglMulai->copy()->endOfDay();
                    $tglMulai = $temp;
                }

                $startDate = $tglMulai;
                $endDate = $tglAkhir;
                $labelPeriode = $startDate->translatedFormat('d M Y') . ' s/d ' . $endDate->translatedFormat('d M Y');
                break;

            case 'bulan_ini':
            default:
                $periode = 'bulan_ini';
                $startDate = Carbon::now()->startOfMonth()->startOfDay();
                $endDate = Carbon::now()->endOfMonth()->endOfDay();
                $labelPeriode = 'Bulan Ini (' . Carbon::now()->translatedFormat('F Y') . ')';
                break;
        }

        // 1. Ringkasan Penjualan & Laba
        $penjualanQuery = Penjualan::where('user_id', $userId)
            ->whereBetween('tgl_transaksi', [$startDate, $endDate])
            ->where('status_transaksi', 'selesai');

        $totalOmzet = (float) (clone $penjualanQuery)->sum('total_belanja');
        $totalModal = (float) (clone $penjualanQuery)->sum('total_modal');
        $labaKotor = (float) (clone $penjualanQuery)->sum('total_keuntungan');
        $jumlahTransaksi = (int) (clone $penjualanQuery)->count();
        $marginPersen = $totalOmzet > 0 ? round(($labaKotor / $totalOmzet) * 100, 1) : 0;

        // 2. Kerugian Stok Keluar (Rusak / Expired / Dipakai Sendiri)
        $totalKerugian = (float) StokKeluar::where('user_id', $userId)
            ->whereBetween('tgl_keluar', [$startDate, $endDate])
            ->sum('total_kerugian');

        $kerugianByTipe = StokKeluar::select('tipe_keluar', DB::raw('COUNT(*) as jumlah_kasus'), DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(total_kerugian) as total'))
            ->where('user_id', $userId)
            ->whereBetween('tgl_keluar', [$startDate, $endDate])
            ->groupBy('tipe_keluar')
            ->get();

        // Laba Bersih Akhir (Laba Kotor Penjualan dikurangi Kerugian Stok Keluar)
        $labaBersihAkhir = $labaKotor - $totalKerugian;

        // 3. Total Belanja Kulakan / Restock pada periode ini
        $totalBelanjaKulakan = (float) RestockLog::whereHas('barang', fn ($q) => $q->where('user_id', $userId))
            ->whereBetween('tgl_restock', [$startDate, $endDate])
            ->sum('total_harga_beli');

        // 4. Rincian per Metode Pembayaran
        $metodeBayarRekap = Penjualan::select('metode_bayar', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(total_belanja) as total'))
            ->where('user_id', $userId)
            ->whereBetween('tgl_transaksi', [$startDate, $endDate])
            ->where('status_transaksi', 'selesai')
            ->groupBy('metode_bayar')
            ->get();

        // 5. Total Nilai Aset Stok Gudang Saat Ini (Stok x WAC)
        $nilaiAsetStok = (float) Barang::where('user_id', $userId)
            ->where('is_active', true)
            ->selectRaw('COALESCE(SUM(stok_total * average_cost), 0) as total_aset')
            ->value('total_aset');

        // 6. Top 10 Barang Terlaris
        $topBarang = PenjualanItem::select(
                'barang_id',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('SUM(subtotal_jual) as total_omzet'),
                DB::raw('SUM(subtotal_untung) as total_untung')
            )
            ->whereHas('penjualan', function ($q) use ($userId, $startDate, $endDate) {
                $q->where('user_id', $userId)
                  ->whereBetween('tgl_transaksi', [$startDate, $endDate])
                  ->where('status_transaksi', 'selesai');
            })
            ->groupBy('barang_id')
            ->orderByDesc('total_qty')
            ->with('barang')
            ->take(10)
            ->get();

        // 7. Daftar Transaksi Penjualan (maks 100 terbaru di periode ini agar PDF tetap ringan)
        $transaksis = (clone $penjualanQuery)
            ->orderBy('tgl_transaksi', 'desc')
            ->take(100)
            ->get();

        $printedAt = Carbon::now()->translatedFormat('d F Y, H:i') . ' WIB';

        $pdf = Pdf::loadView('laporan.keuangan_pdf', compact(
            'user',
            'labelPeriode',
            'printedAt',
            'totalOmzet',
            'totalModal',
            'labaKotor',
            'marginPersen',
            'jumlahTransaksi',
            'totalKerugian',
            'kerugianByTipe',
            'labaBersihAkhir',
            'totalBelanjaKulakan',
            'metodeBayarRekap',
            'nilaiAsetStok',
            'topBarang',
            'transaksis'
        ))->setPaper('a4', 'portrait');

        $slugToko = preg_replace('/[^a-zA-Z0-9_-]+/', '-', strtolower($user->nama_toko ?: 'gudangku'));
        $filename = 'laporan-keuangan-' . trim($slugToko, '-') . '-' . Carbon::now()->format('Ymd-His') . '.pdf';

        if ($request->input('mode') === 'preview') {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }
}
