<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = [
        'kode',
        'nama',
        'email',
        'telepon',
        'alamat',
        'status',
        'jenis_kelamin',
        'tanggal_lahir',
    ];

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR
    |--------------------------------------------------------------------------
    */

    /**
     * Accessor: badge HTML berdasarkan status anggota.
     * Akses lewat: $anggota->status_badge
     *
     * Catatan: disamakan dengan nilai status "Aktif" / "Nonaktif" / "Non-Aktif"
     * supaya cocok dengan data yang sudah pernah dipakai di tugas view sebelumnya.
     */
    public function getStatusBadgeAttribute(): string
    {
        $status = strtolower(str_replace('-', '', $this->status ?? ''));

        if ($status === 'aktif') {
            return '<span class="badge bg-success">Aktif</span>';
        }

        return '<span class="badge bg-secondary">Nonaktif</span>';
    }

    /**
     * Accessor: kategori usia berdasarkan tanggal_lahir.
     * Akses lewat: $anggota->kategori_usia
     */
    public function getKategoriUsiaAttribute(): string
    {
        if (empty($this->tanggal_lahir)) {
            return '-';
        }

        $umur = Carbon::parse($this->tanggal_lahir)->age;

        if ($umur < 20) {
            return 'Remaja';
        } elseif ($umur >= 20 && $umur <= 50) {
            return 'Dewasa';
        } else {
            return 'Senior';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPE
    |--------------------------------------------------------------------------
    */

    /**
     * Scope: filter anggota berdasarkan jenis kelamin.
     * Dipakai: Anggota::jenisKelamin('L')->get()
     */
    public function scopeJenisKelamin($query, $jk)
    {
        return $query->where('jenis_kelamin', $jk);
    }

    /**
     * Scope: filter anggota yang terdaftar (created_at) di bulan ini.
     * Dipakai: Anggota::terdaftarBulanIni()->get()
     */
    public function scopeTerdaftarBulanIni($query)
    {
        return $query->whereMonth('created_at', now()->month)
                     ->whereYear('created_at', now()->year);
    }
}
