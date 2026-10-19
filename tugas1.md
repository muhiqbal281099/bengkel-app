# TUGAS 1: PERANCANGAN SISTEM INFORMASI

---

## 1. Tema Sistem
**Sistem Informasi Manajemen Operasional Bengkel Sepeda Motor & Layanan Purna Jual Berbasis Web (Motorcycle Workshop Management, Service Queue, Inventory, and Point of Sales System).**

Sistem ini berfokus secara eksklusif pada digitalisasi proses bisnis bengkel kendaraan roda dua (sepeda motor bebek, matic, sport, dan manual), mencakup manajemen antrean layanan servis berkala dan perbaikan mesin, pemantauan status pengerjaan secara waktu nyata (*real-time tracking*), pengelolaan persediaan suku cadang motor (*inventory control*), kasir pintar (*Point of Sales* / POS), hingga transparansi informasi antrean melalui layar publik (*public display*).

---

## 2. Judul Sistem
**"Bengkel Pro Motor: Sistem Terpadu Manajemen Antrean Servis Sepeda Motor, Inventaris Suku Cadang, dan Point of Sales (POS) Berbasis Web"**

*(Alternatif Akademik: "Rancang Bangun Sistem Informasi Manajemen Operasional Bengkel Sepeda Motor Terpadu Menggunakan Arsitektur Model-View-Controller Berbasis Web")*

---

## 3. Deskripsi Sistem
**Bengkel Pro Motor** adalah aplikasi web terintegrasi yang dirancang untuk mengotomatisasi dan menyinkronkan seluruh siklus operasional bengkel khusus sepeda motor dalam satu platform terpadu. Dibangun dengan framework **Laravel 11** dan bahasa pemrograman **PHP 8.4**, sistem ini menerapkan arsitektur **Model-View-Controller (MVC)** dan sistem otorisasi berbasis peran ketat (*Role-Based Access Control* / RBAC).

Sistem ini mengoordinasikan interaksi kerja antar divisi bengkel sepeda motor secara mulus (*seamless*):
1. **Layar Display Publik (*Public Display Screen*)**: Memproyeksikan nomor antrean aktif sepeda motor yang sedang diservis, estimasi panggilan, jam digital, serta teks informasi/promosi berjalan (*running text*) di ruang tunggu tanpa mengharuskan pelanggan melakukan login.
2. **Loket Frontdesk (Petugas Meja Depan)**: Menerima kedatangan sepeda motor pelanggan (*walk-in* maupun terdaftar), menerbitkan nomor tiket antrean otomatis harian (format kode: `A-001`, `A-002`, dst.), mengidentifikasi keluhan motor (mesin, pengereman, kelistrikan, CVT/rantai), serta menugaskan mekanik motor yang berstatus tersedia.
3. **Panel Kerja Montir / Mekanik**: Memungkinkan teknisi memantau daftar antrean sepeda motor yang ditugaskan kepadanya, memperbarui siklus status pengerjaan (*checking* $\rightarrow$ *in_service* $\rightarrow$ *completed*) dengan satu tombol, serta mencatat diagnosa teknis dan tindakan perbaikan motor.
4. **Manajemen Gudang & Katalog Layanan (Admin Gudang)**: Mengelola master paket servis sepeda motor dan inventaris suku cadang (oli mesin, kampas rem, busi, aki, rantai/gir, v-belt, roller CVT), melakukan penyesuaian stok (*stock adjustment* tambah/kurang/setel), serta memantau peringatan stok menipis (*low-stock alert*).
5. **Kasir & Point of Sales (Kasir)**: Menarik otomatis antrean sepeda motor yang telah rampung dikerjakan montir, menambahkan pemakaian suku cadang motor yang terpakai, menghitung grand total tagihan (biaya jasa + suku cadang), mendukung berbagai metode pembayaran (*Cash*, *Transfer Bank*, *QRIS*), memotong stok gudang secara otomatis (*atomic transaction*), dan mencetak nota/struk resmi ber-kop bengkel (*print-ready layout*).
6. **Profil & Personalisasi Bengkel**: Mengatur identitas bengkel sepeda motor (nama bengkel, alamat resmi, nomor telepon, running text, dan logo usaha).

---

## 4. Masalah yang Diselesaikan

