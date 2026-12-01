# CAPSTONE PROJECT - TUGAS 1
## PERANCANGAN SISTEM INFORMASI

**Kelompok 3:**
- Wahyu Eka Satriawan (2313020175)
- Adimas Galih Nugroho (2313020210)
- Muhammad Iqbal Fathur Rozi (2313020245)
- M. Al Amin (2313020256)

---

## 1. Tema Sistem
**Sistem Informasi Manajemen Operasional Bengkel Sepeda Motor & Layanan Purna Jual Berbasis Web (Motorcycle Workshop Management, Service Queue, Inventory, and Point of Sales System).**

Sistem ini berfokus secara eksklusif pada digitalisasi proses bisnis bengkel kendaraan roda dua (sepeda motor bebek, matic, sport, dan manual), mencakup manajemen antrean layanan servis berkala dan perbaikan mesin, pemantauan status pengerjaan secara waktu nyata (*real-time tracking*), portal interaktif pemilik sepeda motor, pengelolaan persediaan suku cadang motor (*inventory control*), kasir pintar (*Point of Sales* / POS), hingga transparansi informasi antrean melalui layar publik (*public display*).

---

## 2. Judul Sistem
**"Bengkel Motor Pro: Sistem Terpadu Manajemen Antrean Servis Sepeda Motor, Inventaris Suku Cadang, dan Point of Sales (POS) Berbasis Web"**

*(Alternatif Akademik: "Rancang Bangun Sistem Informasi Manajemen Operasional Bengkel Sepeda Motor Terpadu Menggunakan Arsitektur Model-View-Controller Berbasis Web")*

---

## 3. Deskripsi Sistem
**Bengkel Motor Pro** adalah aplikasi web terintegrasi yang dirancang untuk mengotomatisasi dan menyinkronkan seluruh siklus operasional bengkel khusus sepeda motor dalam satu platform terpadu. Dibangun dengan framework **Laravel 11** dan bahasa pemrograman **PHP 8.4**, sistem ini menerapkan arsitektur **Model-View-Controller (MVC)** dan sistem otorisasi berbasis peran ketat (*Role-Based Access Control* / RBAC).

Sistem ini mengoordinasikan interaksi kerja antar divisi bengkel sepeda motor secara mulus (*seamless*):
1. **Layar Display Publik (*Public Display Screen*)**: Memproyeksikan nomor antrean aktif sepeda motor yang sedang diservis, estimasi panggilan, jam digital, serta teks informasi/promosi berjalan (*running text*) di ruang tunggu tanpa mengharuskan pengunjung melakukan login.
2. **Loket Frontdesk (Petugas Meja Depan)**: Menerima kedatangan sepeda motor pelanggan (*walk-in* maupun terdaftar), menerbitkan nomor tiket antrean otomatis harian (format kode: `A-001`, `A-002`, dst.), mengidentifikasi keluhan motor (mesin, pengereman, kelistrikan, CVT/rantai), memilih **satu atau lebih jenis layanan servis sekaligus** (*multi-service selection*), serta menugaskan mekanik motor yang berstatus tersedia.
3. **Panel Kerja Montir / Mekanik**: Memungkinkan teknisi memantau daftar antrean sepeda motor yang ditugaskan kepadanya, mencatat hasil pemeriksaan fisik dan diagnosa teknis motor, **merekomendasikan penambahan jenis layanan servis baru** berdasarkan temuan pemeriksaan kerusakan di lapangan, serta memperbarui siklus status pengerjaan (*checking* $\rightarrow$ *in_service* $ightarrow$ *completed*) dengan satu tombol ("Tandai Selesai").
4. **Portal Mandiri Pelanggan (Role Pelanggan)**: Memberikan akses transparansi penuh kepada pemilik motor terdaftar untuk melihat profil dan identitas sepeda motor miliknya, beralih antara **Mode Terang (*Light Mode*) dan Mode Gelap (*Dark Mode*)** (default: Mode Terang), memantau **Live Stepper Progress Servis Berjalan** secara real-time, melakukan **Konfirmasi (Terima atau Tolak)** atas rekomendasi tindakan servis tambahan dari montir, serta mengarsipkan riwayat servis lunas di menu terdedikasi **"Riwayat Servis"** lengkap dengan cetak nota mandiri.
5. **Kasir & Point of Sales (Kasir)**: Menarik otomatis antrean sepeda motor yang telah selesai diservis, mengakumulasi seluruh biaya jasa servis yang disetujui (*total_service_cost*), menambahkan pemakaian suku cadang motor yang terpakai, menghitung grand total tagihan, mendukung multi-metode pembayaran (*Cash*, *Transfer Bank*, *QRIS*), memotong stok gudang secara otomatis (*atomic transaction*), mencetak nota resmi berformat proporsional 1 halaman pas (*single-page print layout*), serta menyajikan rekapitulasi riwayat transaksi fleksibel (semua riwayat, hari ini/tanggal spesifik, minggu ini, dan bulan ini).
6. **Manajemen Gudang & Katalog Layanan (Admin Gudang)**: Mengelola master paket servis sepeda motor dan inventaris suku cadang (oli mesin, kampas rem, busi, aki, rantai/gir, v-belt, roller CVT), melakukan penyesuaian stok instan (*quick stock adjustment*: tambah, kurang, atau setel), serta memantau peringatan stok menipis (*low-stock alert* $\le 5$ unit).
7. **Profil & Personalisasi Bengkel**: Mengatur identitas bengkel sepeda motor (nama bengkel, alamat resmi, nomor telepon, running text pengumuman, dan logo usaha).

---

## 4. Masalah yang Diselesaikan

| No | Masalah Operasional Bengkel Motor Konvensional | Dampak Negatif | Solusi pada Sistem Bengkel Motor Pro |
|:--:|:---|:---|:---|
| 1 | **Antrean Motor Tidak Teratur & Ruang Tunggu Penuh** | Pemilik motor merasa jenuh dan tidak mengetahui posisi antrean atau estimasi kapan motor mulai dibongkar dan selesai diservis. | Menyediakan **Layar Monitor Publik (*Public Display*)** (*auto-refresh 30s*) di ruang tunggu serta **Portal Pelanggan Mobile-Friendly** dengan *Live Progress Stepper*. |
| 2 | **Keterbatasan Pemilihan Layanan Servis Frontdesk** | Petugas hanya bisa menginput satu jenis servis, padahal motor seringkali butuh tune-up, ganti oli, dan servis rem sekaligus. | Fitur **Pilihan Multi-Layanan Servis (*Multiple Service Selection*)** di loket frontdesk dengan kalkulasi total estimasi biaya otomatis. |
| 3 | **Miskomunikasi Penambahan Servis Montir & Pelanggan** | Montir sering mengganti part atau menambah tindakan servis tanpa persetujuan tertulis pemilik motor, memicu komplain tagihan bengkak. | Modul **Rekomendasi Servis Montir & Konfirmasi Pelanggan**: Montir menginput rekomendasi servis tambahan hasil pemeriksaan fisik, dan pelanggan dapat meninjau serta memilih **Terima** atau **Tolak** langsung dari ponselnya. |
| 4 | **Ketidakjelasan Status Pengerjaan Pasca Servis Selesai** | Pelanggan bingung apakah motor sudah boleh diambil atau sudah lunas, dan antrean selesai sering hilang mendadak dari pantauan. | Standarisasi Siklus Status: Motor yang selesai dikerjakan montir **tetap berstatus berjalan** dengan notifikasi instruksi **"Silakan bayar di kasir"** (Tahap 4 Aktif), dan **baru dianggap benar-benar selesai** setelah kasir memproses pembayaran lunas. |
| 5 | **Pencatatan Stok Sparepart Motor Manual & Selisih Barang** | Oli atau suku cadang fast-moving mendadak kosong saat pengerjaan berlangsung, serta risiko kehilangan suku cadang akibat kelalaian pembukuan. | Modul **Inventaris Cerdas**: Peringatan stok kritis (*low stock alert* $\le 5$ unit) dan pemotongan kuantitas stok otomatis saat kasir memproses pembayaran (*atomic database transaction*). |
| 6 | **Kesalahan Kalkulasi Kasir & Nota Terpisah 2 Halaman** | Penghitungan total biaya jasa servis dan suku cadang motor rawan selisih, serta hasil cetak nota kertas terpotong menjadi 2 halaman secara tidak rapi. | Modul **POS Terintegrasi & Smart Receipt Layout**: Kalkulasi tagihan akurat, nota otomatis menyesuaikan ukuran pas 1 halaman (*print-optimized*), dan rekapitulasi riwayat transaksi multi-filter (harian, mingguan, bulanan). |
| 7 | **Hilangnya Riwayat Servis Sepeda Motor** | Bengkel maupun pelanggan tidak mengetahui riwayat penggantian sparepart terdahulu, menyulitkan diagnosa berkala. | Menu khusus **"Riwayat Servis"** pada akun pelanggan yang mengarsipkan seluruh transaksi servis selesai/lunas lengkap dengan rincian biaya dan tombol cetak nota mandiri. |

---

## 5. Solusi & Fitur Utama

### A. Solusi Terintegrasi
Bengkel Motor Pro menghadirkan solusi rantai operasional tertutup (*closed-loop workflow*) yang menghubungkan seluruh pemangku kepentingan (Frontdesk $\rightarrow$ Mekanik Motor $\rightarrow$ Gudang Sparepart $\rightarrow$ Kasir $\rightarrow$ Pelanggan Motor) melalui satu basis data terpusat, menghilangkan pencatatan kertas (*paperless*), dan menjamin transparansi serta konsistensi data finansial maupun stok suku cadang sepeda motor.

### B. Fitur Utama Sistem

1. **Layar Monitor Publik (*Public Queue Screen*)**:
   - Pemantauan antrean sepeda motor berjalan hari ini secara live tanpa perlu login.
   - Indikator warna status: Kuning (*Waiting*), Oranye (*Checking*), Biru (*In Service*), Hijau (*Completed*).
   - Penayangan identitas bengkel dinamis, jam digital real-time, dan *running text* pengumuman/promo servis motor.
   - Fitur toggle mode tampilan Terang (*Light Mode*) dan Gelap (*Dark Mode*).
   - Auto-refresh otomatis setiap 30 detik.

2. **Panel Petugas Frontdesk (Loket Pendaftaran)**:
   - Pencarian sepeda motor pelanggan lama berdasarkan nomor polisi atau registrasi instan sepeda motor baru (*walk-in customer*).
   - Pembuatan nomor tiket antrean otomatis harian (`A-001`, `A-002`, dst.).
   - **Pemilihan multi-layanan servis** (*checkbox* pilihan lebih dari 1 jenis jasa servis) dengan kalkulasi live total biaya tarif jasa.
   - Penugasan langsung (*assignment*) montir/mekanik yang bertugas.
   - Pemantauan statistik harian jumlah antrean motor aktif dan antrean selesai.

3. **Panel Montir / Mekanik**:
   - Daftar kartu tugas servis sepeda motor yang ditugaskan khusus untuk montir login.
   - Form pencatatan keluhan teknis motor, diagnosa fisik kerusakan, dan catatan solusi perbaikan.
   - **Fitur Rekomendasi Servis Tambahan**: Montir dapat menambahkan jenis layanan servis baru hasil pemeriksaan teknis yang secara otomatis berstatus *pending* menunggu persetujuan pelanggan.
   - Tombol cepat **"Tandai Selesai"** (*1-click status update*) langsung pada kartu antrean dashboard.
   - Riwayat pekerjaan servis motor yang telah diselesaikan oleh teknisi terkait.

