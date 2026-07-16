# Task 1: Manajemen Pengguna & Autentikasi

## Deskripsi
Menyesuaikan sistem autentikasi dan manajemen pengguna (user management) yang sudah ada di Laravel agar selaras dengan PRD.md, khususnya terkait peran pengguna (user role).

## Kebutuhan Implementasi
1. **Penyesuaian Struktur Database:** 
   Sesuaikan struktur tabel `users` (atau tambahkan relasi ke tabel `roles` / migrasi spatie permission jika sudah menggunakan pihak ketiga) agar mencakup entitas struktural yang dijabarkan di PRD. Harus dapat mengakomodasi peran (Admin, Kurir, Pelanggan) dan detail lainnya (telepon, alamat, dll).
2. **Pembuatan/Pembaruan Seeder & Data Dummy:** 
   Perbarui `DatabaseSeeder` dan `UserSeeder`. Generate data dummy yang representatif untuk masing-masing role (contoh: 1 Superadmin, 2 Admin Cabang, 3 Kurir, 5 Pelanggan) guna memudahkan visualisasi data di tahap selanjutnya.
3. **Penyesuaian Logika CRUD:** 
   Sesuaikan logika *Create*, *Read*, *Update*, dan *Delete* pada Controller, Request Validation, dan Model yang sudah ada agar dapat memproses dan membedakan role pengguna yang baru dengan benar dan aman.
4. **Instruksi Ekstra (CRITICAL):**
   - **Wajib mengikuti standar coding style**, pola arsitektur, dan konvensi penamaan yang sudah ada (*existing*) pada modul user saat ini. 
   - **Dilarang keras** membuat pola baru yang tidak konsisten dengan basis kode yang telah dibuat sebelumnya.

## Kriteria Penerimaan (Acceptance Criteria)
- Data dummy pengguna berhasil di-seed tanpa masalah.
- Sistem mampu menolak aksi modifikasi (*CRUD*) pengguna di luar otorisasi role-nya (jika ada).
- Struktur tabel dan kode selaras dengan arsitektur sebelumnya.