| No | Masalah Operasional Bengkel Motor Konvensional | Dampak Negatif | Solusi pada Sistem Bengkel Pro Motor |
|:--:|:---|:---|:---|
| 1 | **Antrean Motor Tidak Teratur & Ruang Tunggu Penuh** | Pemilik motor merasa jenuh dan tidak mengetahui posisi antrean atau estimasi kapan motor mulai dibongkar dan selesai diservis. | Menyediakan **Layar Monitor Publik (*Public Display*)** dengan pembaharuan data otomatis (*auto-refresh 30s*) yang menampilkan status live antrean (*waiting, checking, in_service, completed*). |
| 2 | **Miskomunikasi Antar Bagian (Frontdesk - Montir - Kasir)** | Keluhan pelanggan soal tarikan motor brebet atau CVT berdecit sering tidak tersampaikan ke montir, dan kasir terlambat mengetahui pengerjaan fisik motor telah usai. | Integrasi basis data terpusat secara real-time. Status pengerjaan yang diperbarui montir langsung memicu antrean motor masuk ke daftar tagihan siap bayar di kasir. |
| 3 | **Pencatatan Stok Sparepart Motor Manual & Selisih Barang** | Oli atau suku cadang fast-moving (kampas rem, busi, filter udara) mendadak kosong saat pengerjaan berlangsung, serta risiko kehilangan suku cadang. | Modul **Inventaris Cerdas**: Peringatan stok kritis (*low stock alert* $\le 5$ unit) dan pemotongan kuantitas stok otomatis saat kasir memproses pembayaran (*atomic database transaction*). |
| 4 | **Kesalahan Kalkulasi Kasir & Nota Tulisan Tangan** | Penghitungan total biaya jasa servis dan suku cadang motor rawan selisih, lambat, serta nota kertas mudah tercecer atau rusak. | Modul **POS Terintegrasi**: Kalkulasi total tagihan otomatis dan cetak nota resmi ber-kop bengkel standar thermal/kertas yang rapi dan profesional. |
| 5 | **Hilangnya Riwayat Servis Sepeda Motor** | Bengkel tidak mengetahui riwayat penggantian oli atau sparepart motor pada kedatangan sebelumnya, menyulitkan rekomendasi perawatan berkala. | Pencatatan riwayat relasional antara entitas `User` (pemilik), `Kendaraan` (plat nomor, merk motor, model motor, tahun), `Queue`, dan `Transaction`. |
| 6 | **Identitas Bengkel Belum Terstandar** | Informasi jam operasional, himbauan keselamatan berkendara motor, promosi servis berkala, dan logo bengkel tidak tersampaikan dengan baik. | Modul **Pengaturan Bengkel (BengkelSetting)**: Dinamisasi nama bengkel, alamat, kontak, running text promo motor, dan unggah logo resmi. |

---

## 5. Solusi & Fitur Utama

### A. Solusi Terintegrasi
Bengkel Pro Motor menghadirkan solusi rantai operasional tertutup (*closed-loop workflow*) yang menghubungkan seluruh pemangku kepentingan (Frontdesk $\rightarrow$ Mekanik Motor $\rightarrow$ Gudang Sparepart $\rightarrow$ Kasir $\rightarrow$ Pelanggan Motor) melalui satu basis data terpusat, menghilangkan pencatatan kertas (*paperless*), dan menjamin konsistensi data finansial maupun stok suku cadang sepeda motor.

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
   - Pemilihan paket jasa servis sepeda motor dan penugasan langsung (*assignment*) montir/mekanik yang bertugas.
   - Pemantauan statistik harian jumlah antrean motor aktif dan antrean selesai.

3. **Panel Montir / Mekanik**:
   - Daftar kartu tugas servis sepeda motor yang ditugaskan khusus untuk montir login.
   - Tombol pembaruan status pengerjaan cepat (*1-click status update*): Mulai Pengecekan $\rightarrow$ Mulai Servis $\rightarrow$ Konfirmasi Selesai.
   - Form pencatatan keluhan teknis motor, diagnosa kerusakan, dan catatan solusi perbaikan.
   - Riwayat pekerjaan servis motor yang telah diselesaikan oleh teknisi terkait.

4. **Panel Kasir & Point of Sales (POS)**:
   - Antrean motor berstatus *completed* otomatis tampil di daftar prioritas teratas meja kasir.
   - Form penambahan suku cadang motor yang terpakai dengan pencarian cerdas, validasi sisa stok gudang, dan kalkulasi subtotal instan.
   - Pilihan multi-metode pembayaran: Tunai (*Cash*) dengan kalkulasi kembalian otomatis, Transfer Bank, dan QRIS.
   - Pemotongan kuantitas stok barang di gudang secara otomatis dalam transaksi atomik (`DB::transaction`).
   - Fitur cetak nota/struk resmi ber-kop bengkel (*print-ready layout*).
   - Laporan rekapitulasi riwayat transaksi harian, filter tanggal/metode bayar, dan total omzet pendapatan bengkel motor.

5. **Panel Admin Gudang & Katalog Servis**:
   - Manajemen katalog master suku cadang motor (Kode Barang, Nama, Kategori, Harga Jual, Stok).
   - Fitur penyesuaian stok instan (*Quick Stock Adjustment*: Tambah, Kurang, atau Setel nilai stok fisik).
   - Peringatan dini stok menipis (*low-stock warning badge* untuk stok $\le 5$ dan stok kosong).
   - Manajemen master layanan jasa servis sepeda motor (Nama Jasa, Deskripsi, Biaya Tarif, dan Estimasi Durasi Pengerjaan).
   - Pengaturan profil bengkel motor (Nama Usaha, Alamat, Kontak, Running Text, dan Unggah Logo Bengkel).

