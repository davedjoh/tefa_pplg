# 📦 Manajemen Peminjaman Peralatan Lab (TEFA PPLG)

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)

Aplikasi web modern dan minimalis untuk mengelola peminjaman peralatan laboratorium. Dibangun dengan framework **Laravel**, sistem ini membedakan hak akses antara **Admin** dan **User (Siswa)** untuk memastikan manajemen inventaris yang aman dan tertata.

---

## ✨ Fitur Utama

### 👑 Admin
*   **Dashboard Statistik:** Memantau total pengguna, peralatan, jumlah peminjaman aktif, dan peringatan stok menipis.
*   **Manajemen Pengguna (Siswa):** CRUD data siswa. Setiap siswa yang didaftarkan akan otomatis dibuatkan akun login.
*   **Manajemen Peralatan:** Mengelola daftar alat, kategori, dan stok.
*   **Manajemen Peminjaman:** Melihat semua riwayat peminjaman, memvalidasi peminjaman, serta menandai alat yang sudah dikembalikan (otomatis memulihkan stok).

### 🎓 User (Siswa)
*   **Dashboard Pribadi:** Memantau status peminjaman milik sendiri.
*   **Pengajuan Pinjaman:** Dapat meminjam alat secara langsung selama stok tersedia. Form peminjaman diamankan agar tidak bisa memalsukan identitas.
*   **Riwayat Peminjaman:** Hanya bisa melihat riwayat peminjaman miliknya sendiri.

---

## 🎨 Desain Antarmuka

Aplikasi ini menggunakan sistem desain custom Vanilla CSS dengan warna berpalet hangat (Coral & Cream) yang memberikan nuansa bersih, modern, dan tidak terlihat kaku layaknya template standar.
*   **Warna Utama:** `#ff6b4a`, `#c65d3a`
*   **Warna Latar:** `#f3e6d6`, `#ffffff`
*   **Aksen Text:** `#7a6c5d`, `#2f2a24`

---

## 🚀 Panduan Instalasi

Ikuti langkah-langkah di bawah ini untuk menjalankan project ini di komputer lokal Anda.

### Prasyarat
*   [PHP](https://www.php.net/) (minimal versi 8.1)
*   [Composer](https://getcomposer.org/)
*   [Node.js & npm](https://nodejs.org/)
*   Database Server (MySQL / MariaDB via XAMPP, Laragon, dll)

### Langkah Instalasi

1.  **Clone Repositori**
    ```bash
    git clone https://github.com/username-anda/tefa-pplg.git
    cd tefa-pplg
    ```

2.  **Install Dependensi PHP**
    ```bash
    composer install
    ```

3.  **Siapkan Environment Variable**
    Salin file `.env.example` menjadi `.env`:
    ```bash
    cp .env.example .env
    ```
    Buka file `.env` dan atur koneksi database Anda:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=tefa_pplg
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

5.  **Migrasi & Seeding Database**
    Jalankan perintah ini untuk membuat struktur tabel dan mengisi data awal (dummy data):
    ```bash
    php artisan migrate:fresh --seed
    ```

6.  **Jalankan Server Lokal**
    ```bash
    php artisan serve
    ```
    Aplikasi kini dapat diakses melalui browser di `http://localhost:8000`.

---

## 🔐 Kredensial Login (Default Seed)

Gunakan akun berikut untuk mencoba fitur aplikasi setelah proses instalasi dan seeding:

**Login Sebagai Admin:**
*   **Email:** `admin@tefa.sch.id`
*   **Password:** `admin123`

**Login Sebagai User (Siswa):**
*   **Email:** `user@tefa.sch.id`
*   **Password:** `user123`

---

## 📝 Lisensi

Proyek ini bersifat open-source dan tersedia di bawah Lisensi [MIT](https://opensource.org/licenses/MIT).
