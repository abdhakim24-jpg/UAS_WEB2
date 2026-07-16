# Task 7: Layanan Keluhan Pelanggan

## Deskripsi
Membangun subsistem pengelolaan *Customer Service* atau keluhan layanan operasional (`COMPLAINTS`).

## Kebutuhan Implementasi
1. **Pembuatan Skema Database:** 
   Siapkan tabel `complaints` yang menautkan keluhan pelanggan ke nomor resi tertentu (`shipment_id`) beserta isi pesan kendala.
2. **Pembuatan Seeder & Data Dummy:** 
   Suntikkan beberapa data kendala dummy (seperti "Barang Rusak", "Belum Tiba Terlalu Lama") dengan *status* yang variatif (Buka, Investigasi, Selesai).
3. **Antarmuka Modul Keluhan:**
   - Form pelaporan untuk pengguna (*Customer*).
   - Dashboard rekapan laporan masuk khusus untuk Admin.

## Kriteria Penerimaan (Acceptance Criteria)
- Laporan tiket terikat valid pada resi dan pengguna yang mengirim tiket.
- Data dummy cukup untuk melihat visualisasi tabulasi *ticketing system* di dashboard Admin.
