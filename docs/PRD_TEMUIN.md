# PRD --- TEMUIN

## Platform Website Jasa Servis Elektronik Panggilan

**Versi:** 1.1\
**Status:** Draft untuk pengembangan MVP\
**Nama produk:** TEMUIN\
**Platform tahap pertama:** Website responsif (desktop, tablet, dan
mobile browser)\
**Frontend:** Vue.js\
**Backend:** Laravel\
**Database:** MySQL\
**Tujuan dokumen:** Menjadi acuan produk, UI/UX, struktur teknis, dan
instruksi awal vibe coding menggunakan Antigravity.

------------------------------------------------------------------------

## 1. Ringkasan Produk

**TEMUIN** adalah platform website yang mempertemukan masyarakat yang
membutuhkan jasa perbaikan elektronik rumah tangga dengan teknisi servis
panggilan. Melalui TEMUIN, pelanggan dapat mencari teknisi, melihat
profil dan jenis layanan, memeriksa estimasi biaya, mengajukan pesanan
berdasarkan alamat dan jadwal, serta memantau status pengerjaan.

Teknisi dapat membuat profil layanan, mengatur ketersediaan, menerima
atau menolak pesanan, dan memperbarui status pengerjaan. Admin mengelola
pengguna, verifikasi teknisi, kategori layanan, dan aktivitas platform.

TEMUIN dikembangkan sebagai **website terlebih dahulu**, bukan aplikasi
Flutter atau aplikasi native. Website harus responsif agar tetap nyaman
digunakan melalui browser desktop maupun smartphone. Pengembangan
aplikasi mobile native dapat dipertimbangkan pada fase berikutnya,
tetapi bukan bagian dari MVP ini.

### Tagline sementara

**TEMUIN --- Temukan Teknisi, Bereskan Masalah Elektronik.**

Tagline ini merupakan usulan dan dapat diubah.

## 2. Latar Belakang

Perangkat elektronik rumah tangga seperti televisi, mesin cuci, dan
kipas angin digunakan dalam kehidupan sehari-hari, tetapi dapat
mengalami kerusakan. Ketika hal tersebut terjadi, masyarakat sering
kesulitan menemukan teknisi yang sesuai, mengetahui pengalaman dan
kualitas teknisi, serta memperoleh informasi biaya sebelum memesan.

Pemesanan jasa servis juga masih banyak dilakukan secara manual melalui
telepon atau WhatsApp. Pelanggan harus mencari dan menghubungi teknisi
satu per satu. Di sisi lain, teknisi mandiri membutuhkan media untuk
memperluas jangkauan pelanggan dan mengelola pesanan.

TEMUIN hadir untuk mengumpulkan proses pencarian informasi teknisi dan
pemesanan servis ke dalam satu platform digital.

## 3. Masalah yang Ingin Diselesaikan

1.  Pelanggan kesulitan menemukan teknisi yang sesuai dengan jenis
    kerusakan dan lokasi.
2.  Informasi pengalaman, keahlian, dan jenis layanan teknisi belum
    mudah dibandingkan.
3.  Perkiraan biaya jasa dan transportasi belum selalu transparan.
4.  Pemesanan dan penjadwalan masih dilakukan secara manual.
5.  Pelanggan membutuhkan informasi status pengerjaan dan kepastian
    jadwal.
6.  Pelanggan membutuhkan informasi garansi setelah servis.
7.  Teknisi mandiri membutuhkan sarana untuk menjangkau lebih banyak
    pelanggan.

## 4. Tujuan Produk

### Untuk pelanggan

-   Menemukan teknisi berdasarkan kategori perangkat dan kebutuhan
    servis.
-   Melihat profil, pengalaman, keahlian, layanan, dan ulasan teknisi.
-   Mengetahui estimasi biaya jasa dan transportasi sebelum menyetujui
    pesanan.
-   Mengajukan pesanan dengan alamat dan jadwal yang diinginkan.
-   Memantau status pesanan dan melihat riwayat servis.
-   Mengakses informasi garansi apabila layanan memilikinya.

### Untuk teknisi

-   Membuat dan mengelola profil serta daftar layanan.
-   Mengatur ketersediaan jadwal.
-   Menerima atau menolak pesanan.
-   Memperbarui status pengerjaan.
-   Memperluas jangkauan pelanggan dan membangun reputasi.

### Untuk admin

-   Memverifikasi teknisi.
-   Mengelola akun, kategori, dan data layanan.
-   Memantau pesanan serta menangani laporan operasional.

## 5. Target Pengguna

### 5.1 Pelanggan

Masyarakat yang memiliki perangkat elektronik rumah tangga yang
membutuhkan perbaikan di rumah.

**Kebutuhan:** pencarian teknisi yang mudah, informasi harga yang jelas,
jadwal yang sesuai, teknisi tepercaya, dan status pesanan.

### 5.2 Teknisi

Teknisi elektronik mandiri atau penyedia jasa servis yang ingin
memperoleh pelanggan dan mengelola pesanan secara digital.

**Kebutuhan:** profil layanan, daftar pesanan, pengaturan jadwal, serta
sarana membangun reputasi.

### 5.3 Admin

Pengelola platform yang bertanggung jawab atas data pengguna, verifikasi
teknisi, kategori layanan, dan pengawasan aktivitas.

## 6. Ruang Lingkup dan Batasan MVP

MVP adalah versi awal dengan fitur minimum yang sudah dapat menjalankan
alur utama pelanggan dan teknisi.

