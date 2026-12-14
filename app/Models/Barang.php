<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Barang extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'harga_jual' => 'float',
        'average_cost' => 'float',
        'konversi_qty' => 'integer',
        'stok_total' => 'integer',
        'min_stok' => 'integer',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    public function activeBatches()
    {
        return $this->hasMany(Batch::class)
            ->where('qty_sisa', '>', 0)
            ->orderByRaw('CASE WHEN tgl_expired IS NULL THEN 1 ELSE 0 END, tgl_expired ASC, id ASC');
    }

    public function penjualanItems()
    {
        return $this->hasMany(PenjualanItem::class);
    }

    public function stokKeluars()
    {
        return $this->hasMany(StokKeluar::class);
    }

    public function restockLogs()
    {
        return $this->hasMany(RestockLog::class);
    }

    /**
     * Hitung ulang total sisa stok dari seluruh batch aktif
     */
    public function recalculateStokTotal()
    {
        $total = $this->batches()->sum('qty_sisa');
        $this->update(['stok_total' => $total]);
        return $total;
    }

    /**
     * Eksekusi Restock menggunakan formula Weighted Average Cost (WAC)
<<<<<<< HEAD
     * dan catat batch baru untuk antrian FEFO.
     * $modeInput: 'grosir' (dikalikan konversi_qty) atau 'eceran' (langsung satuan jual).
     */
    public function executeRestock(int $qtyBeli, float $totalHargaBeli, ?string $tglExpired = null, ?string $supplier = null, string $modeInput = 'grosir')
    {
        return DB::transaction(function () use ($qtyBeli, $totalHargaBeli, $tglExpired, $supplier, $modeInput) {
            $isEceran = $modeInput === 'eceran';
            $qtyDiterima = $isEceran ? $qtyBeli : ($qtyBeli * $this->konversi_qty);
            $satuanDicatat = $isEceran ? $this->satuan_jual : $this->satuan_beli;
=======
     * dan catat batch baru untuk antrian FEFO
     */
    public function executeRestock(int $qtyBeli, float $totalHargaBeli, ?string $tglExpired = null, ?string $supplier = null)
    {
        return DB::transaction(function () use ($qtyBeli, $totalHargaBeli, $tglExpired, $supplier) {
            $qtyDiterima = $qtyBeli * $this->konversi_qty;
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
            $modalPerSatuanJual = $qtyDiterima > 0 ? ($totalHargaBeli / $qtyDiterima) : 0;

            $oldStok = $this->batches()->sum('qty_sisa');
            $oldAvgCost = (float) $this->average_cost;

            // WAC Formula:
            // new_average_cost = ((old_stok * old_avg_cost) + total_harga_beli) / (old_stok + qty_diterima)
            $totalNilaiLama = $oldStok * $oldAvgCost;
            $totalNilaiBaru = $totalHargaBeli;
            $totalQtyBaru = $oldStok + $qtyDiterima;

            $newAvgCost = $totalQtyBaru > 0 
                ? (($totalNilaiLama + $totalNilaiBaru) / $totalQtyBaru) 
                : $modalPerSatuanJual;

            // Buat batch baru
            $noBatch = 'BCH-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
            $batch = $this->batches()->create([
                'no_batch' => $noBatch,
                'tgl_masuk' => now()->toDateString(),
                'tgl_expired' => $tglExpired,
                'qty_masuk' => $qtyDiterima,
                'qty_sisa' => $qtyDiterima,
                'harga_beli_per_satuan' => $modalPerSatuanJual,
            ]);

            // Update barang
            $this->average_cost = round($newAvgCost, 2);
            $this->stok_total = $totalQtyBaru;
            $this->save();

            // Catat ke Log Restock
            $log = $this->restockLogs()->create([
                'user_id' => $this->user_id,
                'batch_id' => $batch->id,
                'tgl_restock' => now(),
                'qty_beli' => $qtyBeli,
<<<<<<< HEAD
                'satuan_beli' => $satuanDicatat,
=======
                'satuan_beli' => $this->satuan_beli,
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
                'total_qty_diterima' => $qtyDiterima,
                'total_harga_beli' => $totalHargaBeli,
                'harga_beli_per_satuan' => round($modalPerSatuanJual, 2),
                'old_stok' => $oldStok,
                'old_avg_cost' => $oldAvgCost,
                'new_stok' => $totalQtyBaru,
                'new_avg_cost' => round($newAvgCost, 2),
                'tgl_expired' => $tglExpired,
                'supplier' => $supplier,
            ]);

            return [
                'batch' => $batch,
                'log' => $log,
                'new_stok' => $totalQtyBaru,
                'new_avg_cost' => round($newAvgCost, 2),
            ];
        });
    }

    /**
     * Potong stok berdasarkan prinsip FEFO (First Expired, First Out)
     * Mengembalikan list alokasi batch: [['batch' => $batch, 'qty' => $qtyDipakai, 'modal' => $modalPerUnit]]
     */
    public function potongStokFefo(int $qtyDibutuhkan): array
    {
        $alokasi = [];
        $sisaKebutuhan = $qtyDibutuhkan;

        $batches = $this->activeBatches()->lockForUpdate()->get();

        foreach ($batches as $batch) {
            if ($sisaKebutuhan <= 0) break;

            $ambil = min($batch->qty_sisa, $sisaKebutuhan);
            $batch->qty_sisa -= $ambil;
            $batch->save();

            $alokasi[] = [
                'batch' => $batch,
                'batch_id' => $batch->id,
                'qty' => $ambil,
                'modal_per_unit' => (float) $batch->harga_beli_per_satuan,
            ];

            $sisaKebutuhan -= $ambil;
        }

        if ($sisaKebutuhan > 0) {
            throw new \Exception("Stok {$this->nama} tidak mencukupi! Kurang {$sisaKebutuhan} {$this->satuan_jual}.");
        }

        $this->recalculateStokTotal();

        return $alokasi;
    }
}
