<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Barang
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama', 150);
            $table->string('kategori', 50)->default('Sembako');
            $table->string('satuan_beli', 30)->default('Dus');
            $table->string('satuan_jual', 30)->default('Bungkus');
            $table->integer('konversi_qty')->default(1); // 1 satuan_beli = X satuan_jual
            $table->decimal('harga_jual', 12, 2)->default(0); // harga jual eceran per satuan_jual
            $table->decimal('average_cost', 12, 2)->default(0); // WAC modal per satuan_jual
            $table->integer('stok_total')->default(0); // Total sisa stok (satuan_jual)
            $table->integer('min_stok')->default(10); // Batas warning stok menipis
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 2. Batch Stok (FEFO)
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
            $table->string('no_batch', 50);
            $table->date('tgl_masuk');
            $table->date('tgl_expired')->nullable();
            $table->integer('qty_masuk'); // dalam satuan_jual
            $table->integer('qty_sisa'); // dalam satuan_jual
            $table->decimal('harga_beli_per_satuan', 12, 2); // modal per satuan_jual pada batch ini
            $table->timestamps();
        });

        // 3. Penjualan / Transaksi POS
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->string('no_nota', 50)->unique();
            $table->dateTime('tgl_transaksi');
            $table->decimal('total_belanja', 12, 2)->default(0);
            $table->decimal('total_modal', 12, 2)->default(0);
            $table->decimal('total_keuntungan', 12, 2)->default(0);
            $table->string('metode_bayar', 20)->default('tunai'); // tunai, qris, transfer, kasbon
            $table->decimal('jumlah_bayar', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->string('nama_pelanggan', 100)->nullable();
            $table->string('status_pembayaran', 20)->default('lunas'); // lunas, belum_lunas
            $table->string('status_transaksi', 20)->default('selesai'); // selesai, batal
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 4. Rincian Item Penjualan
        Schema::create('penjualan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penjualan_id')->constrained('penjualans')->onDelete('cascade');
            $table->foreignId('barang_id')->constrained('barangs');
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->integer('qty'); // dalam satuan_jual
            $table->decimal('harga_jual', 12, 2);
            $table->decimal('modal_per_unit', 12, 2);
            $table->decimal('subtotal_jual', 12, 2);
            $table->decimal('subtotal_modal', 12, 2);
            $table->decimal('subtotal_untung', 12, 2);
            $table->timestamps();
        });

        // 5. Stok Keluar Lainnya (Pencatatan Kerugian / Dipakai Sendiri)
        Schema::create('stok_keluars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs');
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->dateTime('tgl_keluar');
            $table->integer('qty'); // dalam satuan_jual
            $table->string('tipe_keluar', 30); // rusak, expired, dipakai_sendiri, hilang, lainnya
            $table->decimal('modal_per_unit', 12, 2);
            $table->decimal('total_kerugian', 12, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 6. Log Restock
        Schema::create('restock_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs');
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->dateTime('tgl_restock');
            $table->integer('qty_beli'); // jumlah satuan_beli
            $table->string('satuan_beli', 30);
            $table->integer('total_qty_diterima'); // dalam satuan_jual
            $table->decimal('total_harga_beli', 12, 2);
            $table->decimal('harga_beli_per_satuan', 12, 2);
            $table->integer('old_stok');
            $table->decimal('old_avg_cost', 12, 2);
            $table->integer('new_stok');
            $table->decimal('new_avg_cost', 12, 2);
            $table->date('tgl_expired')->nullable();
            $table->string('supplier', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restock_logs');
        Schema::dropIfExists('stok_keluars');
        Schema::dropIfExists('penjualan_items');
        Schema::dropIfExists('penjualans');
        Schema::dropIfExists('batches');
        Schema::dropIfExists('barangs');
    }
};
