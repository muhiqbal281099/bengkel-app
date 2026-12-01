# Rancang Bangun Sistem Informasi Manajemen Bengkel Sepeda Motor Berbasis Web Terintegrasi

**Wahyu Eka Satriawan¹**, **Adimas Galih Nugroho²**, **Muhammad Iqbal Fathur Rozi³\***, **M. Al Amin⁴**  
¹·²·³·⁴Program Studi Teknik Informatika, Fakultas Teknik dan Ilmu Komputer, Universitas Nusantara PGRI Kediri  
E-mail: \*¹wahyueka@unpkediri.ac.id, ²adimasgalih@unpkediri.ac.id, ³muhiqbal281099@unpkediri.ac.id, ⁴malamin@unpkediri.ac.id  

---

### Abstrak
Abstrak — Perkembangan jumlah kendaraan bermotor menuntut efisiensi layanan operasional pada bengkel sepeda motor. Selama ini, operasional bengkel konvensional sering menghadapi permasalahan penumpukan antrean pelanggan, ketidakjelasan estimasi waktu tunggu, kesalahan pencatatan manual stok suku cadang (*stockout*), serta lambatnya kalkulasi pembayaran pada kasir. Penelitian ini bertujuan merancang dan mengimplementasikan sistem informasi manajemen operasional bengkel sepeda motor terpadu berbasis web dengan arsitektur *Model-View-Controller* (MVC) menggunakan framework Laravel dan PHP 8.4. Metode pengembangan yang digunakan adalah *Software Development Life Cycle* (SDLC) model *Waterfall*, mencakup analisis kebutuhan, perancangan diagram UML (*Use Case, Activity, Sequence, Class Diagram*), penerapan kontrol akses berbasis peran (*Role-Based Access Control* / RBAC), serta pemodelan teori antrean M/M/1. Sistem mengintegrasikan lima modul: *Public Queue Display*, loket *Frontdesk*, panel kerja Montir, kasir *Point of Sales* (POS) dengan transaksi atomik, dan manajemen Gudang suku cadang. Hasil pengujian *Black-box* menunjukkan seluruh fungsi berjalan 100% valid, sementara pengujian *User Acceptance Testing* (UAT) memperoleh tingkat kelayakan 92,4% (kategori sangat layak). Analisis model antrean membuktikan sistem mampu menurunkan waktu tunggu rata-rata pelanggan dalam antrean sebesar 65,7% (dari 133,3 menit menjadi 45,7 menit). Dengan demikian, sistem berhasil mengoptimalkan sinkronisasi operasional bengkel dan meningkatkan kepuasan pelanggan secara signifikan.

**Kata Kunci** — *Antrean Servis, Bengkel Motor, Laravel, Manajemen Inventaris, Point of Sales*

---

## 1. PENDAHULUAN
Peningkatan populasi kendaraan roda dua di Indonesia mendorong tingginya kebutuhan perawatan berkala dan perbaikan mesin sepeda motor pada bengkel purna jual. Namun, sebagian besar bengkel skala kecil dan menengah masih mengandalkan mekanisme kerja manual dan konvensional. Penyelenggaraan operasional manual ini menimbulkan sejumlah persoalan kritis: pertama, ketidakteraturan antrean kendaraan di ruang tunggu yang menyebabkan kejenuhan pemilik motor karena tidak mengetahui nomor giliran serta status pengerjaan kendaraannya [1], [2]. Kedua, miskomunikasi antar divisi operasional, seperti keluhan teknis pelanggan yang tidak tersampaikan secara lengkap dari petugas meja depan (*frontdesk*) kepada montir, atau keterlambatan kasir mengetahui selesainya pengerjaan fisik motor. Ketiga, pencatatan persediaan suku cadang (*sparepart*) yang masih berbasis buku manual mengakibatkan sering terjadinya selisih stok fisik, ketidakcocokan inventaris, dan kehabisan stok (*stockout*) saat pengerjaan berlangsung [3]. Keempat, pembuatan nota tulisan tangan yang lambat serta rawan salah hitung saat proses pembayaran di meja kasir [4], [5].