### Termasuk dalam MVP

-   Website responsif.
-   Registrasi dan login.
-   Hak akses berdasarkan peran: pelanggan, teknisi, admin.
-   Katalog dan pencarian teknisi.
-   Profil teknisi dan daftar layanan.
-   Estimasi biaya jasa dan transportasi.
-   Form pemesanan dengan alamat dan jadwal.
-   Teknisi menerima atau menolak pesanan.
-   Pelanggan dan teknisi melihat status pesanan.
-   Teknisi memperbarui status pengerjaan.
-   Riwayat pesanan pelanggan dan teknisi.
-   Dashboard admin untuk verifikasi teknisi dan pengelolaan dasar.

### Tidak termasuk dalam MVP

-   Aplikasi Android/iOS native atau Flutter.
-   Pembayaran online/payment gateway.
-   Pelacakan teknisi secara real-time menggunakan GPS.
-   Chat real-time di dalam website.
-   Rekomendasi teknisi berbasis AI.
-   Membership, poin, dan reward.
-   Promosi berbayar dan paket berlangganan teknisi.
-   Sistem refund dan sengketa yang kompleks.

Fitur yang tidak termasuk MVP dapat direncanakan setelah alur pemesanan
dasar berjalan dan diuji.

## 7. Platform dan Teknologi

### 7.1 Stack yang ditetapkan

  -----------------------------------------------------------------------
  Lapisan                 Teknologi               Tanggung jawab
  ----------------------- ----------------------- -----------------------
  Frontend                Vue.js                  Antarmuka, navigasi,
                                                  formulir, validasi sisi
                                                  klien, dan komunikasi
                                                  dengan API.

  Backend                 Laravel                 REST API, autentikasi,
                                                  otorisasi, validasi,
                                                  aturan bisnis, dan
                                                  pengolahan data.

  Database                MySQL                   Penyimpanan akun,
                                                  profil, layanan,
                                                  jadwal, pesanan,
                                                  ulasan, dan data
                                                  terkait.
  -----------------------------------------------------------------------

### 7.2 Rekomendasi implementasi

-   Gunakan **Vue 3** dengan Composition API.
-   Gunakan **Vite** sebagai tooling frontend.
-   Gunakan **Vue Router** untuk navigasi halaman.
-   Gunakan **Pinia** bila state bersama diperlukan, misalnya data
    pengguna yang sedang login.
-   Gunakan **Axios** atau `fetch` untuk komunikasi HTTP ke Laravel API.
-   Gunakan **Laravel REST API** sebagai backend.
-   Gunakan **Laravel Sanctum** untuk autentikasi SPA/API berbasis
    session atau token sesuai konfigurasi deployment yang dipilih.
-   Gunakan **MySQL** sebagai database relasional.
-   Gunakan migration, model, factory/seeders, dan validation request
    Laravel agar struktur data dan aturan backend terkelola.
-   Pisahkan frontend dan backend secara jelas. Jangan menaruh aturan
    bisnis utama hanya di frontend.

**Catatan:** Versi pasti PHP, Laravel, Node.js, Vue, dan MySQL mengikuti
versi stabil yang kompatibel pada saat project dibuat. Tentukan dan
catat versinya di README sebelum implementasi.

### 7.3 Gambaran arsitektur

``` text
Browser pengguna
      |
      v
Vue.js (UI website)
      |
      | HTTP request / JSON
      v
Laravel REST API
      |
      | Eloquent ORM
      v
MySQL Database
```

Vue menangani tampilan dan interaksi. Laravel menjadi sumber utama
validasi, autentikasi, otorisasi, dan aturan bisnis. MySQL menyimpan
data aplikasi.

## 8. Peran dan Hak Akses

  ------------------------------------------------------------------------------
  Fitur                  Pengunjung      Pelanggan        Teknisi          Admin
  ------------------ -------------- -------------- -------------- --------------
  Melihat halaman                Ya             Ya             Ya             Ya
  beranda                                                         

  Melihat katalog                Ya             Ya             Ya             Ya
  teknisi                                                         

  Melihat detail                 Ya             Ya             Ya             Ya
  profil teknisi                                                  

  Membuat pesanan             Tidak             Ya          Tidak         Sesuai
                                                                       kebutuhan
                                                                           admin

  Melihat pesanan             Tidak             Ya             Ya             Ya
  milik sendiri                                                   

  Mengelola profil            Tidak             Ya          Tidak             Ya
  pelanggan                                                       

  Mengelola profil            Tidak          Tidak             Ya             Ya
  dan layanan                                                     
  teknisi                                                         

  Menerima/menolak            Tidak          Tidak             Ya          Tidak
  pesanan                                                         

  Memperbarui status          Tidak          Tidak             Ya     Pengawasan
  pengerjaan                                                      

  Memberi ulasan              Tidak      Ya, untuk          Tidak  Moderasi bila
                                           pesanan                    diperlukan
                                           selesai                

  Memverifikasi               Tidak          Tidak          Tidak             Ya
  teknisi                                                         

  Mengelola kategori          Tidak          Tidak          Tidak             Ya
  ------------------------------------------------------------------------------

Pengunjung dapat menjelajahi informasi publik. Pengguna harus login
untuk melakukan tindakan yang membutuhkan akun.

## 9. Kebutuhan Fungsional

Prioritas: - **P0:** wajib tersedia pada MVP. - **P1:** dapat
ditambahkan setelah alur utama stabil.

