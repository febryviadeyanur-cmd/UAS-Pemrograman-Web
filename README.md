# Aplikasi Modular PHP

## Identitas

Nama : Febryvia Deya Nur Havidtar Murti Aqsa 

NIM : 312510194

Kelas : I251B

Mata Kuliah : Pemrograman Web

Bahasa Pemrograman : PHP 

Database : MySQL / MariaDB 

## Video dan Demo Aplikasi

- **Video Demonstrasi YouTube:** https://youtu.be/RgR3WvuBres?si=x7_8dJGN6cOggUn4
- **Demo Online:** https://febryviadeyanur-uas.freedev.app
- **Akun Admin:** admin@gmail.com (password: Violetkyo)
- **Akun User:** Yuyu@gmail.com, aisha@gmail.com (password: 12345678)

## Deskripsi Proyek

Aplikasi Modular PHP merupakan aplikasi berbasis web yang dikembangkan menggunakan bahasa pemrograman PHP dengan menerapkan konsep Object-Oriented Programming (OOP). Pengembangan aplikasi ini bertujuan untuk menerapkan konsep pemrograman berorientasi objek dalam pembuatan aplikasi web, mulai dari penggunaan class dan object, pengelolaan formulir, koneksi database, hingga penyusunan aplikasi menggunakan struktur modular.

Aplikasi ini menerapkan pemisahan kode berdasarkan fungsi dan tanggung jawab masing-masing bagian. Class digunakan untuk mengelola proses tertentu agar dapat digunakan kembali, template digunakan untuk menyusun tampilan umum aplikasi, sedangkan module digunakan untuk menangani fitur yang tersedia.

Aplikasi menyediakan fitur autentikasi pengguna, dashboard, pengelolaan artikel dan kategori, serta operasi CRUD (Create, Read, Update, Delete). Pengguna dapat menambahkan, menampilkan, mengubah, dan menghapus data artikel melalui halaman yang disediakan. Selain itu, aplikasi dilengkapi dengan pagination untuk membagi tampilan data menjadi beberapa halaman serta pencarian artikel menggunakan AJAX agar proses pencarian dapat dilakukan tanpa memuat ulang seluruh halaman.

Pengembangan aplikasi juga mencakup penggunaan API untuk pertukaran data, pengelolaan session, serta optimasi tampilan melalui penggunaan favicon khusus. Dengan penerapan tersebut, aplikasi diharapkan memiliki struktur kode yang lebih terorganisasi, mudah dipahami, dan lebih mudah dikembangkan.

## Tujuan

Tujuan pengembangan aplikasi ini adalah:

1. Memahami konsep dasar Object-Oriented Programming (OOP) dalam PHP, termasuk hubungan antara class dan object.
2. Menerapkan penggunaan property, method, constructor, dan access modifier dalam pembuatan class.
3. Memahami proses pembuatan class library yang dapat digunakan kembali dalam aplikasi.
4. Menerapkan pengelolaan formulir HTML secara dinamis menggunakan class PHP.
5. Memahami proses koneksi dan komunikasi antara aplikasi PHP dengan database MySQL atau MariaDB.
6. Menerapkan operasi CRUD untuk mengelola data yang tersimpan di dalam database.
7. Memahami penggunaan session untuk mengelola autentikasi dan status login pengguna.
8. Menerapkan struktur aplikasi modular dengan memisahkan class, module, template, dan konfigurasi.
9. Memahami penggunaan routing untuk mengatur permintaan halaman melalui satu file utama.
10. Menerapkan pagination dan AJAX untuk meningkatkan efisiensi penampilan serta pencarian data.
11. Melakukan pengujian fungsional dan evaluasi usability untuk mengetahui kesesuaian fungsi serta kemudahan penggunaan aplikasi.

## Teknologi yang Digunakan

Berikut merupakan teknologi dan perangkat yang digunakan dalam pengembangan aplikasi:

- **PHP:** Bahasa pemrograman sisi server yang digunakan untuk mengatur proses aplikasi, menjalankan logika program, memproses formulir, mengelola session, serta berkomunikasi dengan database.

