# OtoFix — Sistem Manajemen Operasional & Layanan Bengkel Sepeda Motor

**OtoFix** adalah aplikasi web manajemen operasional bengkel motor yang menggantikan pencatatan nota manual menjadi satu platform terintegrasi untuk mengelola data pelanggan, mekanik, jenis layanan, dan tiket servis. Melalui aplikasi ini, kasir dapat membuat tiket berkode unik, menugaskan mekanik, menghitung total biaya jasa dan suku cadang secara otomatis, serta memantau status pengerjaan (antri, dikerjakan, selesai, diambil). Sistem ini dibangun menggunakan Laravel (MVC), Bootstrap, Eloquent ORM, serta autentikasi berbasis hak akses (admin dan kasir).

Proyek ini dikembangkan untuk memenuhi **Tugas Besar Pengganti UTS** pada mata kuliah **Penerapan Teknologi Internet** — Teknik Informatika, Universitas Komputer Indonesia (UNIKOM).

* **Dosen Pengampu:** Donny Reza, M.Kom
* **Repository:** [github.com/ahmad-mulyana/otofix](https://github.com/ahmad-mulyana/otofix)

---

## Tim Pengembang

| Nama | NIM |
| :--- | :--- |
| **M Nauval Izul Haq Gunaepi** | 10124001 |
| **Ahmad Mulyana** | 10124029 |

---

## Fitur Utama

### 1. Autentikasi & Otorisasi Berbasis Peran (Role)
* Login & Registrasi dengan enkripsi password Bcrypt, dukungan *Remember Me*, proteksi `@csrf`, dan middleware `auth`.
* **Admin:** Akses penuh ke seluruh fitur termasuk pengelolaan data master **Mekanik** dan **Jenis Layanan**.
* **Kasir:** Fokus pada operasional harian (**Dashboard**, **Data Pelanggan**, dan **Tiket Servis**). Akses langsung ke route khusus Admin akan ditolak dengan **403 Forbidden**.

### 2. Manajemen Data Master (CRUD + Modal Bootstrap)
* **Data Pelanggan (`customers`):** Pencatatan nama, nomor HP/WA unik, alamat, serta pencarian cepat.
* **Data Mekanik (`mechanics` — Khusus Admin):** Pengelolaan nama mekanik, lokasi `pit`, jabatan (`position`), bidang spesialisasi (`Mesin`, `Kelistrikan`, `CVT`, `Umum`), nomor kontak, dan status aktif/nonaktif.
* **Jenis Layanan (`service_types` — Khusus Admin):** Katalog paket servis lengkap dengan tarif jasa dasar (`base_price`) dan estimasi durasi pengerjaan.
* **Delete Protection:** Data master yang sudah terikat pada riwayat transaksi servis dilindungi oleh constraint `restrictOnDelete()` dan pengecekan relasi di Controller agar tidak memicu error database.

### 3. Transaksi Tiket Servis (`service_orders`)
* **Generator Kode Tiket Otomatis:** Membuat kode unik berurutan per tanggal dengan format `OTF-YYYYMMDD-001`.
* **Kalkulasi Biaya Otomatis:** Menjumlahkan `base_price` + `additional_cost` secara otomatis di server (dilengkapi *live preview* JavaScript pada modal form).
* **Pelacakan Status Pengerjaan:** Memantau progres motor secara bertahap (`antri`, `dikerjakan`, `selesai`, `diambil`).
* **Filter & Pencarian:** Pencarian berdasarkan kode tiket, nomor polisi (`plate_number`), nama pelanggan, serta filter status pengerjaan.

### 4. Dashboard Operasional Real-Time
* Menampilkan ringkasan jumlah unit berstatus **Antri**, **Dikerjakan**, **Selesai**, akumulasi **Total Pendapatan**, serta tabel antrean servis terbaru.

---

## Teknologi yang Digunakan

* **Backend:** PHP 8.2+, Laravel 11
* **Frontend:** Blade Templates, Bootstrap 5 (`laravel/ui`), Bootstrap Icons, Vite
* **Database:** MySQL (Engine InnoDB, nama database `db_otofix`)

---

## Struktur Database (`db_otofix`)

Aplikasi terdiri dari 5 tabel utama dengan relasi **1:N** menuju tabel transaksi `service_orders`:
1. `users` — Akun petugas (`admin` dan `kasir`)
2. `customers` — Data pemilik kendaraan
3. `mechanics` — Data mekanik, pit, jabatan, spesialisasi, dan status aktif
4. `service_types` — Katalog layanan dan tarif dasar
5. `service_orders` — Transaksi tiket servis pusat

---

## Panduan Instalasi Lokal

Pastikan **PHP (>= 8.2)**, **Composer**, **Node.js & NPM**, serta **MySQL** (Laragon / DBngin / XAMPP) sudah terpasang.

### 1. Clone Repository
```bash
git clone https://github.com/ahmad-mulyana/otofix.git
cd otofix
```

### 2. Install Dependensi PHP & Frontend
```bash
composer install
npm install
npm run build
```

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` menjadi `.env`, lalu buat *application key*:
```bash
cp .env.example .env
php artisan key:generate
```
Buat database kosong bernama **`db_otofix`** di MySQL, lalu sesuaikan konfigurasi database di file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_otofix
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan Migration & Database Seeder
```bash
php artisan migrate:fresh --seed
```

### 5. Jalankan Aplikasi
* **Menggunakan Laravel Herd / Laragon:** Akses langsung melalui `http://otofix.test` (pastikan `APP_URL=http://otofix.test` di `.env`).
* **Menggunakan Artisan Serve:** Ubah `APP_URL=http://127.0.0.1:8000` di `.env`, lalu jalankan:
  ```bash
  php artisan serve
  ```
  Buka `http://127.0.0.1:8000` di browser.

---

## Akun Demo (Hasil Seeder)

Gunakan akun berikut untuk menguji perbedaan hak akses **Admin** dan **Kasir**:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@otofix.id` | `password` |
| **Kasir** | `kasir@otofix.id` | `password` |
