SI-DIKLAT — Aplikasi Pendaftaran Pelatihan Diklat Berbasis Web

SI-DIKLAT adalah aplikasi berbasis web yang dirancang untuk mempermudah proses publikasi jadwal pelatihan kerja, pendaftaran calon peserta secara daring, unggah berkas persyaratan, serta verifikasi dan rekapitulasi laporan oleh panitia penyelenggara diklat.

Proyek ini dikembangkan dan disempurnakan sebagai tugas Penilaian Akhir Semester (PAS) XII PPLG berbasis proyek.

Fitur Utama

1. Halaman Publik (Calon Peserta)

Katalog Program Pelatihan (index.php): Menampilkan daftar program diklat, deskripsi kompetensi, jadwal pelaksanaan, status pembukaan pendaftaran, serta perhitungan sisa kuota secara dinamis.

Formulir Pendaftaran Daring (formulir_pendaftaran.php): Pengisian biodata sesuai KTP (NIK 16 digit, nama lengkap, TTL, nomor WhatsApp, email, alamat) serta unggah dokumen Scan KTP (JPG/PNG/PDF, maks. 2 MB) dan Pas Foto (JPG/PNG, maks. 2 MB).

Validasi Ganda & Nomor Registrasi Otomatis: Validasi input sisi klien (assets/js/validasi.js) dan sisi server (PHP), pencegahan pendaftaran ganda pada program yang sama, serta penerbitan nomor registrasi unik (REG-YYYY-XXX).

2. Panel Administrator (admin_diklat/)

Autentikasi & Session Guard (login_admin.php): Proteksi halaman internal menggunakan $_SESSION dan verifikasi kata sandi terenkripsi (password_hash() & password_verify()).

Dashboard Statistik & Rekapitulasi (dashboard_admin.php): Kartu ringkasan jumlah program, total pendaftar, menunggu verifikasi, dan peserta diterima, serta tabel rekapitulasi per program menggunakan kueri relasional LEFT JOIN dan GROUP BY.

Manajemen Program Pelatihan (data_pelatihan.php): Operasi CRUD lengkap (Tambah, Lihat, Ubah jadwal/kuota/status, dan Hapus program pelatihan) dengan proteksi relasi data pendaftar.

Verifikasi Berkas Peserta (data_peserta.php & detail_pendaftaran.php): Pencarian peserta berdasarkan nama/NIK/nomor registrasi, filter status, pratinjau Scan KTP dan Pas Foto langsung di browser, serta penetapan status kelulusan (Menunggu, Diterima, Ditolak) beserta catatan admin.

Laporan Rekapitulasi Siap Cetak (cetak_laporan.php): Filter laporan berdasarkan program, status, dan periode tanggal pendaftaran yang dilengkapi tata letak cetak resmi (@media print / simpan PDF).

Teknologi yang Digunakan

Frontend: HTML5, CSS3 (Custom Stylesheet & Print CSS), Bootstrap 5.3, JavaScript (Vanilla JS), Font Awesome 6

Backend: PHP Native (PHP 8.x)

Database: MySQL / MariaDB (sidiklat)

Web Server Lokal: Laragon / XAMPP

Struktur Direktori Proyek

sidiklat/
├── admin_diklat/
│   ├── cetak_laporan.php
│   ├── dashboard_admin.php
│   ├── data_pelatihan.php
│   ├── data_peserta.php
│   ├── detail_pendaftaran.php
│   ├── header.php
│   ├── login_admin.php
│   ├── logout.php
│   └── sidebar.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── validasi.js
├── config/
│   └── database.php
├── uploads/
│   ├── foto/
│   └── ktp/
├── database.sql
├── formulir_pendaftaran.php
├── index.php
└── README.md


Akun Uji Coba (Administrator)

URL Login Admin: http://localhost/sidiklat/admin_diklat/login_admin.php

Username / Email: admin@diklat.go.id

Password: adminabcd

Panduan Instalasi Lokal

Clone repositori ini atau ekstrak ke direktori web server lokal Anda (misalnya C:\laragon\www\sidiklat\ atau C:\xampp\htdocs\sidiklat\).

Jalankan layanan Apache dan MySQL melalui Laragon atau XAMPP.

Buka phpMyAdmin (http://localhost/phpmyadmin), buat basis data baru bernama sidiklat (atau langsung impor berkas database.sql yang tersedia di direktori utama proyek).

Pastikan konfigurasi koneksi pada berkas config/database.php sudah sesuai dengan pengaturan MySQL lokal Anda (host: localhost, user: root, password: "", database: sidiklat).

Buka browser dan akses http://localhost/sidiklat/.