4. **Portal Pelanggan (Customer Self-Service Portal)**:
   - Kartu Informasi Identitas Pelanggan (Nama, Email, ID Pelanggan, Tanggal Bergabung).
   - Kartu Informasi Identitas Kendaraan Terdaftar (Nomor Polisi, Merk, Model, Tahun Pembuatan).
   - **Fitur Ganti Mode Tema**: Tombol toggle instan Mode Terang (*Light Mode*) dan Mode Gelap (*Dark Mode*) dengan preferensi default Mode Terang.
   - **Menu Terpisah "Servis Berjalan" (`/pelanggan/servis-berjalan`)**:
     - Memantau live status antrean motor yang sedang diproses bengkel melalui *Visual Stepper* (1: Menunggu Antrean $\rightarrow$ 2: Pemeriksaan Teknis $\rightarrow$ 3: Pengerjaan Servis $\rightarrow$ 4: Silakan Bayar di Kasir).
     - **Menu Konfirmasi Rekomendasi Montir**: Menampilkan notifikasi rincian jasa tambahan, alasan montir, dan estimasi biaya, dilengkapi tombol konfirmasi **"✓ Setujui Rekomendasi"** dan **"✕ Tolak"**.
     - **Status Servis Selesai Belum Bayar**: Jika montir menandai pengerjaan selesai tetapi pelanggan belum membayar di kasir, kartu antrean **tetap berjalan di menu Servis Berjalan** dengan badge status dan banner peringatan *"Silakan bayar di kasir"*.
   - **Menu Terpisah "Riwayat Servis" (`/pelanggan/riwayat`)**:
     - Mengarsipkan seluruh servis yang telah **benar-benar selesai (lunas di kasir)** maupun yang dibatalkan.
     - Menampilkan rincian lengkap biaya jasa servis, suku cadang yang diganti, montir penanggung jawab, tanggal pengerjaan, dan tombol **"🧾 Cetak / Buka Nota Resmi"**.

5. **Panel Kasir & Point of Sales (POS)**:
   - Antrean motor berstatus selesai pengerjaan montir otomatis muncul di daftar siap bayar meja kasir tanpa dibatasi tanggal pendaftaran.
   - Form checkout otomatis mengakumulasi seluruh biaya jasa servis yang disetujui (`total_service_cost`).
   - Penambahan suku cadang motor yang terpakai dengan pencarian cerdas, validasi sisa stok gudang, dan kalkulasi subtotal instan.
   - Multi-metode pembayaran: Tunai (*Cash*) dengan kalkulasi kembalian otomatis, Transfer Bank, dan QRIS.
   - Pemotongan kuantitas stok barang di gudang secara otomatis dalam transaksi atomik (`DB::transaction`).
   - **Smart Print Layout Nota**: Format nota kuitansi ber-kop resmi bengkel yang rapi dan terukur pas dalam 1 halaman kertas (tidak terbelah menjadi 2 halaman).
   - **Laporan Riwayat Transaksi Multi-Periode**: Secara default menampilkan seluruh transaksi, dilengkapi filter dinamis Berdasarkan Hari (Tanggal Spesifik), Minggu Ini, dan Berdasarkan Bulan, beserta total omzet pendapatan bengkel.

6. **Panel Admin Gudang & Katalog Servis**:
   - Manajemen katalog master suku cadang motor (Kode Barang, Nama, Kategori, Harga Jual, Stok).
   - Fitur penyesuaian stok instan (*Quick Stock Adjustment*: Tambah, Kurang, atau Setel nilai stok fisik).
   - Peringatan dini stok menipis (*low-stock warning badge* untuk stok $\le 5$ dan stok kosong).
   - Manajemen master layanan jasa servis sepeda motor (Nama Jasa, Deskripsi, Biaya Tarif, dan Estimasi Durasi Pengerjaan).
   - Pengaturan profil bengkel motor (Nama Usaha, Alamat, Kontak, Running Text pengumuman, dan Unggah Logo Bengkel).

7. **Keamanan & Manajemen Hak Akses (RBAC)**:
   - Isolasi hak akses rute menggunakan `RoleMiddleware` untuk 5 peran pengguna: `admin_gudang`, `kasir`, `petugas`, `montor`, dan `pelanggan`.

---

## 6. Sketsa Perancangan Sistem

### 6. 1. Use Case Diagram

#### a. Penjelasan
Use Case Diagram memodelkan fungsionalitas sistem dari sudut pandang para pengguna (aktor) yang berinteraksi langsung dengan Bengkel Motor Pro:

1. **Aktor yang Terlibat**:
   - **Pelanggan / Pemilik Motor**: Memantau progress antrean berjalan via live stepper, mengonfirmasi (terima/tolak) rekomendasi servis montir, melihat riwayat servis lunas, mencetak nota resmi mandiri, dan melihat monitor antrean publik di ruang tunggu.
   - **Petugas Frontdesk**: Mendaftarkan identitas pemilik dan sepeda motor, menerbitkan nomor tiket antrean harian, memilih satu atau lebih jenis layanan servis motor (*multi-service*), dan menugaskan montir yang tersedia.
   - **Montir / Mekanik**: Melihat daftar motor yang ditugaskan, memperbarui status pengerjaan fisik (*checking*, *in_service*, *completed*), mencatat hasil diagnosa teknis, serta merekomendasikan servis tambahan (*queue services*).
   - **Kasir**: Membuka antrean motor yang siap bayar, menambahkan suku cadang terpakai, memproses pembayaran multi-metode, mencetak nota resmi 1 halaman, dan memfilter riwayat transaksi berdasarkan hari/minggu/bulan.
   - **Admin Gudang**: Mengelola stok dan katalog suku cadang motor, melakukan penyesuaian stok (*quick adjustment*), mengelola master jenis layanan servis motor, serta mengonfigurasi profil dan logo bengkel.

2. **Relasi Use Case (`<<include>>` dan `<<extend>>`)**:
   - Use Case `Memproses Pembayaran POS` meng-`<<include>>` use case `Mengurangi Stok Suku Cadang` dan `Mencetak Nota Pembayaran`.
   - Use Case `Mendaftarkan Antrean Servis` meng-`<<include>>` use case `Memilih Multi Layanan Servis Motor` dan meng-`<<extend>>` use case `Mendaftarkan Sepeda Motor Baru`.
   - Use Case `Pemeriksaan & Servis Motor` meng-`<<extend>>` use case `Rekomendasi Servis Tambahan`.
   - Use Case `Rekomendasi Servis Tambahan` meng-`<<include>>` use case `Konfirmasi Layanan Servis (Terima/Tolak)` oleh Pelanggan.
   - Seluruh akses staf meng-`<<include>>` use case `Autentikasi / Login Sistem`.

---

#### b. Prompt untuk Membuat Gambar Use Case Diagram

##### 1) Prompt Teks Deskriptif untuk AI Image Generator (Midjourney / DALL-E / Canva / ChatGPT / Ideogram)
> *"A professional, clean, strictly monochrome black-and-white UML 2.0 Use Case Diagram for a Web-Based Motorcycle Workshop Management System named 'Bengkel Motor Pro'. Pure white background (#FFFFFF) with high-contrast sharp black line art (#000000) and elegant dark gray accents only. Strictly no color, zero color saturation, strictly black, white, and grayscale line art. The system boundary box is labeled 'Sistem Bengkel Motor Pro' with crisp black borders. Outside the boundary, draw 5 stick-figure actors: 'Pelanggan / Pemilik Motor', 'Petugas Frontdesk', 'Montir / Mekanik', 'Kasir', and 'Admin Gudang'. Inside the boundary, show clean oval use cases connected with solid black line associations: 'Melihat Monitor Antrean Publik', 'Login Multi-Role', 'Daftarkan Sepeda Motor & Pelanggan', 'Pilih Multi Layanan Servis', 'Tugaskan Montir', 'Update Status Pengerjaan (Checking/In Service/Tandai Selesai)', 'Input Diagnosa & Rekomendasi Servis Tambahan', 'Konfirmasi Rekomendasi Servis (Terima/Tolak)', 'Pantau Servis Berjalan (Live Stepper)', 'Lihat Riwayat Servis & Cetak Nota Mandiri', 'Proses Pembayaran POS', 'Tambah Sparepart Motor', 'Potong Stok Otomatis', 'Cetak Nota Resmi', 'Filter Riwayat Transaksi (Hari/Minggu/Bulan)', 'Kelola Master Sparepart & Restock', 'Kelola Master Jasa Servis', dan 'Pengaturan Profil & Logo Bengkel'. Include dashed black arrows with <<include>> and <<extend>> stereotypes. Crisp typography, publication-grade academic software engineering blueprint."*

---

##### 2) Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_UseCase
left to right direction
skinparam packageStyle rectangle
skinparam handwritten false
skinparam monochrome true
skinparam shadowing false
skinparam defaultFontName Arial
skinparam backgroundColor #FFFFFF
skinparam ArrowColor #000000
skinparam ActorBorderColor #000000
skinparam UsecaseBorderColor #000000

actor "Pelanggan / Pemilik Motor" as Pelanggan
actor "Petugas Frontdesk" as Frontdesk
actor "Montir / Mekanik Motor" as Montir
actor "Kasir" as Kasir
actor "Admin Gudang" as Admin

rectangle "Sistem Informasi Bengkel Motor Pro" {
    usecase "Lihat Monitor Antrean Publik" as UC_Display
    usecase "Login & Autentikasi Multi-Role" as UC_Login
    usecase "Daftarkan Pelanggan & Sepeda Motor" as UC_RegKendaraan
    usecase "Buat Antrean Servis Motor" as UC_CreateQueue
    usecase "Pilih Multi Layanan Servis" as UC_MultiService
    usecase "Tugaskan Montir" as UC_AssignMontir
    usecase "Lihat Tugas Servis Motor" as UC_ViewTask
    usecase "Perbarui Status Servis Motor
(Checking -> In Service -> Tandai Selesai)" as UC_UpdateStatus
    usecase "Input Catatan Diagnosa & Rekomendasi Servis Tambahan" as UC_Catatan
    usecase "Pantau Servis Berjalan (Live Stepper)" as UC_LiveTrack
    usecase "Konfirmasi Rekomendasi Servis
(Terima / Tolak)" as UC_ConfirmService
    usecase "Lihat Riwayat Servis & Cetak Nota Mandiri" as UC_CustomerHistory
    usecase "Proses Pembayaran (POS)" as UC_POS
    usecase "Pilih Tambahan Suku Cadang Motor" as UC_AddPart
    usecase "Potong Stok Sparepart Otomatis" as UC_ReduceStock
    usecase "Cetak Nota / Struk Resmi (1 Halaman)" as UC_Receipt
    usecase "Lihat Riwayat Transaksi (Filter Hari/Minggu/Bulan)" as UC_Report
    usecase "Kelola Master Suku Cadang (CRUD)" as UC_Sparepart
    usecase "Penyesuaian Stok (Restock/Opname)" as UC_AdjustStock
    usecase "Kelola Master Jasa Servis Motor" as UC_Services
    usecase "Kelola Pengaturan Profil Bengkel & Logo" as UC_Settings
}

