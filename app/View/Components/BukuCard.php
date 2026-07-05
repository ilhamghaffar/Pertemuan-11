<?php

namespace App\View\Components;

use App\Models\Buku;
use Illuminate\View\Component;

class BukuCard extends Component
{
    /**
     * Objek buku yang akan ditampilkan.
     */
    public Buku $buku;

    /**
     * Apakah tombol aksi (Detail, Edit) ditampilkan.
     */
    public bool $showActions;

    public function __construct(Buku $buku, bool $showActions = true)
    {
        $this->buku = $buku;
        $this->showActions = $showActions;
    }

    /**
     * Menentukan status ketersediaan buku.
     */
    public function status(): string
    {
        return $this->buku->stok > 0 ? 'Tersedia' : 'Habis';
    }

    /**
     * Warna badge status.
     */
    public function statusColor(): string
    {
        return $this->buku->stok > 0 ? 'success' : 'danger';
    }

    public function render()
    {
        return view('components.buku-card');
    }
}
