# program-web_uas
# Apk_toko online makanan _-UAS-

**Nama                 : indah wafikah_312410559**

**Kelas                : TI.24.A.5**

**Matkul               : Pemograman Web 1**

**Dosen Pengampu       : Agung Nugroho, S.Kom., M.Kom.**

---

**📝 Deskripsi Proyek**

Aplikasi Toko Online Produk Makanan adalah aplikasi web berbasis PHP dan MySQL yang digunakan untuk mengelola data produk makanan secara digital.
Aplikasi ini dibuat untuk memenuhi tugas Ujian Akhir Semester (UAS) Pemrograman Web dengan menerapkan konsep CRUD (Create, Read, Update, Delete), Object Oriented Programming (OOP), Session, serta sistem login dengan role Admin dan User.

Aplikasi ini memungkinkan admin untuk mengelola data produk makanan, sedangkan user dapat melihat daftar produk, harga, dan stok yang tersedia.

**🎯 Tujuan Pembuatan**

1.Menerapkan konsep pemrograman web menggunakan PHP dan MySQL

2.Mengimplementasikan sistem login dengan role admin dan user

3.Menerapkan fitur CRUD (Create, Read, Update, Delete) pada data produk makanan

4.Menggunakan konsep Object Oriented Programming (OOP) dalam pengelolaan sistem

5.Meningkatkan pemahaman tentang struktur folder dan alur kerja aplikasi web

**🛠️ Teknologi yang Digunakan**

1. PHP

2. MySQL

3. HTML

4. CSS

5. Apache (XAMPP)

**📂 Struktur Folder**

toko_online_makanan_full/
├── app/
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── ProdukController.php
│   │   └── KategoriController.php
│   ├── models/
│   │   └── Produk.php
│   └── views/
│       ├── auth/
│       │   └── login.php
│       ├── layout/
│       │   ├── header.php
│       │   └── footer.php
│       ├── produk/
│       │   ├── index.php
│       │   ├── tambah.php
│       │   └── edit.php
│       └── dashboard.php
├── public/
│   └── assets/
│       └── css/
│           └── style.css
├── config.php
├── index.php
└── README.md


![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/3d1c872f2d916233bebca47fe4af6411018e098f/pict_projectUAS/struktur_folder.png)

**🗄️ Database**

_Nama database: toko_online_makanan_full_

Tabel users

| Field    | Keterangan    |
| -------- | ------------- |
| id       | Primary Key   |
| nama     | Nama pengguna |
| email    | Email         |
| password | Password      |
| role     | admin / user  |

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/2c2e75abe434968ccbdcc203273da82f007ffa37/pict_projectUAS/database_users.png)

Tabel produk

| Field   | Keterangan  |
| ------- | ----------- |
| id      | Primary Key |
|nama_produk |nama produk  |
| harga   |harga produk |
| stok    | Stok tersedia  |
| created_at| Tanggal input    |

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/4805b5e451465a6a7bbf4c245457ec049685edfb/pict_projectUAS/database_diary.png)

**🔐 Sistem Login & Role**

_Tampilan Saat Login_

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/3a85c722d8033f9358ccacb3f839815f9a002a58/pict_projectUAS/login.png)

Aplikasi memiliki dua role:

1. User →Melihat daftar produk makanan,Mencari produk berdasarkan nama,Melihat harga dan stok produk

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/540570389bc2412c529b065698c25d288fb04056/pict_projectUAS/dashboard_user.png)

2. Admin → Menambahkan produk makanan,Mengedit data produk,Menghapus produk,Melihat seluruh daftar produk

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/854a04a6c71ddf9445e7a1936f5a4a8243ad960b/pict_projectUAS/dashboard_admin.png)

Session digunakan untuk menyimpan data login dan role pengguna.

**📌 Fitur Aplikasi (CRUD)**

**✍️ Create – Tambah produk**

Admin dapat menambahkan data produk makanan seperti nama, harga, dan stok.

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/073e0611dcfc7f983f0143b10485c7a04e686c0b/pict_projectUAS/tulis_diary.png)

**📖 Read – Lihat produk**

Admin dan user dapat melihat daftar produk makanan yang tersedia dalam sistem.

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/736ba14e43b6c379ac3eed9bad24545ca2a718f7/pict_projectUAS/catatan.png)

**✏️ Update – Edit produk**

Admin dapat mengubah data produk yang sudah tersimpan di database.

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/a1c9a62e485531d8fb09f09d998cd0eaa0460fd1/pict_projectUAS/edit_diary.png)

