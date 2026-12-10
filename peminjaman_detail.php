<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_login();

$user = current_user();
$pageTitle = 'Detail Peminjaman';
$active = 'peminjaman';

$noTx = (int) ($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "
    SELECT p.no_tx, p.tgl_pinjam, p.tgl_jatuh_tempo, p.tgl_kembali_aktual, p.status,
           a.nim, a.nama AS nama_anggota, a.email AS email_anggota,
           u.nama_lengkap AS petugas, SUM(kat.tarif_denda) AS tarif_total,
           COUNT(d.nomor_inventaris_fk) AS jumlah_buku
    FROM peminjaman p
    JOIN anggota a ON a.nim = p.nim_fk
    LEFT JOIN users u ON u.id_user = p.id_user_fk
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

$stmt = mysqli_prepare($conn, "
    SELECT k.nomor_inventaris, k.judul_koleksi, k.tahun_perolehan, k.file_gambar,
           kat.nama_kategori, kat.tarif_denda
    FROM detail_peminjaman d
    JOIN koleksi k ON k.nomor_inventaris = d.nomor_inventaris_fk
    JOIN kategori kat ON kat.id_kategori = k.id_kategori_fk
    WHERE d.no_tx_fk = ?
    ORDER BY k.judul_koleksi ASC
");
mysqli_stmt_bind_param($stmt, 'i', $noTx);
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);

$isReturned = $tx['status'] === 'kembali';
$isLate = !$isReturned && $tx['tgl_jatuh_tempo'] && strtotime($tx['tgl_jatuh_tempo']) < strtotime(date('Y-m-d'));
$statusLabel = $isReturned ? 'Kembali' : ($isLate ? 'Terlambat' : 'Dipinjam');
$statusClass = $isReturned ? 'badge-success' : ($isLate ? 'badge-danger' : 'badge-soft');

$lateDays = 0;
$denda = 0;
if ($tx['tgl_jatuh_tempo']) {
    $compareDate = $isReturned ? $tx['tgl_kembali_aktual'] : date('Y-m-d');
    if ($compareDate) {
        $lateDays = max(0, (int) (new DateTime($tx['tgl_jatuh_tempo']))->diff(new DateTime($compareDate))->days);
        $denda = $lateDays * (int) $tx['tarif_total'];
    }
}

require __DIR__ . '/partials/layout_top.php';
?>
<div class="page-intro">
  <div>
    <span class="eyebrow">Transaksi Peminjaman</span>
    <h2>Detail peminjaman #<?= (int) $tx['no_tx'] ?></h2>
    <p>Rincian anggota, koleksi yang dipinjam, tenggat, status, dan denda keterlambatan.</p>
  </div>
  <a class="btn btn-outline" href="peminjaman.php"><?= icon('arrow', 17) ?> Kembali ke Daftar</a>
</div>

<section class="card loan-info-card">
  <dl class="detail-meta">
    <div><dt>Anggota Peminjam</dt><dd><?= e($tx['nama_anggota']) ?> (<?= e($tx['nim']) ?>)</dd></div>
    <div><dt>Email Anggota</dt><dd><?= e($tx['email_anggota'] ?? '-') ?></dd></div>
    <div><dt>Tanggal Pinjam</dt><dd><?= e(date('d/m/Y', strtotime($tx['tgl_pinjam']))) ?></dd></div>
    <div><dt>Jatuh Tempo</dt><dd><?= e(date('d/m/Y', strtotime($tx['tgl_jatuh_tempo']))) ?></dd></div>
    <div><dt>Petugas Pencatat</dt><dd><?= e($tx['petugas'] ?? '-') ?></dd></div>
    <div><dt>Jumlah Koleksi</dt><dd><?= (int) $tx['jumlah_buku'] ?> buku</dd></div>
    <div><dt>Status</dt><dd><span class="badge <?= $statusClass ?>"><?= $statusLabel ?></span></dd></div>
    <div>
      <dt><?= $isReturned ? 'Tanggal Kembali' : 'Keterlambatan' ?></dt>
      <dd><?= $isReturned
            ? e(date('d/m/Y', strtotime($tx['tgl_kembali_aktual'])))
            : ($lateDays > 0 ? $lateDays . ' hari' : 'Belum terlambat') ?></dd>
    </div>
  </dl>
</section>

<?php if (!$isReturned): ?>
  <section class="card loan-return-card">
    <h3>Catat pengembalian</h3>
    <p>
      <?php if ($lateDays > 0): ?>
        Transaksi ini sudah terlambat <strong><?= $lateDays ?> hari</strong>. Perkiraan denda per hari ini:
        <strong>Rp<?= number_format($denda, 0, ',', '.') ?></strong>
        (<?= $lateDays ?> hari &times; total tarif Rp<?= number_format((int) $tx['tarif_total'], 0, ',', '.') ?>/hari).
      <?php else: ?>
        Koleksi masih dalam masa peminjaman. Denda dihitung otomatis dari tarif kategori bila kembali melewati jatuh tempo.
      <?php endif; ?>
    </p>
    <form method="post" action="peminjaman_kembali.php" class="loan-return-form">
      <input type="hidden" name="no_tx" value="<?= (int) $tx['no_tx'] ?>">
      <label class="field">
        <span class="field-label">Tanggal Kembali</span>
        <input type="date" name="tgl_kembali" value="<?= date('Y-m-d') ?>" required>
      </label>
      <button class="btn btn-primary" type="submit"><?= icon('check', 17) ?> Catat Pengembalian</button>
    </form>
  </section>
<?php elseif ($denda > 0): ?>
  <div class="alert alert-error" style="margin-top:16px;">
    <span class="alert-icon"><?= icon('alert', 18) ?></span>
    <div><strong>Denda keterlambatan:</strong> Rp<?= number_format($denda, 0, ',', '.') ?> (<?= $lateDays ?> hari &times; total tarif Rp<?= number_format((int) $tx['tarif_total'], 0, ',', '.') ?>/hari).</div>
  </div>
<?php endif; ?>

<section class="card loan-items-card">
  <div class="card-head">
    <div>
      <h3>Koleksi yang Dipinjam</h3>
      <p>Daftar buku pada transaksi ini beserta tarif dendanya.</p>
    </div>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>No. Inventaris</th><th>Judul Koleksi</th><th>Kategori</th><th>Tahun</th><th>Tarif/Hari</th></tr>
      </thead>
      <tbody>
        <?php while ($b = mysqli_fetch_assoc($items)): ?>
          <tr>
            <td><span class="inv-code"><?= e($b['nomor_inventaris']) ?></span></td>
            <td>
              <div class="title-cell">
                <?php if (!empty($b['file_gambar']) && file_exists(__DIR__ . '/uploads/' . $b['file_gambar'])): ?>
                  <img class="mini-cover mini-cover-img" src="uploads/<?= e($b['file_gambar']) ?>" alt="">
                <?php else: ?>
                  <span class="mini-cover"><?= e(strtoupper(substr($b['judul_koleksi'], 0, 1))) ?></span>
                <?php endif; ?>
                <strong><?= e($b['judul_koleksi']) ?></strong>
              </div>
            </td>
            <td><span class="badge badge-soft"><?= e($b['nama_kategori']) ?></span></td>
            <td><?= e($b['tahun_perolehan']) ?></td>
            <td>Rp<?= number_format((float) $b['tarif_denda'], 0, ',', '.') ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
