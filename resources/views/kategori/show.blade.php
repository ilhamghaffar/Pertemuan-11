@extends('layouts.app')

@section('title', 'Detail Kategori - ' . $kategori['nama'])

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">Kategori</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $kategori['nama'] }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3 class="fw-bold">{{ $kategori['nama'] }}</h3>
            <p class="text-muted mb-2">{{ $kategori['deskripsi'] }}</p>
            <span class="badge bg-info text-dark">{{ $kategori['jumlah_buku'] }} Buku Terdaftar</span>
        </div>
    </div>

    <h5 class="fw-bold mb-3">Daftar Buku dalam Kategori Ini</h5>
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Tahun Terbit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku_list as $index => $buku)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $buku['judul'] }}</td>
                                <td>{{ $buku['penulis'] }}</td>
                                <td>{{ $buku['tahun'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada buku pada kategori ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <a href="{{ route('kategori.index') }}" class="btn btn-secondary mt-4">&larr; Kembali ke Kategori</a>
@endsection
