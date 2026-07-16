# Task 4: Manajemen Logistik Pengiriman

## Deskripsi
Membangun pusat operasional aplikasi (`SHIPMENTS`), yaitu proses penerimaan barang dan pencetakan resi.

## Kebutuhan Implementasi
1. **Pembuatan Skema Database:** 
   Membuat *migration* tabel `shipments` dengan berbagai kunci asing (*Foreign Keys*) ke tabel `users` (pengirim/penerima), `branches`, dan `services`.
2. **Pembuatan Seeder & Data Dummy:** 
   Buat `ShipmentSeeder` yang menghasilkan puluhan data pengiriman secara random agar bisa memvisualisasikan padatnya antrean paket di dashboard aplikasi.
3. **Logika Transaksional:**
   - Generate Nomor Resi (*Tracking Number*) secara sekuensial atau unik.
   - Proses kalkulasi total biaya (*total_cost*) otomatis berdasarkan parameter layanan dan berat paket.

## Kriteria Penerimaan (Acceptance Criteria)
- Nomor resi tidak pernah ganda dan terindeks dengan baik di database.
- Tampilan list pengiriman (*Shipments List*) berisi data dummy yang kaya (visualisasi data terwujud).
