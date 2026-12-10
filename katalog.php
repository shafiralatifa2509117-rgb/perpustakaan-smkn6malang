<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_login();

$user = current_user();
$pageTitle = 'Katalog Koleksi';
$active = 'katalog';

$keyword = trim($_GET['q'] ?? '');
$kategoriId = isset($_GET['kategori']) ? (int) $_GET['kategori'] : 0;

$kategoriList = mysqli_query($conn, 'SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori');

// Kata kunci diikat sebagai parameter prepared statement agar kebal SQL Injection.
$sql = "
    SELECT k.nomor_inventaris, k.judul_koleksi, k.tahun_perolehan, k.file_gambar, kat.nama_kategori,
           CASE WHEN EXISTS (SELECT 1 FROM detail_peminjaman d JOIN peminjaman p ON p.no_tx = d.no_tx_fk WHERE d.nomor_inventaris_fk = k.nomor_inventaris AND p.status = 'dipinjam') THEN 'Dipinjam' ELSE 'Tersedia' END AS status_pinjam
    FROM koleksi k
    JOIN kategori kat ON k.id_kategori_fk = kat.id_kategori
    WHERE (k.judul_koleksi LIKE ? OR k.nomor_inventaris LIKE ?)
";
if ($kategoriId > 0) {
    $sql .= " AND k.id_kategori_fk = ?";
}
$sql .= " ORDER BY k.tahun_perolehan DESC, k.judul_koleksi ASC LIMIT 60";

$stmt = mysqli_prepare($conn, $sql);
$like = '%' . $keyword . '%';
if ($kategoriId > 0) {
    mysqli_stmt_bind_param($stmt, 'ssi', $like, $like, $kategoriId);
} else {
    mysqli_stmt_bind_param($stmt, 'ss', $like, $like);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$jumlah = mysqli_num_rows($hasil);

require __DIR__ . '/partials/layout_top.php';
?>
<div class="page-intro">
  <div>
    <span class="eyebrow">Penelusuran Koleksi</span>
    <h2>Telusuri katalog digital</h2>
    <p>Cari berdasarkan judul atau nomor inventaris, lalu persempit hasil dengan kategori koleksi.</p>
  </div>
  <a class="btn btn-primary" href="tambah_koleksi.php"><?= icon('plus', 17) ?> Tambah Koleksi</a>
</div>

<section class="search-panel">
  <form method="get" class="search-form">
    <div class="search-main">
      <span class="search-icon"><?= icon('search', 20) ?></span>
      <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Ketik judul koleksi atau nomor inventaris..." autofocus>
      <button class="btn btn-primary" type="submit">Cari Koleksi</button>
    </div>
    <div class="filter-row">
      <span class="filter-label"><?= icon('filter', 15) ?> Kategori:</span>
      <a class="chip <?= $kategoriId === 0 ? 'is-active' : '' ?>" href="katalog.php<?= $keyword !== '' ? '?q=' . urlencode($keyword) : '' ?>">Semua</a>
      <?php mysqli_data_seek($kategoriList, 0); ?>
      <?php while ($kat = mysqli_fetch_assoc($kategoriList)): ?>
        <?php
          $params = ['kategori' => $kat['id_kategori']];
          if ($keyword !== '') { $params['q'] = $keyword; }
        ?>
        <a class="chip <?= $kategoriId === (int) $kat['id_kategori'] ? 'is-active' : '' ?>" href="katalog.php?<?= http_build_query($params) ?>"><?= e($kat['nama_kategori']) ?></a>
      <?php endwhile; ?>
    </div>
  </form>
</section>

<div class="result-head">
  <div>
    <h3><?= $keyword !== '' ? 'Hasil pencarian untuk “' . e($keyword) . '”' : 'Koleksi terbaru' ?></h3>
    <p><strong><?= $jumlah ?></strong> koleksi ditemukan<?= $kategoriId > 0 ? ' pada kategori terpilih' : '' ?>.</p>
  </div>
  <?php if ($keyword !== '' || $kategoriId > 0): ?>
    <a class="btn btn-outline btn-sm" href="katalog.php">Reset pencarian</a>
  <?php endif; ?>
</div>

<?php if ($jumlah === 0): ?>
  <section class="empty-state">
    <span class="empty-icon"><?= icon('search', 28) ?></span>
    <h3>Tidak ada koleksi yang cocok</h3>
    <p>Coba gunakan kata kunci lain atau hapus filter kategori untuk memperluas pencarian.</p>
    <a class="btn btn-primary" href="katalog.php">Tampilkan semua koleksi</a>
  </section>
<?php else: ?>
  <section class="card table-card">
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>No. Inventaris</th>
            <th>Judul Koleksi</th>
            <th>Kategori</th>
            <th>Tahun</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
            <tr>
              <td><span class="inv-code"><?= e($row['nomor_inventaris']) ?></span></td>
              <td>
                <div class="title-cell">
                  <?php if (!empty($row['file_gambar']) && file_exists(__DIR__ . '/uploads/' . $row['file_gambar'])): ?>
                    <img class="mini-cover mini-cover-img" src="uploads/<?= e($row['file_gambar']) ?>" alt="Sampul <?= e($row['judul_koleksi']) ?>">
                  <?php else: ?>
                    <span class="mini-cover"><?= e(strtoupper(substr($row['judul_koleksi'], 0, 1))) ?></span>
                  <?php endif; ?>
                  <strong><?= e($row['judul_koleksi']) ?></strong>
                </div>
              </td>
              <td><span class="badge badge-soft"><?= e($row['nama_kategori']) ?></span></td>
              <td><?= e($row['tahun_perolehan']) ?></td>
              <td><span class="badge <?= $row['status_pinjam'] === 'Dipinjam' ? 'badge-warning' : 'badge-success' ?>"><?= e($row['status_pinjam']) ?></span></td>
              <td class="td-action">
                <div class="action-group">
                  <a class="action-link" href="edit_koleksi.php?id=<?= urlencode($row['nomor_inventaris']) ?>" title="Ubah koleksi"><?= icon('edit', 15) ?> Ubah</a>
                  <form method="post" action="hapus_koleksi.php" onsubmit="return confirm('Yakin ingin menghapus koleksi ini? Tindakan ini tidak dapat dibatalkan.');">
                    <input type="hidden" name="nomor_inventaris" value="<?= e($row['nomor_inventaris']) ?>">
                    <button class="action-link action-delete" type="submit" title="Hapus koleksi"><?= icon('trash', 15) ?> Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
