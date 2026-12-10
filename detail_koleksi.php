<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_once __DIR__ . '/partials/icons.php';

$id = trim($_GET['id'] ?? '');
$stmt = mysqli_prepare($conn, "SELECT k.nomor_inventaris, k.judul_koleksi, k.tahun_perolehan, k.deskripsi, k.file_gambar, k.created_at, kat.nama_kategori, CASE WHEN EXISTS (SELECT 1 FROM detail_peminjaman d JOIN peminjaman p ON p.no_tx = d.no_tx_fk WHERE d.nomor_inventaris_fk = k.nomor_inventaris AND p.status = 'dipinjam') THEN 'Dipinjam' ELSE 'Tersedia' END AS status_pinjam
    FROM koleksi k JOIN kategori kat ON k.id_kategori_fk = kat.id_kategori
    WHERE k.nomor_inventaris = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$item) {
    http_response_code(404);
}
$related = null;
if ($item) {
    $stmt2 = mysqli_prepare($conn, "SELECT k.nomor_inventaris, k.judul_koleksi, k.tahun_perolehan, k.file_gambar, kat.nama_kategori
        FROM koleksi k JOIN kategori kat ON k.id_kategori_fk = kat.id_kategori
        WHERE kat.nama_kategori = ? AND k.nomor_inventaris <> ? ORDER BY k.tahun_perolehan DESC LIMIT 4");
    mysqli_stmt_bind_param($stmt2, 'ss', $item['nama_kategori'], $item['nomor_inventaris']);
    mysqli_stmt_execute($stmt2);
    $related = mysqli_stmt_get_result($stmt2);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $item ? e($item['judul_koleksi']) . ' · Perpustakaan SMK Negeri 6 Malang' : 'Koleksi tidak ditemukan · Perpustakaan SMK Negeri 6 Malang' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="public-body">
<header class="pub-nav">
  <div class="pub-nav-inner">
    <a class="brand" href="index.php">
      <div class="brand-mark">G</div>
      <div class="brand-text">
        <strong>Perpustakaan SMK Negeri 6 Malang</strong>
        <span>Perpustakaan Digital</span>
      </div>
    </a>
    <nav class="pub-nav-links">
      <a class="pub-link" href="index.php">Beranda</a>
      <a class="pub-link is-active" href="index.php#katalog">Katalog</a>
      <a class="pub-link" href="index.php#tentang">Tentang</a>
    </nav>
    <a class="btn btn-primary btn-sm" href="login.php"><?= icon('logout', 16) ?> Masuk Petugas</a>
  </div>
</header>

<main class="pub-detail">
  <div class="pub-container">
    <a class="back-link" href="index.php#katalog"><?= icon('arrow', 16) ?> Kembali ke katalog</a>

    <?php if (!$item): ?>
      <section class="empty-state" style="margin-top:24px;">
        <span class="empty-icon"><?= icon('search', 28) ?></span>
        <h3>Koleksi tidak ditemukan</h3>
        <p>Nomor inventaris yang Anda cari tidak ada di katalog.</p>
        <a class="btn btn-primary" href="index.php#katalog">Kembali ke beranda</a>
      </section>
    <?php else: ?>
      <div class="detail-layout">
        <div class="detail-cover">
          <?php if (!empty($item['file_gambar']) && file_exists(__DIR__ . '/uploads/' . $item['file_gambar'])): ?>
            <img src="uploads/<?= e($item['file_gambar']) ?>" alt="Sampul <?= e($item['judul_koleksi']) ?>">
          <?php else: ?>
            <div class="detail-cover-fallback"><span><?= e(strtoupper(substr($item['judul_koleksi'],0,1))) ?></span></div>
          <?php endif; ?>
        </div>
        <div class="detail-info">
          <span class="badge badge-soft"><?= e($item['nama_kategori']) ?></span>
          <h1><?= e($item['judul_koleksi']) ?></h1>
          <p class="detail-desc"><?= e($item['deskripsi'] ?: 'Belum ada deskripsi untuk koleksi ini.') ?></p>
          <dl class="detail-meta">
            <div><dt>Nomor Inventaris</dt><dd><span class="inv-code"><?= e($item['nomor_inventaris']) ?></span></dd></div>
            <div><dt>Tahun Perolehan</dt><dd><?= e($item['tahun_perolehan']) ?></dd></div>
            <div><dt>Kategori</dt><dd><?= e($item['nama_kategori']) ?></dd></div>
            <div><dt>Status</dt><dd><span class="badge <?= $item['status_pinjam'] === 'Dipinjam' ? 'badge-warning' : 'badge-success' ?>"><?= e($item['status_pinjam']) ?></span></dd></div>
          </dl>
        </div>
      </div>

      <?php if ($related && mysqli_num_rows($related) > 0): ?>
        <div class="pub-section-head" style="margin-top:40px;">
          <div>
            <span class="eyebrow">Koleksi Terkait</span>
            <h2>Lainnya di kategori <?= e($item['nama_kategori']) ?></h2>
          </div>
        </div>
        <div class="pub-grid">
          <?php while ($r = mysqli_fetch_assoc($related)): ?>
            <a class="pub-card" href="detail_koleksi.php?id=<?= urlencode($r['nomor_inventaris']) ?>">
              <div class="pub-card-cover">
                <?php if (!empty($r['file_gambar']) && file_exists(__DIR__ . '/uploads/' . $r['file_gambar'])): ?>
                  <img src="uploads/<?= e($r['file_gambar']) ?>" alt="Sampul <?= e($r['judul_koleksi']) ?>">
                <?php else: ?>
                  <div class="pub-card-fallback"><span><?= e(strtoupper(substr($r['judul_koleksi'],0,1))) ?></span></div>
                <?php endif; ?>
              </div>
              <div class="pub-card-body">
                <span class="badge badge-soft"><?= e($r['nama_kategori']) ?></span>
                <h3><?= e($r['judul_koleksi']) ?></h3>
                <p class="pub-card-meta"><span><?= e($r['nomor_inventaris']) ?></span><span><?= e($r['tahun_perolehan']) ?></span></p>
              </div>
            </a>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</main>

<footer class="pub-footer">
  <div class="pub-container pub-footer-inner">
    <div>
      <strong>Perpustakaan SMK Negeri 6 Malang</strong>
      <p>Jl. Ki Ageng Gribig No. 28, Madyopuro, Kedungkandang, Kota Malang, Jawa Timur 65138 &middot; (0341) 722216 &middot; info@smkn6malang.sch.id</p>
    </div>
    <a class="pub-link" href="login.php">Portal Petugas &rarr;</a>
  </div>
</footer>
</body>
</html>