- **HTML:** Digunakan untuk membangun struktur halaman web, seperti formulir, tabel, navigasi, judul, dan elemen konten lainnya.

- **CSS:** Digunakan untuk mengatur tampilan aplikasi, termasuk warna, ukuran elemen, jarak, tata letak, serta tampilan halaman agar lebih terstruktur dan nyaman digunakan.

- **JavaScript:** Digunakan untuk menambahkan interaksi pada halaman web, seperti proses pencarian artikel, pengelolaan tampilan data, dan komunikasi dengan API.

- **MySQL/MariaDB:** Sistem manajemen basis data yang digunakan untuk menyimpan dan mengelola informasi aplikasi, seperti data pengguna, artikel, kategori, dan informasi lainnya sesuai struktur database.

- **AJAX:** Teknik komunikasi antara browser dan server yang memungkinkan pengambilan atau pengiriman data tanpa harus memuat ulang seluruh halaman.

- **Fetch API:** Fasilitas JavaScript yang digunakan untuk mengirim permintaan HTTP ke server dan menerima respons, termasuk data dalam format JSON.

- **XAMPP:** Perangkat lunak yang menyediakan lingkungan server lokal, termasuk Apache dan MariaDB, sehingga aplikasi PHP dapat dijalankan dan diuji melalui browser.

- **phpMyAdmin:** Antarmuka berbasis web yang digunakan untuk mengelola database, membuat tabel, menjalankan query SQL, serta melihat dan mengelola data.

- **Visual Studio Code:** Editor kode yang digunakan untuk menulis, mengedit, dan mengelola file program selama proses pengembangan aplikasi.

- **Browser:** Digunakan untuk menjalankan aplikasi, melihat hasil tampilan, serta melakukan pengujian melalui Developer Tools.

## Fitur Aplikasi

### 1. Autentikasi Pengguna

Autentikasi merupakan proses pemeriksaan identitas pengguna sebelum diberikan akses ke bagian aplikasi tertentu. Fitur ini menyediakan halaman login yang digunakan untuk memasukkan informasi akun pengguna.

Proses autentikasi dilakukan dengan memeriksa data yang dikirimkan melalui formulir login terhadap data pengguna yang tersimpan di database. Apabila informasi yang dimasukkan sesuai, aplikasi dapat membuat session sebagai penanda bahwa pengguna telah berhasil login.

Session digunakan untuk mempertahankan status autentikasi selama pengguna berpindah halaman. Dengan demikian, pengguna tidak perlu melakukan login kembali setiap kali membuka halaman yang membutuhkan autentikasi.

Aplikasi juga menyediakan fitur logout untuk mengakhiri session sehingga status login pengguna tidak lagi dipertahankan.

### 2. Dashboard

Dashboard merupakan halaman utama yang berfungsi sebagai pusat navigasi aplikasi. Halaman ini menyediakan akses menuju fitur-fitur yang tersedia sehingga pengguna dapat berpindah ke bagian aplikasi sesuai kebutuhan.

Navigasi aplikasi dikelompokkan berdasarkan fungsi, seperti pengelolaan artikel, kategori, dan sesi pengguna. Pengelompokan tersebut membantu pengguna memahami susunan menu serta menemukan halaman yang ingin diakses.

### 3. Pengelolaan Artikel

Fitur pengelolaan artikel digunakan untuk melakukan proses CRUD terhadap data artikel yang tersimpan di database. Fitur ini memungkinkan pengguna mengelola informasi artikel melalui halaman aplikasi.

Operasi yang tersedia meliputi:

