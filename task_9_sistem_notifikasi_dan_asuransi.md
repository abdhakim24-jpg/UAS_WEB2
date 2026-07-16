# Task 9: Sistem Notifikasi Otomatis dan Modul Asuransi

## Deskripsi
Meningkatkan kepuasan dan rasa aman pelanggan dengan integrasi notifikasi real-time dan jaminan keamanan barang.

## Kebutuhan Implementasi
1. **Sistem Notifikasi Otomatis (Webhooks/Events):**
   - Buat *Event/Listener* di Laravel setiap kali data di `TRACKING_HISTORIES` bertambah.
   - Kirim notifikasi ke Pelanggan terkait paket mereka (bisa via Email secara *queue/background process* agar tidak menghambat response API).
   - Pastikan template notifikasi informatif.
2. **Manajemen Asuransi & Klaim:**
   - Tambahkan *flag* asuransi dan besaran nilai asuransi pada `SHIPMENTS`.
   - Modul bagi pengguna untuk mensubmit foto kerusakan (*upload evidence*) di tiket komplain, yang divalidasi dan dicairkan saldonya oleh Manajer/Admin.
   - **Seeder:** Tambahkan data dummy untuk satu pengiriman yang menggunakan asuransi dan memicu status "Klaim".

## Kriteria Penerimaan (Acceptance Criteria)
- Proses notifikasi tidak memblokir (blocking) *main thread*/request pengiriman data saat update status paket (wajib jalan di background/queue).
- Proses klaim asuransi memiliki alur persetujuan (*approval flow*) yang jelas (Pending -> Approved/Rejected -> Paid).
