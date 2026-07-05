@extends('layouts.app')

@section('title', 'Daftar Kategori Buku')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Daftar Kategori Buku</h2>

        <form action="{{ url('/kategori/search') }}" method="GET" class="d-none" id="dummy"></form>
        <form onsubmit="event.preventDefault(); window.location.href = '{{ url('/kategori/search') }}/' + document.getElementById('keyword').value;" class="d-flex" role="search">
            <input type="text" id="keyword" class="form-control me-2" placeholder="Cari kategori...">
            <button class="btn btn-primary" type="submit">Cari</button>
        </form>
    </div>

    <div class="row g-4">
        @forelse ($kategori_list as $kategori)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $kategori['nama'] }}</h5>
                        <p class="card-text text-muted">{{ $kategori['deskripsi'] }}</p>
                        <span class="badge bg-info text-dark mb-3 align-self-start">
                            {{ $kategori['jumlah_buku'] }} Buku
                        </span>
                        <a href="{{ route('kategori.show', $kategori['id']) }}" class="btn btn-outline-primary mt-auto">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada kategori.</p>
        @endforelse
    </div>
@endsection
