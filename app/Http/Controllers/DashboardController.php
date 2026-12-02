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

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $periode = $request->input('periode', 'hari_ini');
        $now = Carbon::now();

        // Tentukan Rentang Tanggal berdasarkan filter
        switch ($periode) {
            case 'kemarin':
                $startDate = Carbon::yesterday()->startOfDay();
                $endDate = Carbon::yesterday()->endOfDay();
                $labelPeriode = 'Kemarin (' . Carbon::yesterday()->translatedFormat('d M Y') . ')';
                break;

            case '7_hari':
                $startDate = Carbon::today()->subDays(6)->startOfDay();
                $endDate = Carbon::today()->endOfDay();
                $labelPeriode = '7 Hari Terakhir';
                break;

            case 'bulan_ini':
                $startDate = Carbon::now()->startOfMonth()->startOfDay();
                $endDate = Carbon::now()->endOfMonth()->endOfDay();
                $labelPeriode = 'Bulan Ini (' . Carbon::now()->translatedFormat('F Y') . ')';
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
                $startDate = Carbon::create(2020, 1, 1)->startOfDay();
                $endDate = Carbon::now()->addYear()->endOfDay();
                $labelPeriode = 'Semua Waktu';
                break;

            case 'kustom':
                $tglMulai = $request->input('tgl_mulai') ? Carbon::parse($request->input('tgl_mulai'))->startOfDay() : Carbon::today()->subDays(30)->startOfDay();
                $tglAkhir = $request->input('tgl_akhir') ? Carbon::parse($request->input('tgl_akhir'))->endOfDay() : Carbon::today()->endOfDay();
                $startDate = $tglMulai;
                $endDate = $tglAkhir;
                $labelPeriode = $startDate->translatedFormat('d M Y') . ' s/d ' . $endDate->translatedFormat('d M Y');
                break;

            case 'hari_ini':
            default:
                $periode = 'hari_ini';
                $startDate = Carbon::today()->startOfDay();
                $endDate = Carbon::today()->endOfDay();
                $labelPeriode = 'Hari Ini (' . Carbon::today()->translatedFormat('d M Y') . ')';
                break;
        }

        // 1. KPI Cards Periode Ini (Tersaring per User / Toko)
        $penjualanPeriode = Penjualan::where('user_id', $userId)
            ->whereBetween('tgl_transaksi', [$startDate, $endDate])
            ->where('status_transaksi', 'selesai')
            ->sum('total_belanja');

        $untungPeriode = Penjualan::where('user_id', $userId)
            ->whereBetween('tgl_transaksi', [$startDate, $endDate])
            ->where('status_transaksi', 'selesai')
            ->sum('total_keuntungan');

        $transaksiCount = Penjualan::where('user_id', $userId)
            ->whereBetween('tgl_transaksi', [$startDate, $endDate])
            ->where('status_transaksi', 'selesai')
            ->count();

        $marginPersen = $penjualanPeriode > 0 ? round(($untungPeriode / $penjualanPeriode) * 100, 1) : 0;

        // 2. Alert Barang Menipis & Hampir Expired (Realtime per Toko)
        $barangMenipisCount = Barang::where('user_id', $userId)
            ->where('is_active', true)
            ->whereColumn('stok_total', '<=', 'min_stok')
            ->count();

        $hampirExpiredCount = Batch::whereHas('barang', function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('is_active', true);
            })
            ->where('qty_sisa', '>', 0)
            ->whereNotNull('tgl_expired')
            ->whereBetween('tgl_expired', [Carbon::now()->toDateString(), Carbon::now()->addDays(14)->toDateString()])
            ->count();

        $barangMenipis = Barang::where('user_id', $userId)
            ->where('is_active', true)
            ->whereColumn('stok_total', '<=', 'min_stok')
            ->orderBy('stok_total', 'asc')
            ->take(5)
            ->get();

        $batchHampirExpired = Batch::whereHas('barang', function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('is_active', true);
            })
            ->with('barang')
            ->where('qty_sisa', '>', 0)
            ->whereNotNull('tgl_expired')
            ->where('tgl_expired', '<=', Carbon::now()->addDays(30)->toDateString())
            ->orderBy('tgl_expired', 'asc')
            ->take(6)
            ->get();

        // 3. Data Grafik Penjualan & Untung (Tren yang Menyesuaikan Pilihan)
        // Jika periode hari_ini atau kemarin -> tampilkan tren 7 hari terakhir agar grafik tetap informatif
        // Jika periode bulan_ini atau bulan_lalu -> tampilkan per tanggal dalam bulan tersebut
        // Jika tahun_ini -> tampilkan per bulan
        $chartData = [];
        if (in_array($periode, ['hari_ini', 'kemarin', '7_hari'])) {
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $dateStr = $date->toDateString();
                $label = $date->translatedFormat('d M');

                $omzet = Penjualan::where('user_id', $userId)
                    ->whereDate('tgl_transaksi', $dateStr)
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_belanja');

                $untung = Penjualan::where('user_id', $userId)
                    ->whereDate('tgl_transaksi', $dateStr)
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_keuntungan');

                $chartData[] = [
                    'label' => $label,
                    'omzet' => (float) $omzet,
                    'untung' => (float) $untung,
                ];
            }
            $chartTitle = 'Tren 7 Hari Terakhir';
        } elseif (in_array($periode, ['bulan_ini', 'bulan_lalu'])) {
            $daysInMonth = $endDate->day;
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $date = $startDate->copy()->addDays($d - 1);
                if ($date->isFuture()) break;

                $dateStr = $date->toDateString();
                $label = $date->format('d');

                $omzet = Penjualan::where('user_id', $userId)
                    ->whereDate('tgl_transaksi', $dateStr)
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_belanja');

                $untung = Penjualan::where('user_id', $userId)
                    ->whereDate('tgl_transaksi', $dateStr)
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_keuntungan');

                $chartData[] = [
                    'label' => 'Tgl ' . $label,
                    'omzet' => (float) $omzet,
                    'untung' => (float) $untung,
                ];
            }
            $chartTitle = 'Tren Penjualan & Untung ' . $labelPeriode;
        } else {
            // Tahun ini atau Semua: per bulan
            for ($m = 1; $m <= 12; $m++) {
                $monthDate = Carbon::create($startDate->year, $m, 1);
                if ($monthDate->isFuture()) break;

                $label = $monthDate->translatedFormat('M');

                $omzet = Penjualan::where('user_id', $userId)
                    ->whereYear('tgl_transaksi', $startDate->year)
                    ->whereMonth('tgl_transaksi', $m)
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_belanja');

                $untung = Penjualan::where('user_id', $userId)
                    ->whereYear('tgl_transaksi', $startDate->year)
                    ->whereMonth('tgl_transaksi', $m)
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_keuntungan');

                $chartData[] = [
                    'label' => $label,
                    'omzet' => (float) $omzet,
                    'untung' => (float) $untung,
                ];
            }
            $chartTitle = 'Tren Penjualan & Untung Tahun ' . $startDate->year;
        }

        // 4. Top 5 Barang Terlaris di Periode Terpilih
        $topBarang = PenjualanItem::select('barang_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal_jual) as total_omzet'), DB::raw('SUM(subtotal_untung) as total_untung'))
            ->whereHas('penjualan', function ($q) use ($userId, $startDate, $endDate) {
                $q->where('user_id', $userId)
                  ->whereBetween('tgl_transaksi', [$startDate, $endDate])
                  ->where('status_transaksi', 'selesai');
            })
            ->groupBy('barang_id')
            ->orderByDesc('total_qty')
            ->with('barang')
            ->take(5)
            ->get();

        // 5. Rekap Kerugian di Periode Terpilih (Stok Rusak, Expired, Dipakai Sendiri)
        $kerugianPeriode = StokKeluar::where('user_id', $userId)
            ->whereBetween('tgl_keluar', [$startDate, $endDate])
            ->sum('total_kerugian');

        $kerugianByTipe = StokKeluar::select('tipe_keluar', DB::raw('SUM(total_kerugian) as total'))
            ->where('user_id', $userId)
            ->whereBetween('tgl_keluar', [$startDate, $endDate])
            ->groupBy('tipe_keluar')
            ->get()
            ->pluck('total', 'tipe_keluar')
            ->toArray();

        // 6. Transaksi Terakhir di Toko Ini
        $recentTransactions = Penjualan::where('user_id', $userId)
            ->where('status_transaksi', 'selesai')
            ->orderBy('tgl_transaksi', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'periode',
            'labelPeriode',
            'penjualanPeriode',
            'untungPeriode',
            'transaksiCount',
            'marginPersen',
            'barangMenipisCount',
            'hampirExpiredCount',
            'barangMenipis',
            'batchHampirExpired',
            'chartData',
            'chartTitle',
            'topBarang',
            'kerugianPeriode',
            'kerugianByTipe',
            'recentTransactions'
        ));
    }
}
