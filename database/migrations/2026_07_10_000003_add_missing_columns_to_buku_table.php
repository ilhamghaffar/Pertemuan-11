<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration ini AMAN (idempotent): hanya berjalan jika tabel 'buku' sudah ada,
// dan hanya menambah kolom yang belum ada.
// Kolom ini dibutuhkan untuk accessor & scope pada Model Buku.

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('buku')) {
            Schema::table('buku', function (Blueprint $table) {
                if (!Schema::hasColumn('buku', 'kategori_id')) {
                    $table->unsignedBigInteger('kategori_id')->nullable();
                }
                if (!Schema::hasColumn('buku', 'stok')) {
                    $table->integer('stok')->default(0);
                }
                if (!Schema::hasColumn('buku', 'harga')) {
                    $table->decimal('harga', 12, 2)->default(0);
                }
                if (!Schema::hasColumn('buku', 'tahun_terbit')) {
                    $table->year('tahun_terbit')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('buku')) {
            Schema::table('buku', function (Blueprint $table) {
                foreach (['kategori_id', 'stok', 'harga', 'tahun_terbit'] as $kolom) {
                    if (Schema::hasColumn('buku', $kolom)) {
                        $table->dropColumn($kolom);
                    }
                }
            });
        }
    }
};
