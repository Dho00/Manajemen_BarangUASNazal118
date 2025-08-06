<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom 'stok' dan 'gambar' ke tabel 'barangs'.
     */
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->integer('stok')->after('harga');
            $table->string('gambar')->nullable()->after('stok');
        });
    }

    /**
     * Hapus kembali kolom yang ditambahkan jika rollback.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['stok', 'gambar']);
        });
    }
};
