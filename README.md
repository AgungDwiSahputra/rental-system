# Sistem Penitipan & Penyewaan Kendaraan

Sistem web aplikasi untuk mengelola penitipan dan penyewaan kendaraan berbasis Laravel. Aplikasi ini dibangun sebagai bagian dari teknikal test untuk demonstrasi kemampuan pengembangan CRUD, relasi database, dan logika bisnis dasar.

## Fitur Utama

### 🏠 Dashboard
- Ringkasan jumlah kendaraan total, aktif dititipkan, aktif disewa, dan tersedia.
- Daftar transaksi terbaru (penitipan dan penyewaan).

### 🚗 Master Data Kendaraan
- **CRUD Lengkap**: Tambah, lihat, edit, hapus data kendaraan.
- **Validasi**: Nomor polisi unik, tidak bisa hapus jika ada transaksi aktif.
- **Pencarian**: Berdasarkan nomor polisi, nama, atau merk kendaraan.

### 📋 Modul Penitipan
- Kelola data penitipan kendaraan oleh pemilik.
- **Status**: Aktif (belum berakhir) atau Selesai.
- **Akhiri Penitipan**: Set tanggal berakhir menjadi hari ini.
- **Filter**: Berdasarkan status aktif/selesai.

### 🛵 Modul Penyewaan
- Kelola penyewaan kendaraan dari penitipan aktif.
- **Validasi Overlap**: Mencegah penyewaan pada periode tanggal yang bertabrakan.
- **Status**: Aktif (dalam periode sewa) atau Selesai.
- **Filter**: Berdasarkan status aktif/selesai.

## Teknologi

- **Backend**: Laravel 12 (PHP 8.4)
- **Frontend**: Blade Templates + TailwindCSS (via Vite)
- **Database**: SQLite (file-based, simple untuk teknikal test)
- **Testing**: PHPUnit
- **Code Style**: Laravel Pint

## Instalasi & Setup

### Persyaratan Sistem
- PHP 8.4+
- Composer
- Node.js & npm
- SQLite

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd rental-system
   ```

2. **Install Dependencies PHP**
   ```bash
   composer install
   ```

3. **Install Dependencies JavaScript**
   ```bash
   npm install
   ```

4. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Setup Database**
   ```bash
   # Database sudah dikonfigurasi untuk SQLite
   php artisan migrate
   ```

6. **Build Assets**
   ```bash
   npm run build
   # Atau untuk development:
   npm run dev
   ```

7. **Jalankan Server**
   ```bash
   php artisan serve
   ```

8. **Akses Aplikasi**
   Buka browser ke `http://localhost:8000`

## Struktur Database

### Tabel `m_kendaraan`
- `id_kendaraan` (PK)
- `merk`, `jenis`, `nama`, `nopol` (unique)
- `created_at`, `updated_at`

### Tabel `trans_titip`
- `id_titip` (PK)
- `id_kendaraan` (FK)
- `tgl_titip`, `harga_sewa`
- `tgl_berakhir` (nullable)
- `created_at`, `updated_at`

### Tabel `trans_sewa`
- `id_sewa` (PK)
- `id_titip` (FK)
- `tgl_awal`, `tgl_berakhir`
- `created_at`, `updated_at`

## Testing

Jalankan test dengan:
```bash
php artisan test
```

## Code Style

Format kode menggunakan Laravel Pint:
```bash
vendor/bin/pint
```

## Lisensi

Proyek ini dibuat untuk keperluan teknikal test dan tidak memiliki lisensi khusus.
