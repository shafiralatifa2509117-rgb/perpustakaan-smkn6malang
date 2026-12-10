<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_login();

$user = current_user();
$pageTitle = 'Peminjaman';
$active = 'peminjaman';

$keyword = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? 'semua');
if (!in_array($statusFilter, ['semua', 'dipinjam', 'terlambat', 'kembali'], true)) {
    $statusFilter = 'semua';
}

$sql = "
    SELECT p.no_tx, p.tgl_pinjam, p.tgl_jatuh_tempo, p.tgl_kembali_aktual, p.status,
           a.nim, a.nama AS nama_anggota, u.nama_lengkap AS petugas,
           GROUP_CONCAT(k.judul_koleksi SEPARATOR ' • ') AS daftar_buku,
           COUNT(d.nomor_inventaris_fk) AS jumlah_buku,
           SUM(kat.tarif_denda) AS tarif_total
    FROM peminjaman p
    JOIN anggota a ON a.nim = p.nim_fk
    LEFT JOIN users u ON u.id_user = p.id_user_fk
    JOIN detail_peminjaman d ON d.no_tx_fk = p.no_tx
    JOIN koleksi k ON k.nomor_inventaris = d.nomor_inventaris_fk
    JOIN kategori kat ON kat.id_kategori = k.id_kategori_fk
    WHERE 1 = 1
";
$types = '';
$params = [];
if ($keyword !== '') {
    $sql .= " AND (a.nama LIKE ? OR a.nim LIKE ? OR p.no_tx IN (
        SELECT d2.no_tx_fk FROM detail_peminjaman d2
        JOIN koleksi k2 ON k2.nomor_inventaris = d2.nomor_inventaris_fk
        WHERE k2.judul_koleksi LIKE ? OR k2.nomor_inventaris LIKE ?
    ))";
    $like = '%' . $keyword . '%';
    $types .= 'ssss';
    $params = [$like, $like, $like, $like];
}
if ($statusFilter === 'dipinjam') {
    $sql .= " AND p.status = 'dipinjam' AND p.tgl_jatuh_tempo >= CURDATE()";
} elseif ($statusFilter === 'terlambat') {
    $sql .= " AND p.status = 'dipinjam' AND p.tgl_jatuh_tempo < CURDATE()";
} elseif ($statusFilter === 'kembali') {
    $sql .= " AND p.status = 'kembali'";
}
$sql .= " GROUP BY p.no_tx ORDER BY p.tgl_pinjam DESC, p.no_tx DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$rows = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
$jumlah = count($rows);

function loanStatusLabel(array $row): array
{
    if ($row['status'] === 'kembali') {
        return ['Kembali', 'badge-success'];
    }
    if ($row['tgl_jatuh_tempo'] && strtotime($row['tgl_jatuh_tempo']) < strtotime(date('Y-m-d'))) {
        return ['Terlambat', 'badge-danger'];
    }
    return ['Dipinjam', 'badge-soft'];
}

function loanFine(array $row): int
{
    if ($row['status'] !== 'kembali' || !$row['tgl_kembali_aktual'] || !$row['tgl_jatuh_tempo']) {
        return 0;
    }
    $late = (int) (new DateTime($row['tgl_jatuh_tempo']))->diff(new DateTime($row['tgl_kembali_aktual']))->days;
    return max(0, $late) * (int) $row['tarif_total'];
}

require __DIR__ . '/partials/layout_top.php';
?>
<div class="page-intro">
  <div>
    <span class="eyebrow">Transaksi Peminjaman</span>
    <h2>Daftar peminjaman</h2>
    <p>Pantau buku yang sedang dipinjam, yang terlambat, dan yang sudah kembali beserta dendanya.</p>
  </div>
  <a class="btn btn-primary" href="peminjaman_tambah.php"><?= icon('plus', 17) ?> Pinjam Koleksi</a>
</div>

<section class="search-panel">
  <form method="get" class="search-form">
    <div class="search-main">
      <span class="search-icon"><?= icon('search', 20) ?></span>
      <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Cari nama/NIM anggota atau judul koleksi...">
      <button class="btn btn-primary" type="submit">Cari</button>
    </div>
    <div class="filter-row">
      <span class="filter-label"><?= icon('filter', 15) ?> Status:</span>
      <?php foreach (['semua' => 'Semua', 'dipinjam' => 'Dipinjam', 'terlambat' => 'Terlambat', 'kembali' => 'Kembali'] as $key => $label): ?>
        <a class="chip <?= $statusFilter === $key ? 'is-active' : '' ?>" href="peminjaman.php?status=<?= $key ?><?= $keyword !== '' ? '&q=' . urlencode($keyword) : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </div>
  </form>
</section>

<div class="result-head">
  <div>
    <h3>Transaksi peminjaman</h3>
    <p><strong><?= $jumlah ?></strong> transaksi ditemukan.</p>
  </div>
  <?php if ($keyword !== '' || $statusFilter !== 'semua'): ?>
    <a class="btn btn-outline btn-sm" href="peminjaman.php">Reset pencarian</a>
  <?php endif; ?>
</div>

<?php if ($jumlah === 0): ?>
  <section class="empty-state">
    <span class="empty-icon"><?= icon('loan', 28) ?></span>
    <h3>Tidak ada transaksi yang cocok</h3>
    <p>Coba kata kunci lain atau filter status berbeda.</p>
    <a class="btn btn-primary" href="peminjaman.php">Tampilkan semua transaksi</a>
  </section>
<?php else: ?>
  <section class="card table-card">
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>No. Transaksi</th>
            <th>Anggota</th>
            <th>Koleksi</th>
            <th>Tgl. Pinjam</th>
            <th>Jatuh Tempo</th>
            <th>Status</th>
            <th>Denda</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <?php [$label, $badgeClass] = loanStatusLabel($row); $denda = loanFine($row); ?>
            <tr>
              <td><span class="inv-code">TX-<?= (int) $row['no_tx'] ?></span></td>
              <td>
                <strong><?= e($row['nama_anggota']) ?></strong><br>
                <small><?= e($row['nim']) ?></small>
              </td>
              <td>
                <?= e($row['daftar_buku']) ?><br>
                <small><?= (int) $row['jumlah_buku'] ?> buku</small>
              </td>
              <td><?= e(date('d/m/Y', strtotime($row['tgl_pinjam']))) ?></td>
              <td><?= e(date('d/m/Y', strtotime($row['tgl_jatuh_tempo']))) ?></td>
              <td><span class="badge <?= $badgeClass ?>"><?= $label ?></span></td>
              <td><?= $denda > 0 ? 'Rp' . number_format($denda, 0, ',', '.') : '-' ?></td>
              <td class="td-action">
                <a class="action-link" href="peminjaman_detail.php?id=<?= (int) $row['no_tx'] ?>" title="Detail peminjaman"><?= icon('loan', 15) ?> Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
