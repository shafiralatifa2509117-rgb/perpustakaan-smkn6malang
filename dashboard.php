<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_login();

$user = current_user();
$pageTitle = 'Dashboard';
$active = 'dashboard';

$totalKoleksi = (int) mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) AS total FROM koleksi'))['total'];
$totalKategori = (int) mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) AS total FROM kategori'))['total'];
$totalDipinjam = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status = 'dipinjam'"))['total'];
$totalTerlambat = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status = 'dipinjam' AND tgl_jatuh_tempo < CURDATE()"))['total'];

$recent = mysqli_query($conn, "
    SELECT k.nomor_inventaris, k.judul_koleksi, k.tahun_perolehan, kat.nama_kategori
    FROM koleksi k
    JOIN kategori kat ON k.id_kategori_fk = kat.id_kategori
    ORDER BY k.created_at DESC, k.nomor_inventaris DESC
    LIMIT 7
");

$kategoriResult = mysqli_query($conn, "
    SELECT kat.nama_kategori, COUNT(k.nomor_inventaris) AS jumlah
    FROM kategori kat
    LEFT JOIN koleksi k ON k.id_kategori_fk = kat.id_kategori
    GROUP BY kat.id_kategori, kat.nama_kategori
    ORDER BY jumlah DESC
");
$kategoriData = [];
$maxKategori = 1;
while ($row = mysqli_fetch_assoc($kategoriResult)) {
    $kategoriData[] = $row;
    $maxKategori = max($maxKategori, (int) $row['jumlah']);
}

require __DIR__ . '/partials/layout_top.php';
?>
<div class="dashboard-page">
<section class="welcome-card">
  <div class="welcome-copy">
    <span class="welcome-kicker">Ruang kerja petugas</span>
    <h2>Selamat datang, <?= e(explode(' ', $user['nama_lengkap'])[0]) ?>.</h2>
    <p>Katalog perpustakaan hari ini siap dikelola. Tambahkan koleksi baru atau telusuri arsip yang telah terdaftar.</p>
    <div class="welcome-actions">
      <a class="btn btn-gold" href="tambah_koleksi.php"><?= icon('plus', 17) ?> Tambah Koleksi</a>
      <a class="btn btn-ghost" href="katalog.php"><?= icon('search', 17) ?> Telusuri Katalog</a>
    </div>
  </div>
  <div class="welcome-art" aria-hidden="true">
    <div class="book-stack">
      <span class="book book-a"></span>
      <span class="book book-b"></span>
      <span class="book book-c"></span>
      <span class="book book-d"></span>
    </div>
    <div class="welcome-seal">
      <strong><?= number_format($totalKoleksi, 0, ',', '.') ?></strong>
      <span>koleksi terdata</span>
    </div>
  </div>
</section>

<section class="stat-grid">
  <article class="stat-card">
    <span class="stat-icon stat-icon-green"><?= icon('book', 22) ?></span>
    <div class="stat-copy"><span>Total Koleksi</span><strong><?= number_format($totalKoleksi, 0, ',', '.') ?></strong></div>
    <span class="stat-trend">+3 bulan ini</span>
  </article>
  <article class="stat-card">
    <span class="stat-icon stat-icon-gold"><?= icon('grid', 22) ?></span>
    <div class="stat-copy"><span>Kategori</span><strong><?= $totalKategori ?></strong></div>
    <span class="stat-trend">Terklasifikasi</span>
  </article>
  <article class="stat-card">
    <span class="stat-icon stat-icon-blue"><?= icon('loan', 22) ?></span>
    <div class="stat-copy"><span>Sedang Dipinjam</span><strong><?= $totalDipinjam ?></strong></div>
    <span class="stat-trend" <?= $totalTerlambat > 0 ? 'style="color:#a6402f;"' : '' ?>><?= $totalTerlambat ?> terlambat</span>
  </article>
</section>

<div class="dashboard-grid">
  <section class="card">
    <div class="card-head">
      <div>
        <h3>Koleksi Terbaru</h3>
        <p>Entri terakhir yang masuk ke katalog digital.</p>
      </div>
      <a class="link-arrow" href="katalog.php">Lihat semua <?= icon('arrow', 15) ?></a>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>No. Inventaris</th>
            <th>Judul Koleksi</th>
            <th>Kategori</th>
            <th>Tahun</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($recent)): ?>
            <tr>
              <td><span class="inv-code"><?= e($row['nomor_inventaris']) ?></span></td>
              <td>
                <div class="title-cell">
                  <span class="mini-cover"><?= e(strtoupper(substr($row['judul_koleksi'], 0, 1))) ?></span>
                  <strong><?= e($row['judul_koleksi']) ?></strong>
                </div>
              </td>
              <td><span class="badge badge-soft"><?= e($row['nama_kategori']) ?></span></td>
              <td><?= e($row['tahun_perolehan']) ?></td>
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

  <aside class="card side-card">
    <div class="card-head">
      <div>
        <h3>Komposisi Kategori</h3>
        <p>Sebaran koleksi per jenis.</p>
      </div>
    </div>
    <div class="category-list">
      <?php foreach ($kategoriData as $kat): ?>
        <div class="category-row">
          <div class="category-meta">
            <span><?= e($kat['nama_kategori']) ?></span>
            <strong><?= e($kat['jumlah']) ?></strong>
          </div>
          <div class="progress"><span style="width: <?= max(4, round(((int) $kat['jumlah'] / $maxKategori) * 100)) ?>%"></span></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="side-note">
      <span class="side-note-icon"><?= icon('archive', 17) ?></span>
      <p>Buku referensi dan kamus ditempatkan di rak referensi agar mudah ditemukan.</p>
    </div>
  </aside>
</div>

<section class="quick-grid">
  <a class="quick-card" href="tambah_koleksi.php">
    <span class="quick-icon"><?= icon('plus', 21) ?></span>
    <div><strong>Entri Koleksi Baru</strong><small>Daftarkan buku baru ke katalog</small></div>
    <?= icon('arrow', 17) ?>
  </a>
  <a class="quick-card" href="katalog.php">
    <span class="quick-icon"><?= icon('search', 21) ?></span>
    <div><strong>Pencarian Katalog</strong><small>Temukan koleksi berdasarkan kata kunci</small></div>
    <?= icon('arrow', 17) ?>
  </a>
  <a class="quick-card" href="peminjaman.php">
    <span class="quick-icon"><?= icon('loan', 21) ?></span>
    <div><strong>Pinjam &amp; Kembali</strong><small>Catat transaksi peminjaman buku</small></div>
    <?= icon('arrow', 17) ?>
  </a>
</section>
</div>
<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