Pelanggan --> UC_Display
Pelanggan --> UC_Login
Pelanggan --> UC_LiveTrack
Pelanggan --> UC_ConfirmService
Pelanggan --> UC_CustomerHistory
Pelanggan --> UC_Receipt

Frontdesk --> UC_Login
Frontdesk --> UC_RegKendaraan
Frontdesk --> UC_CreateQueue
Frontdesk --> UC_MultiService
Frontdesk --> UC_AssignMontir

Montir --> UC_Login
Montir --> UC_ViewTask
Montir --> UC_UpdateStatus
Montir --> UC_Catatan

Kasir --> UC_Login
Kasir --> UC_POS
Kasir --> UC_Report
Kasir --> UC_Receipt

Admin --> UC_Login
Admin --> UC_Sparepart
Admin --> UC_AdjustStock
Admin --> UC_Services
Admin --> UC_Settings

UC_CreateQueue ..> UC_RegKendaraan : <<extend>>
UC_CreateQueue ..> UC_MultiService : <<include>>
UC_Catatan ..> UC_ConfirmService : <<include>>
UC_POS ..> UC_AddPart : <<include>>
UC_POS ..> UC_ReduceStock : <<include>>
UC_POS ..> UC_Receipt : <<include>>
@enduml
```

---

##### 3) Visualisasi Interaktif (Mermaid Diagram)
```mermaid
%%{init: {'theme': 'neutral'}}%%
flowchart LR
    subgraph Aktor
        P([Pelanggan / Pemilik Motor])
        FD([Petugas Frontdesk])
        M([Montir / Mekanik Motor])
        K([Kasir])
        AG([Admin Gudang])
    end

    subgraph "Sistem Bengkel Motor Pro"
        UC1([Melihat Monitor Antrean Publik])
        UC2([Login Multi-Role])
        UC3([Daftarkan Sepeda Motor & Antrean])
        UC4([Pilih Multi Layanan Servis])
        UC5([Penugasan Montir])
        UC6([Perbarui Status Pengerjaan Motor])
        UC7([Diagnosa & Rekomendasi Servis Tambahan])
        UC8([Konfirmasi Rekomendasi Terima/Tolak])
        UC9([Pantau Servis Berjalan Live Stepper])
        UC10([Lihat Riwayat Servis & Cetak Nota Mandiri])
        UC11([Proses Pembayaran POS])
        UC12([Potong Stok Sparepart Otomatis])
        UC13([Cetak Nota Struk Resmi 1 Halaman])
        UC14([Filter Riwayat Transaksi Hari/Minggu/Bulan])
        UC15([Kelola Katalog Suku Cadang & Restock])
        UC16([Kelola Master Jasa Servis Motor])
        UC17([Pengaturan Profil & Logo Bengkel])
    end

    P --> UC1
    P --> UC2
    P --> UC8
    P --> UC9
    P --> UC10
    P -.-> UC13

    FD --> UC2
    FD --> UC3
    FD --> UC4
    FD --> UC5

    M --> UC2
    M --> UC6
    M --> UC7

    K --> UC2
    K --> UC11
    K --> UC13
    K --> UC14

    AG --> UC2
    AG --> UC15
    AG --> UC16
    AG --> UC17

    UC3 -.->|<<include>>| UC4
    UC7 -.->|<<include>>| UC8
    UC11 -.->|<<include>>| UC12
    UC11 -.->|<<include>>| UC13
```

---

### 6. 2. Activity Diagram

#### a. Penjelasan
Activity Diagram memodelkan aliran kerja operasional bengkel terpadu secara berurutan melintasi 5 jalur swimlane:
1. **Pemilik Motor / Pelanggan**: Datang ke bengkel membawa sepeda motor, memantau live stepper status servis dari portal pelanggan atau layar monitor publik, menyetujui/menolak rekomendasi perbaikan montir, melakukan pembayaran di kasir, dan menerima nota bukti bayar serta unit sepeda motor.
2. **Petugas Frontdesk**: Mencari plat nomor motor pelanggan atau mendaftarkan pelanggan & motor baru, memilih satu atau lebih jenis layanan servis (*multi-service*), dan menugaskan montir yang tersedia.
3. **Sistem Bengkel Motor Pro**: Menghasilkan nomor tiket antrean otomatis (`A-00x`), memperbarui antrean ke status *waiting*, memancarkan data ke layar monitor publik, mengelola state transisi pengerjaan, memvalidasi stok suku cadang, dan mencatat transaksi atomik.
4. **Montir / Mekanik**: Mengambil antrean tugas motor, memulai pemeriksaan (*checking*), menginput catatan diagnosa teknis dan rekomendasi servis tambahan jika ditemukan kerusakan tersembunyi, melakukan pengerjaan fisik (*in_service*), dan menekan "Tandai Selesai" (*completed*).
5. **Kasir**: Menerima motor berstatus selesai montir, memilih pemakaian suku cadang motor tambahan, memproses pembayaran multi-metode, memotong stok gudang, dan mencetak nota resmi 1 halaman. Setelah transaksi dibayar lunas, status antrean berpindah secara permanen ke Riwayat Servis pelanggan.

---

#### b. Prompt untuk Membuat Gambar Activity Diagram

##### 1) Prompt Teks Deskriptif untuk AI Image Generator
> *"A professional, clean, strictly monochrome black-and-white UML 2.0 Activity Diagram with swimlanes for a Motorcycle Workshop Management Workflow. Pure white background (#FFFFFF) with sharp high-contrast black vector lines (#000000) and grayscale shading only. Zero color, strictly no color saturation. Swimlanes partitions: 'Pemilik Motor / Pelanggan', 'Petugas Frontdesk', 'Montir / Mekanik', 'Sistem Bengkel Motor Pro', and 'Kasir'. Starts with an initial solid black circle node at Pemilik Motor 'Datang Membawa Sepeda Motor', moves to Frontdesk 'Input Plat Motor, Pilih Multi-Layanan Servis & Tugaskan Montir', Sistem 'Generate Nomor Antrean & Tampilkan di Monitor Publik', Montir 'Mulai Pemeriksaan -> Rekomendasikan Servis Tambahan jika perlu', Pelanggan 'Konfirmasi Rekomendasi (Terima/Tolak)', Montir 'Kerjakan Servis -> Tandai Selesai', Sistem 'Ubah Status ke Selesai & Kasir (Menunggu Pembayaran)', Pelanggan 'Melihat Status Silakan Bayar di Kasir pada Stepper', Kasir 'Buka POS -> Tambah Sparepart -> Pilih Metode Bayar', Sistem 'Validasi Stok, Potong Stok Gudang & Catat Transaksi Lunas', Kasir 'Cetak Struk/Nota Resmi 1 Halaman', Sistem 'Pindahkan Antrean ke Riwayat Servis Pelanggan', and ends at Pemilik Motor 'Menerima Nota & Sepeda Motor Selesai' terminating at a black-and-white bullseye final node. Formal software engineering vector diagram."*

---

##### 2) Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_Activity
skinparam defaultFontName Arial
skinparam monochrome true
skinparam shadowing false
skinparam backgroundColor #FFFFFF
skinparam ArrowColor #000000

|Pemilik Motor / Pelanggan|
start
:Datang membawa sepeda motor;
:Menyampaikan keluhan ke frontdesk;

|Petugas Frontdesk|
:Input / Cari Data Sepeda Motor;
if (Motor Terdaftar?) then (Ya)
    :Pilih data sepeda motor yang ada;
else (Tidak / Walk-in)
    :Daftarkan data pelanggan & motor baru;
endif
:Pilih satu atau lebih jenis layanan servis;
:Tugaskan montir yang tersedia;
:Klik "Daftarkan ke Antrean";

|Sistem Bengkel Motor Pro|
:Generate nomor antrean otomatis (A-00x);
:Simpan antrean dengan status "waiting";
:Perbarui tampilan Layar Monitor Publik;

|Montir / Mekanik Motor|
:Lihat daftar tugas di dashboard montir;
:Klik "Mulai Pengecekan" (status: checking);
:Lakukan pemeriksaan fisik sepeda motor;
if (Perlu servis tambahan?) then (Ya)
    :Input rekomendasi servis tambahan & catatan;
    |Pemilik Motor / Pelanggan|
    :Terima notifikasi di menu Servis Berjalan;
    if (Keputusan Pelanggan?) then (Setujui)
        :Klik "Setujui Rekomendasi";
    else (Tolak)
        :Klik "Tolak";
    endif
    |Montir / Mekanik Motor|
endif
:Klik "Mulai Servis" (status: in_service);
:Lakukan pengerjaan fisik perbaikan & tune-up;
:Klik tombol "Tandai Selesai";

|Sistem Bengkel Motor Pro|
:Update status pengerjaan ke "completed";
:Status tetap berjalan dengan keterangan "Silakan bayar di kasir";
:Tampilkan di daftar siap bayar Kasir POS;

|Pemilik Motor / Pelanggan|
:Melihat instruksi "Silakan bayar di kasir" pada Stepper Berjalan;
:Menuju meja kasir;

|Kasir|
:Buka menu POS & pilih antrean sepeda motor;
:Sistem otomatis memuat seluruh jasa servis yang disetujui;
if (Ada penggantian sparepart?) then (Ya)
    :Pilih suku cadang motor & input kuantitas;
endif
:Pilih metode pembayaran (Cash / Transfer / QRIS);
:Input nominal uang & hitung kembalian;
:Klik "Proses Pembayaran & Cetak";

|Sistem Bengkel Motor Pro|
:Validasi kecukupan stok sparepart di database;
:Simpan data Transaction & TransactionDetail;
:Kurangi stok suku cadang secara atomik;
:Keluarkan antrean dari menu Servis Berjalan;
:Pindahkan antrean ke menu "Riwayat Servis" (status: LUNAS);

|Kasir|
:Cetak nota kuitansi resmi (layout 1 halaman pas);
:Serahkan nota pembayaran & kunci sepeda motor;

|Pemilik Motor / Pelanggan|
:Menerima nota pembayaran & sepeda motor;
:Dapat melihat riwayat servis lunas & cetak nota kapan saja;
stop
@enduml
```

---

