<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Menampilkan semua buku (index biasa).
     */
    public function index()
    {
        $bukus     = Buku::latest()->get();
        $kategoris = Buku::select('kategori')->distinct()->pluck('kategori');
        $tahuns    = Buku::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');

        return view('buku.index', compact('bukus', 'kategoris', 'tahuns'));
    }

    /**
     * Pencarian & filter lanjutan buku.
     * Rute: GET /buku/search
     */
    public function search(Request $request)
    {
        $query = Buku::query();

        // Pencarian kata kunci: judul, pengarang, penerbit
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                  ->orWhere('pengarang', 'like', "%{$keyword}%")
                  ->orWhere('penerbit', 'like', "%{$keyword}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter tahun
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        // Filter ketersediaan: semua / tersedia / habis
        if ($request->filled('ketersediaan')) {
            if ($request->ketersediaan === 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($request->ketersediaan === 'habis') {
                $query->where('stok', '<=', 0);
            }
        }

        $bukus = $query->latest()->get();

        // Data untuk dropdown filter, tetap dikirim supaya form tidak reset pilihan
        $kategoris = Buku::select('kategori')->distinct()->pluck('kategori');
        $tahuns    = Buku::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');

        return view('buku.index', compact('bukus', 'kategoris', 'tahuns'))
            ->with('filters', $request->only(['keyword', 'kategori', 'tahun', 'ketersediaan']));
    }

    // method create(), store(), show(), edit(), update(), destroy() tetap seperti sebelumnya...
}
