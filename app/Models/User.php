<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nama_toko',
        'alamat_toko',
        'no_hp',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }

    public function stokKeluars()
    {
        return $this->hasMany(StokKeluar::class);
    }

    public function restockLogs()
    {
        return $this->hasMany(RestockLog::class);
    }

    public function getDisplayNameTokoAttribute(): string
    {
        return $this->nama_toko ?: 'Toko ' . $this->name;
    }
}