6. **Keamanan & Manajemen Hak Akses (RBAC)**:
   - Isolasi hak akses rute menggunakan `RoleMiddleware` untuk 5 peran pengguna: `admin_gudang`, `kasir`, `petugas`, `montor`, dan `pelanggan`.

---

## 6. Sketsa Perancangan Sistem

---

### 6. 1. Use Case Diagram

#### a. Penjelasan
Use Case Diagram memodelkan fungsionalitas sistem dari sudut pandang para pengguna (aktor) yang berinteraksi langsung dengan Bengkel Pro Motor.

1. **Aktor yang Terlibat**:
   - **Publik / Pelanggan**: Mengakses monitor antrean publik untuk melihat progres servis sepeda motornya, melihat running text, dan menerima nota bukti pembayaran servis.
   - **Petugas Frontdesk**: Mendaftarkan identitas pemilik dan sepeda motor, menerbitkan nomor tiket antrean harian, menetapkan jenis servis motor, dan menugaskan montir.
   - **Montir / Mekanik**: Melihat daftar motor yang ditugaskan, mengubah status pengerjaan fisik (*checking*, *in_service*, *completed*), dan mencatat hasil diagnosa teknis motor.
   - **Kasir**: Membuka antrean motor yang telah selesai diservis, menambahkan suku cadang motor yang terpakai, memproses pembayaran berbagai metode, mencetak nota resmi, dan melihat rekap transaksi harian.
   - **Admin Gudang**: Mengelola stok dan katalog suku cadang motor, melakukan penyesuaian stok (*restock*), mengelola master jenis layanan servis motor, serta mengonfigurasi identitas bengkel (*settings*).

2. **Relasi Use Case (`<<include>>` dan `<<extend>>`)**:
   - Use Case `Memproses Pembayaran POS` meng-`<<include>>` use case `Mengurangi Stok Suku Cadang` dan `Mencetak Nota Pembayaran`.
   - Use Case `Mendaftarkan Antrean Servis` meng-`<<include>>` use case `Memilih Layanan Servis Motor` dan meng-`<<extend>>` use case `Mendaftarkan Sepeda Motor Baru` (jika unit motor belum pernah tercatat di sistem).
   - Seluruh akses staf meng-`<<include>>` use case `Autentikasi / Login Sistem`.

---

#### b. Prompt untuk Membuat Gambar Use Case Diagram

##### 1) Prompt Teks Deskriptif untuk AI Image Generator (Midjourney / DALL-E / Canva / ChatGPT)
> *"Create a professional, clean software engineering UML Use Case Diagram for a Web-Based Motorcycle Workshop Management System named 'Bengkel Pro Motor'. White background, modern minimalist enterprise vector style, crisp high-resolution typography. The system boundary box is labeled 'Sistem Bengkel Pro Motor'. Outside the boundary, draw 5 stick-figure actors: 'Pelanggan/Publik', 'Petugas Frontdesk', 'Montir/Mekanik', 'Kasir', and 'Admin Gudang'. Inside the boundary, show clean oval use cases connected with solid line associations: 'Melihat Monitor Antrean Publik', 'Login Sistem', 'Mendaftarkan Antrean & Sepeda Motor', 'Menugaskan Montir', 'Update Status Servis Motor', 'Input Catatan Diagnosa Teknis', 'Memproses Transaksi Kasir', 'Menambahkan Sparepart Motor', 'Cetak Nota Struk Pembayaran', 'Kelola Inventaris Sparepart Motor', 'Penyesuaian Stok (Restock)', 'Kelola Katalog Jasa Servis Motor', dan 'Kelola Pengaturan & Logo Bengkel'. Include dashed arrows with <<include>> from 'Memproses Transaksi' to 'Cetak Nota' and 'Potong Stok Sparepart'."*

---

##### 2) Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_UseCase
left to right direction
skinparam packageStyle rectangle
skinparam handwritten false
skinparam monochrome false
skinparam shadowing false
skinparam defaultFontName Arial

actor "Pengunjung / Pemilik Motor" as Pelanggan
actor "Petugas Frontdesk" as Frontdesk
actor "Montir / Mekanik Motor" as Montir
actor "Kasir" as Kasir
actor "Admin Gudang" as Admin