##### 3) Visualisasi Interaktif (Mermaid Diagram)
```mermaid
%%{init: {'theme': 'neutral'}}%%
flowchart TD
    Start((Mulai)) --> A1[Pelanggan Datang Membawa Sepeda Motor]
    A1 --> A2[Frontdesk Input Plat & Pilih Multi-Layanan Servis]
    A2 --> A3[Frontdesk Tugaskan Montir Tersedia]
    A3 --> A4[Sistem Terbitkan Nomor Antrean A-00x & Status Waiting]
    A4 --> A5[Montir Ambil Tugas & Mulai Pengecekan Checking]
    
    A5 --> D1{Perlu Tambahan Servis?}
    D1 -- Ya --> A6[Montir Input Rekomendasi Servis Tambahan]
    A6 --> A7[Pelanggan Tinjau Rekomendasi di Portal]
    A7 --> D2{Keputusan Pelanggan?}
    D2 -- Setujui --> A8[Layanan Tambahan Diterima]
    D2 -- Tolak --> A9[Layanan Tambahan Dibatalkan]
    A8 --> A10[Montir Mulai Pengerjaan Servis In Service]
    A9 --> A10
    D1 -- Tidak --> A10
    
    A10 --> A11[Montir Selesaikan Servis & Klik Tandai Selesai]
    A11 --> A12[Sistem Set Status Selesai - Keterangan: Silakan Bayar di Kasir]
    A12 --> A13[Pelanggan Menuju Kasir Sesuai Petunjuk Stepper]
    
    A13 --> A14[Kasir Buka POS: Muat Jasa Servis & Tambah Sparepart]
    A14 --> A15[Kasir Pilih Metode Bayar Cash/Transfer/QRIS]
    A15 --> A16[Sistem Proses Transaksi Atomik & Potong Stok Sparepart]
    A16 --> A17[Kasir Cetak Nota Resmi Layout 1 Halaman Pas]
    A17 --> A18[Sistem Pindahkan Antrean ke Riwayat Servis Pelanggan]
    A18 --> End((Selesai))
```

---

### 6. 3. Sequence Diagram

#### 6. 3. 1. Sequence Diagram Aktor Petugas Frontdesk (Pendaftaran Antrean Sepeda Motor & Pemilihan Multi Layanan Servis)

##### a. Penjelasan Skenario & Objek
Skenario ini memodelkan proses saat Petugas Frontdesk menerima kedatangan pelanggan sepeda motor di meja depan, mencari data motor atau mendaftarkan motor baru, memilih **satu atau lebih jenis paket servis sekaligus**, menetapkan montir, dan mencatat antrean ke database.

- **Partisipan yang Terlibat**:
  - `Petugas Frontdesk (Actor)`: Petugas loket meja depan.
  - `:CreateQueueView`: Antarmuka formulir pendaftaran antrean (`petugas/create.blade.php`).
  - `:FrontdeskController`: Controller pengendali logika pendaftaran antrean.
  - `:Kendaraan (Model)`: Model entitas sepeda motor pelanggan.
  - `:Queue (Model)`: Model antrean utama bengkel.
  - `:QueueService (Model)`: Model pivot penyimpan daftar layanan servis yang diambil.
  - `:DB (Database MySQL)`: Basis data penyimpanan sistem.
  - `:DashboardView`: Antarmuka dashboard loket frontdesk.

##### b. Prompt AI Image Generator
> *"A professional, clean, strictly monochrome black-and-white UML 2.0 Sequence Diagram showing the Motorcycle Service Queue Registration with Multiple Service Selection. Pure white background (#FFFFFF) with high-contrast sharp black line art (#000000) and grayscale shading only. Strictly no color, zero color saturation. Lifelines from left to right: 'Petugas Frontdesk (Actor)', ':CreateQueueView', ':FrontdeskController', ':Kendaraan (Model)', ':Queue (Model)', ':QueueService (Model)', and ':DB (MySQL)'. Messages depict: Petugas opening form, inputting motorcycle plate number, checking multiple service options (Tune Up, Ganti Oli), controller validating input, saving Kendaraan, generating daily queue number (A-001), inserting Queue record with status 'waiting', bulk inserting QueueService items with status 'confirmed', and redirecting with success message. Rectangular activation lifelines, solid message arrows with black text, dashed return lines, publication-grade academic software blueprint."*

##### c. Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_Sequence_Frontdesk
skinparam defaultFontName Arial
skinparam monochrome true
skinparam shadowing false
skinparam backgroundColor #FFFFFF
skinparam ArrowColor #000000
skinparam ParticipantBorderColor #000000
skinparam LifeLineBorderColor #000000
skinparam ParticipantPadding 15
skinparam BoxPadding 10

autonumber

actor "Petugas Frontdesk" as FD
boundary "CreateQueueView
(petugas.create)" as V_Create
control "FrontdeskController" as C_Queue
entity "Kendaraan
(Model)" as M_Kendaraan
entity "Queue
(Model)" as M_Queue
entity "QueueService
(Model)" as M_QService
database "Database
(MySQL)" as DB
boundary "DashboardView
(petugas.dashboard)" as V_Dash

FD -> V_Create : Buka formulir pendaftaran motor
V_Create --> FD : Tampilkan form motor & checkbox multi-layanan servis

FD -> V_Create : Input Plat Motor, Pilih Multi Jasa Servis (service_ids[]) & Montir
V_Create -> C_Queue : POST /petugas/antrean (formData)
activate C_Queue

C_Queue -> C_Queue : validate(request)
alt Motor Baru / Walk-in
    C_Queue -> M_Kendaraan : create(data_kendaraan)
    M_Kendaraan -> DB : INSERT INTO kendaraans
    DB --> M_Kendaraan : return $kendaraan_id
end

C_Queue -> C_Queue : generateQueueNumber() -> "A-001"
C_Queue -> M_Queue : create([nomor_antrean, kendaraan_id, montor_id, status='waiting'])
activate M_Queue
M_Queue -> DB : INSERT INTO queues
DB --> M_Queue : return $queue
deactivate M_Queue

loop Setiap service_id yang dipilih (service_ids[])
    C_Queue -> M_QService : create([queue_id, service_id, biaya, status='confirmed'])
    activate M_QService
    M_QService -> DB : INSERT INTO queue_services
    DB --> M_QService : return success
    deactivate M_QService
end

C_Queue --> V_Dash : redirect()->route('petugas.dashboard') with('success')
deactivate C_Queue
V_Dash --> FD : Tampilkan antrean baru di tabel antrean aktif
@enduml
```

##### d. Visualisasi Interaktif (Mermaid Diagram)
```mermaid
%%{init: {'theme': 'neutral'}}%%
sequenceDiagram
    autonumber
    actor FD as Petugas Frontdesk
    participant V as :CreateQueueView
    participant C as :FrontdeskController
    participant K as :Kendaraan
    participant Q as :Queue
    participant QS as :QueueService
    participant DB as :Database

    FD->>V: Buka Form Pendaftaran Antrean
    V-->>FD: Tampilkan Form & Pilihan Multi-Layanan
    FD->>V: Submit Data Motor, Multi-Servis & Montir
    V->>C: POST /petugas/antrean
    activate C
    C->>C: Validasi Data Input
    opt Motor Baru
        C->>K: create(data_motor)
        K->>DB: INSERT INTO kendaraans
        DB-->>K: return motor_id
    end
    C->>Q: create(antrean, status='waiting')
    Q->>DB: INSERT INTO queues
    DB-->>Q: return queue_id
    loop Untuk Setiap Jasa Servis Terpilih
        C->>QS: create(queue_id, service_id, status='confirmed')
        QS->>DB: INSERT INTO queue_services
    end
    C-->>V: Redirect ke Dashboard dengan Notifikasi Sukses
    deactivate C
```

---

#### 6. 3. 2. Sequence Diagram Aktor Montir / Mekanik Motor (Pemeriksaan Teknis, Rekomendasi Servis Tambahan, & Tandai Selesai)

##### a. Penjelasan Skenario & Objek
Skenario ini memodelkan interaksi teknisi saat menerima penugasan servis sepeda motor, memulai pemeriksaan fisik (*checking*), merekomendasikan servis tambahan hasil diagnosa, melakukan perbaikan (*in_service*), dan menandai selesai pengerjaan.

- **Partisipan yang Terlibat**:
  - `Montir / Mekanik (Actor)`: Teknisi bengkel yang menangani fisik motor.
  - `:MontirDashboardView`: Tampilan dashboard montir (`montir/dashboard.blade.php`).
  - `:MontirDetailView`: Tampilan formulir pemeriksaan dan detail servis (`montir/show.blade.php`).
  - `:MontirController`: Controller pengendali alur teknis servis montir.
  - `:QueueService (Model)`: Model penyimpan rekomendasi servis tambahan.
  - `:Queue (Model)`: Model antrean servis motor.
  - `:DB (MySQL)`: Basis data penyimpanan sistem.

##### b. Prompt AI Image Generator
> *"A professional, clean, strictly monochrome black-and-white UML 2.0 Sequence Diagram showing a Motorcycle Mechanic Examination, Service Recommendation, and Completion Workflow. Pure white background (#FFFFFF) with high-contrast sharp black vector line art (#000000) and grayscale shading only. Zero color, strictly no color saturation. Lifelines: 'Montir / Mekanik (Actor)', ':MontirDashboardView', ':MontirDetailView', ':MontirController', ':QueueService (Model)', ':Queue (Model)', and ':DB (MySQL)'. Messages depict: Montir opening dashboard, updating status to checking, opening detail view, diagnosing motor, submitting additional service recommendation (QueueService status='pending'), updating status to in_service, executing repair, clicking 'Tandai Selesai' button (status='completed'), database updating queue, and notifying that motorcycle now awaits cashier payment. Clean rectangular lifelines, solid message arrows, dashed return arrows, professional monochrome software engineering diagram."*

##### c. Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_Sequence_Montir
skinparam defaultFontName Arial
skinparam monochrome true
skinparam shadowing false
skinparam backgroundColor #FFFFFF
skinparam ArrowColor #000000
skinparam ParticipantBorderColor #000000
skinparam LifeLineBorderColor #000000
skinparam ParticipantPadding 15
skinparam BoxPadding 10

autonumber

actor "Montir / Mekanik" as M
boundary "MontirDashboardView
(montir.dashboard)" as V_Dash
boundary "MontirDetailView
(montir.show)" as V_Show
control "MontirController" as C_Montir
entity "QueueService
(Model)" as M_QS
entity "Queue
(Model)" as M_Queue
database "Database
(MySQL)" as DB

M -> V_Dash : Buka dashboard tugas montir
V_Dash --> M : Tampilkan kartu antrean motor ditugaskan

M -> V_Dash : Klik "Mulai Pengecekan"
V_Dash -> C_Montir : PATCH /montir/antrean/{id}/status (status='checking')
activate C_Montir
C_Montir -> M_Queue : update(['status' => 'checking'])
M_Queue -> DB : UPDATE queues SET status='checking'
C_Montir --> V_Dash : Refresh status kartu
deactivate C_Montir

M -> V_Show : Buka form pemeriksaan & diagnosa teknis
M -> V_Show : Input rekomendasi servis tambahan (service_id, catatan)
V_Show -> C_Montir : POST /montir/antrean/{id}/services
activate C_Montir
C_Montir -> M_QS : create([queue_id, service_id, catatan, status='pending'])
M_QS -> DB : INSERT INTO queue_services (status: pending)
C_Montir --> V_Show : Tampilkan rekomendasi menunggu konfirmasi pelanggan
deactivate C_Montir

M -> V_Dash : Klik "Mulai Servis"
V_Dash -> C_Montir : PATCH /montir/antrean/{id}/status (status='in_service')
activate C_Montir
C_Montir -> M_Queue : update(['status' => 'in_service'])
M_Queue -> DB : UPDATE queues SET status='in_service'
C_Montir --> V_Dash : Refresh status
deactivate C_Montir

M -> V_Dash : Klik tombol "Tandai Selesai"
V_Dash -> C_Montir : PATCH /montir/antrean/{id}/status (status='completed')
activate C_Montir
C_Montir -> M_Queue : update(['status' => 'completed'])
M_Queue -> DB : UPDATE queues SET status='completed'
C_Montir --> V_Dash : Kartu status berubah: "Selesai (Menunggu Kasir)"
deactivate C_Montir
@enduml
```

