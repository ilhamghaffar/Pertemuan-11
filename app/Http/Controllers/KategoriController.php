<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Data master kategori beserta buku-bukunya.
     * Dalam kasus nyata, data ini berasal dari database (Model Kategori & Buku).
     */
    private function dataKategori()
    {
        return [
            1 => [
                'id' => 1,
                'nama' => 'Programming',
                'deskripsi' => 'Buku pemrograman dan coding',
                'jumlah_buku' => 25,
                'buku' => [
                    ['judul' => 'Belajar Laravel 11', 'penulis' => 'Andi Nugroho', 'tahun' => 2024],
                    ['judul' => 'PHP untuk Pemula', 'penulis' => 'Sri Wahyuni', 'tahun' => 2022],
                    ['judul' => 'Clean Code', 'penulis' => 'Robert C. Martin', 'tahun' => 2019],
                    ['judul' => 'JavaScript Modern', 'penulis' => 'Budi Raharjo', 'tahun' => 2023],
                ],
            ],
            2 => [
                'id' => 2,
                'nama' => 'Novel',
                'deskripsi' => 'Kumpulan novel fiksi dan non-fiksi',
                'jumlah_buku' => 40,
                'buku' => [
                    ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun' => 2005],
                    ['judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'tahun' => 1980],
                    ['judul' => 'Negeri 5 Menara', 'penulis' => 'Ahmad Fuadi', 'tahun' => 2009],
                ],
            ],
            3 => [
                'id' => 3,
                'nama' => 'Sejarah',
                'deskripsi' => 'Buku-buku sejarah dunia dan nasional',
                'jumlah_buku' => 18,
                'buku' => [
                    ['judul' => 'Sejarah Indonesia Modern', 'penulis' => 'M.C. Ricklefs', 'tahun' => 2008],
                    ['judul' => 'Sapiens', 'penulis' => 'Yuval Noah Harari', 'tahun' => 2011],
                ],
            ],
            4 => [
                'id' => 4,
                'nama' => 'Agama',
                'deskripsi' => 'Buku keagamaan dan spiritual',
                'jumlah_buku' => 30,
                'buku' => [
                    ['judul' => 'Fiqih Sunnah', 'penulis' => 'Sayyid Sabiq', 'tahun' => 1990],
                    ['judul' => 'Tafsir Al-Misbah', 'penulis' => 'M. Quraish Shihab', 'tahun' => 2000],
                    ['judul' => 'Ihya Ulumuddin', 'penulis' => 'Imam Al-Ghazali', 'tahun' => 1100],
                ],
            ],
            5 => [
                'id' => 5,
                'nama' => 'Ekonomi',
                'deskripsi' => 'Buku ekonomi, bisnis, dan keuangan',
                'jumlah_buku' => 15,
                'buku' => [
                    ['judul' => 'Rich Dad Poor Dad', 'penulis' => 'Robert Kiyosaki', 'tahun' => 1997],
                    ['judul' => 'Pengantar Ekonomi Mikro', 'penulis' => 'N. Gregory Mankiw', 'tahun' => 2015],
                ],
            ],
        ];
    }

    /**
     * Daftar semua kategori.
     */
    public function index()
    {
        $kategori_list = array_values($this->dataKategori());

        return view('kategori.index', compact('kategori_list'));
    }

    /**
     * Detail kategori beserta daftar buku di dalamnya.
     */
    public function show($id)
    {
        $semuaKategori = $this->dataKategori();

        if (!isset($semuaKategori[$id])) {
            abort(404, 'Kategori tidak ditemukan');
        }

        $kategori = $semuaKategori[$id];
        $buku_list = $kategori['buku'];

        return view('kategori.show', compact('kategori', 'buku_list'));
    }

    /**
     * Cari kategori berdasarkan keyword (nama atau deskripsi).
     */
    public function search($keyword)
    {
        $semuaKategori = array_values($this->dataKategori());

        $hasil = array_filter($semuaKategori, function ($kategori) use ($keyword) {
            return stripos($kategori['nama'], $keyword) !== false
                || stripos($kategori['deskripsi'], $keyword) !== false;
        });

        $hasil = array_values($hasil);

        return view('kategori.search', [
            'keyword' => $keyword,
            'hasil' => $hasil,
        ]);
    }
}
