# Task 3: Manajemen Buku Alamat dan Promo

## Deskripsi
Memisahkan fungsionalitas pendukung untuk pengguna, yakni penyimpanan buku alamat penerima rutin (`ADDRESS_BOOKS`) dan pengelolaan kode kupon/promo (`PROMOS`).

## Kebutuhan Implementasi
1. **Pembuatan Skema Database:** 
   Siapkan struktur tabel `address_books` (berelasi ke ID pelanggan di tabel `users`) dan tabel `promos`.
2. **Pembuatan Seeder & Data Dummy:** 
   Gunakan seeder untuk men-generate beberapa data alamat fiktif bagi user Pelanggan. Generate juga beberapa data kode kupon promo aktif dan tidak aktif.
3. **Implementasi Aplikasi:**
   - **Buku Alamat:** Fasilitas bagi Customer untuk menyimpan dan mengelola lebih dari satu alamat.
   - **Promo:** Fasilitas bagi Admin untuk membuat kode diskon baru.

## Kriteria Penerimaan (Acceptance Criteria)
- Data relasional buku alamat tersambung kuat (*cascading*) terhadap pengguna yang menaunginya.
- Promo yang habis masa tenggang (`valid_until`) secara logis dapat difilter di kemudian hari.