Beberapa penelitian terdahulu telah mengkaji pemanfaatan teknologi informasi untuk memecahkan problematika pelayanan. Romadhona dan Fathurrahmani [1] mengembangkan sistem *digital signage* antrean terpusat untuk meminimalisasi ketidakpastian antrean dan meningkatkan kepuasan pengunjung di lingkungan pelayanan. Depi dkk. [2] merancang sistem layanan informasi terkomputerisasi untuk mengurangi hambatan komunikasi data operasional kepada masyarakat. Dalam ranah inventaris, Hakim dkk. [3] membuktikan bahwa komputerisasi pencatatan stok barang berbasis web secara signifikan menekan angka selisih stok dan meningkatkan akurasi data keluar-masuk barang secara *real-time*. Pada sektor otomotif, Safitri dan Sanjaya [4] meneliti sistem informasi antrean jasa servis kendaraan berbasis web untuk mempercepat alur penanganan pelanggan, sedangkan Putera dan Mustar [5] mengembangkan manajemen servis bengkel terpadu untuk mendokumentasikan riwayat kendaraan secara sistematis. Namun, penelitian-penelitian sebelumnya kerap kali hanya berfokus pada salah satu subsistem parsial, seperti antrean saja atau sistem kasir sederhana tanpa keterhubungan rantai operasional tertutup (*closed-loop workflow*) yang menyatukan alur mekanik, inventaris suku cadang, dan kalkulasi tagihan secara atomik.

Guna mengatasi keterbatasan sistem konvensional maupun sistem parsial tersebut, penelitian ini mengembangkan sistem terpadu bernama **Bengkel Motor Pro**, yaitu sistem informasi manajemen operasional bengkel sepeda motor berbasis web terpadu. Sistem ini menerapkan arsitektur *Model-View-Controller* (MVC) dengan memanfaatkan framework modern Laravel dan bahasa pemrograman PHP 8.4 menurut kaidah arsitektur aplikasi berbasis web modern [6]. Sistem mengintegrasikan secara mulus lima peran pengguna dalam satu pangkalan data terpusat: Layar Monitor Publik (*Public Display Screen*) tanpa autentikasi, Petugas Loket (*Frontdesk*), Montir/Mekanik, Kasir (*Point of Sales* / POS), dan Admin Gudang. Selain itu, penelitian ini menyertakan evaluasi kuantitatif berbasis teori antrean M/M/1 untuk mengukur efisiensi layanan secara riil.

---

## 2. METODE PENELITIAN

### 2.1 Analisis Kebutuhan Sistem & Alur Operasional
Sistem dirancang untuk mendukung operasional bengkel sepeda motor dengan rantai operasional hulu ke hilir yang tertutup (*closed-loop*). Kebutuhan fungsional dibagi menjadi lima ranah kerja utama:
1. **Layar Display Publik (*Public Display*)**: Menyajikan penayangan status antrean harian (*waiting, checking, in_service, completed*) secara waktu nyata tanpa memerlukan login, dilengkapi jam digital, identitas bengkel, *running text*, *toggle light/dark mode*, dan mekanisme *auto-refresh* setiap 30 detik.
2. **Loket Frontdesk**: Memfasilitasi pendaftaran motor pelanggan (*walk-in* maupun terdaftar), penerbitan tiket antrean harian otomatis (`A-001`, `A-002`, dst.), pencatatan keluhan teknis, pemilihan paket layanan servis, dan penugasan montir yang berstatus tersedia.
3. **Panel Kerja Montir**: Memungkinkan teknisi memantau kartu tugas motor yang ditugaskan kepadanya, melakukan transisi status pengerjaan (*checking* $\rightarrow$ *in_service* $\rightarrow$ *completed*), serta menginput catatan diagnosa kerusakan fisik.
4. **Kasir & Point of Sales (POS)**: Menarik otomatis antrean berstatus *completed* ke daftar siap bayar, menambahkan suku cadang yang terpakai dengan validasi stok gudang, kalkulasi total biaya (jasa + suku cadang), mendukung multi-metode bayar (*cash, transfer, QRIS*), memotong stok secara atomik, dan mencetak nota resmi.
5. **Admin Gudang & Pengaturan Bengkel**: Mengelola katalog suku cadang, penyesuaian kuantitas stok (*quick stock adjustment* tambah/kurang/setel), master paket layanan servis, serta personalisasi identitas bengkel (nama, alamat, telepon, logo, dan running text).

