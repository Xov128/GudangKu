<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Batch;
use App\Models\StokKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokKeluarController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $query = StokKeluar::where('user_id', $userId)->with(['barang', 'batch']);

        if ($request->filled('tipe') && $request->tipe !== 'Semua') {
            $query->where('tipe_keluar', $request->tipe);
        }

        if ($request->filled('tgl_mulai')) {
            $query->whereDate('tgl_keluar', '>=', $request->tgl_mulai);
        }

        if ($request->filled('tgl_akhir')) {
            $query->whereDate('tgl_keluar', '<=', $request->tgl_akhir);
        }

        $stokKeluars = $query->orderBy('tgl_keluar', 'desc')->paginate(15)->withQueryString();

        // Rekapitulasi kerugian bulan ini per toko
        $totalKerugianBulanIni = StokKeluar::where('user_id', $userId)
            ->where('tgl_keluar', '>=', now()->startOfMonth())
            ->sum('total_kerugian');

        $rekapPerTipe = StokKeluar::where('user_id', $userId)
            ->select('tipe_keluar', DB::raw('SUM(total_kerugian) as total_rugi'), DB::raw('SUM(qty) as total_qty'))
            ->groupBy('tipe_keluar')
            ->get();

        $barangs = Barang::where('user_id', $userId)
            ->where('is_active', true)
            ->where('stok_total', '>', 0)
            ->with(['activeBatches' => function ($q) {
                $q->orderBy('tgl_expired', 'asc');
            }])
            ->get();

        return view('stok_keluar.index', compact('stokKeluars', 'totalKerugianBulanIni', 'rekapPerTipe', 'barangs'));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'batch_id' => 'nullable|exists:batches,id',
            'qty' => 'required|integer|min:1',
            'tipe_keluar' => 'required|in:rusak,expired,dipakai_sendiri,hilang,lainnya',
            'keterangan' => 'nullable|string',
        ]);

        $barang = Barang::where('user_id', $userId)->findOrFail($validated['barang_id']);

        try {
            DB::transaction(function () use ($validated, $barang, $userId) {
                $qty = (int) $validated['qty'];

                if (!empty($validated['batch_id'])) {
                    // Ambil dari batch spesifik
                    $batch = Batch::where('id', $validated['batch_id'])->where('barang_id', $barang->id)->firstOrFail();
                    if ($batch->qty_sisa < $qty) {
                        throw new \Exception("Sisa stok batch {$batch->no_batch} ({$batch->qty_sisa} {$barang->satuan_jual}) tidak cukup untuk mengeluarkan {$qty} {$barang->satuan_jual}.");
                    }

                    $batch->decrement('qty_sisa', $qty);
                    $modalPerUnit = $batch->harga_beli_per_satuan;
                    $totalKerugian = $qty * $modalPerUnit;

                    StokKeluar::create([
                        'user_id' => $userId,
                        'barang_id' => $barang->id,
                        'batch_id' => $batch->id,
                        'tgl_keluar' => now(),
                        'qty' => $qty,
                        'tipe_keluar' => $validated['tipe_keluar'],
                        'modal_per_unit' => $modalPerUnit,
                        'total_kerugian' => $totalKerugian,
                        'keterangan' => $validated['keterangan'] ?? null,
                    ]);
                } else {
                    // Ambil dengan metode FEFO
                    $alokasiBatches = $barang->potongStokFefo($qty);

                    foreach ($alokasiBatches as $alokasi) {
                        $totalKerugian = $alokasi['qty'] * $alokasi['modal_per_unit'];

                        StokKeluar::create([
                            'user_id' => $userId,
                            'barang_id' => $barang->id,
                            'batch_id' => $alokasi['batch_id'],
                            'tgl_keluar' => now(),
                            'qty' => $alokasi['qty'],
                            'tipe_keluar' => $validated['tipe_keluar'],
                            'modal_per_unit' => $alokasi['modal_per_unit'],
                            'total_kerugian' => $totalKerugian,
                            'keterangan' => $validated['keterangan'] ?? null,
                        ]);
                    }
                }

                $barang->recalculateStokTotal();
            });

            return redirect()->route('stok-keluar.index')->with('success', 'Catatan stok keluar / barang rusak berhasil disimpan!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Hapus / Batalkan catatan stok keluar dan kembalikan stok fisik ke batch barang
     */
    public function destroy(StokKeluar $stokKeluar)
    {
        $userId = Auth::id();

        if ($stokKeluar->user_id && $stokKeluar->user_id !== $userId) {
            abort(403, 'Akses ditolak.');
        }

        DB::transaction(function () use ($stokKeluar) {
            // Kembalikan sisa stok ke batch semula jika batch masih ada
            if ($stokKeluar->batch_id) {
                $batch = Batch::find($stokKeluar->batch_id);
                if ($batch) {
                    $batch->increment('qty_sisa', $stokKeluar->qty);
                }
            }

            $barang = $stokKeluar->barang;
            $stokKeluar->delete();

            if ($barang) {
                $barang->recalculateStokTotal();
            }
        });

        return redirect()->route('stok-keluar.index')->with('success', 'Catatan stok keluar berhasil dibatalkan dan stok dikembalikan ke etalase!');
    }
}
