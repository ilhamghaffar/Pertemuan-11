@extends('layouts.app')

@section('title', 'Hasil Pencarian Kategori')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">Kategori</a></li>
            <li class="breadcrumb-item active" aria-current="page">Hasil Pencarian</li>
        </ol>
    </nav>

    <h2 class="fw-bold mb-1">Hasil Pencarian Kategori</h2>
    <p class="text-muted mb-4">
        Kata kunci: <span class="badge bg-warning text-dark">{{ $keyword }}</span>
        &mdash; {{ count($hasil) }} kategori ditemukan
    </p>

    @if (count($hasil) > 0)
        <div class="row g-4">
            @foreach ($hasil as $kategori)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">
                                {!! preg_replace(
                                    '/(' . preg_quote($keyword, '/') . ')/i',
                                    '<mark>$1</mark>',
                                    e($kategori['nama'])
                                ) !!}
                            </h5>
                            <p class="card-text text-muted">
                                {!! preg_replace(
                                    '/(' . preg_quote($keyword, '/') . ')/i',
                                    '<mark>$1</mark>',
                                    e($kategori['deskripsi'])
                                ) !!}
                            </p>
                            <span class="badge bg-info text-dark mb-3 align-self-start">
                                {{ $kategori['jumlah_buku'] }} Buku
                            </span>
                            <a href="{{ route('kategori.show', $kategori['id']) }}" class="btn btn-outline-primary mt-auto">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">
            Tidak ada kategori yang cocok dengan kata kunci "<strong>{{ $keyword }}</strong>".
        </div>
    @endif

    <a href="{{ route('kategori.index') }}" class="btn btn-secondary mt-4">&larr; Kembali ke Kategori</a>
@endsection