### 9.1 Halaman publik dan pelanggan

  ------------------------------------------------------------------------
  ID                Fitur             Deskripsi          Prioritas
  ----------------- ----------------- ------------------ -----------------
  PUB-01            Landing page      Menjelaskan        P0
                                      TEMUIN, manfaat,   
                                      kategori layanan,  
                                      dan tombol untuk   
                                      mencari teknisi.   

  PUB-02            Katalog teknisi   Menampilkan daftar P0
                                      teknisi yang sudah 
                                      disetujui admin    
                                      dan tersedia untuk 
                                      ditampilkan.       

  PUB-03            Pencarian dan     Pencarian          P0
                    filter            berdasarkan kata   
                                      kunci serta filter 
                                      kategori dan area  
                                      layanan jika       
                                      datanya tersedia.  

  PUB-04            Detail teknisi    Menampilkan        P0
                                      profil,            
                                      pengalaman,        
                                      keahlian, layanan, 
                                      estimasi biaya,    
                                      area layanan, dan  
                                      ulasan jika        
                                      tersedia.          

  AUTH-01           Registrasi        Pengunjung dapat   P0
                                      mendaftar sebagai  
                                      pelanggan atau     
                                      teknisi.           

  AUTH-02           Login dan logout  Pengguna dapat     P0
                                      masuk dan keluar   
                                      dengan aman.       

  AUTH-03           Role access       Sistem membatasi   P0
                                      halaman dan aksi   
                                      berdasarkan peran  
                                      pengguna.          

  CUS-01            Profil pelanggan  Pelanggan dapat    P0
                                      melihat dan        
                                      mengubah data      
                                      profil serta       
                                      kontak.            

  CUS-02            Buat pesanan      Pelanggan mengisi  P0
                                      perangkat,         
                                      deskripsi          
                                      kerusakan, alamat, 
                                      jadwal, dan        
                                      memilih            
                                      teknisi/layanan.   

  CUS-03            Estimasi biaya    Sistem menampilkan P0
                                      estimasi biaya     
                                      jasa dan           
                                      transportasi       
                                      berdasarkan data   
                                      layanan teknisi.   

  CUS-04            Konfirmasi        Pelanggan dapat    P0
                    pesanan           melihat ringkasan  
                                      sebelum mengirim   
                                      pesanan.           

  CUS-05            Daftar pesanan    Pelanggan dapat    P0
                                      melihat pesanan    
                                      aktif dan riwayat  
                                      pesanan miliknya.  

  CUS-06            Detail/status     Pelanggan dapat    P0
                    pesanan           melihat detail,    
                                      jadwal, estimasi,  
                                      dan status         
                                      pesanan.           

  CUS-07            Ulasan            Pelanggan dapat    P1
                                      memberi rating dan 
                                      komentar setelah   
                                      pesanan selesai.   

  CUS-08            Garansi digital   Pelanggan dapat    P1
                                      melihat informasi  
                                      garansi layanan    
                                      jika tersedia.     
  ------------------------------------------------------------------------

### 9.2 Fitur teknisi

  -----------------------------------------------------------------------
  ID                Fitur             Deskripsi         Prioritas
  ----------------- ----------------- ----------------- -----------------
  TEC-01            Profil teknisi    Teknisi mengelola P0
                                      nama tampilan,    
                                      deskripsi,        
                                      pengalaman,       
                                      keahlian, kontak, 
                                      dan area layanan. 

  TEC-02            Data verifikasi   Teknisi mengirim  P0
                                      data/dokumen yang 
                                      diminta untuk     
                                      proses            
                                      verifikasi.       

  TEC-03            Kelola layanan    Teknisi menambah, P0
                                      mengubah, dan     
                                      menonaktifkan     
                                      layanan serta     
                                      estimasi harga.   

  TEC-04            Ketersediaan      Teknisi mengatur  P0
                    jadwal            jadwal atau       
                                      ketersediaan      
                                      menerima pesanan. 

  TEC-05            Pesanan masuk     Teknisi melihat   P0
                                      detail permintaan 
                                      servis yang       
                                      ditujukan         
                                      kepadanya.        

  TEC-06            Terima/tolak      Teknisi dapat     P0
                    pesanan           menerima atau     
                                      menolak pesanan.  

  TEC-07            Pembaruan status  Teknisi           P0
                                      memperbarui       
                                      status pesanan    
                                      sesuai progres    
                                      pengerjaan.       

  TEC-08            Riwayat pekerjaan Teknisi melihat   P0
                                      daftar pesanan    
                                      aktif dan yang    
                                      telah selesai.    
  -----------------------------------------------------------------------

### 9.3 Fitur admin

  -----------------------------------------------------------------------
  ID                Fitur             Deskripsi         Prioritas
  ----------------- ----------------- ----------------- -----------------
  ADM-01            Dashboard admin   Menampilkan       P0
                                      ringkasan jumlah  
                                      pengguna,         
                                      teknisi, dan      
                                      pesanan.          

  ADM-02            Pengelolaan       Admin dapat       P0
                    pengguna          melihat dan       
                                      mengelola akun    
                                      sesuai            
                                      kewenangan.       

  ADM-03            Verifikasi        Admin dapat       P0
                    teknisi           meninjau data     
                                      teknisi dan       
                                      menyetujui atau   
                                      menolak           
                                      verifikasi.       

  ADM-04            Kategori          Admin dapat       P0
                    perangkat         menambah,         
                                      mengubah, dan     
                                      menonaktifkan     
                                      kategori layanan. 

  ADM-05            Pengawasan        Admin dapat       P0
                    pesanan           melihat daftar    
                                      dan detail        
                                      pesanan untuk     
                                      kebutuhan         
                                      operasional.      

  ADM-06            Moderasi ulasan   Admin dapat       P1
                                      meninjau ulasan   
                                      yang dilaporkan   
                                      jika fitur ulasan 
                                      telah diaktifkan. 
  -----------------------------------------------------------------------

