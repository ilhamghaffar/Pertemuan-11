<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration ini HANYA membuat tabel 'buku' jika BELUM ADA sama sekali.
// Kalau tabel 'buku' Anda sudah dibuat di pertemuan sebelumnya, migration ini
// akan otomatis dilewati (skip) dan tidak menimpa data yang sudah ada.

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('buku')) {
            Schema::create('buku', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('penulis')->nullable();
                $table->unsignedBigInteger('kategori_id')->nullable();
                $table->year('tahun_terbit')->nullable();
                $table->integer('stok')->default(0);
                $table->decimal('harga', 12, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
