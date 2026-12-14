<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Batch;
use App\Models\Penjualan;
use App\Models\PenjualanItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    /**
     * Halaman Kasir (POS)
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        $barangs = Barang::where('user_id', $userId)
            ->where('is_active', true)
            ->where('stok_total', '>', 0)
            ->with(['activeBatches' => function ($q) {
                $q->orderByRaw('CASE WHEN tgl_expired IS NULL THEN 1 ELSE 0 END, tgl_expired ASC');
            }])
            ->orderBy('nama', 'asc')
            ->get();

        $kategoris = Barang::where('user_id', $userId)
            ->where('is_active', true)
            ->select('kategori')
            ->distinct()
            ->pluck('kategori');

        $nextNoNota = Penjualan::generateNoNota($userId);

        return view('penjualan.pos', compact('barangs', 'kategoris', 'nextNoNota'));
    }

    /**
     * Proses Checkout Kasir dengan pemotongan stok FEFO otomatis
     */
    public function checkout(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.qty' => 'required|integer|min:1',
            'metode_bayar' => 'required|in:tunai,qris,transfer,kasbon',
            'jumlah_bayar' => 'required|numeric|min:0',
            'nama_pelanggan' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
        ]);

        try {
            $penjualan = DB::transaction(function () use ($validated, $userId) {
                $noNota = Penjualan::generateNoNota($userId);
                $totalBelanja = 0;
                $totalModal = 0;
                $itemRincian = [];

                // 1. Validasi kepemilikan toko & potong stok tiap barang dengan FEFO
                foreach ($validated['items'] as $item) {
                    $barang = Barang::where('user_id', $userId)->findOrFail($item['barang_id']);
                    $qtyDibutuhkan = (int) $item['qty'];

                    // Potong stok FEFO
                    $alokasiBatches = $barang->potongStokFefo($qtyDibutuhkan);

                    foreach ($alokasiBatches as $alokasi) {
                        $subtotalJual = $alokasi['qty'] * $barang->harga_jual;
                        $subtotalModal = $alokasi['qty'] * $alokasi['modal_per_unit'];
                        $subtotalUntung = $subtotalJual - $subtotalModal;

                        $totalBelanja += $subtotalJual;
                        $totalModal += $subtotalModal;

                        $itemRincian[] = [
                            'barang_id' => $barang->id,
                            'batch_id' => $alokasi['batch_id'],
                            'qty' => $alokasi['qty'],
                            'harga_jual' => $barang->harga_jual,
                            'modal_per_unit' => $alokasi['modal_per_unit'],
                            'subtotal_jual' => $subtotalJual,
                            'subtotal_modal' => $subtotalModal,
                            'subtotal_untung' => $subtotalUntung,
                        ];
                    }
                }

                $jumlahBayar = (float) $validated['jumlah_bayar'];
                $metode = $validated['metode_bayar'];

                if ($metode === 'kasbon') {
                    $statusBayar = 'belum_lunas';
                    $kembalian = 0;
                } else {
                    $statusBayar = 'lunas';
                    $kembalian = max(0, $jumlahBayar - $totalBelanja);
                }

                $totalKeuntungan = $totalBelanja - $totalModal;

                // 2. Simpan master penjualan terikat pada user_id toko
                $penjualan = Penjualan::create([
                    'user_id' => $userId,
                    'no_nota' => $noNota,
                    'tgl_transaksi' => now(),
                    'total_belanja' => $totalBelanja,
                    'total_modal' => $totalModal,
                    'total_keuntungan' => $totalKeuntungan,
                    'metode_bayar' => $metode,
                    'jumlah_bayar' => $jumlahBayar,
                    'kembalian' => $kembalian,
                    'nama_pelanggan' => $validated['nama_pelanggan'] ?? null,
                    'status_pembayaran' => $statusBayar,
                    'status_transaksi' => 'selesai',
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                // 3. Simpan item-item penjualan
                foreach ($itemRincian as $rincian) {
                    $rincian['penjualan_id'] = $penjualan->id;
                    PenjualanItem::create($rincian);
                }

                return $penjualan;
            });

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil!',
                    'nota_url' => route('penjualan.show', $penjualan->id),
                    'penjualan' => $penjualan,
                ]);
            }

            return redirect()->route('penjualan.show', $penjualan->id)->with('success', 'Transaksi berhasil disimpan!');

        } catch (\Exception $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Riwayat Transaksi & Nota
     */
    public function history(Request $request)
    {
        $userId = Auth::id();
        $query = Penjualan::where('user_id', $userId)->with(['items.barang']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_nota', 'LIKE', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('metode') && $request->metode !== 'Semua') {
            $query->where('metode_bayar', $request->metode);
        }

        if ($request->filled('status_transaksi') && $request->status_transaksi !== 'Semua') {
            $query->where('status_transaksi', $request->status_transaksi);
        }

        if ($request->filled('tgl_mulai')) {
            $query->whereDate('tgl_transaksi', '>=', $request->tgl_mulai);
        }

        if ($request->filled('tgl_akhir')) {
            $query->whereDate('tgl_transaksi', '<=', $request->tgl_akhir);
        }

        $penjualans = $query->orderBy('tgl_transaksi', 'desc')->paginate(15)->withQueryString();

        return view('penjualan.history', compact('penjualans'));
    }

    /**
     * Cetak Nota & Detail Transaksi
     */
    public function show(Penjualan $penjualan)
    {
        $userId = Auth::id();
        if ($penjualan->user_id && $penjualan->user_id !== $userId) {
            abort(403, 'Akses ditolak.');
        }

        $penjualan->load(['items.barang', 'items.batch', 'user']);
        return view('penjualan.show', compact('penjualan'));
    }

    /**
     * Batalkan Transaksi (Kembalikan stok batch yang dipotong)
     */
    public function cancel(Request $request, Penjualan $penjualan)
    {
        $userId = Auth::id();
        if ($penjualan->user_id && $penjualan->user_id !== $userId) {
            abort(403, 'Akses ditolak.');
        }

        if ($penjualan->status_transaksi === 'batal') {
            return redirect()->back()->with('error', 'Transaksi ini sudah dibatalkan sebelumnya!');
        }

        DB::transaction(function () use ($penjualan) {
            // Kembalikan sisa stok ke batch semula
            foreach ($penjualan->items as $item) {
                if ($item->batch_id) {
                    $batch = Batch::find($item->batch_id);
                    if ($batch) {
                        $batch->increment('qty_sisa', $item->qty);
                    }
                }
                // Hitung ulang total stok barang
                if ($item->barang) {
                    $item->barang->recalculateStokTotal();
                }
            }

            $penjualan->update([
                'status_transaksi' => 'batal',
                'catatan' => ($penjualan->catatan ? $penjualan->catatan . ' | ' : '') . 'Dibatalkan pada ' . now()->translatedFormat('d M Y H:i'),
            ]);
        });

        return redirect()->back()->with('success', "Transaksi {$penjualan->no_nota} berhasil dibatalkan dan stok dikembalikan ke gudang.");
    }

    /**
     * Pelunasan Kasbon
     */
    public function lunasKasbon(Penjualan $penjualan)
    {
        $userId = Auth::id();
        if ($penjualan->user_id && $penjualan->user_id !== $userId) {
            abort(403, 'Akses ditolak.');
        }

        if ($penjualan->metode_bayar !== 'kasbon') {
            return redirect()->back()->with('error', 'Transaksi ini bukan kasbon!');
        }

        $penjualan->update([
            'status_pembayaran' => 'lunas',
            'jumlah_bayar' => $penjualan->total_belanja,
            'catatan' => ($penjualan->catatan ? $penjualan->catatan . ' | ' : '') . 'Dilunasi pada ' . now()->translatedFormat('d M Y H:i'),
        ]);

        return redirect()->back()->with('success', "Kasbon nota {$penjualan->no_nota} telah ditandai LUNAS!");
    }
}