## 10. Alur Penggunaan Utama

### 10.1 Pelanggan mencari dan memesan teknisi

1.  Pengunjung membuka website TEMUIN.
2.  Pengunjung memilih kategori perangkat atau mencari teknisi.
3.  Website menampilkan daftar teknisi yang sesuai dan telah disetujui.
4.  Pengunjung membuka detail teknisi untuk melihat profil, layanan,
    area, dan estimasi biaya.
5.  Pengunjung login atau mendaftar sebagai pelanggan jika belum
    memiliki akun.
6.  Pelanggan memilih layanan dan mengisi deskripsi kerusakan.
7.  Pelanggan mengisi alamat servis dan tanggal/jam yang diinginkan.
8.  Website menampilkan ringkasan pesanan dan estimasi biaya.
9.  Pelanggan mengirim pesanan.
10. Teknisi menerima atau menolak pesanan.
11. Jika diterima, jadwal dan detail pesanan menjadi terkonfirmasi.
12. Teknisi memperbarui status ketika proses servis berjalan.
13. Pelanggan melihat status terbaru pada halaman detail pesanan.
14. Setelah selesai, pesanan masuk ke riwayat. Pelanggan dapat memberi
    ulasan jika fitur tersebut sudah tersedia.

### 10.2 Teknisi menerima pesanan

1.  Teknisi mendaftar dan melengkapi profil.
2.  Teknisi mengirim data verifikasi.
3.  Admin memeriksa dan menyetujui atau menolak data.
4.  Setelah disetujui, profil teknisi dapat tampil di katalog.
5.  Teknisi mengisi layanan, estimasi harga, area, dan jadwal.
6.  Teknisi melihat pesanan masuk.
7.  Teknisi membuka detail dan menerima atau menolak pesanan.
8.  Jika diterima, teknisi mengonfirmasi jadwal.
9.  Teknisi memperbarui status pengerjaan.
10. Setelah pekerjaan selesai, pesanan ditandai selesai.

### 10.3 Admin memverifikasi teknisi

1.  Admin login ke dashboard.
2.  Admin membuka daftar pengajuan verifikasi.
3.  Admin memeriksa profil dan dokumen pendukung.
4.  Admin menyetujui atau menolak pengajuan.
5.  Sistem menyimpan status dan catatan keputusan.
6.  Teknisi dapat melihat status verifikasi.

## 11. Status Pesanan dan Aturan Perubahannya

Status awal yang disarankan:

  -----------------------------------------------------------------------
  Status                              Keterangan
  ----------------------------------- -----------------------------------
  `pending`                           Pesanan dibuat dan menunggu respons
                                      teknisi.

  `accepted`                          Teknisi menerima pesanan.

  `rejected`                          Teknisi menolak pesanan.

  `scheduled`                         Jadwal servis telah disepakati.

  `on_the_way`                        Teknisi sedang menuju lokasi, jika
                                      status ini digunakan.

  `in_progress`                       Pengerjaan sedang berlangsung.

  `completed`                         Pekerjaan selesai.

  `cancelled`                         Pesanan dibatalkan sesuai aturan
                                      platform.
  -----------------------------------------------------------------------

Aturan: - Hanya pelanggan yang memiliki pesanan yang dapat melihat
detail pesanan tersebut. - Teknisi hanya dapat melihat dan mengubah
pesanan yang ditujukan kepadanya. - Teknisi tidak dapat menerima pesanan
yang sudah ditolak, dibatalkan, atau selesai. - Perubahan status harus
divalidasi oleh backend. - Setiap perubahan status dicatat bersama waktu
dan pengguna yang melakukan perubahan. - Status `completed` hanya dapat
ditetapkan oleh pihak yang diberi kewenangan sesuai keputusan
implementasi. - Alur pembatalan dan perubahan jadwal perlu ditentukan
sebelum produksi.

## 12. Aturan Bisnis

1.  Hanya teknisi yang telah disetujui admin yang dapat tampil sebagai
    teknisi terverifikasi di katalog.
2.  Teknisi hanya boleh menampilkan layanan yang benar-benar dapat
    dikerjakan.
3.  Estimasi biaya jasa dan transportasi ditampilkan secara terpisah
    bila keduanya dikenakan.
4.  Estimasi bukan otomatis harga final. Jika biaya berubah setelah
    pemeriksaan, teknisi harus menyampaikan perubahan dan pelanggan
    harus menyetujuinya sebelum pekerjaan tambahan dilakukan.
5.  Pesanan harus menyimpan snapshot nama layanan dan estimasi saat
    pemesanan agar perubahan harga layanan di kemudian hari tidak
    mengubah riwayat pesanan lama.
6.  Jadwal dianggap terkonfirmasi setelah teknisi menerima pesanan dan
    kedua pihak menyepakati jadwal.
7.  Ulasan hanya dapat dibuat oleh pelanggan untuk pesanan miliknya yang
    berstatus selesai.
