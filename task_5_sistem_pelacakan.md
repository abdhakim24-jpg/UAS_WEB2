# Task 5: Sistem Pelacakan dan Riwayat Paket

## Deskripsi
Membangun log riwayat perjalanan ekspedisi (`TRACKING_HISTORIES`) dan fitur halaman *tracking* (*Cek Resi*).

## Kebutuhan Implementasi
1. **Pembuatan Skema Database:** 
   Buat tabel `tracking_histories` yang mencatat detail setiap perubahan status dari suatu *shipment*.
2. **Pembuatan Seeder & Data Dummy:** 
   Gunakan Factory / Seeder agar setiap *shipment* dummy yang dibuat pada Task 4 di-generate setidaknya 2-3 baris riwayat pelacakan secara berurutan.
3. **Implementasi Fungsionalitas:**
   - Endpoint/Halaman publik untuk memasukkan nomor resi dan menampilkan kronologi pelacakan.
   - *Interface* khusus Kurir / Admin operasional untuk menyisipkan update status (contoh: status "Delivered" dengan catatan).

## Kriteria Penerimaan (Acceptance Criteria)
- Riwayat pelacakan selalu diurutkan kronologis.
- Kurir dapat menyimpan riwayat baru atas nama ID mereka (`updated_by`).