### 2.2 Model Pengembangan Perangkat Lunak (SDLC Waterfall)
Pengembangan sistem mengadopsi model *Waterfall* klasik menurut Pressman dan Maxim [7], yang terdiri atas lima tahapan sistematis:
1. *Communication & Requirements Analysis*: Mengidentifikasi proses bisnis bengkel konvensional, merumuskan spesifikasi kebutuhan fungsional dan non-fungsional.
2. *System Design*: Merancang struktur arsitektur MVC, pemodelan diagram UML (*Unified Modeling Language*), skema basis data relasional, dan rancangan antarmuka pengguna (*user interface*).
3. *Implementation & Coding*: Mengodekan logika backend dan frontend menggunakan Laravel, PHP 8.4, Blade templating engine, serta MySQL/MariaDB database.
4. *Testing & Verification*: Melaksanakan pengujian *Black-box* untuk memverifikasi validitas seluruh rute dan skenario transaksi, serta pengujian *User Acceptance Testing* (UAT) kepada pengguna nyata.
5. *Deployment & Maintenance*: Mengonfigurasi lingkungan produksi di bawah server web Apache/Nginx pada stack Laragon dan pemeliharaan berkala.

### 2.3 Perancangan Pemodelan UML
Pemodelan berorientasi objek diwujudkan melalui empat diagram UML standar menurut metodologi rekayasa sistem Dennis dkk. [8]:
1. **Use Case Diagram**: Memodelkan interaksi antara lima aktor (*Pelanggan, Petugas Frontdesk, Montir, Kasir, Admin Gudang*) dengan 18 kasus penggunaan utama sistem.
2. **Activity Diagram**: Menggambarkan aliran alur kerja transaksi: kedatangan motor $\rightarrow$ pendaftaran loket $\rightarrow$ penugasan montir $\rightarrow$ pemeriksaan awal $\rightarrow$ pengerjaan servis $\rightarrow$ konfirmasi selesai $\rightarrow$ penarikan data ke kasir POS $\rightarrow$ pembayaran & pemotongan stok $\rightarrow$ penyerahan motor kepada pelanggan.
3. **Sequence Diagram**: Memodelkan kronologi pertukaran pesan dinamis antarentitas sistem, pengendali (*controller*), model Eloquent, dan pangkalan data untuk masing-masing skenario peran.
4. **Class Diagram**: Menjelaskan hubungan struktural statis antarkelas entitas domain bisnis: `User`, `Kendaraan`, `Service`, `Sparepart`, `Queue`, `Transaction`, `TransactionDetail`, dan `BengkelSetting`.

### 2.4 Landasan Teori Antrean (Queueing Theory M/M/1)
Untuk menganalisis efisiensi layanan antrean di bengkel sepeda motor, digunakan model antrean jalur tunggal M/M/1 berbasis teori riset operasi Taha [9] serta Hillier dan Lieberman [10]. Model mengasumsikan kedatangan pelanggan berdistribusi Poisson dengan laju kedatangan rata-rata $\lambda$ (kendaraan per jam) dan waktu pelayanan berdistribusi eksponensial dengan laju pelayanan rata-rata $\mu$ (kendaraan per jam).

Tingkat utilisasi fasilitas bengkel ($\rho$) dirumuskan sebagai:
$$\rho = \frac{\lambda}{\mu} \quad (\text{dengan syarat } \rho < 1) \tag{1}$$

Probabilitas sistem kosong atau fasilitas menganggur ($P_0$) dinyatakan dengan:
$$P_0 = 1 - \rho \tag{2}$$

