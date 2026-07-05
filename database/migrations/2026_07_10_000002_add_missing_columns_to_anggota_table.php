<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration ini dibuat AMAN (idempotent): hanya menambah kolom
// jika tabel 'anggota' sudah ada dan kolomnya belum ada.
// Kolom ini dibutuhkan untuk accessor `kategori_usia` dan scope `jenisKelamin()`.

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('anggota')) {
            Schema::table('anggota', function (Blueprint $table) {
                if (!Schema::hasColumn('anggota', 'jenis_kelamin')) {
                    $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
                }
                if (!Schema::hasColumn('anggota', 'tanggal_lahir')) {
                    $table->date('tanggal_lahir')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('anggota')) {
            Schema::table('anggota', function (Blueprint $table) {
                if (Schema::hasColumn('anggota', 'jenis_kelamin')) {
                    $table->dropColumn('jenis_kelamin');
                }
                if (Schema::hasColumn('anggota', 'tanggal_lahir')) {
                    $table->dropColumn('tanggal_lahir');
                }
            });
        }
    }
};