rectangle "Sistem Informasi Bengkel Pro Motor" {
    usecase "Lihat Monitor Antrean Publik" as UC_Display
    usecase "Login & Autentikasi" as UC_Login
    usecase "Daftarkan Pelanggan & Sepeda Motor" as UC_RegKendaraan
    usecase "Buat Antrean Servis Motor" as UC_CreateQueue
    usecase "Tugaskan Montir" as UC_AssignMontir
    usecase "Lihat Tugas Servis Motor" as UC_ViewTask
    usecase "Perbarui Status Servis Motor\n(Checking -> In Service -> Completed)" as UC_UpdateStatus
    usecase "Input Catatan Diagnosa Servis" as UC_Catatan
    usecase "Proses Pembayaran (POS)" as UC_POS
    usecase "Pilih Tambahan Suku Cadang Motor" as UC_AddPart
    usecase "Potong Stok Sparepart Otomatis" as UC_ReduceStock
    usecase "Cetak Nota / Struk Resmi" as UC_Receipt
    usecase "Lihat Laporan Transaksi Kasir" as UC_Report
    usecase "Kelola Master Suku Cadang (CRUD)" as UC_Sparepart
    usecase "Penyesuaian Stok (Restock/Opname)" as UC_AdjustStock
    usecase "Kelola Master Jasa Servis Motor" as UC_Services
    usecase "Kelola Pengaturan Profil Bengkel & Logo" as UC_Settings
}

Pelanggan --> UC_Display
Pelanggan --> UC_Receipt

Frontdesk --> UC_Login
Frontdesk --> UC_RegKendaraan
Frontdesk --> UC_CreateQueue
Frontdesk --> UC_AssignMontir

Montir --> UC_Login
Montir --> UC_ViewTask
Montir --> UC_UpdateStatus
Montir --> UC_Catatan

Kasir --> UC_Login
Kasir --> UC_POS
Kasir --> UC_Report

Admin --> UC_Login
Admin --> UC_Sparepart
Admin --> UC_AdjustStock
Admin --> UC_Services
Admin --> UC_Settings

UC_CreateQueue ..> UC_RegKendaraan : <<extend>>
UC_POS ..> UC_AddPart : <<include>>
UC_POS ..> UC_ReduceStock : <<include>>
UC_POS ..> UC_Receipt : <<include>>
@enduml
```

---

##### 3) Visualisasi Interaktif (Mermaid Diagram)
```mermaid
flowchart LR
    subgraph Aktor
        P([Pelanggan / Pemilik Motor])
        FD([Petugas Frontdesk])
        M([Montir / Mekanik Motor])
        K([Kasir])
        AG([Admin Gudang])
    end

    subgraph "Sistem Bengkel Pro Motor"
        UC1([Melihat Monitor Antrean Publik])
        UC2([Login Multi-Role])
        UC3([Daftarkan Sepeda Motor & Antrean])
        UC4([Penugasan Montir])
        UC5([Perbarui Status Pengerjaan Motor])
        UC6([Catat Diagnosa & Hasil Servis])
        UC7([Proses Pembayaran POS])
        UC8([Potong Stok Sparepart Otomatis])
        UC9([Cetak Nota / Struk Resmi])
        UC10([Kelola Katalog Suku Cadang & Restock])
        UC11([Kelola Master Jasa Servis Motor])
        UC12([Pengaturan Profil & Logo Bengkel])
    end

    P --> UC1
    P -.-> UC9

    FD --> UC2
    FD --> UC3
    FD --> UC4

    M --> UC2
    M --> UC5
    M --> UC6

    K --> UC2
    K --> UC7
    K --> UC9

    AG --> UC2
    AG --> UC10
    AG --> UC11
    AG --> UC12

    UC7 -.->|<<include>>| UC8
    UC7 -.->|<<include>>| UC9