- **Create (Tambah):** Digunakan untuk memasukkan artikel baru melalui formulir yang telah disediakan. Data yang dimasukkan kemudian diproses dan disimpan ke dalam database.
- **Read (Tampil):** Digunakan untuk menampilkan daftar artikel yang telah tersimpan. Informasi artikel disajikan dalam bentuk tabel agar lebih mudah dibaca dan dikelola.
- **Update (Ubah):** Digunakan untuk memperbarui informasi artikel yang sudah ada. Data artikel yang dipilih ditampilkan kembali pada formulir sehingga pengguna dapat melakukan perubahan.
- **Delete (Hapus):** Digunakan untuk menghapus artikel yang tidak lagi diperlukan dari database.
- **Pengaturan Status:** Digunakan untuk membedakan kondisi artikel, seperti draft dan terbit, sesuai pengaturan yang tersedia pada aplikasi.
- **Pengelolaan Tag atau Kategori:** Digunakan untuk mengelompokkan artikel berdasarkan kategori atau tag agar data lebih mudah diidentifikasi.

Melalui fitur ini, pengelolaan artikel dapat dilakukan secara terpusat melalui antarmuka aplikasi tanpa harus menjalankan perintah SQL secara langsung untuk setiap perubahan data.

### 4. Pengelolaan Kategori

Fitur kategori digunakan untuk mengelompokkan artikel berdasarkan jenis atau topik tertentu. Pengelompokan ini membantu menjaga keteraturan data serta mempermudah proses identifikasi artikel.

Kategori menjadi bagian pendukung dalam pengelolaan artikel karena satu artikel dapat dikaitkan dengan kategori tertentu sesuai kebutuhan aplikasi. Data kategori dapat dikelola melalui menu yang telah disediakan.

### 5. Pagination

Pagination merupakan teknik membagi data ke dalam beberapa halaman agar jumlah data yang ditampilkan pada satu halaman lebih terkontrol.

Pada daftar artikel, pagination digunakan untuk membatasi jumlah data yang ditampilkan sekaligus. Pengguna dapat berpindah ke halaman sebelumnya maupun berikutnya untuk melihat data lainnya.

Penerapan pagination membantu mengurangi jumlah data yang harus ditampilkan dalam satu waktu. Hal ini membuat tampilan daftar artikel menjadi lebih teratur dan mendukung efisiensi pemrosesan data, terutama ketika jumlah artikel semakin banyak.

### 6. Pencarian Artikel dengan AJAX

Fitur pencarian artikel digunakan untuk membantu pengguna menemukan artikel berdasarkan kata kunci tertentu. Proses pencarian memanfaatkan JavaScript, AJAX, dan Fetch API untuk mengirim permintaan kepada server.

Ketika pengguna memasukkan kata kunci pada kolom pencarian, JavaScript mengirimkan permintaan ke endpoint yang menangani daftar artikel. Server kemudian memproses permintaan tersebut dan mengembalikan data yang sesuai dalam format JSON.

Data hasil pencarian selanjutnya ditampilkan kembali pada halaman melalui JavaScript tanpa memuat ulang seluruh halaman.

Dengan mekanisme tersebut, pengguna dapat mencari artikel secara lebih praktis dan memperoleh hasil pencarian secara dinamis.

### 7. API Artikel

API digunakan sebagai mekanisme komunikasi antara bagian aplikasi yang mengirimkan permintaan dengan bagian server yang memproses dan mengembalikan data.

Pada aplikasi ini, API mendukung proses pengambilan data artikel dan pertukaran informasi dalam format JSON. Format JSON digunakan karena memiliki struktur yang mudah dibaca serta dapat diproses oleh JavaScript.

Endpoint yang digunakan meliputi:

- `api/artikel-list.php`
- `api/artikel.php`

Endpoint tersebut digunakan sesuai fungsi masing-masing dalam proses pengelolaan dan pengambilan data artikel.

Penggunaan API membantu memisahkan proses pengolahan data dari tampilan halaman sehingga komunikasi antara JavaScript dan PHP dapat dilakukan secara lebih terstruktur.

### 8. Logout

Logout merupakan fitur yang digunakan untuk mengakhiri sesi pengguna setelah selesai menggunakan aplikasi.

