<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenjualanItem extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'qty' => 'integer',
        'harga_jual' => 'float',
        'modal_per_unit' => 'float',
        'subtotal_jual' => 'float',
        'subtotal_modal' => 'float',
        'subtotal_untung' => 'float',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
