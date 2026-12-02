<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_transaksi' => 'datetime',
        'total_belanja' => 'float',
        'total_modal' => 'float',
        'total_keuntungan' => 'float',
        'jumlah_bayar' => 'float',
        'kembalian' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(PenjualanItem::class);
    }

    public static function generateNoNota(?int $userId = null): string
    {
        $userId = $userId ?: (auth()->id() ?: 1);
        $prefix = 'GK-' . $userId . '-' . date('Ymd');
        $lastOrder = self::where('no_nota', 'LIKE', $prefix . '-%')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->no_nota, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "{$prefix}-{$nextNumber}";
    }
}