```

---

### 6. 2. Activity Diagram

#### a. Penjelasan
Activity Diagram memodelkan aliran aktivitas bisnis (*business process workflow*) dari hulu ke hilir saat pelanggan tiba di bengkel membawa sepeda motor hingga transaksi selesai dan motor diserahkan kembali.

1. **Alur Pendaftaran (Frontdesk)**:
   - Pelanggan datang ke loket bengkel membawa sepeda motor.
   - Petugas Frontdesk menanyakan nomor polisi dan data motor. Sistem mengecek apakah motor sudah terdaftar atau merupakan pelanggan baru (*walk-in*).
   - Petugas memilih jasa layanan servis motor dan menugaskan montir yang tersedia.
   - Sistem menerbitkan nomor antrean harian (`A-001`, `A-002`, dst.) dan menyimpannya berstatus `waiting`.
   - Data antrean langsung terproyeksi di Layar Monitor Publik ruang tunggu.

2. **Alur Pengerjaan (Montir / Mekanik Motor)**:
   - Montir melihat kartu antrean motor baru di dashboard miliknya.
   - Montir mengubah status menjadi `checking` (Pemeriksaan awal komponen motor).
   - Montir melakukan servis dan penggantian sparepart motor, lalu mengubah status menjadi `in_service` (Sedang diservis).
   - Jika servis selesai, montir mengisi catatan teknis hasil pekerjaan dan mengubah status menjadi `completed`.

3. **Alur Pembayaran & Selesai (Kasir)**:
   - Antrean motor berstatus `completed` otomatis muncul di dashboard kasir pada bagian "Antrean Siap Bayar".
   - Kasir membuka form Point of Sales (POS), memilih antrean motor tersebut, dan menambahkan suku cadang motor yang terpakai selama servis.
   - Kasir memilih metode pembayaran (*Cash*, *Transfer*, *QRIS*) dan memasukkan nominal uang jika tunai.
   - Sistem memvalidasi ketersediaan stok, menghitung grand total, memotong stok suku cadang dari tabel database secara atomik, dan menerbitkan struk/nota.
   - Kasir mencetak nota pembayaran resmi dan menyerahkan sepeda motor beserta kunci kepada pelanggan.

---

#### b. Prompt untuk Membuat Gambar Activity Diagram

##### 1) Prompt Teks Deskriptif untuk AI Image Generator
> *"A professional UML 2.0 Activity Diagram with swimlanes (horizontal or vertical partitions) for a Motorcycle Repair Workshop Workflow. The swimlanes are: 'Pemilik Motor', 'Petugas Frontdesk', 'Montir / Mekanik', 'Sistem Bengkel Pro Motor', and 'Kasir'. It starts with an initial node black circle at Pemilik Motor 'Datang Membawa Sepeda Motor', moves to Frontdesk 'Input Plat Motor & Pilih Layanan Servis', Sistem 'Generate Nomor Antrean & Tampilkan di Monitor Publik', Montir 'Ambil Tugas Servis -> Ubah Status ke Checking -> Ubah ke In Service -> Konfirmasi Selesai & Input Catatan Teknis', Kasir 'Buka Antrean Siap Bayar -> Tambah Sparepart Motor Terpakai -> Pilih Metode Pembayaran', Sistem 'Validasi Stok, Potong Stok Gudang & Simpan Transaksi', Kasir 'Cetak Struk/Nota Resmi', and ends at Pemilik Motor 'Menerima Nota & Sepeda Motor' to a bullseye final node. Vector style, crisp fonts, clean rounded activity boxes with flow arrows."*

---

##### 2) Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_Activity
skinparam defaultFontName Arial
skinparam monochrome false
skinparam shadowing false

|Pemilik Motor|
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
:Pilih jenis jasa servis sepeda motor;
:Tugaskan montir yang tersedia;
:Klik "Daftarkan ke Antrean";

|Sistem Bengkel Pro Motor|
:Generate nomor antrean otomatis (A-00x);
:Simpan data antrean dengan status "waiting";
:Perbarui tampilan Layar Monitor Publik (Auto-Refresh);

|Montir / Mekanik Motor|
:Melihat antrean aktif pada panel montir;
:Ubah status antrean menjadi "checking";
:Lakukan inspeksi fisik sepeda motor;
:Ubah status antrean menjadi "in_service";
:Lakukan perbaikan & penggantian suku cadang;
:Input catatan teknis pengerjaan;
:Ubah status antrean menjadi "completed";

|Kasir|
:Buka menu POS (Antrean Selesai tampil prioritas);
:Pilih nomor antrean sepeda motor;
if (Ada penggantian sparepart motor?) then (Ya)
    :Pilih suku cadang & input kuantitas;
else (Tidak)
endif
:Pilih metode pembayaran (Cash / Transfer / QRIS);
:Klik "Simpan & Proses Pembayaran";

|Sistem Bengkel Pro Motor|
:Validasi ketersediaan stok sparepart motor;
:Hitung Total = Biaya Jasa + Total Sparepart;
:Simpan record tabel transaksi;
:Simpan detail sparepart & potong kuantitas stok;
:Kunci status antrean (Lunas);
:Buka halaman Cetak Nota Resmi;

|Kasir|
:Cetak Nota / Struk Pembayaran (Thermal / Kertas);
:Serahkan nota & kunci sepeda motor;

|Pemilik Motor|
:Melakukan pembayaran & menerima nota;
:Menerima sepeda motor yang telah selesai diservis;
stop
@enduml
```

---

##### 3) Visualisasi Interaktif (Mermaid Diagram)
```mermaid
flowchart TD
    Start([Mulai: Pelanggan Datang Membawa Sepeda Motor]) --> FD1[Frontdesk: Cek / Input Data Motor]
    FD1 --> FD2{Motor Terdaftar?}
    FD2 -- Ya --> FD3[Pilih Data Sepeda Motor]
    FD2 -- Tidak --> FD4[Input Identitas Pelanggan & Motor Baru]
    FD3 --> FD5[Pilih Jasa Servis & Tugaskan Montir]
    FD4 --> FD5
    FD5 --> SYS1[Sistem: Buat Nomor Antrean A-00x & Status 'waiting']
    SYS1 --> DISP[Monitor Publik: Update Tampilan Antrean Live]
    
    SYS1 --> M1[Montir: Terima Tugas & Ubah Status ke 'checking']
    M1 --> M2[Montir: Servis Mesin/Part Motor, Ubah ke 'in_service']
    M2 --> M3[Montir: Pengerjaan Rampung, Input Catatan & Ubah ke 'completed']
    
    M3 --> K1[Kasir: Buka Antrean Motor Siap Bayar di POS]
    K1 --> K2[Kasir: Tambah Sparepart Motor yang Digunakan]
    K2 --> K3[Kasir: Pilih Metode Bayar Cash/Transfer/QRIS]
    K3 --> SYS2[Sistem: Simpan Transaksi & Kurangi Stok Gudang Otomatis]
    SYS2 --> K4[Kasir: Cetak Nota Pembayaran Resmi]
    K4 --> P1[Pemilik: Bayar & Bawa Pulang Sepeda Motor]
    P1 --> EndNode([Selesai])
```