Ketika pengguna memilih menu logout, aplikasi mengakhiri session yang sebelumnya dibuat saat proses login. Setelah session berakhir, status autentikasi tidak lagi dipertahankan sehingga pengguna perlu melakukan login kembali untuk mengakses halaman yang memerlukan autentikasi.

Fitur ini penting untuk menjaga keamanan akses, terutama ketika aplikasi digunakan melalui komputer yang dapat diakses oleh lebih dari satu orang.

## Struktur Direktori

Struktur direktori utama aplikasi disusun berdasarkan fungsi masing-masing file dan folder agar pengelolaan kode menjadi lebih terorganisasi.

```text
lab10_php_oop/
│
├── api/
│   ├── artikel-list.php
│   └── artikel.php
│
├── assets/
│   ├── css/
│   ├── img/
│   └── js/
│
├── class/
│   ├── Database.php
│   └── Form.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── config.php
├── index.php
├── README.md
└── ...
```

### Keterangan Struktur Direktori

**1. Folder `api/`**

Folder ini digunakan untuk menyimpan file yang menangani permintaan data melalui API. File di dalamnya bertugas memproses request dari aplikasi dan memberikan respons kepada pemanggil, misalnya dalam bentuk JSON.

- `artikel-list.php` digunakan untuk menangani permintaan data daftar artikel.
- `artikel.php` digunakan untuk menangani permintaan terkait data artikel sesuai proses yang diterapkan dalam aplikasi.

**2. Folder `assets/`**

Folder ini berisi file pendukung tampilan dan interaksi aplikasi yang digunakan oleh browser.

- `css/` menyimpan file stylesheet untuk mengatur tampilan halaman.
- `img/` menyimpan gambar dan ikon yang digunakan dalam aplikasi, termasuk favicon khusus berformat SVG.
- `js/` menyimpan file JavaScript yang menangani interaksi halaman, pencarian artikel, dan komunikasi dengan API.

**3. Folder `class/`**

Folder ini digunakan untuk menyimpan definisi class yang memiliki tanggung jawab tertentu dalam aplikasi.

- `Database.php` berisi class yang digunakan untuk mengelola koneksi dan operasi database. Dengan adanya class ini, proses komunikasi antara PHP dan database dapat dilakukan melalui method yang telah disediakan.
- `Form.php` berisi class untuk membangun elemen formulir secara dinamis. Class ini membantu mengurangi penulisan kode formulir yang berulang serta membuat pengelolaan input menjadi lebih terstruktur.

**4. Folder `template/`**

Folder ini berisi komponen tampilan yang digunakan bersama oleh halaman aplikasi.

- `header.php` berisi struktur awal halaman HTML, informasi judul, pemanggilan file CSS, serta favicon aplikasi.
- `sidebar.php` berisi menu navigasi yang digunakan untuk mengakses halaman dan fitur aplikasi.
- `footer.php` berisi bagian akhir struktur halaman serta elemen pendukung yang diperlukan setelah konten utama ditampilkan.

Pemisahan template memungkinkan bagian tampilan yang digunakan berulang dapat dikelola melalui file tersendiri.

**5. File `config.php`**

File ini digunakan untuk menyimpan konfigurasi yang dibutuhkan aplikasi, termasuk pengaturan koneksi database dan konfigurasi pendukung lainnya. Pemisahan konfigurasi membantu memudahkan pengelolaan aplikasi apabila terdapat perubahan pada pengaturan lingkungan.

**6. File `index.php`**

File `index.php` berfungsi sebagai bagian utama aplikasi yang menangani permintaan halaman. File ini digunakan untuk mengatur alur aplikasi, memuat komponen yang diperlukan, serta mengarahkan pengguna menuju halaman atau fitur yang diminta melalui mekanisme routing.

**7. File `README.md`**

File ini merupakan dokumentasi proyek yang berisi identitas, deskripsi aplikasi, teknologi yang digunakan, struktur direktori, cara menjalankan aplikasi, fitur, dan informasi pendukung lainnya.

## Cara Menjalankan Aplikasi

Aplikasi dijalankan menggunakan server lokal XAMPP. Berikut tahapan untuk menjalankan aplikasi pada komputer:

