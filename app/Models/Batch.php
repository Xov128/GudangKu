<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Batch extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_masuk' => 'date',
        'tgl_expired' => 'date',
        'qty_masuk' => 'integer',
        'qty_sisa' => 'integer',
        'harga_beli_per_satuan' => 'float',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function penjualanItems()
    {
        return $this->hasMany(PenjualanItem::class);
    }

    public function stokKeluars()
    {
        return $this->hasMany(StokKeluar::class);
    }

    // Status masa expired
    public function getStatusExpiredAttribute(): string
    {
        if (!$this->tgl_expired) {
            return 'Aman (Tanpa Expired)';
        }

        $now = Carbon::now()->startOfDay();
        $exp = Carbon::parse($this->tgl_expired)->startOfDay();
        $diffDays = $now->diffInDays($exp, false);

        if ($diffDays < 0) {
            return 'Expired (' . abs($diffDays) . ' hari lalu)';
        } elseif ($diffDays <= 14) {
            return 'Kritis (' . $diffDays . ' hari lagi)';
        } elseif ($diffDays <= 30) {
            return 'Waspada (' . $diffDays . ' hari lagi)';
        }

        return 'Aman (' . $diffDays . ' hari lagi)';
    }

    public function getExpiredClassAttribute(): string
    {
        if (!$this->tgl_expired) return 'bg-slate-100 text-slate-700';

        $diffDays = Carbon::now()->startOfDay()->diffInDays(Carbon::parse($this->tgl_expired)->startOfDay(), false);

        if ($diffDays < 0) return 'bg-red-100 text-red-800 border-red-300';
        if ($diffDays <= 14) return 'bg-orange-100 text-orange-800 border-orange-300';
        if ($diffDays <= 30) return 'bg-amber-100 text-amber-800 border-amber-300';
        return 'bg-emerald-100 text-emerald-800 border-emerald-300';
    }
}
