@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">📊 Dashboard Perpustakaan</h2>

    {{-- ================= STATISTIK BUKU ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Total Buku</h6>
                    <h2>{{ $totalBuku }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Buku Tersedia</h6>
                    <h2>{{ $bukuTersedia }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Buku Habis</h6>
                    <h2>{{ $bukuHabis }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= STATISTIK ANGGOTA ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-info shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Jumlah Anggota</h6>
                    <h2>{{ $totalAnggota }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-dark bg-warning shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Anggota Aktif</h6>
                    <h2>{{ $anggotaAktif }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-secondary shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Anggota Nonaktif</h6>
                    <h2>{{ $anggotaNonaktif }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- ================= 5 BUKU TERBARU ================= --}}
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">📚 5 Buku Terbaru</div>
                <div class="card-body">
                    @forelse($bukuTerbaru as $buku)
                        <x-buku-card :buku="$buku" :show-actions="false" />
                        @if(!$loop->last) <hr> @endif
                    @empty
                        <p class="text-muted mb-0">Belum ada data buku.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ================= 5 ANGGOTA TERBARU ================= --}}
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">🧑‍🤝‍🧑 5 Anggota Terbaru</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($anggotaTerbaru as $anggota)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $anggota->nama }}
                                <span class="badge {{ $anggota->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($anggota->status) }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada data anggota.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= TAUTAN CEPAT ================= --}}
    <div class="card shadow-sm mt-4">
        <div class="card-header fw-bold">⚡ Tautan Cepat</div>
        <div class="card-body d-flex flex-wrap gap-2">
            <a href="{{ route('buku.index') }}" class="btn btn-outline-primary">Daftar Buku</a>
            <a href="{{ route('buku.create') }}" class="btn btn-outline-success">Tambah Buku</a>
            <a href="{{ route('anggota.index') }}" class="btn btn-outline-info">Daftar Anggota</a>
            <a href="{{ route('anggota.create') }}" class="btn btn-outline-warning">Tambah Anggota</a>
            <a href="{{ route('buku.search') }}" class="btn btn-outline-dark">Pencarian Lanjutan</a>
        </div>
    </div>
</div>
@endsection
