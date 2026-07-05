<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'judul',
        'penulis',
        'kategori_id',
        'tahun_terbit',
        'stok',
        'harga',
    ];

    /**
     * Relasi: buku dimiliki oleh satu kategori.
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR
    |--------------------------------------------------------------------------
    */

    /**
     * Accessor: badge HTML berdasarkan jumlah stok.
     * Akses lewat: $buku->status_stok_badge
     */
    public function getStatusStokBadgeAttribute(): string
    {
        $stok = $this->stok;

        if ($stok == 0) {
            return '<span class="badge bg-danger">Habis</span>';
        } elseif ($stok >= 1 && $stok <= 5) {
            return '<span class="badge bg-warning">Menipis</span>';
        } elseif ($stok >= 6 && $stok <= 15) {
            return '<span class="badge bg-info">Sedang</span>';
        } else {
            return '<span class="badge bg-success">Aman</span>';
        }
    }

    /**
     * Accessor: label berdasarkan tahun terbit.
     * Akses lewat: $buku->tahun_label
     */
    public function getTahunLabelAttribute(): string
    {
        return $this->tahun_terbit >= 2024 ? 'Buku Baru' : 'Buku Lama';
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPE
    |--------------------------------------------------------------------------
    */

    /**
     * Scope: buku dengan stok kurang dari 5.
     * Dipakai: Buku::stokMenipis()->get()
     */
    public function scopeStokMenipis($query)
    {
        return $query->where('stok', '<', 5);
    }

    /**
     * Scope: buku dengan harga di antara $min dan $max.
     * Dipakai: Buku::hargaRange(10000, 50000)->get()
     */
    public function scopeHargaRange($query, $min, $max)
    {
        return $query->whereBetween('harga', [$min, $max]);
    }

    /**
     * Scope: buku dengan tahun terbit >= 2024.
     * Dipakai: Buku::terbaru()->get()
     */
    public function scopeTerbaru($query)
    {
        return $query->where('tahun_terbit', '>=', 2024);
    }
}
