<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestockLog extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_restock' => 'datetime',
        'qty_beli' => 'integer',
        'total_qty_diterima' => 'integer',
        'total_harga_beli' => 'float',
        'harga_beli_per_satuan' => 'float',
        'old_stok' => 'integer',
        'old_avg_cost' => 'float',
        'new_stok' => 'integer',
        'new_avg_cost' => 'float',
        'tgl_expired' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
