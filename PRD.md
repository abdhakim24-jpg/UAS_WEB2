# Product Requirements Document (PRD)
## Aplikasi Sistem Manajemen Ekspedisi Pengiriman

### 1. Pendahuluan
**1.1 Tujuan Dokumen**
Dokumen ini berfungsi sebagai panduan utama (Single Source of Truth) bagi tim pengembang, desainer, dan pemangku kepentingan dalam membangun **Aplikasi Sistem Manajemen Ekspedisi Pengiriman**.

**1.2 Latar Belakang**
Dengan meningkatnya transaksi digital dan kebutuhan distribusi logistik yang cepat, perusahaan ekspedisi memerlukan sistem yang terpadu untuk melacak pengiriman (*tracking*), mengelola armada dan kurir, serta memberikan transparansi penuh kepada pelanggan secara sistematis.

**1.3 Tujuan Produk**
- Mendigitalisasi proses pembuatan resi dan pencatatan paket.
- Menyediakan pelacakan paket secara *real-time* kepada pengguna.
- Mengoptimalkan pembagian rute, manajemen armada, dan tugas kurir.
- Menyediakan dashboard operasional untuk pelaporan kinerja.

---

### 2. Target Pengguna (User Personas)
1. **Admin / Petugas Operasional Cabang:** 
   Bertugas menginput data paket masuk, mencetak resi pengiriman, menerima barang dari pengirim, menugaskan paket ke kurir, serta memantau pergerakan logistik di cabangnya.
2. **Kurir (Rider / Driver):** 
   Memperbarui status pengiriman paket secara *real-time* (saat barang di-*pick up*, dalam perjalanan transit, atau berhasil di-*drop off* ke tangan penerima), serta mengunggah bukti pengiriman (Proof of Delivery).
3. **Pelanggan (Pengirim & Penerima):** 
   Mengecek dan melacak pergerakan barang kiriman mereka secara mandiri menggunakan Nomor Resi (*Tracking Number*).

---

### 3. Fungsionalitas Utama (Key Features)
1. **Manajemen Resi dan Pengiriman (Shipment Management)**
   - Input formulir paket (data pengirim, penerima, berat fisik, dimensi, asuransi).
   - Generate otomatis Nomor Resi (*Tracking Number*) beserta format Barcode/QR Code.
   - Perhitungan ongkos kirim dinamis berdasarkan zona/jarak, berat barang, dan tipe layanan (Reguler, Kargo, Same-Day).
2. **Sistem Pelacakan (Tracking System)**
   - Halaman pencarian publik (*public tracking page*) berbasis nomor resi tanpa perlu login.
   - Riwayat perjalanan paket (*tracking history*) berurutan berdasarkan waktu dan lokasi operasional.
3. **Aplikasi/Modul Khusus Kurir & Manajemen Armada**
   - Modul *Dispatch*: Menugaskan manifes pengiriman ke kurir yang tersedia.
   - Fitur update status oleh kurir (Diambil, Tiba di Hub, Sedang Diantar, Selesai).
   - Bukti pengiriman elektronik (Tanda tangan digital, foto paket, lokasi GPS koordinat penerimaan).
4. **Laporan & Dashboard Eksekutif**
   - Visualisasi tren pengiriman harian/bulanan.
   - Laporan rekonsiliasi pendapatan ongkos kirim.
   - Laporan kinerja dan SLA (*Service Level Agreement*) kurir.
5. **Fitur Lanjutan (Advanced Features)**
   - **Sistem COD & Rekonsiliasi:** Pelanggan dapat membayar tunai saat paket tiba, dilengkapi fitur pencatatan setor tunai dari kurir ke kasir.
   - **Cetak Label Resi Termal:** Generate PDF label ukuran termal 100x150mm dengan barcode besar.
   - **Scanner Barcode/QR Code:** Pemindai kamera bawaan atau dukungan scanner fisik untuk *bulk-update* status resi di gudang.
   - **Notifikasi Otomatis:** Mengirim status (*push notification*, email, atau WhatsApp) setiap resi berpindah lokasi.
   - **Corporate Wallet:** Deposit saldo prabayar khusus pengguna korporat (B2B).
   - **Optimasi Rute Kurir:** Rekomendasi urutan titik antar (*drop-off*) terpendek menggunakan Maps API.
   - **Asuransi & Klaim:** Opsional tambahan perlindungan barang dan *flow* pengajuan ganti rugi.

---

### 4. Skema Data & Arsitektur

#### 4.1 Penjelasan Naratif Arsitektur & Skema Data
Sistem ini disarankan dibangun menggunakan pendekatan **Modular Monolith** (misal dengan framework Laravel) karena memudahkan pengembangan dan pemeliharaan awal. Basis data utama yang digunakan adalah *Relational Database* (MySQL / PostgreSQL).

