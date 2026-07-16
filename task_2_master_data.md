# Task 2: Master Data Cabang, Layanan, dan Armada

## Deskripsi
Membangun fitur manajemen data master (Master Data Management) yang mencakup pengelolaan Cabang/Hub (`BRANCHES`), Layanan Pengiriman (`SERVICES`), dan Kendaraan Operasional (`VEHICLES`).

## Kebutuhan Implementasi
1. **Pembuatan Skema Database:** 
   Buat *migration* untuk tabel `branches`, `services`, dan `vehicles` sesuai dengan definisi kolom dan relasi di dokumen PRD.
2. **Pembuatan Seeder & Data Dummy:** 
   Sediakan *factory* dan *seeder* (contoh: `BranchSeeder`, `ServiceSeeder`, `VehicleSeeder`) yang berisi setidaknya 5 cabang, 3 jenis layanan, dan 10 armada kendaraan dummy. Data ini penting untuk visualisasi pilihan saat transaksi pengiriman dibuat nanti.
3. **Implementasi CRUD:** 
   Buat modul standar (Model, Controller, Form Requests) untuk memfasilitasi operasi input, lihat, ubah, dan hapus master data. Modul ini hanya boleh diakses oleh Admin.

## Kriteria Penerimaan (Acceptance Criteria)
- Ketiga tabel master data dapat dibuat struktur databasenya.
- Seeder sukses memasukkan data dummy.
- Admin dapat melakukan operasi CRUD pada seluruh master data.
