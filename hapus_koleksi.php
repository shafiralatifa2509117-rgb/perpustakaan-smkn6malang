<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('error', 'Permintaan hapus tidak valid.');
    header('Location: katalog.php');
    exit;
}

$nomor = trim($_POST['nomor_inventaris'] ?? '');
if ($nomor === '') {
    set_flash('error', 'Nomor inventaris tidak ditemukan.');
    header('Location: katalog.php');
    exit;
}

$stmt = mysqli_prepare($conn, '
    SELECT judul_koleksi, file_gambar
    FROM koleksi
    WHERE nomor_inventaris = ?
    LIMIT 1
');
mysqli_stmt_bind_param($stmt, 's', $nomor);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$koleksi = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$koleksi) {
    set_flash('error', 'Koleksi yang dimaksud tidak ditemukan.');
    header('Location: katalog.php');
    exit;
}

mysqli_begin_transaction($conn);

// Hapus dulu baris peminjaman yang merujuk ke koleksi agar kunci asing tidak menolak penghapusan.
$detailAman = true;
$cekTabel = mysqli_query($conn, "SHOW TABLES LIKE 'detail_peminjaman'");
if ($cekTabel && mysqli_num_rows($cekTabel) > 0) {
    $detail = mysqli_prepare($conn, 'DELETE FROM detail_peminjaman WHERE nomor_inventaris_fk = ?');
    mysqli_stmt_bind_param($detail, 's', $nomor);
    $detailAman = mysqli_stmt_execute($detail);
    mysqli_stmt_close($detail);
}

$hapus = mysqli_prepare($conn, 'DELETE FROM koleksi WHERE nomor_inventaris = ? LIMIT 1');
mysqli_stmt_bind_param($hapus, 's', $nomor);
$berhasil = mysqli_stmt_execute($hapus);
$terhapus = $berhasil ? mysqli_stmt_affected_rows($hapus) : 0;
mysqli_stmt_close($hapus);

if ($detailAman && $terhapus > 0) {
    mysqli_commit($conn);
    if (!empty($koleksi['file_gambar']) && file_exists(__DIR__ . '/uploads/' . $koleksi['file_gambar'])) {
        unlink(__DIR__ . '/uploads/' . $koleksi['file_gambar']);
    }
    set_flash('success', 'Koleksi "' . $koleksi['judul_koleksi'] . '" berhasil dihapus dari katalog.');
} else {
    mysqli_rollback($conn);
    set_flash('error', 'Koleksi gagal dihapus. Silakan coba lagi.');
}

header('Location: katalog.php');
exit;