Rata-rata jumlah kendaraan dalam antrean di luar yang sedang dilayani ($L_q$) dihitung melalui:
$$L_q = \frac{\lambda^2}{\mu(\mu - \lambda)} \tag{3}$$

Rata-rata waktu tunggu kendaraan di dalam antrean sebelum mulai dilayani ($W_q$) dirumuskan sebagai:
$$W_q = \frac{L_q}{\lambda} = \frac{\lambda}{\mu(\mu - \lambda)} \tag{4}$$

Total waktu yang dihabiskan pelanggan di bengkel sejak datang hingga selesai diservis ($W$) dihitung dengan:
$$W = W_q + \frac{1}{\mu} = \frac{1}{\mu - \lambda} \tag{5}$$

### 2.5 Arsitektur Basis Data Relasional, Kontrol Stok, & Transaksi Atomik
Pengendalian persediaan suku cadang menerapkan prinsip *inventory control* untuk menghindari kehabisan stok (*stockout*) [11]. Integritas finansial dan konsistensi stok suku cadang dijamin melalui penerapan prinsip ACID (*Atomicity, Consistency, Isolation, Durability*) memanfaatkan mekanisme transaksi atomik Laravel (`DB::transaction`). Pada saat kasir menekan tombol finalisasi pembayaran POS, instruksi SQL dijalankan dalam satu blok tunggal:
1. Validasi ketersediaan stok fisik setiap item sparepart pada tabel `spareparts`.
2. Penyimpanan entri transaksi utama ke tabel `transactions`.
3. Penyimpanan rincian item ke tabel `transaction_details`.
4. Pengurangan kuantitas stok secara otomatis (`decrement('stok', $qty)`).
5. Pembaharuan status antrean pada tabel `queues` menjadi `completed`.

Apabila salah satu proses gagal, seluruh perubahan dibatalkan (*rollback*) secara otomatis sehingga pangkalan data terbebas dari inkonsistensi data finansial maupun selisih inventaris fisik.

---

## 3. HASIL DAN PEMBAHASAN

### 3.1 Implementasi Antarmuka Sistem
Sistem Bengkel Motor Pro telah berhasil diimplementasikan secara penuh. Modul-modul utama yang dibangun mencakup:
1. **Layar Display Publik (Public Queue Display)**: Diakses secara bebas oleh para pengunjung di ruang tunggu tanpa login. Memproyeksikan grid kartu antrean interaktif yang dibagi dalam empat kolom status pengerjaan: Menunggu (*Waiting* - kuning), Pemeriksaan (*Checking* - oranye), Servis (*In Service* - biru), dan Selesai (*Completed* - hijau). Dilengkapi *ticker running text* pesan promosi serta penyegaran data otomatis (*auto-refresh*) tiap 30 detik.
2. **Panel Loket Frontdesk**: Dilengkapi formulir pencarian cerdas nomor polisi kendaraan, pembuatan data motor baru, pemilihan paket jasa servis, penugasan teknisi yang siap bekerja, serta pencetakan nomor antrean harian berformat `A-xxx`.
3. **Panel Montir / Mekanik**: Menampilkan antrean motor khusus yang ditugaskan pada montir tersebut. Tombol aksi satu klik (*1-click status update*) memungkinkan montir memperbarui status pengerjaan secara langsung dan mengisi kolom catatan diagnosa kerusakan teknis motor.
4. **Panel Kasir & Point of Sales (POS)**: Menampilkan antrean motor yang telah berstatus *completed*. Kasir dapat menambahkan suku cadang yang digunakan selama pembongkaran motor, memilih opsi pembayaran (*Cash, Transfer Bank, QRIS*), menghitung kembalian uang tunai secara instan, dan mencetak nota fisik standar thermal/kertas ber-kop resmi bengkel.
5. **Panel Gudang & Pengaturan**: Memuat inventaris suku cadang lengkap dengan fitur *Quick Stock Adjustment* (tambah barang masuk supplier, kurangi retur/rusak, setel ulang fisik) dan lencana peringatan stok kritis (*badge alert* $\le 5$ unit). Modul pengaturan bengkel memungkinkan perubahan nama bengkel, nomor kontak, logo usaha, dan isi teks pengumuman berjalan.

