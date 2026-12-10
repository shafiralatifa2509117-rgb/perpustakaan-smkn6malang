<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('error', 'Permintaan pengembalian tidak valid.');
    header('Location: peminjaman.php');
    exit;
}

$noTx = (int) ($_POST['no_tx'] ?? 0);
$tglKembali = trim($_POST['tgl_kembali'] ?? '');

$stmt = mysqli_prepare($conn, "
    SELECT p.no_tx, p.tgl_pinjam, p.tgl_jatuh_tempo, p.status, SUM(kat.tarif_denda) AS tarif_total
    FROM peminjaman p
    JOIN detail_peminjaman d ON d.no_tx_fk = p.no_tx
    JOIN koleksi k ON k.nomor_inventaris = d.nomor_inventaris_fk
    JOIN kategori kat ON kat.id_kategori = k.id_kategori_fk
    WHERE p.no_tx = ?
    GROUP BY p.no_tx
    LIMIT 1
");
mysqli_stmt_bind_param($stmt, 'i', $noTx);
mysqli_stmt_execute($stmt);
$tx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$tx) {
    set_flash('error', 'Transaksi peminjaman tidak ditemukan.');
    header('Location: peminjaman.php');
    exit;
}

if ($tx['status'] === 'kembali') {
    set_flash('error', 'Transaksi ini sudah dikembalikan sebelumnya.');
    header('Location: peminjaman_detail.php?id=' . $noTx);
    exit;
}

if ($tglKembali === '' || strtotime($tglKembali) < strtotime($tx['tgl_pinjam'])) {
    set_flash('error', 'Tanggal kembali tidak boleh kosong atau sebelum tanggal pinjam.');
    header('Location: peminjaman_detail.php?id=' . $noTx);
    exit;
}

$stmt = mysqli_prepare($conn, "UPDATE peminjaman SET status = 'kembali', tgl_kembali_aktual = ? WHERE no_tx = ?");
mysqli_stmt_bind_param($stmt, 'si', $tglKembali, $noTx);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

$lateDays = $tx['tgl_jatuh_tempo']
    ? max(0, (int) (new DateTime($tx['tgl_jatuh_tempo']))->diff(new DateTime($tglKembali))->days)
    : 0;
$denda = $lateDays * (int) $tx['tarif_total'];

if ($denda > 0) {
    set_flash('success', 'Pengembalian dicatat. Denda keterlambatan ' . $lateDays . ' hari: Rp' . number_format($denda, 0, ',', '.') . '.');
} else {
    set_flash('success', 'Pengembalian berhasil dicatat tanpa denda.');
}
header('Location: peminjaman_detail.php?id=' . $noTx);
exit;