##### d. Visualisasi Interaktif (Mermaid Diagram)
```mermaid
%%{init: {'theme': 'neutral'}}%%
sequenceDiagram
    autonumber
    actor M as Montir / Mekanik
    participant V as :MontirDashboardView
    participant C as :MontirController
    participant QS as :QueueService
    participant Q as :Queue
    participant DB as :Database

    M->>V: Buka Dashboard & Klik "Mulai Pengecekan"
    V->>C: PATCH /montir/antrean/{id}/status (checking)
    activate C
    C->>Q: update(status='checking')
    Q->>DB: UPDATE queues
    C-->>V: Status Berubah ke Pemeriksaan Teknis
    deactivate C

    opt Ditemukan Kerusakan Tambahan
        M->>C: POST /montir/antrean/{id}/services (rekomendasi baru)
        activate C
        C->>QS: create(queue_id, service_id, status='pending')
        QS->>DB: INSERT INTO queue_services
        C-->>V: Rekomendasi Terkirim ke Portal Pelanggan
        deactivate C
    end

    M->>V: Klik "Mulai Servis" (status: in_service)
    V->>C: PATCH /montir/antrean/{id}/status
    C->>Q: update(status='in_service')
    Q->>DB: UPDATE queues

    M->>V: Pengerjaan Usai, Klik "Tandai Selesai"
    V->>C: PATCH /montir/antrean/{id}/status (completed)
    activate C
    C->>Q: update(status='completed')
    Q->>DB: UPDATE queues
    C-->>V: Status Pengerjaan Selesai (Menunggu Pembayaran Kasir)
    deactivate C
```

---

#### 6. 3. 3. Sequence Diagram Aktor Kasir (Checkout POS & Potong Stok Suku Cadang Motor)

##### a. Penjelasan Skenario & Objek
Skenario ini memodelkan proses saat kasir memproses pembayaran antrean motor selesai, menghitung akumulasi seluruh jasa servis yang disetujui, menambahkan suku cadang terpakai, memotong kuantitas stok gudang dalam transaksi atomik (`DB::transaction`), mencetak nota resmi 1 halaman pas, dan melihat rekap transaksi berfilter periode.

- **Partisipan yang Terlibat**:
  - `Kasir (Actor)`: Petugas meja kasir.
  - `:POSView`: Antarmuka kasir pintar POS (`kasir/pos.blade.php`).
  - `:POSController`: Controller pemroses transaksi kasir.
  - `:Sparepart (Model)`: Model stok suku cadang motor.
  - `:DB (Transaction)`: Fasade transaksi atomik basis data.
  - `:Transaction (Model)`: Model bukti pembayaran transaksi.
  - `:TransactionDetail (Model)`: Model item suku cadang transaksi.
  - `:ReceiptView`: Format cetak nota kuitansi resmi (`kasir/receipt.blade.php`).

##### b. Prompt AI Image Generator
> *"A professional, clean, strictly monochrome black-and-white UML 2.0 Sequence Diagram showing the Point of Sales (POS) Checkout, Inventory Deduction, and Single-Page Receipt Printing Process. Pure white background (#FFFFFF) with high-contrast sharp black line art (#000000) and grayscale shading only. Strictly no color, zero color saturation. Lifelines from left to right: 'Kasir (Actor)', ':POSView', ':POSController', ':Sparepart (Model)', ':DB (Database Transaction)', ':Transaction (Model)', ':TransactionDetail (Model)', and ':ReceiptView'. Messages show: Kasir selecting finished queue, system populating multi-services cost, Kasir adding spare parts and choosing payment method, controller verifying stock sufficiency, opening DB transaction, saving transaction, writing detail items, decrementing spare part stock, committing transaction, and rendering print-ready 1-page receipt. Clean rectangular lifelines, solid message arrows with black text, dashed return lines, publication-grade software engineering diagram."*

##### c. Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_Sequence_Kasir
skinparam defaultFontName Arial
skinparam monochrome true
skinparam shadowing false
skinparam backgroundColor #FFFFFF
skinparam ArrowColor #000000
skinparam ParticipantBorderColor #000000
skinparam LifeLineBorderColor #000000
skinparam ParticipantPadding 15
skinparam BoxPadding 10

autonumber

actor "Kasir" as K
boundary "POSView
(kasir.pos)" as V_POS
control "POSController" as C_POS
entity "Queue
(Model)" as M_Queue
entity "Sparepart
(Model)" as M_Part
database "DB Transaction
(MySQL)" as DB
entity "Transaction
(Model)" as M_Trx
entity "TransactionDetail
(Model)" as M_Detail
boundary "ReceiptView
(kasir.receipt)" as V_Receipt

K -> V_POS : Buka menu POS & pilih antrean siap bayar
V_POS --> K : Tampilkan rincian motor & akumulasi seluruh jasa servis

K -> V_POS : Input sparepart terpakai & pilih metode bayar (Cash/Transfer/QRIS)
V_POS -> C_POS : POST /kasir/pos (queue_id, spareparts[], pembayaran)
activate C_POS

C_POS -> DB : beginTransaction()
activate DB

C_POS -> M_Queue : Ambil total_service_cost dari seluruh queueServices disetujui
loop Untuk Setiap Item Sparepart Terpakai
    C_POS -> M_Part : checkStock(sparepart_id, qty)
    M_Part -> DB : SELECT stok FROM spareparts
    DB --> M_Part : return current_stock
    C_POS -> M_Part : decrement('stok', qty)
    M_Part -> DB : UPDATE spareparts SET stok = stok - qty
end

C_POS -> M_Trx : create(total_jasa, total_sparepart, total_pembayaran, metode)
M_Trx -> DB : INSERT INTO transactions
DB --> M_Trx : return $transaction_id

loop Simpan Detail Item Suku Cadang
    C_POS -> M_Detail : create(trx_id, sparepart_id, qty, subtotal)
    M_Detail -> DB : INSERT INTO transaction_details
end

C_POS -> DB : commit()
deactivate DB

C_POS --> V_Receipt : redirect()->route('kasir.transactions.receipt', $trx)
deactivate C_POS

V_Receipt --> K : Buka layout nota kuitansi ber-kop resmi (pas 1 halaman)
K -> V_Receipt : Cetak nota / struk untuk diserahkan ke pelanggan
@enduml
```

##### d. Visualisasi Interaktif (Mermaid Diagram)
```mermaid
%%{init: {'theme': 'neutral'}}%%
sequenceDiagram
    autonumber
    actor K as Kasir
    participant V as :POSView
    participant C as :POSController
    participant SP as :Sparepart
    participant DB as :DB Transaction
    participant T as :Transaction
    participant R as :ReceiptView

    K->>V: Pilih Antrean & Masukkan Sparepart Terpakai
    V->>C: POST /kasir/pos (Checkout)
    activate C
    C->>DB: DB::beginTransaction()
    activate DB
    loop Setiap Sparepart
        C->>SP: Validasi & Kurangi Stok (decrement)
        SP->>DB: UPDATE spareparts SET stok = stok - qty
    end
    C->>T: create(total_jasa + total_sparepart, metode)
    T->>DB: INSERT INTO transactions & transaction_details
    C->>DB: DB::commit()
    deactivate DB
    C-->>R: Redirect ke Nota Pembayaran
    deactivate C
    R-->>K: Tampilkan Format Nota Resmi 1 Halaman Pas
```

---

#### 6. 3. 4. Sequence Diagram Aktor Admin Gudang (Manajemen Restock / Penyesuaian Stok & Master Layanan)

##### a. Penjelasan Skenario & Objek
Skenario ini memodelkan tugas Admin Gudang dalam mengaudit stok suku cadang, melakukan penyesuaian kuantitas (*quick stock adjustment*: tambah, kurang, setel), mengelola katalog master jasa servis motor, serta memperbarui profil bengkel.

- **Partisipan yang Terlibat**:
  - `Admin Gudang (Actor)`: Petugas kontrol persediaan suku cadang.
  - `:SparepartIndexView`: Tampilan katalog inventaris suku cadang (`admin/spareparts/index.blade.php`).
  - `:InventoryController`: Controller penangan penyesuaian dan audit stok.
  - `:Sparepart (Model)`: Model data suku cadang sepeda motor.
  - `:Database (DB MySQL)`: Basis data penyimpanan kuantitas barang.

##### b. Prompt AI Image Generator
> *"A professional, clean, strictly monochrome black-and-white UML 2.0 Sequence Diagram showing the Sparepart Inventory Restock and Stock Adjustment workflow in a Motorcycle Workshop System. Pure white background (#FFFFFF) with sharp high-contrast black line art (#000000) and grayscale shading only. Strictly no color, zero color saturation. Lifelines from left to right: 'Admin Gudang (Actor)', ':SparepartIndexView', ':InventoryController', ':Sparepart (Model)', and ':DB (MySQL)'. Messages illustrate: Admin opening sparepart catalog, clicking quick adjustment modal on a low-stock part, selecting adjustment type (add/subtract/set) and inputting quantity, submitting form, controller validating values, model updating stock column, database executing update query, and view refreshing with updated stock status. Clean rectangular lifelines, solid message arrows with black text, dashed return lines, publication-grade academic software blueprint."*

##### c. Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_Sequence_Admin
skinparam defaultFontName Arial
skinparam monochrome true
skinparam shadowing false
skinparam backgroundColor #FFFFFF
skinparam ArrowColor #000000
skinparam ParticipantBorderColor #000000
skinparam LifeLineBorderColor #000000
skinparam ParticipantPadding 15
skinparam BoxPadding 10

autonumber

actor "Admin Gudang" as AG
boundary "SparepartIndexView
(admin.spareparts.index)" as V_Parts
control "InventoryController" as C_Part
entity "Sparepart
(Model)" as M_Part
database "Database
(MySQL)" as DB

AG -> V_Parts : Buka katalog suku cadang motor
V_Parts --> AG : Tampilkan tabel stok & badge peringatan stok menipis

AG -> V_Parts : Klik tombol "Penyesuaian Stok" pada part kritis
V_Parts --> AG : Tampilkan modal form adjustment (Tambah / Kurang / Setel)

AG -> V_Parts : Submit jenis penyesuaian & jumlah stok fisik
V_Parts -> C_Part : POST /admin/spareparts/{id}/adjust-stock (type, amount)
activate C_Part

C_Part -> C_Part : validate(type, amount)
C_Part -> M_Part : findOrFail(id)
M_Part -> DB : SELECT * FROM spareparts WHERE id = ?
DB --> M_Part : return $sparepart

alt Tipe "Tambah" (Restock Masuk)
    C_Part -> M_Part : increment('stok', amount)
    M_Part -> DB : UPDATE spareparts SET stok = stok + amount
else Tipe "Kurang" (Barang Rusak / Keluar)
    C_Part -> M_Part : decrement('stok', amount)
    M_Part -> DB : UPDATE spareparts SET stok = stok - amount
else Tipe "Setel" (Opname Fisik)
    C_Part -> M_Part : update(['stok' => amount])
    M_Part -> DB : UPDATE spareparts SET stok = amount
end

C_Part --> V_Parts : redirect()->back() with('success', 'Stok berhasil diperbarui!')
deactivate C_Part

V_Parts --> AG : Tampilkan kuantitas stok terkini & hilangkan peringatan kritis
@enduml
```