Sistem basis data terdiri dari 10 entitas utama untuk mendukung operasional ekspedisi yang komprehensif:
1. **`USERS`**: Entitas manajemen pengguna yang terintegrasi dengan RBAC (Admin, Kurir, Pelanggan).
2. **`BRANCHES` (Cabang/Hub):** Mengelola titik lokasi operasional, seperti kantor agen penerima atau gudang pusat.
3. **`SERVICES` (Layanan Pengiriman):** Master data tipe layanan seperti Reguler, Kargo, atau Express beserta SLA waktu pengiriman.
4. **`VEHICLES` (Armada):** Menyimpan daftar kendaraan operasional milik perusahaan, yang ditugaskan kepada kurir.
5. **`ADDRESS_BOOKS` (Buku Alamat):** Menyimpan daftar alamat pengirim/penerima langganan dari seorang pengguna (*Customer*).
6. **`PROMOS` (Promo/Diskon):** Mengelola data kupon diskon yang dapat diaplikasikan pada saat pembayaran ongkos kirim.
7. **`SHIPMENTS` (Tabel Pengiriman):** *Centerpiece* aplikasi yang memuat referensi dari pengirim, penerima, asal/tujuan cabang, tipe layanan, spesifikasi dimensi/berat, serta total biaya.
8. **`TRACKING_HISTORIES` (Riwayat Pelacakan):** Merupakan log relasional *One-to-Many* dengan `SHIPMENTS` untuk mencatat setiap perubahan status, kurir pemroses, dan lokasi.
9. **`PAYMENTS` (Pembayaran):** Mencatat transaksi pembayaran ongkos kirim dari suatu resi, termasuk metode bayar dan status lunas.
10. **`COMPLAINTS` (Tiket Keluhan):** Sistem layanan kelanggan (*customer service*) untuk menangani masalah pada paket tertentu (misal: barang rusak atau hilang).

#### 4.2 Visualisasi ERD (Entity Relationship Diagram)
Berikut adalah visualisasi hubungan antar ke-10 entitas dalam arsitektur basis data:

```mermaid
erDiagram
    USERS ||--o{ ADDRESS_BOOKS : "menyimpan"
    USERS ||--o{ COMPLAINTS : "membuat"
    USERS ||--o{ SHIPMENTS : "mengirim / menerima"
    USERS ||--o{ TRACKING_HISTORIES : "melakukan update (admin/kurir)"
    VEHICLES ||--o{ USERS : "ditugaskan ke kurir"
    BRANCHES ||--o{ SHIPMENTS : "lokasi asal pengiriman"
    SERVICES ||--o{ SHIPMENTS : "jenis layanan"
    PROMOS ||--o{ PAYMENTS : "diaplikasikan pada"
    SHIPMENTS ||--|{ TRACKING_HISTORIES : "memiliki riwayat"
    SHIPMENTS ||--o| PAYMENTS : "memiliki transaksi"
    SHIPMENTS ||--o{ COMPLAINTS : "dilaporkan pada"
    
    USERS {
        bigint id PK
        string name
        string email
        string password
        string role "enum: admin, courier, customer"
        string phone_number
    }
    
    BRANCHES {
        bigint id PK
        string branch_name
        string branch_type "enum: hub, agent"
        string city
        text address
    }
    
    SERVICES {
        bigint id PK
        string service_name "Reguler, Kargo, Express"
        decimal base_price
        int estimated_days
    }
    
    VEHICLES {
        bigint id PK
        string plate_number "Nomor Polisi"
        string vehicle_type "Motor, Mobil, Truk"
        float max_capacity_kg
    }
    
    ADDRESS_BOOKS {
        bigint id PK
        bigint user_id FK
        string contact_name
        string phone
        text full_address
    }
    
    PROMOS {
        bigint id PK
        string promo_code
        decimal discount_amount
        datetime valid_until
    }
    
    SHIPMENTS {
        bigint id PK
        string tracking_number "Nomor Resi"
        bigint sender_id FK
        bigint receiver_id FK
        bigint origin_branch_id FK
        bigint service_id FK
        float weight_kg
        decimal total_cost
        string current_status
    }
    
    TRACKING_HISTORIES {
        bigint id PK
        bigint shipment_id FK
        bigint updated_by FK "USERS.id"
        string status
        string location
        text proof_of_delivery
        datetime timestamp
    }
    
    PAYMENTS {
        bigint id PK
        bigint shipment_id FK
        bigint promo_id FK "nullable"
        decimal amount_paid
        string payment_method "Cash, Transfer, E-Wallet"
        string status "Pending, Paid"
    }
    
    COMPLAINTS {
        bigint id PK
        bigint shipment_id FK
        bigint user_id FK
        string subject
        text description
        string status "Open, Investigating, Closed"
    }
```

---

### 5. Kebutuhan Non-Fungsional (Non-Functional Requirements)
1. **Keamanan (Security):**
   - Komunikasi data via HTTPS (SSL/TLS).
   - Pengamanan akses modul internal melalui Autentikasi dan Otorisasi yang solid.
   - *Rate limiting* pada API pelacakan publik (Cek Resi) untuk mencegah *scraping* atau DDoS.
2. **Kinerja (Performance):**
   - Kolom `tracking_number` pada database harus diindeks (DB Indexing) agar pencarian riwayat dari jutaan resi tetap berada di bawah 1 detik respons.
3. **Ketersediaan (Availability):**
   - Sistem ditargetkan memiliki tingkat uptime operasional 99.9% mengingat logistik berjalan 24/7.
4. **Skalabilitas (Scalability):**
   - Penyimpanan `proof_of_delivery` (foto bukti pengiriman) sebaiknya di-offload ke penyedia *Cloud Storage / S3 Bucket* pihak ketiga agar tidak membebani kapasitas server utama.
