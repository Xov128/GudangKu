<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Mulai bersih dari 0: hanya membuat 1 akun bawaan untuk login pertama kali.
     * Semua tabel barang, stok, dan transaksi berawal dari 0 data.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gudangku.com'],
            [
                'name' => 'Pemilik Toko',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