**🗑️ Delete – Hapus produk**

Admin dapat menghapus produk dengan konfirmasi sebelum data dihapus secara permanen.

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/df08c2233ece5e590650a594dce90135b5de75d5/pict_projectUAS/hapus_confirm.png)

**👑 Halaman Admin**

Admin memiliki halaman khusus untuk melihat seluruh pemesanan produk dari semua user.

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/91e02ff9df9db7866d4e4cd251203f668cb99909/pict_projectUAS/admin_diary(1).png)

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/4391e58262c70461ab30d7de6b2441659f8efcb2/pict_projectUAS/admin_diary(2).png)

**🧪 Pengujian**

Aplikasi diuji menggunakan metode black box.

| Fitur             | Status    |
| ----------------- | --------- |
| Login             | Berhasil  |
| Session           | Berjalan  |
| CRUD              | Berhasil  |
| Role Admin & User | Berfungsi |
| Logout            | Berhasil  |
|pencarian produk   | Berfungsi |
|Paginatiom         |Berfungsi  |

**🚀 Cara Menjalankan Aplikasi**

1.Jalankan Apache & MySQL pada XAMPP

2.Simpan folder project di dalam folder htdocs

3.Import database toko_online_makanan_full ke phpMyAdmin

4.Akses melalui browser:

```[http://localhost/diary_gemes/login](http://localhost/toko_online_makanan_full/views/auth/login.php)
```

**📌 Akun Uji Coba**

_Admin_

Email    : admin
Password : 123456

_User_

Email    : user1
Password : 123456
Nama     : User1

**📌 Fitur Pagination (User)**

**Deskripsi**

Pagination pada halaman Daftar Produk Makanan digunakan untuk membatasi jumlah produk yang ditampilkan dalam satu halaman agar tampilan lebih rapi, terstruktur, dan mudah dibaca oleh pengguna.
Fitur ini dibuat menggunakan query MySQL dengan LIMIT dan OFFSET untuk mengatur jumlah data produk yang ditampilkan pada setiap halaman.

**Cara Kerja**

Setiap halaman menampilkan maksimal 5 produk makanan

Jika jumlah produk lebih dari 5, maka akan muncul nomor halaman di bagian bawah daftar produk

User hanya dapat melihat daftar produk tanpa hak untuk mengubah data

Admin dapat melihat seluruh produk serta memiliki hak untuk menambah, mengedit, dan menghapus data produk

Sistem secara otomatis menghitung jumlah halaman berdasarkan total data di dalam database

Contoh Implementasi

Pagination diatur pada controller dengan perhitungan halaman dan offset, kemudian ditampilkan pada view catatan user.

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/444c71f8bda428badee1bff6df5dffa24fbfca23/pict_projectUAS/user_catatan_page1.png)

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/ae27acfcf09af08e0f7271d2cc7202db75562c0d/pict_projectUAS/user_catatan_page2.png)

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/fa3c5571e581bd9172d99b2fa931cf54fc4e1042/pict_projectUAS/user_catatan_page3.png)

**📌 Fitur Pagination (Admin)**

**Deskripsi**

Pagination pada halaman Admin – Semua Diary digunakan untuk menampilkan data diary dari seluruh user secara bertahap.
Fitur ini memudahkan admin dalam mengelola data diary tanpa menampilkan terlalu banyak data dalam satu halaman.

**Cara Kerja**

Admin dapat melihat semua diary dari seluruh user

Data ditampilkan per halaman menggunakan LIMIT dan OFFSET

Admin memiliki hak untuk melihat, mengedit, dan menghapus seluruh diary

Contoh Implementasi

Pagination diterapkan pada halaman admin dengan query yang mengambil seluruh data diary dari database.

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/8c6c67e5362276735749258ee921a88d40733999/pict_projectUAS/admin_diary_page1.png)

![foto](https://github.com/NadhiaShafira/Apk_DiaryOnline_-UAS-/blob/6a0046945f6c60cbc7a6b7bdb49f35acc54d8504/pict_projectUAS/admin_diary_page2.png)

**🧾 Kesimpulan**

Aplikasi Diary Online ini telah berhasil menerapkan sistem login dengan role admin dan user serta fitur CRUD menggunakan PHP dan MySQL sesuai dengan ketentuan UAS.

**❤️ Penutup**

Proyek ini dibuat untuk memenuhi tugas UAS Pemrograman Web dan diharapkan dapat menjadi dasar pengembangan aplikasi web sederhana.

**LINK YOUTOUBE**

(https://youtu.be/W5E7F4cBZUI) 

