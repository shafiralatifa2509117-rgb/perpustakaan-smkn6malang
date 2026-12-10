<?php
/**
 * Koneksi terpusat ke basis data proyek GLAM.
 * Lingkungan: XAMPP (Apache + MariaDB) - Perpustakaan SMK Negeri 6 Malang.
 */
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'perpustakaan_smkn6malang';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$conn) {
    die('Koneksi basis data gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
