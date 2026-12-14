<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Batch;
use App\Models\RestockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $query = Barang::where('user_id', $userId)
            ->where('is_active', true)
<<<<<<< HEAD
            ->with(['activeBatches'])
            ->withCount('penjualanItems');
=======
            ->with(['activeBatches']);
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('kode', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        if ($request->status === 'menipis') {
            $query->whereColumn('stok_total', '<=', 'min_stok');
        }

        $barangs = $query->orderBy('nama', 'asc')->paginate(12)->withQueryString();
        $kategoris = Barang::where('user_id', $userId)
            ->where('is_active', true)
            ->select('kategori')
            ->distinct()
            ->pluck('kategori');

        return view('barang.index', compact('barangs', 'kategoris'));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('barangs', 'kode')->where(fn($q) => $q->where('user_id', $userId)->where('is_active', true)),
            ],
            'nama' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'satuan_beli' => 'required|string|max:30',
            'satuan_jual' => 'required|string|max:30',
            'konversi_qty' => 'required|integer|min:1',
            'harga_jual' => 'required|numeric|min:0',
            'min_stok' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string',
            // Opsi stok awal
<<<<<<< HEAD
            'stok_awal_mode' => 'nullable|in:grosir,eceran',
=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
            'stok_awal_beli' => 'nullable|integer|min:0',
            'harga_beli_awal' => 'nullable|numeric|min:0',
            'tgl_expired_awal' => 'nullable|date',
        ]);

        $barang = Barang::create([
            'user_id' => $userId,
            'is_active' => true,
            'kode' => strtoupper($validated['kode']),
            'nama' => $validated['nama'],
            'kategori' => $validated['kategori'],
            'satuan_beli' => $validated['satuan_beli'],
            'satuan_jual' => $validated['satuan_jual'],
            'konversi_qty' => $validated['konversi_qty'],
            'harga_jual' => $validated['harga_jual'],
            'min_stok' => $validated['min_stok'] ?? 10,
            'keterangan' => $validated['keterangan'] ?? null,
            'stok_total' => 0,
            'average_cost' => 0,
        ]);

        // Jika memasukkan stok awal saat buat barang
        if (!empty($validated['stok_awal_beli']) && $validated['stok_awal_beli'] > 0) {
            $totalHarga = ($validated['harga_beli_awal'] ?? 0);
<<<<<<< HEAD
            $modeInput = $validated['stok_awal_mode'] ?? 'grosir';
=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
            $barang->executeRestock(
                (int) $validated['stok_awal_beli'],
                (float) $totalHarga,
                $validated['tgl_expired_awal'] ?? null,
<<<<<<< HEAD
                'Stok Awal Pembuatan Barang',
                $modeInput
=======
                'Stok Awal Pembuatan Barang'
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
            );
        }

        return redirect()->route('barang.index')->with('success', "Barang '{$barang->nama}' berhasil ditambahkan ke katalog toko!");
    }

    public function update(Request $request, Barang $barang)
    {
        if ($barang->user_id && $barang->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'satuan_beli' => 'required|string|max:30',
            'satuan_jual' => 'required|string|max:30',
            'konversi_qty' => 'required|integer|min:1',
            'harga_jual' => 'required|numeric|min:0',
            'min_stok' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', "Data barang '{$barang->nama}' berhasil diperbarui!");
    }

    public function destroy(Barang $barang)
    {
        if ($barang->user_id && $barang->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

<<<<<<< HEAD
        // Jika barang sudah pernah masuk transaksi penjualan, tolak penghapusan dengan peringatan jelas
        $jumlahTransaksi = $barang->penjualanItems()->count();
        if ($jumlahTransaksi > 0) {
            return redirect()->route('barang.index')->with(
                'error',
                "Peringatan: Barang '{$barang->nama}' sudah memiliki {$jumlahTransaksi} riwayat transaksi penjualan sehingga TIDAK BISA dihapus lagi demi menjaga keutuhan nota dan laporan keuangan."
            );
=======
        // Jika barang sudah pernah terjual dalam nota kasir, nonaktifkan agar integritas laporan keuangan tetap utuh
        if ($barang->penjualanItems()->count() > 0) {
            $barang->update(['is_active' => false]);
            return redirect()->route('barang.index')->with('success', "Barang '{$barang->nama}' dinonaktifkan dari katalog toko (riwayat nota penjualan tetap aman tersimpan).");
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
        }

        // Hapus secara bersih seluruh relasi foreign key dalam transaksi database
        DB::transaction(function () use ($barang) {
            $barang->restockLogs()->delete();
            $barang->stokKeluars()->delete();
            $barang->batches()->delete();
            $barang->delete();
        });

        return redirect()->route('barang.index')->with('success', "Barang '{$barang->nama}' dan seluruh riwayat stoknya berhasil dihapus!");
    }

    /**
     * Form & proses restock dengan rumus Weighted Average Cost
     */
    public function restock(Request $request, Barang $barang)
    {
        if ($barang->user_id && $barang->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
<<<<<<< HEAD
            'mode_input' => 'nullable|in:grosir,eceran',
=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
            'qty_beli' => 'required|integer|min:1',
            'total_harga_beli' => 'required|numeric|min:0',
            'tgl_expired' => 'nullable|date',
            'supplier' => 'nullable|string|max:100',
        ]);

<<<<<<< HEAD
        $modeInput = $validated['mode_input'] ?? 'grosir';

=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
        $result = $barang->executeRestock(
            (int) $validated['qty_beli'],
            (float) $validated['total_harga_beli'],
            $validated['tgl_expired'] ?? null,
<<<<<<< HEAD
            $validated['supplier'] ?? null,
            $modeInput
=======
            $validated['supplier'] ?? null
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
        );

        $msg = "Restock berhasil! {$result['batch']->qty_masuk} {$barang->satuan_jual} telah ditambahkan. "
             . "Harga modal rata-rata (WAC) kini: Rp " . number_format($result['new_avg_cost'], 0, ',', '.') . "/{$barang->satuan_jual}.";

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Riwayat log restock per toko
     */
    public function logs(Request $request)
    {
        $userId = Auth::id();
        $logs = RestockLog::whereHas('barang', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with('barang', 'batch')
            ->orderBy('tgl_restock', 'desc')
            ->paginate(15);

        return view('barang.logs', compact('logs'));
    }
}
