# Sistem Peminjaman Peralatan Lab TEFA PPLG

Aplikasi web pengelolaan peminjaman peralatan Lab TEFA PPLG berbasis Laravel 12.

## Fitur

### Fitur Wajib ✅
- **CRUD Pengguna** — Tambah, tampil, ubah, hapus data pengguna
- **CRUD Peralatan** — Tambah, tampil, ubah, hapus data peralatan
- **CRUD Peminjaman** — Tambah, tampil, ubah, hapus data peminjaman

### Fitur Bonus ✅
- **Login & Logout** (+10)
- **Multi Role Admin/User** (+10)
- **Dashboard Statistik** (+10)
- **Upload Foto Peralatan** (+10)
- **Pencarian Data** (+10)
- **Filter Data** (+10)

## Teknologi

- **Laravel 12**
- **MySQL**
- **Tailwind CSS** (via CDN)
- **Font Awesome 6**
- **Eloquent ORM**
- **Migration & Seeder**

## Cara Instalasi

### 1. Clone / Salin project
```bash
# Salin folder project ke htdocs/xampp/www
```

### 2. Install dependencies
```bash
composer install
```

### 3. Copy file .env
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi database
Edit file `.env`:
```
DB_DATABASE=tefa_pplg
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat database
Buka phpMyAdmin, buat database baru bernama `tefa_pplg`

### 6. Jalankan migration & seeder
```bash
php artisan migrate
php artisan db:seed
```

### 7. Buat symlink storage (untuk upload foto)
```bash
php artisan storage:link
```

### 8. Jalankan aplikasi
```bash
php artisan serve
```
Buka browser: http://localhost:8000

## Akun Login

| Role  | Email                | Password |
|-------|----------------------|----------|
| Admin | admin@tefa.sch.id    | admin123 |
| User  | user@tefa.sch.id     | user123  |

## Struktur Database

### Tabel `users`
| Kolom      | Tipe         | Keterangan          |
|------------|--------------|---------------------|
| id         | bigint       | Primary key         |
| name       | varchar      | Nama user           |
| email      | varchar      | Email (unique)      |
| password   | varchar      | Password (hashed)   |
| role       | enum         | admin / user        |

### Tabel `pengguna`
| Kolom      | Tipe         | Keterangan          |
|------------|--------------|---------------------|
| id         | bigint       | Primary key         |
| nama       | varchar      | Nama lengkap        |
| kelas      | varchar      | Kelas               |
| jurusan    | varchar      | Jurusan             |
| no_hp      | varchar      | Nomor HP (optional) |

### Tabel `peralatan`
| Kolom           | Tipe    | Keterangan          |
|-----------------|---------|---------------------|
| id              | bigint  | Primary key         |
| nama_peralatan  | varchar | Nama peralatan      |
| kategori        | varchar | Kategori            |
| jumlah_stok     | integer | Jumlah stok         |
| kondisi         | enum    | Baik/Rusak Ringan/Rusak Berat |
| foto            | varchar | Nama file foto      |

### Tabel `peminjaman`
| Kolom           | Tipe    | Keterangan          |
|-----------------|---------|---------------------|
| id              | bigint  | Primary key         |
| pengguna_id     | bigint  | FK ke pengguna      |
| peralatan_id    | bigint  | FK ke peralatan     |
| tanggal_pinjam  | date    | Tanggal peminjaman  |
| tanggal_kembali | date    | Tanggal pengembalian|
| jumlah_pinjam   | integer | Jumlah dipinjam     |
| status          | enum    | Dipinjam/Dikembalikan |

## Relasi
- `pengguna` hasMany `peminjaman`
- `peralatan` hasMany `peminjaman`
- `peminjaman` belongsTo `pengguna`
- `peminjaman` belongsTo `peralatan`

## Data Awal (Seeder)

**Pengguna:**
- Ahmad Fauzan — XI PPLG 1
- Rizky Pratama — XI PPLG 2
- Dinda Putri — XI PPLG 1

**Peralatan:**
- Laptop Asus — Laptop — Stok 10
- Mouse Logitech — Aksesoris — Stok 15
- Keyboard Mechanical — Aksesoris — Stok 8
