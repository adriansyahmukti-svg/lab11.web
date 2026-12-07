# Lab10Web - Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Aplikasi web modular berbasis PHP OOP yang mengintegrasikan fitur autentikasi (registrasi, login, logout), manajemen sesi (`$_SESSION`), dan pembatasan akses route ke base project Praktikum 10 (`Lab10Web`).

## Struktur Direktori
```text
Lab10Web/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── README.md
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   └── dashboard/
│       └── index.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Cara Menjalankan di XAMPP
1. Ekstrak folder `Lab10Web` ke `C:\xampp\htdocs\Lab10Web\`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka browser dan akses `http://localhost/Lab10Web/` (database `latihan_oop` serta tabel `users` dan `artikel` otomatis dibuat jika belum ada; file `database.sql` juga tersedia untuk impor manual).
4. Buka `http://localhost/Lab10Web/auth/register` untuk mendaftar akun, lalu login melalui `http://localhost/Lab10Web/auth/login`.


## Dokumentasi

![img](img/1.png)

![img](img/2.png)

![img](img/3.png)

![img](img/4.png)

![img](img/5.png)