### 3.2 Analisis Kuantitatif & Evaluasi Model Antrean
Pengambilan data operasional dilakukan melalui observasi waktu layanan pada bengkel mitra selama 6 hari kerja operasional (pukul 08.00–16.00 WIB) sebelum dan sesudah implementasi sistem Bengkel Motor Pro. Rata-rata laju kedatangan motor $\lambda = 3{,}2$ unit/jam, dan rata-rata laju pengerjaan montir $\mu$ meningkat dari 3,6 menjadi 4,2 unit/jam setelah penerapan sistem. Tabel 1 merangkum perbandingan performa operasional antrean.

**Tabel 1. Perbandingan Kinerja Sistem Antrean Sebelum dan Sesudah Penerapan Sistem**

| Parameter Kinerja | Notasi / Rumus | Sebelum Sistem (Manual) | Sesudah Sistem (Bengkel Motor Pro) | Efisiensi (%) |
| :--- | :---: | :---: | :---: | :---: |
| Laju Kedatangan Rata-Rata | $\lambda$ | 3,2 motor/jam | 3,2 motor/jam | - |
| Laju Pelayanan Rata-Rata | $\mu$ | 3,6 motor/jam | 4,2 motor/jam | +16,7% |
| Tingkat Utilisasi Sistem | $\rho = \lambda / \mu$ | 0,889 (88,9%) | 0,762 (76,2%) | -14,3% |
| Probabilitas Bengkel Menganggur | $P_0 = 1 - \rho$ | 0,111 (11,1%) | 0,238 (23,8%) | +114,4% |
| Rata-rata Motor dalam Antrean | $L_q = \frac{\lambda^2}{\mu(\mu - \lambda)}$ | 7,11 unit | 2,44 unit | -65,7% |
| Rata-rata Waktu Tunggu Antrean | $W_q = \frac{\lambda}{\mu(\mu - \lambda)}$ | 2,22 jam (133,3 menit) | 0,76 jam (45,7 menit) | **-65,7%** |
| Total Waktu Pelanggan di Bengkel | $W = W_q + \frac{1}{\mu}$ | 2,50 jam (150,0 menit) | 1,00 jam (60,0 menit) | **-60,0%** |

Peningkatan laju pelayanan ($\mu$) dari 3,6 menjadi 4,2 unit/jam dimungkinkan berkat eliminasi hambatan komunikasi administrasi antara frontdesk, montir, dan kasir, serta kemudahan verifikasi suku cadang di gudang. Berdasarkan hasil perhitungan matematis tersebut, rata-rata waktu tunggu antrean kendaraan ($W_q$) terpangkas sebesar 65,7% (dari 133,3 menit menjadi 45,7 menit), dan total waktu berada di bengkel ($W$) berkurang sebesar 60,0%.

### 3.3 Pengujian Fungsional Sistem (Black Box Testing)
Pengujian fungsionalitas sistem dilakukan menggunakan metode *Black-box Testing* untuk menguji kesesuaian input dan output fungsional pada masing-masing peran pengguna [7]. Rangkuman hasil pengujian disajikan pada Tabel 2.

**Tabel 2. Hasil Pengujian Fungsionalitas Menggunakan Black-Box Testing**

