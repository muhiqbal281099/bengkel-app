# Buku Panduan Pengguna (Manual Book)
## Sistem Informasi Manajemen Bengkel Sepeda Motor Terpadu — Bengkel Pro Motor

---

## Daftar Isi
1. [Bab 1: Pendahuluan & Gambaran Umum Sistem](#bab-1-pendahuluan--gambaran-umum-sistem)
2. [Bab 2: Kebutuhan Sistem & Akses Aplikasi](#bab-2-kebutuhan-sistem--akses-aplikasi)
3. [Bab 3: Layar Monitor Publik (Display Ruang Tunggu)](#bab-3-layar-monitor-publik-display-ruang-tunggu)
4. [Bab 4: Panduan Petugas Frontdesk (Loket Pendaftaran)](#bab-4-panduan-petugas-frontdesk-loket-pendaftaran)
5. [Bab 5: Panduan Montir / Mekanik (Area Pengerjaan Servis)](#bab-5-panduan-montir--mekanik-area-pengerjaan-servis)
6. [Bab 6: Panduan Kasir (Point of Sales & Cetak Nota)](#bab-6-panduan-kasir-point-of-sales--cetak-nota)
7. [Bab 7: Panduan Admin Gudang & Profil Bengkel](#bab-7-panduan-admin-gudang--profil-bengkel)
8. [Bab 8: Skenario Praktik Alur Penuh (Simulasi Lengkap)](#bab-8-skenario-praktik-alur-penuh-simulasi-lengkap)
9. [Bab 9: Tanya Jawab & Pemecahan Masalah (FAQ)](#bab-9-tanya-jawab--pemecahan-masalah-faq)

---

## Bab 1: Pendahuluan & Gambaran Umum Sistem

**Bengkel Pro Motor** adalah platform aplikasi web yang dirancang secara khusus untuk mengotomatisasi seluruh alur kerja operasional bengkel sepeda motor. Aplikasi ini mengintegrasikan komunikasi antara meja depan, ruang mekanik motor, gudang suku cadang motor, hingga loket pembayaran kasir secara waktu nyata (*real-time*).

### Diagram Alur Kerja Terpadu
```text
[Pelanggan Datang Membawa Sepeda Motor]
        │
        ▼
[1. Frontdesk / Petugas] ─────────────► [Monitor Publik Ruang Tunggu]
  • Input Data Sepeda Motor               (Nomor Antrean Tampil Live)
  • Pilih Servis & Tugaskan Montir
        │
        ▼
[2. Montir / Mekanik Motor]
  • Pengecekan Sepeda Motor
  • Pengerjaan Fisik Servis & Suku Cadang
  • Konfirmasi Selesai & Catatan Teknis
        │
        ▼
[3. Kasir / Point of Sales]
  • Hitung Biaya Jasa Servis Motor
  • Tambah Suku Cadang Motor (Stok Gudang Otomatis Berkurang)
  • Proses Pembayaran (Cash / Transfer / QRIS)
  • Cetak Nota / Struk Pembayaran Resmi
        │
        ▼
[Pelanggan Pulang Membawa Sepeda Motor & Nota]
```

---

## Bab 2: Kebutuhan Sistem & Akses Aplikasi

### Kebutuhan Server Lokal
- **Lingkungan**: Laragon (Web Server Apache + MySQL).
- **Versi PHP**: Minimal PHP 8.3 (tersedia di folder `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64`).
- **Web Browser**: Google Chrome, Mozilla Firefox, Microsoft Edge, atau Safari versi terkini.

### Cara Menjalankan Aplikasi
1. Buka aplikasi **Laragon**.
2. Klik tombol **Start All** hingga Apache dan MySQL berstatus *Running*.
3. Buka browser web Anda dan gunakan salah satu tautan berikut:
   - **Tampilan Antrean Publik**: `http://localhost/bengkel-app/public` atau `http://bengkel-app.test`
   - **Pintu Masuk Login Staf**: `http://localhost/bengkel-app/public/login` atau `http://bengkel-app.test/login`

### Akun Bawaan (Default Credentials)
Semua akun menggunakan kata sandi yang sama: **`password`**

| Peran | Alamat Email | Halaman Dituju |
|---|---|---|
| **Admin Gudang** | `admin@bengkel.com` | Dashboard Manajemen Gudang & Pengaturan Bengkel |
| **Kasir** | `kasir@bengkel.com` | Dashboard Transaksi POS & Kasir |
| **Petugas Frontdesk** | `petugas@bengkel.com` | Dashboard Antrean & Pendaftaran Servis Motor |
| **Montir / Mekanik** | `montir@bengkel.com` | Panel Tugas Servis Montir |

---

## Bab 3: Layar Monitor Publik (Display Ruang Tunggu)

Layar ini ditujukan untuk ditayangkan pada televisi atau layar monitor di ruang tunggu pelanggan tanpa memerlukan login.

### Fitur-Fitur Utama Monitor
1. **Identitas Bengkel**:
   - Menampilkan Logo Resmi (jika belum diupload, sistem menyediakan logo default dinamis).
   - Menampilkan Nama Bengkel, Alamat Lengkap, dan Nomor Telepon.
2. **Nomor Antrean Utama (Sedang Dilayani)**:
   - Menampilkan nomor antrean yang sedang aktif dikerjakan oleh montir (format `A-001`, `A-002`, dst.).
   - Dilengkapi badge status pengerjaan (*Pemeriksaan*, *Sedang Diservis*, *Selesai Servis*).
   - Menampilkan nomor polisi motor, model motor, dan nama mekanik yang bertugas.
3. **Daftar Seluruh Antrean Berjalan Hari Ini**:
   - Menampilkan seluruh antrean motor yang terdaftar pada hari ini.
   - Status antrean dikodekan dengan warna yang jelas:
     - **Kuning**: Menunggu Giliran.
     - **Oranye**: Pemeriksaan Awal.
     - **Biru**: Sedang Dikerjakan.
     - **Hijau**: Selesai Servis (Siap Menuju Kasir).
4. **Penyegaran Otomatis (*Auto-Refresh*)**:
   - Layar otomatis memperbarui data setiap 30 detik tanpa perlu memuat ulang halaman secara manual.
5. **Mode Gelap & Terang**:
   - Tombol toggle di pojok kanan atas untuk mengganti tema tampilan sesuai pencahayaan ruangan.
6. **Teks Berjalan (*Running Text*)**:
   - Berada di bagian paling bawah layar untuk menyampaikan pesan pengumuman, promosi servis berkala motor, atau tips perawatan motor kepada pelanggan yang menunggu.

---

## Bab 4: Panduan Petugas Frontdesk (Loket Pendaftaran)

Petugas meja depan bertugas menyambut pemilik motor dan mendaftarkannya ke dalam antrean sistem.

### 1. Pendaftaran Motor ke Antrean
1. Buka menu **Daftarkan Motor**.
2. Tersedia dua pilihan metode pendaftaran melalui tab:
   - **Cari Motor Terdaftar**: Digunakan jika pelanggan sudah pernah datang sebelumnya. Ketik nomor polisi motor pada dropdown pencarian untuk memilih unit yang tersimpan.
   - **Sepeda Motor Baru / Walk-in**: Digunakan untuk pelanggan yang baru pertama kali datang. Masukkan Nama Pelanggan, Nomor Polisi (otomatis huruf kapital), Merek Motor (Honda, Yamaha, Suzuki, Kawasaki, dll.), Model Motor (Vario, NMAX, Beat, dll.), dan Tahun Pembuatan.
3. **Pilih Layanan Servis**:
   - Tentukan jenis paket pekerjaan yang diminta (misal: *Servis Ringan*, *Servis Berkala Standar*, *Ganti Oli*, *Pembersihan CVT / Rantai*).
4. **Penugasan Mekanik**:
   - Pilih montir yang sedang bertugas atau kosong. Pilihan ini juga dapat dikosongkan dan ditentukan kemudian.
5. **Catatan / Keluhan Awal**:
   - Tuliskan keluhan yang dirasakan oleh pemilik sepeda motor (misal: "Tarikan berat di tanjakan dan rem belakang kurang pakem").
6. Klik tombol **Daftarkan ke Antrean**.
7. Sistem otomatis menerbitkan nomor antrean harian dan antrean langsung muncul di Layar Monitor Publik.

### 2. Memantau Antrean Hari Ini
- Di **Dashboard Petugas**, Anda dapat melihat ringkasan jumlah motor yang sedang menunggu, dalam pengerjaan, dan yang telah selesai.
- Klik tombol **Detail** pada antrean untuk melihat riwayat atau mengubah penugasan mekanik.

---

## Bab 5: Panduan Montir / Mekanik (Area Pengerjaan Servis)

Panel kerja teknisi didesain sederhana agar mudah digunakan melalui tablet atau layar sentuh di bengkel.

### Alur Kerja Montir
1. Buka **Panel Tugas Montir**.
2. Pada bagian **Antrean Aktif Ditugaskan**, terlihat daftar sepeda motor yang menjadi tanggung jawab Anda hari ini.
3. **Tahap 1 — Mulai Pengecekan**:
   - Klik tombol **Mulai Pengecekan**. Status antrean berubah menjadi *Checking* dan terlihat pada layar monitor publik.
4. **Tahap 2 — Mulai Servis**:
   - Setelah pemeriksaan awal dan pembongkaran motor dimulai, klik tombol **Mulai Servis**. Status berubah menjadi *In Service*.
5. **Tahap 3 — Catatan Hasil Pemeriksaan & Penyelesaian**:
   - Buka tombol **Lihat Rincian & Input Catatan**.
   - Tuliskan diagnosa teknis dan tindakan yang diambil pada kolom formulir (misal: "Roller CVT aus 1 set, kampas rem depan diganti, oli mesin Yamalube 0.8L").
   - Klik **Simpan Catatan**.
6. **Tahap 4 — Konfirmasi Selesai**:
   - Setelah pekerjaan fisik dan perakitan motor tuntas, klik tombol **Selesai Servis**.
   - Muncul dialog konfirmasi; klik **Ya, Servis Selesai**.
   - Motor otomatis berstatus *Completed*, berpindah ke bagian riwayat teknisi, dan secara otomatis muncul di daftar meja Kasir untuk pembayaran.

---

## Bab 6: Panduan Kasir (Point of Sales & Cetak Nota)

Kasir mengelola penagihan biaya jasa servis motor, penambahan pemakaian suku cadang motor, penerimaan uang, dan cetak nota kuitansi resmi.

### Langkah-Langkah Pembayaran (POS)
1. Buka **Dashboard Kasir**.
2. Di **Dashboard Kasir**, antrean motor yang berstatus **Selesai Servis** akan berada di posisi paling atas tabel antrean belum bayar.
3. Klik tombol **Proses Pembayaran** pada motor yang dituju, atau masuk ke menu **Transaksi / POS**.
4. **Rincian Biaya Servis**:
   - Biaya jasa servis otomatis tertera sesuai tarif layanan dalam format Rupiah (Rp).
5. **Menambah Suku Cadang Motor (Opsional)**:
   - Jika ada penggantian oli mesin motor, busi, atau kampas rem, cari nama barang pada bagian *Tambah Suku Cadang*.
   - Masukkan jumlah (*Qty*). Klik tombol **Tambah ke Tagihan**.
   - Sistem akan memeriksa ketersediaan stok gudang secara otomatis dan menghitung subtotal.
6. **Pembayaran**:
   - Pilih metode bayar: **Tunai (Cash)**, **Transfer Bank**, atau **QRIS**.
   - Jika memilih *Tunai*, masukkan jumlah nominal uang yang diterima pelanggan. Sistem akan otomatis menghitung uang kembalian.
7. Klik tombol **Simpan & Proses Pembayaran**.
8. **Struk Pembayaran Resmi**:
   - Nota akan terbuka dengan format rapi dilengkapi kop bengkel (logo, alamat, kontak), rincian jasa servis, rincian suku cadang motor, dan kolom tanda tangan.
   - Klik tombol **Cetak Nota Pembayaran** untuk mencetak langsung ke printer fisik (mendukung printer thermal kasir 80mm maupun kertas biasa A4).

---

## Bab 7: Panduan Admin Gudang & Profil Bengkel

Admin Gudang memiliki wewenang mengontrol barang masuk/keluar, layanan bengkel, dan identitas perusahaan.

### 1. Manajemen Suku Cadang Sepeda Motor
- Akses melalui menu **Master Suku Cadang**.
- **Tambah Barang Baru**: Masukkan kode unik, nama suku cadang motor, kategori, harga jual (Rp), dan jumlah stok awal.
- **Peringatan Stok Menipis (*Low Stock Alert*)**: Barang yang stoknya di bawah 5 unit otomatis memiliki label peringatan untuk segera dilakukan pemesanan ulang (*restock*).
- **Penyesuaian Stok Cepat (*Adjust Stock*)**: Klik tombol *Restock*, lalu pilih jenis penyesuaian (Tambah Stok Masuk / Kurangi Stok Retur / Setel Opname Fisik) untuk memperbarui stok barang secara instan.

### 2. Manajemen Jasa Servis Sepeda Motor
- Akses melalui menu **Layanan Servis**.
- Daftarkan jenis pekerjaan servis motor, tarif dasar biaya jasa dalam satuan Rupiah (Rp), dan estimasi waktu pengerjaan dalam satuan menit.

### 3. Pengaturan Identitas Bengkel (Branding)
- Akses melalui menu **Pengaturan Bengkel**.
- Di sini Admin dapat mengubah:
  - **Nama Bengkel**: Nama yang akan tampil di header aplikasi dan kop nota (contoh: *Bengkel Pro Motor*).
  - **Alamat Bengkel**: Alamat lengkap untuk informasi publik dan nota.
  - **Nomor Telepon**: Kontak layanan pelanggan bengkel.
  - **Teks Berjalan (*Running Text*)**: Pesan pengumuman atau promo yang melintas di bagian bawah Monitor Publik.
  - **Unggah Logo**: Unggah file gambar logo bengkel (PNG/JPG/WEBP). Jika belum mengunggah gambar, sistem otomatis menampilkan logo default bengkel motor yang bersih dan proporsional.

---

## Bab 8: Skenario Praktik Alur Penuh (Simulasi Lengkap)

Untuk menguji kelancaran sistem dari awal hingga akhir, Anda dapat menjalankan simulasi berikut:

1. **Buka Monitor Publik**:
   Buka jendela browser baru di `http://localhost/bengkel-app/public` (posisikan berdampingan di layar).
2. **Langkah 1 (Frontdesk)**:
   - Login dengan `petugas@bengkel.com` / `password`.
   - Buka menu **Daftarkan Motor**.
   - Pilih tab *Sepeda Motor Baru / Walk-in*, isi Plat: `B 8888 BOS`, Merek: `Honda`, Model: `PCX 160`, Jasa: `Servis Berkala Standar`, Montir: `Mekanik yang tersedia`.
   - Klik **Daftarkan ke Antrean**. Nomor antrean terbit (misal `A-004`).
   - Perhatikan Monitor Publik: Sepeda motor langsung muncul dengan status *Menunggu*.
3. **Langkah 2 (Montir)**:
   - Login di tab terpisah dengan `montir@bengkel.com` / `password`.
   - Di dashboard tugas, klik **Mulai Pengecekan**, lalu klik **Mulai Servis**.
   - Klik **Lihat Rincian & Input Catatan**, isi catatan: "Servis berkala selesai, CVT bersih dan rantai telah dilumasi". Konfirmasi selesai.
   - Perhatikan Monitor Publik: Status berubah hijau *Selesai Servis*.
4. **Langkah 3 (Kasir)**:
   - Login dengan `kasir@bengkel.com` / `password`.
   - Klik menu **Transaksi / POS**, pilih antrean `B 8888 BOS`.
   - Tambahkan 1 botol *Oli Mesin*, pilih metode *Tunai*, masukkan nominal pembayaran.
   - Klik **Simpan & Proses Pembayaran**.
   - Halaman nota resmi langsung terbuka dan siap dicetak dalam format Rupiah (Rp).
   - Cek menu Gudang: Stok oli mesin berkurang otomatis sejumlah 1 botol.

---

## Bab 9: Tanya Jawab & Pemecahan Masalah (FAQ)

### Q1: Halaman menampilkan "404 Not Found" atau "403 Forbidden" saat membuka menu tertentu?
**Jawaban**:
Aplikasi ini dilengkapi pengaman *Role-Based Middleware*. Setiap peran hanya diizinkan membuka halamannya sendiri. Misalnya, akun kasir tidak diizinkan membuka menu gudang admin, dan sebaliknya. Pastikan login dengan akun yang sesuai peran menu yang dituju.

### Q2: Logo bengkel yang diunggah tidak muncul di nota atau layar monitor?
**Jawaban**:
Pastikan symbolic link penyimpanan Laravel telah aktif. Jika gambar belum muncul, buka Terminal Laragon lalu jalankan:
```powershell
php artisan storage:link
```

### Q3: Tampilan website berantakan atau tidak memuat gaya visual?
**Jawaban**:
Semua desain pada aplikasi ini menggunakan CSS Vanilla mandiri tanpa ketergantungan CDN eksternal yang lambat. Pastikan browser Anda tidak dalam mode "Block Stylesheet" dan bersihkan cache browser dengan menekan `Ctrl + F5`.

### Q4: Bagaimana cara mereset seluruh data kembali ke kondisi awal?
**Jawaban**:
Buka Terminal Laragon, arahkan ke folder proyek, lalu jalankan:
```powershell
php artisan migrate:fresh --seed
```
Seluruh tabel akan diatur ulang dan diisi data contoh sepeda motor baru yang siap dipakai.

---

*Dokumen ini merupakan buku panduan resmi operasional Bengkel Pro Motor.*
