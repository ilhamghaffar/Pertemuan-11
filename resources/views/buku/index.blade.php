@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">📚 Daftar Buku</h2>

    {{-- ================= FORM PENCARIAN & FILTER ================= --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('buku.search') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kata Kunci</label>
                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Judul, pengarang, atau penerbit..."
                        value="{{ $filters['keyword'] ?? request('keyword') }}"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori }}"
                                {{ (($filters['kategori'] ?? request('kategori')) == $kategori) ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="">Semua</option>
                        @foreach($tahuns as $tahun)
                            <option value="{{ $tahun }}"
                                {{ (($filters['tahun'] ?? request('tahun')) == $tahun) ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Ketersediaan</label>
                    <select name="ketersediaan" class="form-select">
                        @php $currentKetersediaan = $filters['ketersediaan'] ?? request('ketersediaan'); @endphp
                        <option value="" {{ $currentKetersediaan == '' ? 'selected' : '' }}>Semua</option>
                        <option value="tersedia" {{ $currentKetersediaan == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="habis" {{ $currentKetersediaan == 'habis' ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Cari</button>
                    <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= HASIL / DAFTAR BUKU ================= --}}
    <div class="row g-3">
        @forelse($bukus as $buku)
            <div class="col-md-4 col-lg-3">
                <x-buku-card :buku="$buku" :show-actions="true" />
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Tidak ada buku yang cocok dengan pencarian/filter.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