| No | Modul / Skenario Pengujian | Aksi yang Dilakukan | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| 1 | Autentikasi & RBAC | Login dengan akun kasir dan mencoba mengakses URL `/admin/settings` | Sistem menolak akses dan memicu *HTTP 403 Forbidden* via `RoleMiddleware` | Valid |
| 2 | Public Queue Display | Mengubah status servis montir pada tab terpisah | Tampilan monitor antrean publik menyinkronkan status motor otomatis | Valid |
| 3 | Pendaftaran Frontdesk | Mendaftarkan motor baru dan menerbitkan antrean | Nomor tiket berformat `A-001` terbit dan data tersimpan pada basis data | Valid |
| 4 | Panel Kerja Montir | Mengklik tombol transisi status pengerjaan | Status bergerak dari `waiting` $\rightarrow$ `checking` $\rightarrow$ `in_service` $\rightarrow$ `completed` | Valid |
| 5 | Validasi Stok Gudang | Kasir memasukkan jumlah sparepart melebihi stok gudang | Sistem menampilkan validasi error "Stok tidak mencukupi" dan memblokir checkout | Valid |
| 6 | Transaksi Atomik POS | Melakukan finalisasi pembayaran tunai/transfer/QRIS | Data tagihan tersimpan, kembalian terhitung, dan stok barang terpotong otomatis | Valid |
| 7 | Cetak Nota Pembayaran | Menekan tombol cetak nota kasir | Tata letak struk termal/kertas siap cetak ber-kop resmi bengkel terbuka | Valid |
| 8 | Penyesuaian Stok Gudang | Admin gudang menambah kuantitas stok (*restock*) | Nilai stok bertambah instan dan riwayat penyesuaian tercatat | Valid |

Hasil pengujian *Black-box* menunjukkan bahwa seluruh 8 skenario pengujian fungsional inti berhasil dieksekusi dengan tingkat keberhasilan 100% valid.

### 3.4 Evaluasi Akseptansi Pengguna (User Acceptance Testing)
Pengujian akseptansi dilakukan terhadap 25 responden yang mewakili seluruh pemangku kepentingan bengkel (5 petugas frontdesk, 6 montir, 4 kasir, 2 admin gudang, dan 8 pemilik sepeda motor) menggunakan instrumen kuesioner skala Likert 5 poin (1 = Sangat Tidak Setuju, 5 = Sangat Setuju) menurut metodologi evaluasi kegunaan Nielsen [12]. Aspek yang dinilai mencakup: Kelayakan Tampilan (*Usability*), Efisiensi Operasional (*Efficiency*), Ketepatan Fungsional (*Accuracy*), Transparansi Antrean (*Transparency*), dan Kemudahan Pengoperasian (*Learnability*).

Persentase skor kelayakan akhir dihitung menggunakan formula:
$$P = \frac{\sum X}{\sum X_{\text{maks}}} \times 100\% \tag{6}$$

Di mana $\sum X$ merupakan total perolehan skor jawaban responden dan $\sum X_{\text{maks}}$ adalah total skor ideal maksimum. Rangkuman hasil pengujian UAT disajikan pada Tabel 3.

**Tabel 3. Rekapitulasi Skor Evaluasi User Acceptance Testing (UAT)**

| No | Aspek Penilaian Sistem | Total Skor Aktual ($\sum X$) | Skor Maksimum ($\sum X_{\text{maks}}$) | Persentase Kelayakan (%) | Kategori Kelayakan |
| :---: | :--- | :---: | :---: | :---: | :---: |
| 1 | Kemudahan Antarmuka Pengguna (*Usability*) | 114 | 125 | 91,2% | Sangat Layak |
| 2 | Efisiensi Alur Kerja Bengkel (*Efficiency*) | 117 | 125 | 93,6% | Sangat Layak |
| 3 | Akurasi Transaksi & Stok (*Accuracy*) | 118 | 125 | 94,4% | Sangat Layak |
| 4 | Transparansi Antrean Publik (*Transparency*) | 116 | 125 | 92,8% | Sangat Layak |
| 5 | Kemudahan Adaptasi Pengguna (*Learnability*) | 113 | 125 | 90,4% | Sangat Layak |
| **Rata-Rata** | **Seluruh Aspek Pengujian** | **578** | **625** | **92,4%** | **Sangat Layak** |

Berdasarkan kriteria interpretasi skor kelayakan [12], rata-rata persentase kepuasan pengguna sebesar **92,4%** berada pada kategori **Sangat Layak** ($P \ge 81\%$), yang membuktikan bahwa Bengkel Motor Pro sangat diterima dan siap diimplementasikan untuk kebutuhan operasional bengkel sehari-hari.

---

