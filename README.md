# Berita — Portal Berita Laravel + Filament

Portal berita siber yang dibangun dengan **Laravel 13**, **Blade**, **Tailwind CSS v4**, **Livewire**, dan **Filament v5**.

## Fitur Utama

### Frontend Publik (Pembaca)
- **Beranda Editorial:** Headline utama, sub-headline, ticker *Terkini (Breaking News)*, daftar *Berita Terbaru* (paginasi), blok berita per kategori, dan sidebar *Terpopuler* + *Topik Terkait*.
- **Detail Berita (`/berita/{slug}`):** Metadata penulis/editor/waktu tayang WIB, estimasi waktu baca, penghitung views sekali per sesi, auto-sisip iklan *In-Article* setelah paragraf ke-3, tombol share (WhatsApp, Facebook, X, Salin Link), box penulis, berita terkait, OpenGraph, dan JSON-LD `NewsArticle`.
- **Navigasi & Pencarian:** Halaman kategori (`/kategori/{slug}`), tag (`/tag/{slug}`), pencarian & filter kategori (`/cari`), *live search* di navbar (`/api/cari`), halaman statis wajib media (`/halaman/{slug}`: Redaksi, Pedoman Media Siber, Tentang Kami, Kontak, Disclaimer), tracking klik iklan (`/iklan/klik/{ad}`), dan `/sitemap.xml`.

### Panel Redaksi & Admin (`/admin`)
- **Super Admin:** Akses penuh ke seluruh menu redaksi, monetisasi (termasuk iklan tipe `script`/HTML seperti AdSense), **Pengguna & Role**, dan **Pengaturan Situs Global**.
- **Admin:** Kelola Berita (`Draft`/`Terjadwal`/`Tayang`), Kategori, Tag, Halaman Statis, dan Iklan banner gambar.
- **Dashboard Widget:** Statistik berita tayang, total pembaca, kategori aktif, iklan aktif/klik, serta tabel 5 berita terpopuler.

## Instalasi Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan filament:assets
npm install
npm run build
php artisan serve
```

Buka:
- **Portal Publik:** `http://127.0.0.1:8000`
- **Panel Admin:** `http://127.0.0.1:8000/admin`

### Akun Awal (Seeder Development)
- **Super Admin:** `pemred@wartanusantara.id` / `password`
- **Admin:** `redaktur@wartanusantara.id` / `password`

## Pengujian

```bash
php artisan test
```
