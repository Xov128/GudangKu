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
<<<<<<< HEAD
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
=======
                $startDate = Carbon::create(2020, 1, 1)->startOfDay();
                $endDate = Carbon::now()->addYear()->endOfDay();
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                $labelPeriode = 'Semua Waktu';
                break;

            case 'kustom':
<<<<<<< HEAD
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

                // Jika tanggal mulai lebih besar dari tanggal akhir, tukar otomatis agar tidak error
                if ($tglMulai->gt($tglAkhir)) {
                    $tempStart = $tglAkhir->copy()->startOfDay();
                    $tglAkhir = $tglMulai->copy()->endOfDay();
                    $tglMulai = $tempStart;
                }

=======
                $tglMulai = $request->input('tgl_mulai') ? Carbon::parse($request->input('tgl_mulai'))->startOfDay() : Carbon::today()->subDays(30)->startOfDay();
                $tglAkhir = $request->input('tgl_akhir') ? Carbon::parse($request->input('tgl_akhir'))->endOfDay() : Carbon::today()->endOfDay();
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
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

<<<<<<< HEAD
        // 3. Data Grafik Penjualan & Untung (Mendukung rentang harian, bulanan lintas tahun, hingga tahunan tanpa batas 1 tahun)
        $chartData = [];
        $totalDays = (int) $startDate->copy()->startOfDay()->diffInDays($endDate->copy()->startOfDay()) + 1;

=======
        // 3. Data Grafik Penjualan & Untung (Tren yang Menyesuaikan Pilihan)
        // Jika periode hari_ini atau kemarin -> tampilkan tren 7 hari terakhir agar grafik tetap informatif
        // Jika periode bulan_ini atau bulan_lalu -> tampilkan per tanggal dalam bulan tersebut
        // Jika tahun_ini -> tampilkan per bulan
        $chartData = [];
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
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
<<<<<<< HEAD
        } elseif ($totalDays <= 31) {
            // Rentang <= 31 hari: tampilkan per tanggal (harian)
            $cursor = $startDate->copy()->startOfDay();
            $limitEnd = ($periode === 'bulan_ini')
                ? min($endDate->copy()->startOfDay(), Carbon::today()->startOfDay())
                : $endDate->copy()->startOfDay();

            while ($cursor->lte($limitEnd)) {
                $dateStr = $cursor->toDateString();
                $label = in_array($periode, ['bulan_ini', 'bulan_lalu'])
                    ? 'Tgl ' . $cursor->format('d')
                    : $cursor->translatedFormat('d M');
=======
        } elseif (in_array($periode, ['bulan_ini', 'bulan_lalu'])) {
            $daysInMonth = $endDate->day;
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $date = $startDate->copy()->addDays($d - 1);
                if ($date->isFuture()) break;

                $dateStr = $date->toDateString();
                $label = $date->format('d');
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687

                $omzet = Penjualan::where('user_id', $userId)
                    ->whereDate('tgl_transaksi', $dateStr)
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_belanja');

                $untung = Penjualan::where('user_id', $userId)
                    ->whereDate('tgl_transaksi', $dateStr)
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_keuntungan');

                $chartData[] = [
<<<<<<< HEAD
                    'label' => $label,
                    'omzet' => (float) $omzet,
                    'untung' => (float) $untung,
                ];

                $cursor->addDay();
            }
            $chartTitle = 'Tren Harian Penjualan & Untung (' . $labelPeriode . ')';
        } elseif ($totalDays <= 731) {
            // Rentang > 31 hari s/d 2 tahun (termasuk lintas tahun): tampilkan per bulan
            $cursor = $startDate->copy()->startOfMonth();
            $limitEnd = ($periode === 'tahun_ini')
                ? min($endDate->copy()->startOfMonth(), Carbon::now()->startOfMonth())
                : $endDate->copy()->startOfMonth();

            $crossYear = $startDate->year !== $endDate->year;

            while ($cursor->lte($limitEnd)) {
                $monthStart = $cursor->copy()->startOfMonth()->max($startDate);
                $monthEnd = $cursor->copy()->endOfMonth()->min($endDate);

                $label = $crossYear
                    ? $cursor->translatedFormat('M Y')
                    : $cursor->translatedFormat('M');

                $omzet = Penjualan::where('user_id', $userId)
                    ->whereBetween('tgl_transaksi', [$monthStart, $monthEnd])
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_belanja');

                $untung = Penjualan::where('user_id', $userId)
                    ->whereBetween('tgl_transaksi', [$monthStart, $monthEnd])
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_keuntungan');

                $chartData[] = [
                    'label' => $label,
                    'omzet' => (float) $omzet,
                    'untung' => (float) $untung,
                ];

                $cursor->addMonth();
            }
            $chartTitle = 'Tren Bulanan Penjualan & Untung (' . $labelPeriode . ')';
        } else {
            // Rentang > 2 tahun (multi-tahun): tampilkan per tahun
            $startYear = $startDate->year;
            $endYear = $endDate->year;

            for ($y = $startYear; $y <= $endYear; $y++) {
                $yearStart = Carbon::create($y, 1, 1)->startOfDay()->max($startDate);
                $yearEnd = Carbon::create($y, 12, 31)->endOfDay()->min($endDate);

                $omzet = Penjualan::where('user_id', $userId)
                    ->whereBetween('tgl_transaksi', [$yearStart, $yearEnd])
=======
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
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_belanja');

                $untung = Penjualan::where('user_id', $userId)
<<<<<<< HEAD
                    ->whereBetween('tgl_transaksi', [$yearStart, $yearEnd])
=======
                    ->whereYear('tgl_transaksi', $startDate->year)
                    ->whereMonth('tgl_transaksi', $m)
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                    ->where('status_transaksi', 'selesai')
                    ->sum('total_keuntungan');

                $chartData[] = [
<<<<<<< HEAD
                    'label' => 'Thn ' . $y,
=======
                    'label' => $label,
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                    'omzet' => (float) $omzet,
                    'untung' => (float) $untung,
                ];
            }
<<<<<<< HEAD
            $chartTitle = 'Tren Tahunan Penjualan & Untung (' . $startYear . ' - ' . $endYear . ')';
=======
            $chartTitle = 'Tren Penjualan & Untung Tahun ' . $startDate->year;
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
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

<<<<<<< HEAD
        $tglMulaiInput = $startDate->toDateString();
        $tglAkhirInput = $endDate->toDateString();

        return view('dashboard', compact(
            'periode',
            'labelPeriode',
            'tglMulaiInput',
            'tglAkhirInput',
=======
        return view('dashboard', compact(
            'periode',
            'labelPeriode',
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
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
