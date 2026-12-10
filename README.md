# Source Code Aplikasi GLAM — Perpustakaan SMK Negeri 6 Malang

Proyek Akhir Tugas Terstruktur 15: Sistem Informasi GLAM (Pengujian Perangkat Lunak dan Dokumentasi Sistem).

## Identitas
- Nama: Shafira Latifa Kusumasari
- NIM: 250911725651
- Offering: C
- Lembaga GLAM: Perpustakaan SMK Negeri 6 Malang

## Identitas Lembaga (SMK Negeri 6 Malang)
- Nama sekolah: SMK Negeri 6 Malang
- NPSN: 20533818
- Alamat: Jl. Ki Ageng Gribig No. 28, Madyopuro, Kedungkandang, Kota Malang, Jawa Timur 65138
- Telepon: (0341) 722216 | Faks: (0341) 720138
- Email: info@smkn6malang.sch.id
- Situs web: https://www.smkn6malang.sch.id
- Berdiri: 5 Agustus 2002 (SK No. 1502/C5/PS/2002, alih fungsi Balai Latihan Pendidikan)
- Status: Akreditasi A, SMK Pusat Keunggulan, Sekolah Adiwiyata Nasional
- Kompetensi keahlian: Rekayasa Perangkat Lunak (RPL), Teknik Komputer dan Jaringan (TKJ), Sistem Informatika Jaringan dan Aplikasi (SIJA), Teknik Pemesinan (TPM), Teknik Alat Berat (TAB), Teknik Kendaraan Ringan (TKR), Teknik Ototronik (OTO), Teknik Instalasi Tenaga Listrik (TITL), Desain Pemodelan Informasi Bangunan (DPIB), Konstruksi Jalan Irigasi dan Jembatan (KJIJ)

## Teknologi
- PHP 8.2 (native)
- MariaDB 10.4 / MySQL
- HTML, CSS, JavaScript minimal
- XAMPP (Apache + MySQL)

## Struktur Berkas
```
glam/
├── auth.php                  # session, flash message, helper escape
├── login.php                 # autentikasi petugas/admin
├── logout.php
├── dashboard.php             # ringkasan koleksi
├── katalog.php               # pencarian + filter kategori + tabel koleksi
├── tambah_koleksi.php        # entri koleksi baru + upload gambar
├── edit_koleksi.php          # ubah data koleksi + ganti gambar
├── hapus_koleksi.php         # hapus koleksi beserta baris peminjaman terkait
├── peminjaman.php            # daftar transaksi peminjaman + filter status
├── peminjaman_tambah.php     # form pinjam koleksi (anggota + buku tersedia)
├── peminjaman_detail.php     # detail transaksi + form catat pengembalian
├── peminjaman_kembali.php    # proses pengembalian + hitung denda
├── service/
│   └── database.php          # koneksi mysqli terpusat
├── partials/
│   ├── icons.php
│   ├── layout_top.php
│   └── layout_bottom.php
├── assets/
│   └── css/style.css
├── uploads/                  # gambar koleksi
└── database/
    └── perpustakaan_smkn6malang.sql
```

## Cara Menjalankan
1. Salin folder `perpustakaan-smkn6malang` ke `C:\xampp\htdocs\` (atau `C:\xampp2\htdocs\`).
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka phpMyAdmin, lalu impor `database/perpustakaan_smkn6malang.sql`.
   - Database: `perpustakaan_smkn6malang`
   - Sudah termasuk tabel `users`, data 50 koleksi dataset (INV-001 s.d. INV-050), 7 kategori dataset, 8 anggota, dan peminjaman — identik dengan database proyek.
4. Sesuaikan koneksi di `service/database.php` bila username/password MySQL berbeda.
5. Buka beranda publik `http://localhost/perpustakaan-smkn6malang/index.php`, lalu login petugas di `http://localhost/perpustakaan-smkn6malang/login.php`.

## Akun Demo
| Username | Password | Role |
|---|---|---|
| `admin` | `rahasia` | admin |
| `pustakawan` | `rahasia123` | petugas |

## Fitur yang Diuji
- Autentikasi login (valid, salah, kosong)
- Tambah koleksi (valid, field kosong, nomor inventaris duplikat, upload gambar)
- Pencarian katalog (ditemukan, tidak ditemukan, filter kategori)
- Tampilan katalog berupa tabel dengan aksi Ubah dan Hapus
- Ubah koleksi (validasi, nomor duplikat, ganti gambar)
- Hapus koleksi (konfirmasi + penghapusan data peminjaman terkait)
- Peminjaman buku: pilih anggota & buku tersedia, jatuh tempo, status Dipinjam/Terlambat/Kembali, pengembalian dengan denda keterlambatan (hari terlambat × tarif kategori)
- Keamanan: SQL Injection login/pencarian, XSS, dan akses dashboard tanpa sesi

## Catatan
- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Kueri memakai prepared statement (`mysqli_prepare`).
- Output di-escape dengan `htmlspecialchars()` melalui helper `e()`.
- Halaman privat dilindungi `require_login()`.
- Menu Peminjaman dan Anggota tidak ditampilkan lagi di navigasi.
- Koleksi buku dan cover diset dari dataset Perpustakaan SMK Negeri 6 Malang: 50 judul (INV-001 s.d. INV-050) dengan cover `uploads/book_001.jpg` s.d. `book_050.jpg`. Metadata buku (penulis, penerbit, ISBN, halaman, bahasa, stok) tercantum pada deskripsi koleksi.