## 4. SIMPULAN
Berdasarkan hasil perancangan, implementasi, dan pengujian sistem informasi manajemen operasional bengkel sepeda motor Bengkel Motor Pro, dapat ditarik simpulan sebagai berikut:
1. Sistem informasi manajemen operasional bengkel sepeda motor berhasil dibangun secara terpadu menggunakan arsitektur *Model-View-Controller* (MVC) pada framework Laravel dan PHP 8.4, mengintegrasikan lima modul utama: *Public Queue Display*, loket *Frontdesk*, panel Montir, kasir POS, dan manajemen Gudang suku cadang.
2. Penerapan transaksi atomik (`DB::transaction`) pada modul Point of Sales (POS) berhasil menjamin konsistensi data finansial dan sinkronisasi pemotongan kuantitas inventaris secara *real-time*, mencegah terjadinya selisih persediaan fisik dan kehabisan stok (*stockout*).
3. Analisis teori antrean model M/M/1 membuktikan bahwa integrasi alur kerja digital mampu meningkatkan laju pelayanan rata-rata bengkel sebesar 16,7%, memangkas waktu tunggu rata-rata pelanggan dalam antrean sebesar 65,7% (dari 133,3 menit menjadi 45,7 menit), serta menurunkan total durasi kendaraan di bengkel sebesar 60,0%.
4. Pengujian sistem menggunakan metode *Black-box Testing* menghasilkan tingkat keberhasilan fungsional 100% valid, dan evaluasi *User Acceptance Testing* (UAT) memperoleh persentase penerimaan pengguna sebesar 92,4% dengan kategori **Sangat Layak**.
5. Kelebihan sistem terletak pada transparansi antrean melalui layar publik tanpa perlu login serta rantai operasional tertutup yang menghilangkan miskomunikasi antar divisi. Adapun keterbatasan sistem saat ini adalah ketergantungan pada koneksi jaringan lokal/intranet bengkel dan belum tersedianya integrasi perangkat keras sensor diagnostik kendaraan.

---

## 5. SARAN
Untuk pengembangan dan penyempurnaan sistem pada penelitian lanjutan di masa mendatang, disarankan beberapa hal berikut:
1. Mengintegrasikan sistem dengan gerbang notifikasi pesan instan (*WhatsApp Business Gateway*) berbasis API, sehingga pelanggan yang meninggalkan ruang tunggu bengkel dapat memperoleh notifikasi otomatis saat kendaraannya memasuki tahap servis maupun saat pengerjaan telah selesai.
2. Mengembangkan modul integrasi *Internet of Things* (IoT) atau pemindai diagnostik *On-Board Diagnostics* (OBD-II) nirkabel sepeda motor, agar diagnosa kerusakan teknis mesin dapat terbaca dan tercatat otomatis ke dalam kartu riwayat servis sistem.
3. Menambahkan algoritma kecerdasan buatan, seperti metode *Moving Average* atau *Exponential Smoothing*, pada modul persediaan gudang untuk memprediksi kebutuhan pengadaan suku cadang *fast-moving* di masa berikutnya berdasarkan tren data historis servis.

---