---

### 6. 3. Sequence Diagram

#### a. Penjelasan
Sequence Diagram memodelkan interaksi antar objek (*object interaction*) secara kronologis berdasarkan urutan waktu. Salah satu skenario paling vital pada Bengkel Pro Motor adalah **Proses Transaksi Pembayaran Kasir (POS) & Pengurangan Stok Sparepart Motor Otomatis**.

1. **Objek/Partisipan yang Berinteraksi**:
   - `Kasir (Actor)`: Petugas kasir bengkel yang mengoperasikan sistem.
   - `:POSView`: Antarmuka formulir kasir (`kasir/pos.blade.php`).
   - `:POSController`: Controller pengendali alur logika transaksi kasir.
   - `:Queue`: Model entitas antrean servis sepeda motor.
   - `:Sparepart`: Model entitas katalog stok suku cadang motor.
   - `:Transaction`: Model penyimpan ringkasan pembayaran dan metode bayar.
   - `:TransactionDetail`: Model penyimpan rincian item suku cadang per transaksi.
   - `:DB (Database Transaction)`: Fasade transaksi database atomik (`DB::transaction`).
   - `:ReceiptView`: Halaman cetak nota transaksi kasir.

2. **Rangkaian Skenario Pesan**:
   - Kasir mengakses formulir POS dengan parameter antrean terpilih (`queue_id`).
   - Kasir memilih suku cadang tambahan dan metode pembayaran, lalu menekan tombol proses bayar (`POST /kasir/pos`).
   - `POSController` memvalidasi input dan memeriksa ketersediaan stok pada model `Sparepart`.
   - Jika stok mencukupi, `POSController` memulai blok `DB::transaction()`:
     1. Menyimpan data pembayaran pada tabel `transactions` via model `Transaction`.
     2. Melakukan looping penyimpanan ke `transaction_details` via model `TransactionDetail`.
     3. Mengurangi kolom `stok` pada model `Sparepart` sejumlah kuantitas yang dibeli (`decrement('stok', $qty)`).
     4. Mengubah status antrean pada model `Queue` menjadi `completed`.
   - Transaksi di-commit oleh database.
   - Controller melakukan *redirect* ke rute nota pembayaran (`kasir.transactions.receipt`).
   - Tampilan nota ber-kop resmi bengkel motor dirender dan siap dicetak kasir.

---

#### b. Prompt untuk Membuat Gambar Sequence Diagram

##### 1) Prompt Teks Deskriptif untuk AI Image Generator
> *"A highly detailed UML 2.0 Sequence Diagram showing the POS Checkout and Inventory Deduction Process in a Laravel Motorcycle Workshop System. Clear lifelines from left to right: 'Kasir (Actor)', ':POSView (Interface)', ':POSController (Controller)', ':Sparepart (Model)', ':DB (Database Transaction)', ':Transaction (Model)', ':TransactionDetail (Model)', ':Queue (Model)', and ':ReceiptView (View)'. The sequence illustrates: Kasir submitting form with queue_id and motorcycle sparepart items, controller checking stock sufficiency, opening DB transaction, creating transaction record, inserting detail items, decrementing sparepart stock, setting queue status to completed, committing transaction, and redirecting Kasir to receipt view. Clean rectangular activation boxes, synchronous message solid arrows with labels, return dashed arrows, modern minimalist software architecture visual."*

---

##### 2) Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_Sequence
skinparam defaultFontName Arial
skinparam monochrome false
skinparam shadowing false
skinparam ParticipantPadding 15
skinparam BoxPadding 10

autonumber

actor "Kasir" as K
boundary "POSView\n(kasir.pos)" as V_POS
control "POSController" as C_POS
entity "Queue\n(Model)" as M_Queue
entity "Sparepart\n(Model)" as M_Part
database "DB Transaction\n(MySQL)" as DB
entity "Transaction\n(Model)" as M_Trx
entity "TransactionDetail\n(Model)" as M_TrxDetail
boundary "ReceiptView\n(kasir.receipt)" as V_Receipt

