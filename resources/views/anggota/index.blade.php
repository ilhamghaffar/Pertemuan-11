@extends('layouts.app')

@section('title', 'Daftar Anggota Perpustakaan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Daftar Anggota Perpustakaan</h2>
        <span class="badge bg-primary fs-6">{{ count($anggota_list) }} Anggota</span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode Anggota</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($anggota_list as $index => $anggota)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="fw-semibold">{{ $anggota['kode'] }}</span></td>
                                <td>{{ $anggota['nama'] }}</td>
                                <td>{{ $anggota['email'] }}</td>
                                <td>
                                    @if ($anggota['status'] === 'Aktif')
                                        <span class="badge bg-success">{{ $anggota['status'] }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $anggota['status'] }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('anggota.show', $anggota['id']) }}" class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">Belum ada data anggota.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