##### d. Visualisasi Interaktif (Mermaid Diagram)
```mermaid
%%{init: {'theme': 'neutral'}}%%
sequenceDiagram
    autonumber
    actor AG as Admin Gudang
    participant V as :SparepartIndexView
    participant C as :InventoryController
    participant S as :Sparepart
    participant DB as :Database

    AG->>V: Buka Katalog Suku Cadang Motor
    V-->>AG: Tampilkan Daftar Stok & Peringatan Stok Menipis
    AG->>V: Pilih Part & Input Penyesuaian (Tambah/Kurang/Setel)
    V->>C: POST /admin/spareparts/{id}/adjust-stock
    activate C
    C->>S: findOrFail(sparepart_id)
    alt Tipe Tambah (Restock)
        C->>S: increment('stok', jumlah)
    else Tipe Kurang (Kerusakan)
        C->>S: decrement('stok', jumlah)
    else Tipe Setel (Stok Opname)
        C->>S: update(['stok' => jumlah])
    end
    S->>DB: UPDATE spareparts
    C-->>V: Redirect dengan Pesan Sukses
    deactivate C
    V-->>AG: Tampilkan Angka Stok Baru Terkini
```

---

#### 6. 3. 5. Sequence Diagram Aktor Pelanggan (Portal Pelanggan: Live Tracking Servis Berjalan, Konfirmasi Rekomendasi Montir, Alur "Silakan Bayar di Kasir", & Riwayat Servis / Nota)

##### a. Penjelasan Skenario & Objek
Skenario ini memodelkan interaksi pemilik sepeda motor pada Portal Pelanggan, meliputi monitoring tahapan pengerjaan motor via live stepper di menu Servis Berjalan, menyetujui atau menolak rekomendasi servis tambahan dari montir, alur status "Silakan bayar di kasir" saat servis selesai montir, serta pengarsipan transaksi di menu Riwayat Servis lengkap dengan akses nota resmi mandiri.

- **Partisipan yang Terlibat**:
  - `Pelanggan / Pemilik Motor (Actor)`: Pengguna login pemilik motor.
  - `:PelangganView`: Antarmuka portal pelanggan (`pelanggan/dashboard.blade.php` & `pelanggan/active.blade.php`).
  - `:PelangganController`: Controller pengendali portal pelanggan.
  - `:Queue (Model)`: Model antrean sepeda motor.
  - `:QueueService (Model)`: Model rincian dan status rekomendasi servis.
  - `:Database (DB MySQL)`: Basis data penyimpanan.
  - `:ReceiptView`: Format cetak nota resmi bagi pelanggan (`pelanggan/receipt.blade.php`).

##### b. Prompt AI Image Generator
> *"A professional, clean, strictly monochrome black-and-white UML 2.0 Sequence Diagram showing the Customer Portal Lifecycle in a Motorcycle Workshop System. Pure white background (#FFFFFF) with high-contrast sharp black line art (#000000) and grayscale shading only. Strictly no color, zero color saturation. Lifelines from left to right: 'Pelanggan / Pemilik Motor (Actor)', ':PelangganView', ':PelangganController', ':Queue (Model)', ':QueueService (Model)', ':Database (MySQL)', and ':ReceiptView'. Messages illustrate: Pelanggan logging in, viewing registered motorcycles, tracking ongoing active service on a 4-step live visual stepper, receiving mechanic recommendation notification, submitting approval decision (accept/reject), observing Step 4 'Silakan Bayar di Kasir' when mechanic marks complete, cashier settling payment, queue moving to 'Riwayat Servis' menu with 'LUNAS' status, and customer opening official printable receipt. Clean rectangular lifelines, solid message arrows with black text, dashed return lines, publication-grade academic software blueprint."*

##### c. Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_Sequence_Pelanggan
skinparam defaultFontName Arial
skinparam monochrome true
skinparam shadowing false
skinparam backgroundColor #FFFFFF
skinparam ArrowColor #000000
skinparam ParticipantBorderColor #000000
skinparam LifeLineBorderColor #000000
skinparam ParticipantPadding 15
skinparam BoxPadding 10

autonumber

actor "Pelanggan / Pemilik Motor" as P
boundary "PelangganView
(pelanggan.active / dashboard)" as V_Pel
control "PelangganController" as C_Pel
entity "QueueService
(Model)" as M_QS
entity "Queue
(Model)" as M_Queue
database "Database
(MySQL)" as DB
boundary "ReceiptView
(pelanggan.receipt)" as V_Receipt

P -> V_Pel : Akses menu "Servis Berjalan" (/pelanggan/servis-berjalan)
V_Pel -> C_Pel : GET /pelanggan/servis-berjalan
activate C_Pel
C_Pel -> M_Queue : whereIn('status', ['waiting', 'checking', 'in_service', 'completed'])
->whereDoesntHave('transaction')
M_Queue -> DB : Query antrean aktif sepeda motor pelanggan
DB --> M_Queue : return $activeQueues
C_Pel --> V_Pel : Render Live Stepper Progress Servis
deactivate C_Pel

opt Ada Rekomendasi Servis Tambahan dari Montir (status: pending)
    V_Pel --> P : Tampilkan Banner Peringatan Konfirmasi Rekomendasi
    P -> V_Pel : Klik "Setujui Rekomendasi" (decision='accept')
    V_Pel -> C_Pel : POST /pelanggan/layanan/{id}/konfirmasi
    activate C_Pel
    C_Pel -> M_QS : update(['status' => 'confirmed'])
    M_QS -> DB : UPDATE queue_services SET status='confirmed'
    C_Pel --> V_Pel : Update rincian biaya & badge disetujui
    deactivate C_Pel
end

== Pengerjaan Selesai oleh Montir (Menunggu Kasir) ==
V_Pel --> P : Stepper mencapai Tahap 4: "Silakan Bayar di Kasir" (Belum Lunas)

== Kasir Memproses Pembayaran POS ==
P -> V_Pel : Buka menu "Riwayat Servis" (/pelanggan/riwayat)
V_Pel -> C_Pel : GET /pelanggan/riwayat
activate C_Pel
C_Pel -> M_Queue : whereHas('transaction') (Sudah Lunas)
M_Queue -> DB : Query riwayat transaksi selesai
DB --> M_Queue : return $historyQueues
C_Pel --> V_Pel : Render tabel riwayat transaksi (Status: LUNAS)
deactivate C_Pel

P -> V_Pel : Klik tombol "🧾 Cetak / Buka Nota"
V_Pel -> C_Pel : GET /pelanggan/riwayat/{id}/nota
activate C_Pel
C_Pel --> V_Receipt : Render nota resmi pelanggan
deactivate C_Pel
V_Receipt --> P : Tampilkan nota bukti transaksi sah ber-kop bengkel
@enduml
```

##### d. Visualisasi Interaktif (Mermaid Diagram)
```mermaid
%%{init: {'theme': 'neutral'}}%%
sequenceDiagram
    autonumber
    actor P as Pelanggan / Pemilik Motor
    participant V as :PelangganView
    participant C as :PelangganController
    participant QS as :QueueService
    participant Q as :Queue
    participant DB as :Database
    participant R as :ReceiptView

    P->>V: Buka Menu Servis Berjalan
    V->>C: GET /pelanggan/servis-berjalan
    activate C
    C->>Q: Query antrean aktif (belum lunas kasir)
    Q->>DB: SELECT queues WHERE transaction IS NULL
    DB-->>Q: return active queues
    C-->>V: Render Live Stepper Antrean
    deactivate C

    opt Montir Input Rekomendasi Servis
        V-->>P: Notifikasi Konfirmasi Servis Tambahan
        P->>V: Klik "Setujui Rekomendasi"
        V->>C: POST /pelanggan/layanan/{id}/konfirmasi
        activate C
        C->>QS: update(status='confirmed')
        QS->>DB: UPDATE queue_services
        C-->>V: Rincian Tagihan Diperbarui
        deactivate C
    end

    Note over P,V: Montir Selesai -> Stepper Tahap 4: "Silakan Bayar di Kasir"
    Note over P,V: Pembayaran Diproses Kasir -> Antrean Pindah ke Riwayat

    P->>V: Buka Menu Riwayat Servis
    V->>C: GET /pelanggan/riwayat
    activate C
    C->>Q: Query servis lunas (whereHas transaction)
    Q->>DB: SELECT queues JOIN transactions
    DB-->>Q: return history queues
    C-->>V: Tampilkan Riwayat Servis Lunas
    deactivate C
    P->>R: Klik "Cetak / Buka Nota" -> Lihat Bukti Bayar Resmi
```

---

#### 6. 3. 6. Sequence Diagram Layar Monitor Publik (*Public Display Screen* & Auto-Refresh)

##### a. Penjelasan Skenario & Objek
Skenario ini memodelkan interaksi antara pengunjung di ruang tunggu yang memantau nomor antrean sepeda motornya melalui Layar Monitor Publik (*Public Display Screen*), serta mekanisme *auto-refresh* setiap 30 detik yang menyinkronkan status pengerjaan secara transparan tanpa perlu autentikasi.

- **Partisipan yang Terlibat**:
  - `Pelanggan / Pengunjung (Actor)`: Orang yang berada di ruang tunggu bengkel.
  - `:PublicQueueView`: Halaman monitor antrean publik (`public_queue.blade.php`).
  - `:QueueController`: Controller penyaji data publik dan running text.
  - `:BengkelSetting (Model)`: Model penyimpan data profil, logo, dan running text promosi.
  - `:Queue (Model)`: Model antrean sepeda motor hari ini.
  - `:Database (DB MySQL)`: Basis data pencarian antrean aktif.

##### b. Prompt AI Image Generator
> *"A professional, clean, strictly monochrome black-and-white UML 2.0 Sequence Diagram showing a Public Queue Display Screen and Client Auto-Refresh mechanism for an automotive repair shop waiting room. Pure white background (#FFFFFF) with sharp high-contrast black line art (#000000) and grayscale shading only. Strictly no color, zero color saturation. Lifelines from left to right: 'Pelanggan / Pengunjung (Actor)', ':PublicQueueView', ':QueueController', ':BengkelSetting (Model)', ':Queue (Model)', and ':DB (MySQL)'. Messages show: Browser requesting root URL (/), controller loading bengkel settings (logo, running text), querying today's queues eager-loading motorbike and mechanic relationships, database returning records, view rendering current serving ticket and status grid, and a looping 30-second JavaScript timer re-fetching updated queue status without user login. Clean rectangular lifelines, solid message arrows with black text, dashed return lines, publication-grade academic software blueprint."*

##### c. Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_Sequence_Public
skinparam defaultFontName Arial
skinparam monochrome true
skinparam shadowing false
skinparam backgroundColor #FFFFFF
skinparam ArrowColor #000000
skinparam ParticipantBorderColor #000000
skinparam LifeLineBorderColor #000000
skinparam ParticipantPadding 15
skinparam BoxPadding 10

autonumber

actor "Pelanggan / Pengunjung" as P
boundary "PublicQueueView
(public_queue.blade.php)" as V_Public
control "QueueController" as C_Public
entity "BengkelSetting
(Model)" as M_Setting
entity "Queue
(Model)" as M_Queue
database "Database
(MySQL)" as DB

P -> V_Public : Buka layar monitor publik (URL /)
activate V_Public

V_Public -> C_Public : GET / (Request data monitor)
activate C_Public

C_Public -> M_Setting : getSettings()
activate M_Setting
M_Setting -> DB : SELECT * FROM bengkel_settings LIMIT 1
DB --> M_Setting : return setting (nama, alamat, logo, running_text)
M_Setting --> C_Public : return $setting
deactivate M_Setting

C_Public -> M_Queue : with(['kendaraan', 'service', 'montor'])
->whereDate('created_at', today)
->orderBy('id', 'asc')->get()
activate M_Queue
M_Queue -> DB : SELECT queues JOIN kendaraans, services, users
DB --> M_Queue : return kumpulan antrean motor hari ini
M_Queue --> C_Public : return $queues
deactivate M_Queue

C_Public --> V_Public : Render halaman monitor publik ($setting, $queues)
deactivate C_Public
V_Public --> P : Tampilkan Nomor Antrean Aktif, Plat Motor, Mekanik, & Jam Digital

== Siklus Sinkronisasi Waktu Nyata (Auto-Refresh 30 Detik) ==
loop Setiap 30 Detik (JavaScript Timer)
    V_Public -> C_Public : GET / (Auto-Reload Request)
    activate C_Public
    C_Public -> M_Queue : Query update antrean terbaru
    activate M_Queue
    M_Queue -> DB : SELECT live queues
    DB --> M_Queue : return updated queues
    M_Queue --> C_Public : return $queues
    deactivate M_Queue
    C_Public --> V_Public : Render ulang status live antrean
    deactivate C_Public
    V_Public --> P : Perubahan status (misal motor selesai) langsung terlihat
end
deactivate V_Public
@enduml
```