K -> V_POS : Pilih antrean motor selesai & tambah sparepart
V_POS -> C_POS : submitForm(queue_id, items, metode_bayar, nominal)
activate C_POS

C_POS -> M_Queue : findOrFail(queue_id)
activate M_Queue
M_Queue --> C_POS : return data queue & biaya jasa
deactivate M_Queue

loop untuk setiap sparepart motor terpilih
    C_POS -> M_Part : findOrFail(sparepart_id)
    activate M_Part
    M_Part --> C_POS : return stok & harga_jual
    deactivate M_Part
    alt stok < qty diminta
        C_POS --> V_POS : redirect back with error ("Stok tidak cukup")
        V_POS --> K : Tampilkan pesan stok tidak cukup
    end
end

C_POS -> DB : beginTransaction()
activate DB

C_POS -> M_Trx : create(queue_id, kasir_id, total_jasa, total_part, grand_total, metode)
activate M_Trx
M_Trx -> DB : INSERT INTO transactions
M_Trx --> C_POS : return $transaction
deactivate M_Trx

loop simpan setiap item sparepart motor
    C_POS -> M_TrxDetail : create(trx_id, sparepart_id, qty, subtotal)
    activate M_TrxDetail
    M_TrxDetail -> DB : INSERT INTO transaction_details
    deactivate M_TrxDetail
    
    C_POS -> M_Part : decrement('stok', qty)
    activate M_Part
    M_Part -> DB : UPDATE spareparts SET stok = stok - qty
    deactivate M_Part
end

C_POS -> M_Queue : update(['status' => 'completed'])
activate M_Queue
M_Queue -> DB : UPDATE queues SET status = 'completed'
deactivate M_Queue

C_POS -> DB : commit()
deactivate DB

C_POS --> V_Receipt : redirect to receipt($transaction->id)
deactivate C_POS
activate V_Receipt

V_Receipt -> K : Render Struk Nota Pembayaran (Siap Cetak)
deactivate V_Receipt
@enduml
```

---

##### 3) Visualisasi Interaktif (Mermaid Diagram)
```mermaid
sequenceDiagram
    autonumber
    actor Kasir
    participant POSView as :POSView
    participant POSController as :POSController
    participant Sparepart as :Sparepart
    participant DB as :DB Transaction
    participant Transaction as :Transaction
    participant Detail as :TransactionDetail
    participant Queue as :Queue
    participant ReceiptView as :ReceiptView

    Kasir->>POSView: Pilih Antrean Motor & Input Sparepart
    POSView->>POSController: POST /kasir/pos (Form Data)
    activate POSController
    
    POSController->>Sparepart: Cek ketersediaan stok suku cadang
    Sparepart-->>POSController: Stok valid & mencukupi
    
    POSController->>DB: DB::transaction(callback)
    activate DB
    
    POSController->>Transaction: create(data transaksi kasir)
    Transaction->>DB: INSERT INTO transactions
    
    POSController->>Detail: create(detail sparepart motor)
    Detail->>DB: INSERT INTO transaction_details
    
    POSController->>Sparepart: decrement('stok', qty)
    Sparepart->>DB: UPDATE spareparts (kurangi stok)
    
    POSController->>Queue: update(['status' => 'completed'])
    Queue->>DB: UPDATE queues
    
    DB-->>POSController: Transaction Committed
    deactivate DB
    
    POSController-->>ReceiptView: Redirect ke halaman nota (/receipt)
    deactivate POSController
    ReceiptView-->>Kasir: Tampilkan Struk Pembayaran Resmi