8.  Data alamat pelanggan hanya boleh diakses pihak yang memerlukannya
    untuk pemenuhan pesanan dan admin sesuai kewenangan.
9.  Informasi garansi hanya ditampilkan jika teknisi/layanan terkait
    menyediakan ketentuan garansi yang jelas.
10. Pembayaran online, komisi, promosi, dan langganan tidak diberlakukan
    pada MVP kecuali tim memutuskan sebaliknya.

## 13. Rancangan Halaman dan Navigasi

### 13.1 Halaman publik

  -----------------------------------------------------------------------
  Halaman                             Isi utama
  ----------------------------------- -----------------------------------
  `/`                                 Landing page: hero, penjelasan
                                      layanan, kategori populer, cara
                                      kerja, CTA cari teknisi.

  `/teknisi`                          Katalog teknisi, pencarian, filter
                                      kategori, dan area.

  `/teknisi/:id`                      Profil teknisi, layanan, estimasi,
                                      area layanan, dan ulasan.

  `/login`                            Form login.

  `/register`                         Form registrasi dan pilihan jenis
                                      akun.
  -----------------------------------------------------------------------

### 13.2 Area pelanggan

  -----------------------------------------------------------------------
  Halaman                             Isi utama
  ----------------------------------- -----------------------------------
  `/customer/dashboard`               Ringkasan pesanan aktif dan akses
                                      cepat mencari teknisi.

  `/customer/pesanan/buat`            Form pemesanan servis.

  `/customer/pesanan`                 Daftar pesanan dan riwayat.

  `/customer/pesanan/:id`             Detail pesanan, jadwal, estimasi,
                                      dan status.

  `/customer/profil`                  Pengaturan profil dan kontak.
  -----------------------------------------------------------------------

### 13.3 Area teknisi

  -----------------------------------------------------------------------
  Halaman                             Isi utama
  ----------------------------------- -----------------------------------
  `/technician/dashboard`             Ringkasan pesanan masuk, aktif, dan
                                      selesai.

  `/technician/pesanan`               Daftar pesanan teknisi.

  `/technician/pesanan/:id`           Detail pesanan dan aksi
                                      menerima/menolak/memperbarui
                                      status.

  `/technician/layanan`               CRUD layanan dan estimasi biaya.

  `/technician/jadwal`                Pengaturan ketersediaan.

  `/technician/profil`                Profil, keahlian, area layanan, dan
                                      status verifikasi.
  -----------------------------------------------------------------------

### 13.4 Area admin

  Halaman                   Isi utama
  ------------------------- ---------------------------------------
  `/admin/dashboard`        Ringkasan aktivitas platform.
  `/admin/teknisi`          Daftar teknisi dan status verifikasi.
  `/admin/verifikasi/:id`   Detail pengajuan verifikasi.
  `/admin/pengguna`         Pengelolaan pengguna.
  `/admin/kategori`         CRUD kategori perangkat/layanan.
  `/admin/pesanan`          Daftar dan detail pesanan.

Route di atas merupakan rancangan URL frontend. Penamaan final dapat
disesuaikan saat implementasi.

## 14. Rancangan Data dan Database MySQL

Rancangan awal tabel:

### 14.1 `users`

-   `id`
-   `name`
-   `email` (unique)
-   `phone`
-   `password`
-   `role` (`customer`, `technician`, `admin`)
-   `email_verified_at` (opsional)
-   `created_at`, `updated_at`

### 14.2 `customer_profiles`

-   `id`
-   `user_id` (FK ke `users`)
-   `default_address` (opsional)
-   `created_at`, `updated_at`

### 14.3 `technician_profiles`

-   `id`
-   `user_id` (FK ke `users`)
-   `bio`
-   `experience_years`
-   `service_area`
-   `verification_status` (`pending`, `approved`, `rejected`)
-   `verification_notes` (opsional)
-   `created_at`, `updated_at`

### 14.4 `categories`

-   `id`
-   `name`
-   `slug`
-   `description` (opsional)
-   `is_active`
-   `created_at`, `updated_at`

Kategori awal dari materi proyek: televisi, mesin cuci, dan kipas angin.

### 14.5 `technician_services`

-   `id`
-   `technician_id` (FK ke `technician_profiles`)
-   `category_id` (FK ke `categories`)
-   `name`
-   `description`
-   `estimated_price`
-   `estimated_transport_fee` (opsional)
-   `is_active`
-   `created_at`, `updated_at`

### 14.6 `technician_availabilities`

-   `id`
-   `technician_id` (FK)
-   `available_date`
-   `start_time`
-   `end_time`
-   `is_available`
-   `created_at`, `updated_at`

### 14.7 `service_orders`

-   `id`
-   `order_code` (unique)
-   `customer_id` (FK ke `users`)
-   `technician_id` (FK ke `technician_profiles`)
-   `technician_service_id` (FK)
-   `category_id` (FK)
-   `device_name`
-   `problem_description`
-   `service_address`
-   `scheduled_at`
-   `estimated_service_fee`
-   `estimated_transport_fee`
-   `approved_final_fee` (nullable, jika disepakati)
-   `status`
-   `customer_note` (opsional)
-   `created_at`, `updated_at`

### 14.8 `order_status_histories`

-   `id`
-   `service_order_id` (FK)
-   `status`
-   `note` (opsional)
-   `changed_by` (FK ke `users`)
-   `created_at`

### 14.9 `reviews` (P1)

