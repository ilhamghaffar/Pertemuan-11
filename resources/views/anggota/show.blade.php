@extends('layouts.app')

@section('title', 'Detail Anggota - ' . $anggota['nama'])

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('anggota.index') }}">Daftar Anggota</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $anggota['nama'] }}</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Detail Anggota</h4>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th style="width: 180px;">Kode Anggota</th>
                            <td>: {{ $anggota['kode'] }}</td>
                        </tr>
                        <tr>
                            <th>Nama Lengkap</th>
                            <td>: {{ $anggota['nama'] }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>: {{ $anggota['email'] }}</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>: {{ $anggota['telepon'] }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>: {{ $anggota['alamat'] }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>:
                                @if ($anggota['status'] === 'Aktif')
                                    <span class="badge bg-success">{{ $anggota['status'] }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $anggota['status'] }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('anggota.index') }}" class="btn btn-secondary">
                        &larr; Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