##### d. Visualisasi Interaktif (Mermaid Diagram)
```mermaid
%%{init: {'theme': 'neutral'}}%%
sequenceDiagram
    autonumber
    actor P as Pelanggan / Pengunjung
    participant V as :PublicQueueView
    participant C as :QueueController
    participant S as :BengkelSetting
    participant Q as :Queue
    participant DB as :Database

    P->>V: Membuka Layar Monitor Publik (/)
    activate V
    V->>C: GET /
    activate C
    
    C->>S: getSettings() (Ambil Nama, Logo, Running Text)
    S->>DB: SELECT * FROM bengkel_settings
    DB-->>S: Data Pengaturan Bengkel
    S-->>C: return $setting
    
    C->>Q: Query antrean motor hari ini
    Q->>DB: SELECT queues JOIN motor, montir
    DB-->>Q: Data Antrean Hari Ini
    Q-->>C: return $queues
    
    C-->>V: Render Layar Display Antrean
    deactivate C
    V-->>P: Tampilkan Antrean Berjalan & Running Text
    
    loop Auto-Refresh Setiap 30 Detik
        V->>C: GET / (Sinkronisasi Data Baru)
        activate C
        C->>Q: Ambil Status Antrean Terkini
        Q->>DB: SELECT queues
        DB-->>Q: Status Terbaru
        Q-->>C: return $queues
        C-->>V: Update Tampilan Monitor Publik
        deactivate C
        V-->>P: Progres Servis Motor Berubah Waktu Nyata
    end
    deactivate V
```

---

### 6. 4. Class Diagram