-   `id`
-   `service_order_id` (FK, unique jika satu ulasan per pesanan)
-   `customer_id` (FK ke `users`)
-   `technician_id` (FK ke `technician_profiles`)
-   `rating` (misalnya 1--5)
-   `comment` (opsional)
-   `created_at`, `updated_at`

### 14.10 `warranties` (P1)

-   `id`
-   `service_order_id` (FK)
-   `description`
-   `start_date`
-   `end_date`
-   `terms`
-   `created_at`, `updated_at`

Gunakan foreign key dan index pada kolom relasi serta kolom pencarian
yang sering digunakan. Terapkan soft delete hanya jika memang dibutuhkan
oleh kebijakan data. Jangan menyimpan password dalam bentuk teks biasa;
gunakan hashing bawaan Laravel.

## 15. Gambaran API Backend

Endpoint berikut merupakan rancangan awal REST API. Prefix `/api` dapat
digunakan.

### Autentikasi

-   `POST /api/register`
-   `POST /api/login`
-   `POST /api/logout`
-   `GET /api/user`

### Katalog publik

-   `GET /api/categories`
-   `GET /api/technicians`
-   `GET /api/technicians/{id}`
-   `GET /api/technicians/{id}/services`

### Pelanggan

-   `GET /api/customer/profile`
-   `PUT /api/customer/profile`
-   `POST /api/orders`
-   `GET /api/customer/orders`
-   `GET /api/customer/orders/{id}`

### Teknisi

-   `GET /api/technician/profile`
-   `PUT /api/technician/profile`
-   `POST /api/technician/verification`
-   `GET /api/technician/orders`
-   `GET /api/technician/orders/{id}`
-   `PATCH /api/technician/orders/{id}/accept`
-   `PATCH /api/technician/orders/{id}/reject`
-   `PATCH /api/technician/orders/{id}/status`
-   `GET /api/technician/services`
-   `POST /api/technician/services`
-   `PUT /api/technician/services/{id}`
-   `DELETE /api/technician/services/{id}`
-   `GET /api/technician/availabilities`
-   `POST /api/technician/availabilities`

### Admin

-   `GET /api/admin/dashboard`
-   `GET /api/admin/technicians`
-   `PATCH /api/admin/technicians/{id}/verification`
-   `GET /api/admin/users`
-   `GET /api/admin/orders`
-   `GET /api/admin/categories`
-   `POST /api/admin/categories`
-   `PUT /api/admin/categories/{id}`
-   `DELETE /api/admin/categories/{id}`

Semua endpoint privat harus memeriksa autentikasi, role, dan kepemilikan
data. Nama endpoint dan payload final dapat disesuaikan, tetapi pola
otorisasi tidak boleh dihilangkan.

## 16. Kebutuhan UI/UX dan Design Direction

### 16.1 Karakter desain

TEMUIN harus terlihat: - Profesional dan tepercaya. - Ramah bagi
pengguna umum. - Modern, bersih, dan mudah dipahami. - Tidak terlalu
ramai atau terlihat seperti dashboard template generik.

### 16.2 Arah visual yang disarankan

-   Gunakan warna utama biru tua/navy untuk kesan tepercaya.
-   Gunakan warna aksen cyan atau teal untuk tombol dan elemen
    interaktif.
-   Gunakan latar belakang putih atau abu-abu sangat muda.
-   Gunakan tipografi sans-serif yang mudah dibaca.
-   Gunakan card dengan border halus, radius konsisten, dan shadow
    seperlunya.
-   Gunakan ikon yang konsisten untuk kategori perangkat, status
    pesanan, lokasi, dan jadwal.
-   Pastikan kontras teks dan tombol memadai.

Warna tersebut adalah rekomendasi desain awal, bukan ketentuan dari PPT.

### 16.3 Prinsip responsif

-   Desktop: katalog dapat menggunakan grid beberapa kolom dan dashboard
    dengan sidebar.
-   Tablet: jumlah kolom dan lebar sidebar menyesuaikan ruang.
-   Mobile browser: navigasi ringkas, card satu kolom, tombol mudah
    disentuh, dan form disusun vertikal.
-   Jangan mengandalkan hover sebagai satu-satunya cara mengakses
    fungsi.
-   Tabel dashboard admin harus tetap dapat digunakan pada layar kecil,
    misalnya dengan scroll horizontal atau tampilan card.

### 16.4 Komponen UI yang dapat digunakan ulang

-   Navbar publik.
-   Footer.
-   Search bar dan filter.
-   Technician card.
-   Service/category card.
-   Price estimate panel.
-   Status badge.
-   Order summary.
-   Form field dan validation message.
-   Empty state, loading state, dan error state.
-   Sidebar dashboard.
-   Confirmation modal.

## 17. Kebutuhan Nonfungsional

-   **Keamanan:** validasi dan otorisasi utama wajib dilakukan di
    backend.
-   **Privasi:** alamat dan kontak pelanggan hanya dapat diakses sesuai
    kebutuhan pesanan.
-   **Responsif:** fungsi utama dapat digunakan pada desktop dan
    smartphone melalui browser.
-   **Kinerja:** katalog menggunakan pagination agar data banyak tetap
    dapat dimuat secara efisien.
-   **Konsistensi:** status pesanan harus bersumber dari backend dan
    tidak hanya diubah secara lokal di browser.
-   **Maintainability:** kode dipisah berdasarkan tanggung jawab dan
    tidak menumpuk dalam satu komponen/controller.
