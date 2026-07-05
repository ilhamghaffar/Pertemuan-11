# Sistem Perpustakaan – Laravel

Repository ini berisi implementasi 3 tugas:

1. **Dashboard** — ringkasan statistik perpustakaan (`/dashboard`)
2. **Komponen Blade `BukuCard`** — kartu buku yang dapat digunakan ulang
3. **Pencarian & Filter Buku** — pencarian kata kunci + filter kategori/tahun/ketersediaan (`/buku/search`)

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000/dashboard` di browser.

## Struktur File Penting

```
app/Http/Controllers/DashboardController.php   -> Tugas 1
app/Http/Controllers/BukuController.php        -> Tugas 3 (method search)
app/View/Components/BukuCard.php               -> Tugas 2 (class komponen)
resources/views/dashboard/index.blade.php      -> Tugas 1 (halaman dashboard)
resources/views/components/buku-card.blade.php -> Tugas 2 (template komponen)
resources/views/buku/index.blade.php           -> Tugas 3 (form pencarian + daftar buku)
routes/web.php                                 -> semua rute
```

## Tugas 1 – Dashboard

- `DashboardController@index` menghitung total buku, buku tersedia, buku habis,
  jumlah anggota, anggota aktif/nonaktif, serta mengambil 5 buku dan 5 anggota terbaru.
- Rute: `GET /dashboard`
- Halaman menampilkan kartu statistik, dua panel (buku terbaru & anggota terbaru),
  dan tautan cepat ke menu Buku/Anggota.

## Tugas 2 – Komponen `<x-buku-card>`

Dibuat dengan:

```bash
php artisan make:component BukuCard
```

Props:

| Nama          | Tipe    | Default | Keterangan                          |
|---------------|---------|---------|--------------------------------------|
| `buku`        | Buku    | –       | Objek buku yang ditampilkan          |
| `showActions` | boolean | `true`  | Menampilkan tombol Detail & Edit     |

Contoh penggunaan:

```blade
<x-buku-card :buku="$buku" />
<x-buku-card :buku="$buku" :show-actions="false" />
```

Tampilan kartu berisi: ikon cover, judul, pengarang, badge kategori,
badge status (Tersedia/Habis dengan warna otomatis), harga, stok, dan tombol aksi.

## Tugas 3 – Pencarian & Filter Buku

- Form GET pada halaman `buku/index.blade.php` mengirim ke `route('buku.search')`.
- Filter yang didukung:
  - `keyword` → mencari di kolom `judul`, `pengarang`, `penerbit`
  - `kategori` → dropdown dari kategori unik di tabel `buku`
  - `tahun` → dropdown dari tahun unik di tabel `buku`
  - `ketersediaan` → `tersedia` (`stok > 0`) / `habis` (`stok <= 0`) / semua
- Rute: `GET /buku/search` (didaftarkan **sebelum** `Route::resource('buku', ...)`
  agar tidak bentrok dengan `/buku/{buku}`).

## Screenshot

> Tambahkan screenshot berikut sebelum submit:

1. Halaman Dashboard  
   `![Dashboard](docs/screenshot-dashboard.png)`

2. Komponen Kartu Buku  
   `![Buku Card](docs/screenshot-buku-card.png)`

3. Pencarian & Filter Buku  
   `![Pencarian Buku](docs/screenshot-search.png)`

## Catatan

- Kolom yang diasumsikan ada di tabel `buku`: `judul, pengarang, penerbit, tahun, kategori, harga, stok`.
- Kolom yang diasumsikan ada di tabel `anggota`: `nama, status` (`aktif`/`nonaktif`).
- Sesuaikan nama kolom/model jika struktur database di proyekmu berbeda.
