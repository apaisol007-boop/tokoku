# Toko (PHP + MySQL + Bootstrap) - Role Admin/Owner/Customer

## 1) Letakkan folder ini di htdocs
Contoh: `C:\xampp\htdocs\toko`

Buka: `http://localhost/toko/`

## 2) Database
Project ini memakai DB: `paisol_store`

Kamu sudah punya tabel `users`. Pastikan kolomnya:
- id, name, email, password_hash, role, created_at

Untuk membuat tabel produk + order, jalankan file:
- `sql/schema_extra.sql` di phpMyAdmin (Database: paisol_store)

## 3) Login
Buka: `/auth/login.php`

Login menggunakan email + password yang ada di tabel `users` (password harus bcrypt hash).

## 4) QRIS & WhatsApp
Taruh gambar QRIS di: `assets/qris.png`
Ganti nomor WA di: `config/config.php` (variabel $WA_NUMBER)
