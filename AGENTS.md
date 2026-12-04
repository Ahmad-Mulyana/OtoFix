# Pedoman Pengembangan OtoFix (Wajib Dipatuhi Agent)

## 1. Environment & Git Workflow
- **Branch Git:** Selalu bekerja di branch `anggota2`. DILARANG checkout, merge, atau push ke branch `main` maupun `anggota1`.
- **Local Server:** Berjalan otomatis via Laravel Herd di `http://otofix.test`. JANGAN menjalankan `php artisan serve`.
- **Database:** MySQL berjalan via DBngin pada database `db_otofix` (engine InnoDB, collation `utf8mb4_unicode_ci`). Jangan mengubah konfigurasi `.env` dan jangan menginstal paket Composer baru tanpa izin.

## 2. Arsitektur Laravel & Keamanan
- **Versi Laravel:** Laravel 11+. Daftarkan alias middleware (seperti `'role'`) di `bootstrap/app.php`, bukan di `app/Http/Kernel.php`.
- **Otorisasi Role (`users.role`):**
  - `admin`: Akses penuh ke seluruh fitur termasuk `mechanics` dan `service-types`.
  - `kasir`: Hanya akses `dashboard`, `customers`, dan `service-orders` (kembalikan `403 Forbidden` jika mengakses route admin).
- **Keamanan Form & Relasi:** Setiap form wajib menyertakan `@csrf` (serta `@method('PUT')` / `@method('DELETE')` untuk edit/hapus). Gunakan `restrictOnDelete()` pada seluruh foreign key di `service_orders`.

## 3. Standar UI & Bahasa
- **Framework CSS:** WAJIB menggunakan **Bootstrap 5** (`laravel/ui` + Bootstrap Icons). DILARANG menggunakan Tailwind CSS.
- **Pola Tampilan:** Gunakan pola Single Page Index + Bootstrap Modal (Pop-up) untuk Create, Edit, dan Konfirmasi Hapus agar seragam dengan `resources/views/customers/index.blade.php` dan `resources/views/service_types/index.blade.php`.
- **Responsivitas:** Bungkus setiap elemen `<table>` dengan `<div class="table-responsive">`.
- **Bahasa:** Seluruh label UI, tombol, badge status, flash message, dan pesan validasi wajib menggunakan Bahasa Indonesia.

## 4. Skema Database Target (Anggota 2)
- **`mechanics`:** `id`, `name` (varchar 100), `pit` (varchar 20, nullable), `position` (varchar 50), `specialization` ENUM('Mesin','Kelistrikan','CVT','Umum') default 'Umum', `phone` (varchar 15), `is_active` boolean default true, `timestamps`.
- **`service_orders`:** `id`, `ticket_code` (varchar 20, unique, format otomatis `OTF-YYYYMMDD-001`), `user_id`, `customer_id`, `mechanic_id`, `service_type_id` (foreign key `restrictOnDelete`), `plate_number` (varchar 15), `motor_model` (varchar 100), `complaint` (text), `additional_cost` unsignedInteger default 0, `total_cost` unsignedInteger (otomatis `base_price + additional_cost`), `status` ENUM('antri','dikerjakan','selesai','diambil') default 'antri', `service_date` (date), `timestamps`.