### 1. Persiapan Lingkungan

Pastikan XAMPP telah terpasang pada komputer. XAMPP digunakan untuk menyediakan layanan Apache sebagai web server dan MySQL/MariaDB sebagai sistem pengelolaan database.

Selain itu, pastikan browser dan Visual Studio Code telah tersedia untuk membuka serta mengelola proyek.

### 2. Menempatkan Folder Proyek

Salin atau letakkan folder proyek `lab10_php_oop` ke dalam direktori `htdocs` milik XAMPP.

Lokasi folder proyek yang digunakan:

`C:\xampp\htdocs\lab10_php_oop`

Direktori `htdocs` merupakan document root Apache yang digunakan untuk menyimpan file aplikasi web agar dapat diakses melalui alamat localhost.

### 3. Menjalankan XAMPP

Buka XAMPP Control Panel, kemudian jalankan layanan berikut:

- **Apache:** Berfungsi sebagai web server yang menerima permintaan dari browser dan menjalankan file PHP.
- **MySQL:** Berfungsi sebagai layanan database untuk menyimpan dan mengelola data aplikasi.

Pastikan kedua layanan berjalan sebelum membuka aplikasi.

### 4. Membuka phpMyAdmin

Buka browser dan akses alamat berikut:

`http://localhost/phpmyadmin`

phpMyAdmin digunakan untuk mengelola database melalui antarmuka web. Pada bagian ini, database dapat dibuat atau diimpor sesuai struktur database yang digunakan oleh aplikasi.

### 5. Mengatur Database

Pastikan database dan tabel yang dibutuhkan aplikasi telah tersedia. Apabila menggunakan file SQL, lakukan proses import melalui phpMyAdmin.

Selanjutnya, periksa file `config.php` untuk memastikan informasi koneksi database telah sesuai, seperti:

- Host database.
- Username database.
- Password database.
- Nama database.

Pengaturan tersebut harus sesuai dengan konfigurasi MySQL/MariaDB yang berjalan pada komputer.

### 6. Membuka Aplikasi

Setelah Apache dan MySQL berjalan serta konfigurasi database sesuai, buka browser dan masukkan alamat berikut:

`http://localhost/lab10_php_oop/`

Browser kemudian mengirimkan permintaan kepada Apache untuk menjalankan aplikasi PHP dan menampilkan halaman yang tersedia.

### 7. Melakukan Pengujian

Setelah aplikasi berhasil dibuka, lakukan pengujian terhadap fitur yang tersedia, seperti login, navigasi, pengelolaan artikel, pencarian, pagination, dan proses CRUD.

Pastikan proses pengolahan data berjalan sesuai fungsi dan hasilnya dapat ditampilkan dengan benar.

## Pengujian Aplikasi

Pengujian dilakukan untuk mengetahui apakah setiap fitur aplikasi dapat berjalan sesuai dengan fungsi yang telah ditentukan. Pengujian mencakup pemeriksaan proses input, pengolahan, penyimpanan, perubahan, penghapusan, serta penampilan data.

Bagian-bagian yang diuji meliputi:

1. **Pengujian Login:** Memastikan pengguna dapat masuk menggunakan akun yang sesuai dan sistem dapat mengelola status autentikasi melalui session.
2. **Pengujian Logout:** Memastikan session pengguna dapat diakhiri sehingga akses yang memerlukan autentikasi tidak lagi menggunakan status login sebelumnya.
3. **Pengujian Dashboard:** Memastikan halaman utama dapat ditampilkan dan menu navigasi dapat digunakan untuk mengakses fitur yang tersedia.
4. **Pengujian Penambahan Artikel:** Memastikan data artikel yang dimasukkan melalui formulir dapat diproses dan disimpan ke database.
5. **Pengujian Penampilan Artikel:** Memastikan data artikel yang tersimpan dapat ditampilkan pada halaman daftar artikel dengan informasi yang sesuai.
6. **Pengujian Perubahan Artikel:** Memastikan pengguna dapat memilih artikel, mengubah informasi yang diperlukan, dan menyimpan perubahan ke database.
7. **Pengujian Penghapusan Artikel:** Memastikan data artikel yang dipilih dapat dihapus sesuai proses yang tersedia.
8. **Pengujian Status dan Tag:** Memeriksa apakah status artikel dan informasi tag dapat ditampilkan serta dipertahankan sesuai data yang tersimpan.
9. **Pengujian Kategori:** Memastikan data kategori dapat dikelola dan digunakan dalam pengelompokan artikel.
10. **Pengujian Pagination:** Memastikan perpindahan halaman dapat dilakukan dan data yang ditampilkan sesuai dengan halaman yang dipilih.
11. **Pengujian Pencarian AJAX:** Memastikan kata kunci pencarian dapat dikirim ke server dan hasilnya ditampilkan secara dinamis tanpa memuat ulang seluruh halaman.
12. **Pengujian API:** Memastikan endpoint dapat menerima permintaan dan memberikan respons data sesuai format yang digunakan aplikasi.
13. **Pengujian Tampilan:** Memeriksa konsistensi tampilan, susunan elemen, navigasi, serta kemudahan penggunaan halaman aplikasi.

### Evaluasi Usability

Selain pengujian fungsional, dilakukan evaluasi usability untuk mengetahui tingkat kemudahan penggunaan aplikasi dari sudut pandang pengguna.

Evaluasi dilakukan dengan melibatkan tiga responden teman sekelas, yaitu R1, R2, dan R3. Setiap responden diminta menjalankan tugas yang telah disiapkan tanpa diberikan petunjuk langkah demi langkah. Pengujian menggunakan akun dan data uji yang telah disediakan.

Aspek yang diamati meliputi keberhasilan responden dalam menyelesaikan tugas, waktu penyelesaian, serta kesalahan atau kendala yang dialami selama menggunakan aplikasi.

Apabila responden mengalami kesulitan, titik kebingungan dan jenis bantuan yang diminta turut dicatat. Hasil evaluasi digunakan untuk mengetahui bagian aplikasi yang sudah mudah digunakan maupun bagian yang masih memerlukan perbaikan.

## Optimasi Aplikasi

Optimasi dilakukan untuk meningkatkan efisiensi aplikasi, terutama pada proses penampilan data dan pemuatan sumber daya halaman.

Beberapa optimasi yang diterapkan meliputi:

### 1. Pagination

Pagination diterapkan untuk membagi data artikel ke dalam beberapa halaman. Sebelum menggunakan pagination, jumlah data yang ditampilkan dapat menjadi terlalu banyak ketika artikel terus bertambah.

Dengan membagi data berdasarkan halaman, aplikasi dapat menampilkan sebagian data sesuai batas yang ditentukan. Pengguna tetap dapat mengakses data lainnya melalui navigasi halaman sebelumnya dan berikutnya.

Penerapan ini membantu membuat tampilan daftar artikel lebih teratur dan mengurangi jumlah data yang diproses untuk satu halaman.

### 2. Pemuatan Data Menggunakan AJAX

AJAX diterapkan untuk mendukung proses pencarian dan pemuatan data artikel secara dinamis. Melalui Fetch API, JavaScript dapat mengirimkan permintaan kepada server dan menerima hasil pemrosesan tanpa harus memuat ulang seluruh halaman.

Data yang diterima kemudian ditampilkan kembali pada bagian halaman yang diperlukan. Dengan mekanisme ini, interaksi pencarian menjadi lebih praktis dan tidak mengharuskan browser memuat ulang seluruh elemen halaman setiap kali pengguna melakukan pencarian.

### 3. Penggunaan Favicon SVG

Favicon merupakan ikon kecil yang ditampilkan pada tab browser sebagai identitas suatu halaman web.

Pada kondisi awal, browser memuat favicon bawaan XAMPP melalui alamat `localhost/favicon.ico` dengan ukuran sekitar 31,2 kB. Kondisi tersebut menunjukkan bahwa aplikasi belum menggunakan ikon khusus yang disimpan di dalam folder proyek.