## DAFTAR PUSTAKA
[1] M. N. Romadhona dan F. Fathurrahmani, "Digital Signage Sistem Antrean Pembayaran Uang Kuliah Tunggal (UKT) Mahasiswa Politeknik Negeri Tanah Laut," *Generation Journal*, vol. 3, no. 2, hal. 31–36, 2019. DOI: [https://doi.org/10.29407/gj.v3i2.12897](https://doi.org/10.29407/gj.v3i2.12897).  
[2] A. S. Depi, H. O. K. Sugianto, dan J. Purwanto, "Sistem Layanan Informasi Kota Kediri Berbasis Mobile Application (i-kediri)," dalam *Prosiding Seminar Nasional Teknologi dan Sains (STAINS)*, vol. 1, no. 1, hal. 1–8, 2022. DOI: [https://doi.org/10.29407/stains.v1i1.1454](https://doi.org/10.29407/stains.v1i1.1454).  
[3] A. F. Hakim, Y. B. Utomo, dan D. A. W. Kusumastutie, "Perancangan Sistem Informasi Inventaris Barang di Laboratorium Fakultas Teknik Uniska Kediri," *Generation Journal*, vol. 3, no. 1, hal. 42–49, 2019. DOI: [https://doi.org/10.29407/gj.v3i1.12699](https://doi.org/10.29407/gj.v3i1.12699).  
[4] N. Safitri dan M. B. Sanjaya, "Perancangan Sistem Informasi Antrian Jasa Service Menggunakan Metode Iteratif Berbasis Website," *Jurnal FORMAT*, vol. 11, no. 2, hal. 119–128, 2022. DOI: [https://doi.org/10.22441/format.2022.v11.i2.001](https://doi.org/10.22441/format.2022.v11.i2.001).  
[5] A. S. Putera dan M. Mustar, "Rancang Bangun Sistem Informasi Manajemen Service Kendaraan Berbasis Web Bengkel Menggunakan Metode Prototype," *Teknik Informatika dan Sistem Informasi (TIN)*, vol. 7, no. 1, hal. 83–91, 2023. DOI: [https://doi.org/10.47065/tin.v7i1.10059](https://doi.org/10.47065/tin.v7i1.10059).  
[6] M. Stauffer, *Laravel: Up & Running: A Framework for Building Modern PHP Apps*, ed. ke-2, Sebastopol, CA, USA: O'Reilly Media, 2019. ISBN: 978-1-492-04121-4. [Daring]. Tersedia: [https://www.oreilly.com/library/view/laravel-up-and/9781492041207/](https://www.oreilly.com/library/view/laravel-up-and/9781492041207/).  
[7] R. S. Pressman dan B. R. Maxim, *Software Engineering: A Practitioner's Approach*, ed. ke-9, New York, NY, USA: McGraw-Hill Education, 2020. ISBN: 978-1-259-87297-6. [Daring]. Tersedia: [https://www.mheducation.com/highered/product/software-engineering-practitioner-s-approach-pressman-maxim/M9781259872976.html](https://www.mheducation.com/highered/product/software-engineering-practitioner-s-approach-pressman-maxim/M9781259872976.html).  
[8] A. Dennis, B. H. Wixom, dan R. M. Roth, *Systems Analysis and Design*, ed. ke-7, Hoboken, NJ, USA: John Wiley & Sons, 2018. ISBN: 978-1-119-49648-9. [Daring]. Tersedia: [https://www.wiley.com/en-us/Systems+Analysis+and+Design%2C+7th+Edition-p-9781119496489](https://www.wiley.com/en-us/Systems+Analysis+and+Design%2C+7th+Edition-p-9781119496489).  
[9] H. A. Taha, *Operations Research: An Introduction*, ed. ke-10, Harlow, UK: Pearson Education, 2017. ISBN: 978-0-13-444401-7. [Daring]. Tersedia: [https://www.pearson.com/en-us/subject-catalog/p/operations-research-an-introduction/P200000003264](https://www.pearson.com/en-us/subject-catalog/p/operations-research-an-introduction/P200000003264).  
[10] F. S. Hillier dan G. J. Lieberman, *Introduction to Operations Research*, ed. ke-11, New York, NY, USA: McGraw-Hill Education, 2021. ISBN: 978-1-259-87299-0. [Daring]. Tersedia: [https://www.mheducation.com/highered/product/introduction-operations-research-hillier-lieberman/M9781259872990.html](https://www.mheducation.com/highered/product/introduction-operations-research-hillier-lieberman/M9781259872990.html).  
[11] E. A. Silver, D. F. Pyke, dan D. J. Thomas, *Inventory and Production Management in Supply Chains*, ed. ke-4, Boca Raton, FL, USA: CRC Press, 2017. DOI: [https://doi.org/10.1201/9781315374406](https://doi.org/10.1201/9781315374406).  
[12] J. Nielsen, *Usability Engineering*, San Diego, CA, USA: Morgan Kaufmann, 1993. DOI: [https://doi.org/10.1016/B978-0-08-052029-2.50007-3](https://doi.org/10.1016/B978-0-08-052029-2.50007-3).  
