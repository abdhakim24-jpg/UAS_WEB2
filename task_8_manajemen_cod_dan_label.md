# Task 8: Manajemen COD, Cetak Label, dan Scanner Barcode

## Deskripsi
Membangun fitur penunjang operasional inti untuk mempercepat proses logistik di gudang maupun di tangan kurir.

## Kebutuhan Implementasi
1. **Fitur Cash on Delivery (COD) & Rekonsiliasi:**
   - Modifikasi tabel/database pembayaran jika diperlukan untuk mengakomodasi nilai `is_cod` dan `cod_collected_by`.
   - Modul bagi kurir untuk mengkonfirmasi penerimaan uang tunai.
   - Modul rekonsiliasi bagi Admin/Kasir untuk mencatat serah terima uang COD dari kurir setiap akhir shift kerja.
   - **Seeder:** Generate status pembayaran dummy tipe COD.
2. **Cetak Label Termal:**
   - Fitur *Generate PDF* menggunakan library DomPDF (atau library spesifik label) untuk ukuran kertas 100x150mm. Label harus memuat Barcode dari Tracking Number.
3. **Scanner Barcode / QR Code:**
   - Bangun antarmuka input (*text input*) yang ramah alat scanner.
   - Sediakan halaman khusus untuk mode *Mass Update* (memindai banyak paket secara berurutan dan mengupdate statusnya secara instan).

## Kriteria Penerimaan (Acceptance Criteria)
- Label termal berhasil dicetak dan dapat dipindai (scannable) oleh alat *barcode scanner* biasa atau HP.
- Rekonsiliasi COD tidak memiliki selisih (Uang yang ditagih = Uang yang disetor).
