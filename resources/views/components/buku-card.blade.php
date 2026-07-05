@props(['buku', 'showActions' => true])

<div class="card h-100 shadow-sm buku-card">
    <div class="d-flex justify-content-center align-items-center bg-light" style="height: 140px;">
        {{-- Cover berupa ikon karena tidak ada file gambar --}}
        <i class="bi bi-book" style="font-size: 3rem; color: #6c757d;"></i>
    </div>

    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-1">
            <h5 class="card-title mb-0">{{ $buku->judul }}</h5>
            <span class="badge bg-{{ $statusColor() }}">
                {{ $status() }}
            </span>
        </div>

        <p class="card-subtitle text-muted mb-2">oleh {{ $buku->pengarang }}</p>

        <div class="mb-2">
            <span class="badge bg-info text-dark">{{ $buku->kategori }}</span>
            @if(!empty($buku->tahun))
                <span class="badge bg-light text-dark border">{{ $buku->tahun }}</span>
            @endif
        </div>

        <ul class="list-unstyled small text-muted mb-3">
            <li><strong>Harga:</strong> Rp {{ number_format($buku->harga, 0, ',', '.') }}</li>
            <li><strong>Stok:</strong> {{ $buku->stok }}</li>
            @if(!empty($buku->penerbit))
                <li><strong>Penerbit:</strong> {{ $buku->penerbit }}</li>
            @endif
        </ul>

        @if($showActions)
            <div class="mt-auto d-flex gap-2">
                <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-sm btn-outline-primary flex-fill">
                    Detail
                </a>
                <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-outline-warning flex-fill">
                    Edit
                </a>
            </div>
        @endif
    </div>
</div>