Sebagai perbaikan, aplikasi menggunakan favicon khusus berformat SVG yang disimpan pada folder `assets/img/`. Pemanggilan favicon dilakukan melalui tag `<link rel="icon">` pada bagian `<head>` di file `template/header.php`.

Pengujian dilakukan melalui tab Network pada browser untuk memastikan file favicon dari folder proyek berhasil dimuat. Hasil pengujian menunjukkan bahwa permintaan favicon memperoleh status HTTP 200.

Penggunaan SVG memungkinkan ikon aplikasi disimpan dalam format vektor sehingga dapat ditampilkan dengan baik pada berbagai ukuran.

## Dokumentasi Screenshot

Screenshot berikut memperlihatkan halaman dan hasil pengujian fitur aplikasi. Seluruh gambar disimpan di folder `screenshots UAS/` pada repository.

### Halaman Login

![Halaman Login](screenshots%20UAS/01-login.png)

### Halaman Registrasi

![Halaman Registrasi](screenshots%20UAS/02-registrasi.png)

### Pengujian Login Gagal

![Pengujian Login Gagal](screenshots%20UAS/03-login-gagal.png)

### Dashboard Admin

![Dashboard Admin](screenshots%20UAS/04-dashboard-admin.png)

### Dashboard User

![Dashboard User](screenshots%20UAS/05-dashboard-user.png)

### Daftar Artikel Tanpa Login

![Daftar Artikel Tanpa Login](screenshots%20UAS/06-daftar-artikel-tanpa-login.png)

### Daftar Artikel Admin dan Pagination

![Daftar Artikel Admin dan Pagination](screenshots%20UAS/07-daftar-artikel-admin-pagination.png)

### Form Tambah Artikel

![Form Tambah Artikel](screenshots%20UAS/08-form-tambah-artikel.png)

### Form Tambah Artikel yang Telah Diisi

![Form Tambah Artikel yang Telah Diisi](screenshots%20UAS/09-tambah-artikel-diisi.png)

### Hasil Penambahan Artikel

![Hasil Penambahan Artikel](screenshots%20UAS/10-tambah-artikel-berhasil.png)

### Hasil Perubahan Artikel

![Hasil Perubahan Artikel](screenshots%20UAS/11-ubah-artikel-berhasil.png)

### Hasil Penghapusan Artikel

![Hasil Penghapusan Artikel](screenshots%20UAS/12-hapus-artikel-berhasil.png)

### Halaman Demo API Admin

![Halaman Demo API Admin](screenshots%20UAS/13-demo-api-admin.png)

### Daftar Kategori

![Daftar Kategori](screenshots%20UAS/14-daftar-kategori.png)

### Form Tambah Kategori

![Form Tambah Kategori](screenshots%20UAS/15-tambah-kategori.png)

### Hasil Penambahan Kategori

![Hasil Penambahan Kategori](screenshots%20UAS/16-tambah-kategori-berhasil.png)

### Hasil Perubahan Kategori

![Hasil Perubahan Kategori](screenshots%20UAS/17-ubah-kategori-berhasil.png)

### Hasil Penghapusan Kategori

![Hasil Penghapusan Kategori](screenshots%20UAS/18-hapus-kategori-berhasil.png)

### Form Tambah Pengguna

![Form Tambah Pengguna](screenshots%20UAS/19-tambah-pengguna.png)

### Hasil Penambahan Pengguna

![Hasil Penambahan Pengguna](screenshots%20UAS/20-tambah-pengguna-berhasil.png)

### Hasil Perubahan Pengguna

![Hasil Perubahan Pengguna](screenshots%20UAS/21-ubah-pengguna-berhasil.png)

### Hasil Penghapusan Pengguna

![Hasil Penghapusan Pengguna](screenshots%20UAS/22-hapus-pengguna-berhasil.png)

### Form Penambahan Admin