-   **Validasi:** backend memvalidasi seluruh input penting meskipun
    frontend sudah melakukan validasi.
-   **Error handling:** tampilkan pesan kesalahan yang jelas tanpa
    membocorkan detail internal server.
-   **Audit sederhana:** perubahan status pesanan dan verifikasi teknisi
    dicatat.

## 18. Kriteria Penerimaan MVP

MVP dinyatakan memenuhi kebutuhan dasar jika:

1.  Pengunjung dapat membuka landing page dan katalog teknisi.
2.  Pengunjung dapat melihat detail teknisi yang telah disetujui.
3.  Pengguna dapat mendaftar dan login.
4.  Sistem membedakan akses pelanggan, teknisi, dan admin.
5.  Pelanggan dapat membuat pesanan dengan data perangkat, deskripsi
    masalah, alamat, dan jadwal.
6.  Estimasi biaya ditampilkan sebelum pesanan dikirim.
7.  Teknisi dapat melihat pesanan yang ditujukan kepadanya.
8.  Teknisi dapat menerima atau menolak pesanan.
9.  Teknisi dapat memperbarui status pesanan.
10. Pelanggan hanya dapat melihat pesanan miliknya.
11. Teknisi hanya dapat melihat pesanan yang menjadi tanggung jawabnya.
12. Admin dapat menyetujui atau menolak verifikasi teknisi.
13. Data tetap tersimpan setelah halaman dimuat ulang atau pengguna
    login kembali.
14. Halaman utama dan alur pemesanan dapat digunakan pada desktop serta
    mobile browser.

## 19. Struktur Project yang Disarankan

Jika frontend dan backend dibuat terpisah dalam satu folder induk:

``` text
temuin/
├── frontend/                 # Vue 3 + Vite
│   ├── src/
│   │   ├── assets/
│   │   ├── components/
│   │   ├── layouts/
│   │   ├── router/
│   │   ├── stores/
│   │   ├── services/         # API client dan pemanggilan endpoint
│   │   ├── views/
│   │   │   ├── public/
│   │   │   ├── customer/
│   │   │   ├── technician/
│   │   │   └── admin/
│   │   └── App.vue
│   └── package.json
│
├── backend/                  # Laravel
│   ├── app/
│   ├── database/
│   │   ├── migrations/
│   │   ├── seeders/
│   │   └── factories/
│   ├── routes/
│   └── ...
│
└── README.md
```

Struktur ini adalah rekomendasi. Jika Antigravity membuat struktur
berbeda, pertahankan pemisahan tanggung jawab frontend dan backend.

## 20. Urutan Implementasi untuk Vibe Coding

Jangan meminta AI membuat seluruh sistem sekaligus. Kerjakan per tahap
agar hasil lebih mudah diperiksa dan error lebih mudah ditemukan.

### Tahap 1 --- Setup project

-   Buat folder project `temuin`.
-   Inisialisasi Vue 3 + Vite pada `frontend`.
-   Inisialisasi Laravel pada `backend`.
-   Konfigurasikan koneksi MySQL melalui `.env`.
-   Pastikan frontend dan backend dapat dijalankan.
-   Buat README berisi langkah instalasi dan menjalankan project.

**Selesai jika:** halaman Vue dapat dibuka dan Laravel dapat terhubung
ke MySQL.

### Tahap 2 --- UI publik

-   Buat landing page TEMUIN.
-   Buat navbar dan footer.
-   Buat katalog teknisi dengan data dummy sementara.
-   Buat detail teknisi dan tampilan estimasi harga.
-   Pastikan responsif.

**Selesai jika:** pengguna dapat menjelajahi halaman publik tanpa login.

### Tahap 3 --- Autentikasi dan role

-   Buat registrasi, login, dan logout.
-   Implementasikan autentikasi Laravel.
-   Buat middleware/otorisasi berdasarkan role.
-   Hubungkan frontend dengan API.

**Selesai jika:** pelanggan, teknisi, dan admin diarahkan ke area yang
sesuai dan tidak dapat mengakses area role lain.

### Tahap 4 --- Profil dan katalog dari database

-   Buat migration dan model.
-   Buat seeder kategori awal.
-   Buat profil teknisi dan layanan.
-   Buat endpoint katalog dan detail teknisi.
-   Ganti data dummy frontend dengan data API.

**Selesai jika:** katalog menampilkan data dari MySQL.

### Tahap 5 --- Pemesanan

-   Buat form pesanan.
-   Buat estimasi dan ringkasan biaya.
-   Buat endpoint pembuatan pesanan.
-   Buat daftar dan detail pesanan pelanggan.
-   Implementasikan validasi dan otorisasi kepemilikan data.

**Selesai jika:** pelanggan dapat membuat dan melihat pesanan yang
tersimpan di database.

### Tahap 6 --- Dashboard teknisi

-   Buat daftar pesanan masuk.
-   Buat aksi terima/tolak.
-   Buat pengaturan layanan dan jadwal.
-   Buat pembaruan status.
-   Buat riwayat pekerjaan.

**Selesai jika:** teknisi dapat mengelola pesanan miliknya.

### Tahap 7 --- Dashboard admin

-   Buat daftar pengajuan teknisi.
-   Buat proses verifikasi.
-   Buat pengelolaan kategori.
-   Buat tampilan pengawasan pesanan.

**Selesai jika:** admin dapat menjalankan pengelolaan dasar platform.

### Tahap 8 --- Pengujian dan penyempurnaan