#### a. Penjelasan
Class Diagram memodelkan struktur statis sistem dengan memperlihatkan kelas-kelas model data, entitas aktor pengguna, atribut, tipe data, visibilitas (+ public, - private, # protected), operasi (*method/fungsi*), serta hubungan asosiasi, kardinalitas (multiplisitas), dan pewarisan (*inheritance / generalization*) berbasis arsitektur berorientasi objek dan Eloquent ORM di Laravel.

Diagram kelas ini mencakup seluruh aktor pengguna dan model data bisnis:

##### 1. Kelas Dasar & Kelas Aktor (User & Actors Hierarchy)
- **`User` (Base Model)**: Menyimpan kredensial autentikasi pengguna bengkel dengan atribut umum (`id`, `name`, `email`, `password`, `role`, `email_verified_at`, timestamps) serta operasi umum autentikasi (`login()`, `logout()`, `updateProfile()`).
- **`Pelanggan` (Actor Subclass)**: Mewarisi `User`. Merepresentasikan pemilik sepeda motor. Memiliki relasi ke `Kendaraan` dan operasi mandiri: `pantauServisBerjalan()`, `konfirmasiLayananTambahan()`, `lihatRiwayatServis()`, `cetakNotaMandiri()`.
- **`PetugasFrontdesk` (Actor Subclass)**: Mewarisi `User`. Bertugas di loket pendaftaran. Memiliki operasi: `cariKendaraan()`, `registrasiMotorBaru()`, `terbitkanNomorAntrean()`, `pilihMultiLayananServis()`, `tugaskanMekanik()`.
- **`MontirMekanik` (Actor Subclass)**: Mewarisi `User`. Teknisi yang melakukan pengerjaan fisik motor. Memiliki operasi: `lihatTugasServis()`, `mulaiPemeriksaan()`, `rekomendasikanServisTambahan()`, `mulaiServis()`, `inputCatatanTeknis()`, `tandaiSelesai()`.
- **`Kasir` (Actor Subclass)**: Mewarisi `User`. Bertugas di meja kasir. Memiliki operasi: `bukaPOS()`, `pilihAntreanSiapBayar()`, `tambahSparepartTagihan()`, `hitungTotalTagihan()`, `prosesPembayaran()`, `cetakNotaResmi()`, `filterRiwayatTransaksi()`.
- **`AdminGudang` (Actor Subclass)**: Mewarisi `User`. Penanggung jawab suku cadang dan konfigurasi bengkel. Memiliki operasi: `tambahSparepart()`, `adjustStok()`, `kelolaJasaServis()`, `updatePengaturanBengkel()`.

##### 2. Kelas Entitas Domain Operasional
- **`Kendaraan`**: Menyimpan data unit sepeda motor milik pelanggan (`user_id`, `no_polisi`, `merk`, `model`, `tahun`). Memiliki relasi *one-to-many* terhadap antrean servis.
- **`Service`**: Menyimpan katalog master jasa servis sepeda motor (`nama_layanan`, `deskripsi`, `biaya`, `durasi_estimasi`).
- **`QueueService`**: Entitas pivot relasional antara `Queue` dan `Service` yang mencatat layanan apa saja yang diambil pada antrean (`queue_id`, `service_id`, `catatan`, `biaya`, `status`: *confirmed*, *pending*, *rejected*).
- **`Sparepart`**: Menyimpan inventaris suku cadang sepeda motor (`kode_barang`, `nama_barang`, `kategori`, `harga_jual`, `stok`).
- **`Queue`**: Entitas sentral yang menghubungkan pelanggan/sepeda motor dengan jasa servis dan montir penanggung jawab, mencatat `nomor_antrean`, `status` (*waiting*, *checking*, *in_service*, *completed*, *cancelled*), dan `catatan_servis`.
- **`Transaction`**: Entitas bukti kasir yang mencatat total biaya jasa servis motor, total sparepart, grand total pembayaran, dan metode pembayaran (*cash*, *transfer*, *qris*).
- **`TransactionDetail`**: Entitas perantara item suku cadang motor yang keluar pada suatu transaksi beserta kuantitas dan subtotalnya.
- **`BengkelSetting`**: Menyimpan konfigurasi tunggal identitas fisik bengkel motor (nama, alamat, telepon, running text, logo).

##### 3. Kardinalitas & Hubungan Antar Kelas:
- **Pewarisan / Generalisasi (`<|--`)**:
  - `User` `<|--` `Pelanggan`
  - `User` `<|--` `PetugasFrontdesk`
  - `User` `<|--` `MontirMekanik`
  - `User` `<|--` `Kasir`
  - `User` `<|--` `AdminGudang`
- **Asosiasi Antar Entitas**:
  - `Pelanggan` **1 -- 0..*** `Kendaraan` *(Satu pelanggan dapat memiliki banyak sepeda motor)*.
  - `Kendaraan` **1 -- 0..*** `Queue` *(Satu sepeda motor dapat melakukan servis berulang kali)*.
  - `PetugasFrontdesk` **1 -- 0..*** `Queue` *(Satu frontdesk mendaftarkan banyak antrean motor)*.
  - `MontirMekanik` **1 -- 0..*** `Queue` *(Satu montir mengerjakan banyak antrean motor)*.
  - `Queue` **1 -- 1..*** `QueueService` *(Satu antrean memiliki satu atau lebih rincian layanan servis)*.
  - `Service` **1 -- 0..*** `QueueService` *(Satu master layanan dapat tercatat di banyak rincian antrean)*.
  - `Queue` **1 -- 0..1** `Transaction` *(Satu antrean servis yang selesai menghasilkan satu transaksi lunas)*.
  - `Kasir` **1 -- 0..*** `Transaction` *(Satu kasir melayani dan mencetak banyak transaksi)*.
  - `Transaction` **1 -- 1..*** `TransactionDetail` *(Satu transaksi memuat minimal satu atau banyak item suku cadang)*.
  - `Sparepart` **1 -- 0..*** `TransactionDetail` *(Satu jenis suku cadang motor dapat tercatat di banyak detail transaksi)*.
  - `AdminGudang` **1 -- 0..*** `Sparepart` *(Admin gudang mengontrol dan merestock suku cadang motor)*.
  - `AdminGudang` **1 -- 0..*** `Service` *(Admin gudang mengelola tarif dan katalog servis motor)*.
  - `AdminGudang` **1 -- 1** `BengkelSetting` *(Admin gudang mengonfigurasi profil bengkel)*.

---

#### b. Prompt untuk Membuat Gambar Class Diagram

##### 1) Prompt Teks Deskriptif untuk AI Image Generator (Midjourney / DALL-E / Canva / ChatGPT / Ideogram)
> *"A highly detailed, professional, strictly monochrome black-and-white UML 2.0 Class Diagram for a Motorcycle Workshop Management System (Bengkel Motor Pro) incorporating all system actors and domain entities. Pure white background (#FFFFFF) with high-contrast sharp black lines (#000000) and subtle grayscale accents only. Strictly no color, zero color saturation. Top section features the base class 'User' connected via inheritance generalization open-arrow symbols to 5 distinct Actor subclasses: 'Pelanggan', 'PetugasFrontdesk', 'MontirMekanik', 'Kasir', and 'AdminGudang'. Each class box is divided into 3 compartments: Class Name (with <<Actor>> or <<Model>> stereotypes), typed attributes (+ public, - private), and functional operations/methods. Show clear association lines with multiplicity labels (1 to 1, 1 to *, * to 1) connecting actors to core domain entities: 'Pelanggan' owns 'Kendaraan' (Motorcycle), 'Kendaraan' joins 'Queue', 'PetugasFrontdesk' registers 'Queue', 'MontirMekanik' services 'Queue', 'Queue' contains 'QueueService' pivot entity linking to 'Service', 'Queue' generates 'Transaction', 'Kasir' processes 'Transaction', 'Transaction' contains 'TransactionDetail', 'Sparepart' supplies 'TransactionDetail', and 'AdminGudang' manages 'Sparepart', 'Service', and 'BengkelSetting'. Razor-sharp typography, publication-ready enterprise software architecture blueprint."*

---

##### 2) Kode Diagram (PlantUML)
```plantuml
@startuml BengkelMotorPro_ClassDiagram
skinparam classAttributeIconSize 0
skinparam defaultFontName Arial
skinparam monochrome true
skinparam shadowing false
skinparam backgroundColor #FFFFFF
skinparam ArrowColor #000000
skinparam ClassBorderColor #000000
skinparam linetype ortho

title Class Diagram Sistem Informasi Bengkel Motor Pro (Dengan Seluruh Aktor & Entitas Lengkap)

' KELAS DASAR PENGGUNA
class User <<Model>> {
    +int id
    +string name
    +string email
    +string password
    +string role
    +datetime email_verified_at
    +datetime created_at
    +datetime updated_at
    --
    +login(): bool
    +logout(): void
    +updateProfile(): bool
}

' AKTOR 1: PELANGGAN
class Pelanggan <<Actor>> {
    +string no_telepon
    +string alamat
    --
    +daftarKendaraan(): Kendaraan
    +pantauServisBerjalan(): Queue[]
    +konfirmasiLayananTambahan(queue_service_id, decision): bool
    +lihatRiwayatServis(): Queue[]
    +cetakNotaMandiri(transaction_id): void
}

' AKTOR 2: PETUGAS FRONTDESK
class PetugasFrontdesk <<Actor>> {
    +int loket_id
    --
    +cariKendaraan(no_polisi): Kendaraan
    +registrasiMotorBaru(data): Kendaraan
    +terbitkanNomorAntrean(): string
    +pilihMultiLayananServis(service_ids[]): void
    +tugaskanMekanik(montor_id): void
}

' AKTOR 3: MONTIR / MEKANIK
class MontirMekanik <<Actor>> {
    +string spesialisasi
    +string status_kerja
    --
    +lihatTugasServis(): Queue[]
    +mulaiPemeriksaan(queue_id): void
    +rekomendasikanServisTambahan(queue_id, service_id, catatan): QueueService
    +mulaiServis(queue_id): void
    +inputCatatanTeknis(queue_id, catatan): void
    +tandaiSelesai(queue_id): void
}

' AKTOR 4: KASIR
class Kasir <<Actor>> {
    +int nomor_kasir
    --
    +bukaPOS(): void
    +pilihAntreanSiapBayar(queue_id): Queue
    +tambahSparepartTagihan(part_id, qty): void
    +hitungTotalTagihan(): decimal
    +prosesPembayaran(metode, nominal): Transaction
    +cetakNotaResmi(trx_id): void
    +filterRiwayatTransaksi(periode, tanggal): Transaction[]
}

' AKTOR 5: ADMIN GUDANG
class AdminGudang <<Actor>> {
    +string hak_akses
    --
    +tambahSparepart(data): Sparepart
    +updateHargaSparepart(id, harga): void
    +adjustStok(id, tipe, jumlah): void
    +kelolaJasaServis(data): Service
    +updatePengaturanBengkel(setting): void
}

' HIERARKI PEWARISAN AKTOR DARI USER
User <|-- Pelanggan
User <|-- PetugasFrontdesk
User <|-- MontirMekanik
User <|-- Kasir
User <|-- AdminGudang

' KELAS ENTITAS DOMAIN BENGKEL
class Kendaraan <<Model>> {
    +int id
    +int user_id
    +string no_polisi
    +string merk
    +string model
    +int tahun
    +datetime created_at
    +datetime updated_at
    --
    +user(): BelongsTo
    +queues(): HasMany
}

class Service <<Model>> {
    +int id
    +string nama_layanan
    +string deskripsi
    +decimal biaya
    +int durasi_estimasi
    +datetime created_at
    +datetime updated_at
    --
    +queueServices(): HasMany
    +queues(): BelongsToMany
}

class QueueService <<Model>> {
    +int id
    +int queue_id
    +int service_id
    +decimal biaya
    +text catatan
    +enum status
    +datetime created_at
    +datetime updated_at
    --
    +queue(): BelongsTo
    +service(): BelongsTo
}

class Sparepart <<Model>> {
    +int id
    +string kode_barang
    +string nama_barang
    +string kategori
    +decimal harga_jual
    +int stok
    +datetime created_at
    +datetime updated_at
    --
    +transactionDetails(): HasMany
}

class Queue <<Model>> {
    +int id
    +string nomor_antrean
    +int kendaraan_id
    +int service_id
    +int montor_id
    +enum status
    +text catatan_servis
    +datetime created_at
    +datetime updated_at
    --
    +kendaraan(): BelongsTo
    +service(): BelongsTo
    +queueServices(): HasMany
    +services(): BelongsToMany
    +montor(): BelongsTo
    +transaction(): HasOne
    +getTotalServiceCostAttribute(): decimal
}

class Transaction <<Model>> {
    +int id
    +int queue_id
    +int kasir_id
    +decimal total_biaya_jasa
    +decimal total_biaya_sparepart
    +decimal total_pembayaran
    +enum metode_pembayaran
    +datetime created_at
    +datetime updated_at
    --
    +queue(): BelongsTo
    +kasir(): BelongsTo
    +details(): HasMany
}

class TransactionDetail <<Model>> {
    +int id
    +int transaction_id
    +int sparepart_id
    +int jumlah
    +decimal subtotal
    +datetime created_at
    +datetime updated_at
    --
    +transaction(): BelongsTo
    +sparepart(): BelongsTo
}

class BengkelSetting <<Model>> {
    +int id
    +string nama_bengkel
    +string alamat_bengkel
    +string telepon_bengkel
    +string logo_path
    +string running_text
    +datetime created_at
    +datetime updated_at
    --
    +{static} getSettings(): BengkelSetting
}

' ASOSIASI ANTAR AKTOR DAN ENTITAS SISTEM
Pelanggan "1" -- "0..*" Kendaraan : memiliki sepeda motor >
Kendaraan "1" -- "0..*" Queue : didaftarkan pada >
PetugasFrontdesk "1" -- "0..*" Queue : menerbitkan tiket >
MontirMekanik "1" -- "0..*" Queue : mengerjakan servis >
Queue "1" -- "1..*" QueueService : rincian paket layanan >
Service "1" -- "0..*" QueueService : didefinisikan oleh >
Queue "1" -- "0..1" Transaction : menghasilkan tagihan >
Kasir "1" -- "0..*" Transaction : memproses pembayaran >
Transaction "1" -- "1..*" TransactionDetail : memuat rincian >
Sparepart "1" -- "0..*" TransactionDetail : item suku cadang >
AdminGudang "1" -- "0..*" Sparepart : mengontrol stok >
AdminGudang "1" -- "0..*" Service : mengelola tarif >
AdminGudang "1" -- "1" BengkelSetting : mengatur profil >
@enduml
```

---

##### 3) Visualisasi Interaktif (Mermaid Diagram)
```mermaid
%%{init: {'theme': 'neutral'}}%%
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string role
        +login()
        +logout()
        +updateProfile()
    }

    class Pelanggan {
        +string no_telepon
        +string alamat
        +daftarKendaraan()
        +pantauServisBerjalan()
        +konfirmasiLayananTambahan()
        +lihatRiwayatServis()
        +cetakNotaMandiri()
    }

    class PetugasFrontdesk {
        +int loket_id
        +cariKendaraan()
        +registrasiMotorBaru()
        +terbitkanNomorAntrean()
        +pilihMultiLayananServis()
        +tugaskanMekanik()
    }

    class MontirMekanik {
        +string spesialisasi
        +string status_kerja
        +lihatTugasServis()
        +mulaiPemeriksaan()
        +rekomendasikanServisTambahan()
        +mulaiServis()
        +inputCatatanTeknis()
        +tandaiSelesai()
    }

    class Kasir {
        +int nomor_kasir
        +bukaPOS()
        +pilihAntreanSiapBayar()
        +tambahSparepartTagihan()
        +hitungTotalTagihan()
        +prosesPembayaran()
        +cetakNotaResmi()
        +filterRiwayatTransaksi()
    }

    class AdminGudang {
        +string hak_akses
        +tambahSparepart()
        +adjustStok()
        +kelolaJasaServis()
        +updatePengaturanBengkel()
    }

    User <|-- Pelanggan : Pewarisan
    User <|-- PetugasFrontdesk : Pewarisan
    User <|-- MontirMekanik : Pewarisan
    User <|-- Kasir : Pewarisan
    User <|-- AdminGudang : Pewarisan

    class Kendaraan {
        +int id
        +int user_id
        +string no_polisi
        +string merk
        +string model
        +int tahun
        +user()
        +queues()
    }

    class Service {
        +int id
        +string nama_layanan
        +string deskripsi
        +decimal biaya
        +int durasi_estimasi
        +queues()
    }

    class QueueService {
        +int id
        +int queue_id
        +int service_id
        +decimal biaya
        +text catatan
        +string status
        +queue()
        +service()
    }

    class Sparepart {
        +int id
        +string kode_barang
        +string nama_barang
        +string kategori
        +decimal harga_jual
        +int stok
        +transactionDetails()
    }

    class Queue {
        +int id
        +string nomor_antrean
        +int kendaraan_id
        +int service_id
        +int montor_id
        +string status
        +text catatan_servis
        +kendaraan()
        +queueServices()
        +services()
        +montor()
        +transaction()
    }

    class Transaction {
        +int id
        +int queue_id
        +int kasir_id
        +decimal total_biaya_jasa
        +decimal total_biaya_sparepart
        +decimal total_pembayaran
        +string metode_pembayaran
        +queue()
        +kasir()
        +details()
    }

    class TransactionDetail {
        +int id
        +int transaction_id
        +int sparepart_id
        +int jumlah
        +decimal subtotal
        +transaction()
        +sparepart()
    }

    class BengkelSetting {
        +int id
        +string nama_bengkel
        +string alamat_bengkel
        +string telepon_bengkel
        +string logo_path
        +string running_text
        +getSettings()
    }

    Pelanggan "1" --> "0..*" Kendaraan : memiliki
    Kendaraan "1" --> "0..*" Queue : didaftarkan pada
    PetugasFrontdesk "1" --> "0..*" Queue : menerbitkan tiket
    MontirMekanik "1" --> "0..*" Queue : mengerjakan servis
    Queue "1" --> "1..*" QueueService : rincian layanan
    Service "1" --> "0..*" QueueService : master layanan
    Queue "1" --> "0..1" Transaction : menghasilkan tagihan
    Kasir "1" --> "0..*" Transaction : memproses pembayaran
    Transaction "1" --> "1..*" TransactionDetail : memuat rincian
    Sparepart "1" --> "0..*" TransactionDetail : suku cadang terpakai
    AdminGudang "1" --> "0..*" Sparepart : mengontrol stok
    AdminGudang "1" --> "0..*" Service : mengelola tarif
    AdminGudang "1" --> "1" BengkelSetting : mengatur profil
```