![Form Penambahan Admin](screenshots%20UAS/23-tambah-admin.png)

### Hasil Penambahan Admin

![Hasil Penambahan Admin](screenshots%20UAS/24-tambah-admin-berhasil.png)

### Konfirmasi Penghapusan Data

![Konfirmasi Penghapusan Data](screenshots%20UAS/25-konfirmasi-hapus.png)

### Halaman Kelola Admin

![Halaman Kelola Admin](screenshots%20UAS/26-kelola-admin.png)

### Hasil Pencarian Artikel

![Hasil Pencarian Artikel](screenshots%20UAS/27-pencarian.png)

### Pagination Halaman Kedua

![Pagination Halaman Kedua](screenshots%20UAS/28-pagination-halaman-2.png)

### Form Penambahan Artikel melalui API

![Form Penambahan Artikel melalui API](screenshots%20UAS/29-api-form-tambah.png)

### Hasil Penambahan Artikel melalui API

![Hasil Penambahan Artikel melalui API](screenshots%20UAS/30-api-tambah-berhasil.png)

### Hasil Perubahan Artikel melalui API

![Hasil Perubahan Artikel melalui API](screenshots%20UAS/31-api-ubah-berhasil.png)

### Daftar Artikel pada API Admin

![Daftar Artikel pada API Admin](screenshots%20UAS/32-api-daftar-admin.png)

### Hasil Penghapusan Artikel melalui API

![Hasil Penghapusan Artikel melalui API](screenshots%20UAS/33-api-hapus-berhasil.png)

### Tampilan Daftar Artikel pada Perangkat Mobile

![Tampilan Daftar Artikel pada Perangkat Mobile](screenshots%20UAS/34-mobile-daftar-artikel.png)

### Pengujian Penolakan Akses dengan HTTP 403

![Pengujian Penolakan Akses dengan HTTP 403](screenshots%20UAS/35-akses-ditolak-403.png)



### Form Ubah Artikel

![Form Ubah Artikel](screenshots%20UAS/36-form-ubah-artikel.webp)

### Tampilan Menu Mobile Admin

![Tampilan Menu Mobile Admin](screenshots%20UAS/37-mobile-menu-admin.webp)

### Tampilan Menu Mobile User

![Tampilan Menu Mobile User](screenshots%20UAS/38-mobile-menu-user.webp)

## Kesimpulan

Pengembangan Aplikasi Modular PHP memberikan pemahaman mengenai penerapan konsep Object-Oriented Programming dalam pembuatan aplikasi berbasis web. Melalui proyek ini, konsep class, object, property, method, constructor, serta pengaturan hak akses dapat diterapkan dalam pengembangan program.

Penerapan class library Form dan Database menunjukkan bagaimana fungsi tertentu dapat dipisahkan ke dalam class agar kode lebih terorganisasi dan dapat digunakan kembali. Selain itu, penggunaan database MySQL/MariaDB memungkinkan aplikasi melakukan pengelolaan data melalui operasi CRUD.

Pengembangan aplikasi modular juga memperlihatkan pentingnya pemisahan antara class, konfigurasi, module, dan template. Dengan struktur tersebut, setiap bagian aplikasi memiliki tanggung jawab yang lebih jelas sehingga proses pengembangan dan pemeliharaan menjadi lebih mudah.

Fitur autentikasi, pengelolaan artikel dan kategori, pagination, pencarian menggunakan AJAX, serta API menjadi penerapan materi pemrograman web dalam sebuah aplikasi yang terintegrasi. Optimasi melalui pagination, pemuatan data secara dinamis, dan penggunaan favicon khusus turut mendukung peningkatan kualitas aplikasi.

Pengujian fungsional dan evaluasi usability dilakukan untuk mengetahui kesesuaian fungsi aplikasi serta kemudahan penggunaannya. Hasil dari seluruh proses pengembangan ini menunjukkan penerapan konsep PHP OOP dan struktur aplikasi modular dalam membangun aplikasi web yang lebih terorganisasi, fungsional, dan mudah dikembangkan.