-   Uji seluruh role.
-   Uji validasi form.
-   Uji akses data lintas pengguna.
-   Uji alur status pesanan.
-   Uji tampilan desktop dan mobile.
-   Perbaiki loading, empty state, dan error state.

## 21. Instruksi Kerja untuk Antigravity

Gunakan PRD ini sebagai sumber kebutuhan utama saat mengerjakan project
TEMUIN.

1.  Baca seluruh PRD sebelum mengubah atau membuat kode.
2.  Bangun website, bukan aplikasi Flutter atau native mobile.
3.  Gunakan Vue.js untuk frontend, Laravel untuk backend, dan MySQL
    untuk database.
4.  Kerjakan implementasi secara bertahap sesuai urutan pada bagian 20.
5.  Sebelum coding, periksa struktur folder dan file yang sudah ada.
    Jangan menimpa pekerjaan yang sudah benar tanpa alasan.
6.  Jangan membuat semua fitur sekaligus. Selesaikan satu tahap,
    jalankan aplikasi, dan periksa hasilnya sebelum lanjut.
7.  Jangan menggunakan data hardcoded sebagai solusi permanen untuk
    fitur yang seharusnya membaca atau menyimpan data database. Data
    dummy hanya boleh digunakan pada tahap UI awal dan harus diberi
    label.
8.  Validasi, autentikasi, otorisasi, dan aturan bisnis wajib diterapkan
    di Laravel, bukan hanya di Vue.
9.  Gunakan komponen Vue yang dapat digunakan ulang dan pisahkan API
    service dari komponen tampilan.
10. Buat migration dan seeder untuk struktur serta data awal yang
    diperlukan.
11. Jangan mengarang fitur di luar PRD. Jika ada keputusan yang belum
    jelas, ajukan pertanyaan atau tuliskan asumsi sebelum menerapkannya.
12. Jangan mengklaim fitur selesai sebelum menjalankan dan memeriksa
    alurnya.
13. Setelah setiap tahap, berikan ringkasan file yang dibuat/diubah,
    perintah untuk menjalankan aplikasi, hasil pengujian, dan masalah
    yang masih ada.
14. Jangan menaruh password, API key, atau kredensial database di
    repository.
15. Pastikan tampilan website rapi, konsisten, dan responsif. Hindari
    desain template generik tanpa hierarki visual.

## 22. Risiko dan Hal yang Masih Perlu Diputuskan

  -----------------------------------------------------------------------
  Pertanyaan                          Status
  ----------------------------------- -----------------------------------
  Nama aplikasi                       Diputuskan: TEMUIN.

  Platform awal                       Diputuskan: website responsif.

  Frontend                            Diputuskan: Vue.js; rekomendasi Vue
                                      3.

  Backend                             Diputuskan: Laravel.

  Database                            Diputuskan: MySQL.

  Wilayah layanan awal                Belum ditentukan.

  Metode komunikasi pelanggan-teknisi Belum ditentukan; MVP dapat memakai
                                      informasi kontak/konfirmasi
                                      sederhana tanpa chat real-time.

  Metode pembayaran                   Belum ditentukan; pembayaran online
                                      tidak termasuk MVP.

  Kriteria dan dokumen verifikasi     Belum ditentukan.
  teknisi                             

  Aturan biaya tambahan setelah       Perlu disepakati.
  pemeriksaan                         

  Kebijakan pembatalan dan perubahan  Belum ditentukan.
  jadwal                              

  Durasi dan cakupan garansi          Belum ditentukan.

  Komisi, promosi, dan langganan      Pengembangan lanjutan; nominal
                                      belum ditentukan.
  -----------------------------------------------------------------------

## 23. Indikator Keberhasilan

Indikator yang disarankan untuk evaluasi MVP: - Jumlah pelanggan yang
berhasil mendaftar. - Jumlah teknisi yang mendaftar dan lolos
verifikasi. - Jumlah kunjungan ke katalog dan detail teknisi. - Jumlah
pesanan yang dibuat. - Persentase pesanan yang diterima teknisi. -
Persentase pesanan yang selesai. - Waktu rata-rata respons teknisi. -
Jumlah pesanan yang dibatalkan. - Penilaian pelanggan setelah layanan
selesai.

Target angka ditetapkan setelah uji coba awal dan pengumpulan data.

## 24. Dasar Penyusunan

PRD ini menggabungkan: - Materi PPT Technopreneurship Kelompok 1 tentang
Platform Digital Jasa Servis Elektronik Panggilan. - Keputusan terbaru
pemilik proyek: nama aplikasi **TEMUIN**, platform tahap pertama
**website**, frontend **Vue.js**, backend **Laravel**, dan database
**MySQL**.

Materi PPT menyebut target pelanggan dan teknisi, kategori awal TV/mesin
cuci/kipas angin, katalog teknisi terverifikasi, estimasi biaya,
pemesanan dan penjadwalan, status pengerjaan, garansi digital, reward,
serta peluang komisi/promosi/langganan. Untuk menjaga MVP tetap
realistis, PRD memprioritaskan pencarian, profil, estimasi, pemesanan,
pengelolaan status, dan verifikasi. Fitur lanjutan dipisahkan secara
eksplisit.

**Penting:** Bagian rekomendasi teknis, rancangan tabel, endpoint,
route, status, dan urutan implementasi adalah usulan untuk memulai
pengembangan. Tim tetap perlu meninjau dan menyepakatinya sebelum
dianggap sebagai keputusan final.
