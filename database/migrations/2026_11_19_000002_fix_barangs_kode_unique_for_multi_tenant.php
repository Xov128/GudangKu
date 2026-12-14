<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        try {
            Schema::table('barangs', function (Blueprint $table) {
                $table->dropUnique('barangs_kode_unique');
            });
        } catch (\Throwable $e) {
            // Ignore if already dropped
        }

        try {
            Schema::table('barangs', function (Blueprint $table) {
                $table->unique(['user_id', 'kode'], 'barangs_user_id_kode_unique');
            });
        } catch (\Throwable $e) {
            // Ignore if already created
        }
    }

    public function down(): void
    {
        try {
            Schema::table('barangs', function (Blueprint $table) {
                $table->dropUnique('barangs_user_id_kode_unique');
                $table->unique('kode', 'barangs_kode_unique');
            });
        } catch (\Throwable $e) {
            // Ignore
        }
    }
};
