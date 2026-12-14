<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah data toko pada users
        Schema::table('users', function (Blueprint $table) {
            $table->string('nama_toko', 100)->nullable()->after('name');
            $table->string('alamat_toko', 200)->nullable()->after('nama_toko');
            $table->string('no_hp', 30)->nullable()->after('alamat_toko');
        });

        // 2. Tambah user_id dan is_active ke barangs
        Schema::table('barangs', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_active')->default(true)->after('keterangan');
        });

        // 3. Tambah user_id ke penjualans
        Schema::table('penjualans', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
        });

        // 4. Tambah user_id ke stok_keluars
        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
        });

        // 5. Tambah user_id ke restock_logs
        Schema::table('restock_logs', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
        });

        // Migrasi data lama: kaitkan data lama ke user pertama/kedua yang ada
        $firstUserId = DB::table('users')->where('id', 2)->value('id') ?? DB::table('users')->min('id');
        if ($firstUserId) {
            DB::table('barangs')->whereNull('user_id')->update(['user_id' => $firstUserId]);
            DB::table('penjualans')->whereNull('user_id')->update(['user_id' => $firstUserId]);
            DB::table('stok_keluars')->whereNull('user_id')->update(['user_id' => $firstUserId]);
            DB::table('restock_logs')->whereNull('user_id')->update(['user_id' => $firstUserId]);
        }

        // Set nama_toko default bagi user yang sudah ada
        $users = DB::table('users')->get();
        foreach ($users as $u) {
            DB::table('users')->where('id', $u->id)->update([
                'nama_toko' => 'Toko ' . $u->name,
                'alamat_toko' => 'Jl. Raya Utama No. 88',
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('restock_logs', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('stok_keluars', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('penjualans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('barangs', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'is_active']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nama_toko', 'alamat_toko', 'no_hp']);
        });
    }
};
