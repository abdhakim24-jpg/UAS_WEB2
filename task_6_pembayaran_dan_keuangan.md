# Task 6: Keuangan dan Transaksi Pembayaran

## Deskripsi
Fokus pada rekonsiliasi data pembayaran pelanggan untuk biaya kirim (`PAYMENTS`).

## Kebutuhan Implementasi
1. **Pembuatan Skema Database:** 
   Buat *migration* tabel `payments` dengan relasi ke pengiriman (`shipments`) dan ke kode promo (`promos`).
2. **Pembuatan Seeder & Data Dummy:** 
   Tambahkan data dummy status pembayaran untuk resi-resi yang sudah lalu maupun yang baru.
3. **Implementasi Pembayaran:**
   - Perhitungan diskon ongkir jika resi disematkan ID promo valid.
   - Perekaman status pembayaran (Lunas / Belum Lunas) dengan metode pembayarannya.

## Kriteria Penerimaan (Acceptance Criteria)
- Transaksi terhubung erat dengan *shipments*.
- Pemotongan harga dasar (*base cost* dikurangi *promo*) berjalan dengan akurat.
