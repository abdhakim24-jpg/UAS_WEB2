# Task 10: Corporate Wallet B2B dan Optimasi Rute

## Deskripsi
Fitur level *Enterprise* bagi pengguna korporat besar dan efisiensi pengantaran *last-mile*.

## Kebutuhan Implementasi
1. **Corporate Wallet (Saldo Pelanggan):**
   - Skema Database: Butuh pencatatan tabel `wallets` dan `wallet_transactions` berelasi ke user pelanggan B2B.
   - Fitur top-up (simulasi). 
   - Modifikasi logika transaksi di `Task 6` agar ongkos kirim bisa langsung memotong saldo wallet pengguna bersangkutan secara aman (*atomic transaction* / *DB Lock*).
   - **Seeder:** Tambahkan 1-2 pelanggan B2B yang disuntikkan saldo dummy berjumlah besar.
2. **Optimasi Rute Kurir (*Smart Route Optimization*):**
   - Tambahkan koordinat *latitude/longitude* pada `ADDRESS_BOOKS`.
   - Modul bagi kurir untuk memetakan paket-paket yang ada di manifest harian mereka dan menampilkannya di Map. (Optional: *Sort* urutan pengantaran berdasarkan algoritma *Shortest Path* atau integrasi Maps API eksternal).

## Kriteria Penerimaan (Acceptance Criteria)
- Pemotongan saldo (*deduction*) aman dari isu *race condition* (wajib menggunakan transaksi database / *pessimistic locking*).
- Koordinat titik jemput atau antar (*lat/long*) bisa divisualisasikan dalam UI (Peta/Maps).