```

---

### 6. 4. Class Diagram

#### a. Penjelasan
Class Diagram memodelkan struktur statis sistem dengan memperlihatkan kelas-kelas model, atribut data, tipe data, visibilitas, operasi (*method/fungsi*), serta hubungan asosiasi/kardinalitas antar entitas berbasis arsitektur Eloquent ORM di Laravel.

1. **Kelas-Kelas Model Utama**:
   - **`User`**: Menyimpan kredensial autentikasi pengguna bengkel dengan atribut peran (`role`: `admin_gudang`, `kasir`, `petugas`, `montor`, `pelanggan`). Memiliki relasi ke sepeda motor, penugasan antrean montir, dan pencatatan transaksi kasir.
   - **`Kendaraan`**: Menyimpan data unit sepeda motor milik pelanggan (`user_id`, `no_polisi`, `merk`, `model`, `tahun`). Memiliki relasi satu ke banyak (*one-to-many*) terhadap antrean servis.
   - **`Service`**: Menyimpan katalog master jasa servis sepeda motor (`nama_layanan`, `deskripsi`, `biaya`, `durasi_estimasi`).
   - **`Sparepart`**: Menyimpan inventaris suku cadang sepeda motor (`kode_barang`, `nama_barang`, `kategori`, `harga_jual`, `stok`).
   - **`Queue`**: Entitas sentral yang menghubungkan pelanggan/sepeda motor dengan jasa servis dan montir penanggung jawab, mencatat `nomor_antrean`, `status` (*waiting*, *checking*, *in_service*, *completed*, *cancelled*), dan `catatan_servis`.
   - **`Transaction`**: Entitas bukti kasir yang mencatat total biaya jasa servis motor, total sparepart, grand total, dan metode pembayaran (*cash*, *transfer*, *qris*).
   - **`TransactionDetail`**: Entitas perantara (*pivot table with attributes*) yang mencatat item suku cadang motor apa saja yang keluar pada suatu transaksi beserta jumlah kuantitas dan subtotalnya.
   - **`BengkelSetting`**: Menyimpan konfigurasi tunggal identitas fisik bengkel motor (nama, alamat, telepon, running text, logo).

2. **Kardinalitas Hubungan Antar Kelas**:
   - `User` **1 -- 0..*** `Kendaraan` *(Satu pelanggan bisa memiliki banyak sepeda motor)*.
   - `User` **1 -- 0..*** `Queue` *(Satu montir menangani banyak antrean servis motor)*.
   - `User` **1 -- 0..*** `Transaction` *(Satu kasir melayani banyak transaksi)*.
   - `Kendaraan` **1 -- 0..*** `Queue` *(Satu sepeda motor bisa melakukan servis berulang kali)*.
   - `Service` **1 -- 0..*** `Queue` *(Satu jenis jasa servis bisa diambil di banyak antrean motor)*.
   - `Queue` **1 -- 0..1** `Transaction` *(Satu antrean menghasilkan satu transaksi lunas)*.
   - `Transaction` **1 -- 1..*** `TransactionDetail` *(Satu transaksi memiliki minimal satu atau banyak item detail)*.
   - `Sparepart` **1 -- 0..*** `TransactionDetail` *(Satu jenis sparepart motor bisa terjual di banyak transaksi)*.

---

#### b. Prompt untuk Membuat Gambar Class Diagram

##### 1) Prompt Teks Deskriptif untuk AI Image Generator
> *"Professional UML Class Diagram for a Motorcycle Workshop Management System (Bengkel Pro Motor). Clean white background, standard UML boxes divided into three sections: Class Name, Attributes with data types and visibility (+ public, - private, # protected), and Methods/Operations. Classes included: 'User', 'Kendaraan', 'Service', 'Sparepart', 'Queue', 'Transaction', 'TransactionDetail', and 'BengkelSetting'. Clearly show associations with multiplicity notations (1 to 1, 1 to *, * to 1), labeled foreign keys, and clean straight connector lines. Elegant modern technical drawing aesthetic with sharp typography."*

---

##### 2) Kode Diagram (PlantUML)
```plantuml
@startuml BengkelPro_ClassDiagram
skinparam classAttributeIconSize 0
skinparam defaultFontName Arial
skinparam monochrome false
skinparam shadowing false

class User {
    +int id
    +string name
    +string email
    +string password
    +string role
    +datetime email_verified_at
    +datetime created_at
    +datetime updated_at
    --
    +kendaraans(): HasMany
    +queues(): HasMany
    +transactions(): HasMany
}

class Kendaraan {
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

class Service {
    +int id
    +string nama_layanan
    +string deskripsi
    +decimal biaya
    +int durasi_estimasi
    +datetime created_at
    +datetime updated_at
    --
    +queues(): HasMany
}

class Sparepart {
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

class Queue {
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
    +montor(): BelongsTo
    +transaction(): HasOne
}

class Transaction {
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

class TransactionDetail {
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

class BengkelSetting {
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

User "1" -- "0..*" Kendaraan : memiliki >
User "1" -- "0..*" Queue : ditugaskan sebagai montir >
User "1" -- "0..*" Transaction : dilayani kasir >
Kendaraan "1" -- "0..*" Queue : didaftarkan pada >
Service "1" -- "0..*" Queue : diambil dalam >
Queue "1" -- "0..1" Transaction : menghasilkan >
Transaction "1" -- "1..*" TransactionDetail : memiliki rincian >
Sparepart "1" -- "0..*" TransactionDetail : dicatat dalam >
@enduml
```

---

##### 3) Visualisasi Interaktif (Mermaid Diagram)
```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string role
        +kendaraans()
        +queues()
        +transactions()
    }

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
        +service()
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

    User "1" --> "0..*" Kendaraan : memiliki
    User "1" --> "0..*" Queue : ditugaskan sebagai montir
    User "1" --> "0..*" Transaction : diproses kasir
    Kendaraan "1" --> "0..*" Queue : diservis dalam
    Service "1" --> "0..*" Queue : jenis layanan
    Queue "1" --> "0..1" Transaction : menghasilkan
    Transaction "1" --> "1..*" TransactionDetail : memuat
    Sparepart "1" --> "0..*" TransactionDetail : digunakan dalam
```
