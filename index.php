<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_once __DIR__ . '/partials/icons.php';

$keyword = trim($_GET['q'] ?? '');
$kategoriId = isset($_GET['kategori']) ? (int) $_GET['kategori'] : 0;

$stats = ['koleksi' => 0, 'kategori' => 0, 'fiksi' => 0];
$res = mysqli_query($conn, "SELECT
    (SELECT COUNT(*) FROM koleksi) AS koleksi,
    (SELECT COUNT(*) FROM kategori) AS kategori,
    (SELECT COUNT(*) FROM koleksi k JOIN kategori kat ON k.id_kategori_fk=kat.id_kategori WHERE kat.nama_kategori='Fiksi, Sastra & Pengembangan Diri') AS fiksi");
if ($res) { $stats = mysqli_fetch_assoc($res); }

$kategoriList = mysqli_query($conn, 'SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori');

$sql = "SELECT k.nomor_inventaris, k.judul_koleksi, k.tahun_perolehan, k.deskripsi, k.file_gambar, kat.nama_kategori
        FROM koleksi k JOIN kategori kat ON k.id_kategori_fk = kat.id_kategori
        WHERE (k.judul_koleksi LIKE ? OR k.nomor_inventaris LIKE ?)";
if ($kategoriId > 0) { $sql .= " AND k.id_kategori_fk = ?"; }
$sql .= " ORDER BY k.created_at DESC, k.judul_koleksi ASC LIMIT 24";
$stmt = mysqli_prepare($conn, $sql);
$like = '%' . $keyword . '%';
if ($kategoriId > 0) { mysqli_stmt_bind_param($stmt, 'ssi', $like, $like, $kategoriId); }
else { mysqli_stmt_bind_param($stmt, 'ss', $like, $like); }
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$jumlah = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perpustakaan SMK Negeri 6 Malang</title>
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
      <a class="pub-link is-active" href="index.php">Beranda</a>
      <a class="pub-link" href="#katalog">Katalog</a>
      <a class="pub-link" href="#tentang">Tentang</a>
    </nav>
    <a class="btn btn-primary btn-sm" href="login.php"><?= icon('logout', 16) ?> Masuk Petugas</a>
  </div>
</header>

<section class="pub-hero">
  <div class="pub-hero-inner">
    <div class="pub-hero-copy">
      <span class="eyebrow">Perpustakaan SMK Negeri 6 Malang</span>
      <h1>Temukan koleksi,<br>jelajahi pengetahuan.</h1>
      <p>Portal katalog digital GLAM (Galleries, Libraries, Archives, Museums) Perpustakaan SMK Negeri 6 Malang untuk menelusuri koleksi teknik otomotif dan alat berat, teknologi informasi dan pemrograman, ketenagalistrikan, konstruksi, mata pelajaran umum, fiksi, dan referensi.</p>
      <form class="pub-search" method="get" action="index.php#katalog">
        <span class="search-icon"><?= icon('search', 20) ?></span>
        <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Cari judul koleksi atau nomor inventaris...">
        <button class="btn btn-primary" type="submit">Cari</button>
      </form>
      <div class="pub-hero-meta">
        <span><?= icon('book', 16) ?> <?= number_format((int)$stats['koleksi'],0,',','.') ?> koleksi</span>
        <span><?= icon('grid', 16) ?> <?= (int)$stats['kategori'] ?> kategori</span>
        <span><?= icon('archive', 16) ?> <?= number_format((int)$stats['fiksi'],0,',','.') ?> fiksi &amp; sastra</span>
      </div>
    </div>
    <div class="pub-hero-visual" aria-hidden="true">
      <div class="pub-hero-card">
        <div class="pub-hero-card-top">
          <span class="pub-badge">Koleksi Unggulan</span>
          <span class="pub-badge pub-badge-soft">SMKN 6 Malang</span>
        </div>
        <div class="pub-hero-stack">
          <div class="pub-stack-item"><span class="pub-stack-cover">P</span><div><strong>Pemrograman Web dan Perangkat Bergerak SMK/MAK Kelas XI</strong><small>Teknologi Informasi &amp; Pemrograman &middot; 2021</small></div></div>
          <div class="pub-stack-item"><span class="pub-stack-cover pub-stack-cover-gold">L</span><div><strong>Laskar Pelangi</strong><small>Fiksi, Sastra &amp; Pengembangan Diri &middot; 2005</small></div></div>
          <div class="pub-stack-item"><span class="pub-stack-cover pub-stack-cover-sage">T</span><div><strong>Teknik Instalasi Listrik</strong><small>Ketenagalistrikan &amp; Elektronika &middot; 2024</small></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="pub-section" id="katalog">
  <div class="pub-container">
    <div class="pub-section-head">
      <div>
        <span class="eyebrow">Katalog Koleksi</span>
        <h2>Jelajahi koleksi perpustakaan</h2>
        <p>Telusuri berdasarkan judul, nomor inventaris, atau kategori koleksi.</p>
      </div>
      <div class="pub-result-count"><strong><?= $jumlah ?></strong> koleksi</div>
    </div>

    <div class="filter-row pub-filter-row">
      <span class="filter-label"><?= icon('filter', 15) ?> Kategori:</span>
      <a class="chip <?= $kategoriId === 0 ? 'is-active' : '' ?>" href="index.php<?= $keyword !== '' ? '?q='.urlencode($keyword) : '' ?>#katalog">Semua</a>
      <?php mysqli_data_seek($kategoriList, 0); while ($kat = mysqli_fetch_assoc($kategoriList)):
        $params = ['kategori' => $kat['id_kategori']]; if ($keyword !== '') $params['q'] = $keyword; ?>
        <a class="chip <?= $kategoriId === (int)$kat['id_kategori'] ? 'is-active' : '' ?>" href="index.php?<?= http_build_query($params) ?>#katalog"><?= e($kat['nama_kategori']) ?></a>
      <?php endwhile; ?>
    </div>

    <?php if ($jumlah === 0): ?>
      <section class="empty-state">
        <span class="empty-icon"><?= icon('search', 28) ?></span>
        <h3>Tidak ada koleksi yang cocok</h3>
        <p>Coba kata kunci lain atau pilih kategori berbeda.</p>
        <a class="btn btn-primary" href="index.php#katalog">Tampilkan semua koleksi</a>
      </section>
    <?php else: ?>
      <div class="pub-grid">
        <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
          <a class="pub-card" href="detail_koleksi.php?id=<?= urlencode($row['nomor_inventaris']) ?>">
            <div class="pub-card-cover">
              <?php if (!empty($row['file_gambar']) && file_exists(__DIR__ . '/uploads/' . $row['file_gambar'])): ?>
                <img src="uploads/<?= e($row['file_gambar']) ?>" alt="Sampul <?= e($row['judul_koleksi']) ?>">
              <?php else: ?>
                <div class="pub-card-fallback"><span><?= e(strtoupper(substr($row['judul_koleksi'],0,1))) ?></span></div>
              <?php endif; ?>
            </div>
            <div class="pub-card-body">
              <span class="badge badge-soft"><?= e($row['nama_kategori']) ?></span>
              <h3><?= e($row['judul_koleksi']) ?></h3>
              <p class="pub-card-meta"><span><?= e($row['nomor_inventaris']) ?></span><span><?= e($row['tahun_perolehan']) ?></span></p>
            </div>
          </a>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="pub-about" id="tentang">
  <div class="pub-container pub-about-inner">
    <div>
      <span class="eyebrow">Tentang Perpustakaan SMK Negeri 6 Malang</span>
      <h2>Satu katalog untuk warisan koleksi sekolah.</h2>
      <p>SMK Negeri 6 Malang (NPSN 20533818) didirikan pada 5 Agustus 2002 sebagai hasil alih fungsi Balai Latihan Pendidikan, kini menjadi SMK Pusat Keunggulan terakreditasi A dengan 10 kompetensi keahlian: RPL, TKJ, SIJA, TPM, TAB, TKR, Ototronik, TITL, DPIB, dan KJIJ. GLAM adalah singkatan dari Galleries, Libraries, Archives, and Museums. Sistem ini membantu perpustakaan sekolah mendigitalisasi katalog koleksi agar mudah ditelusuri oleh siswa, guru, dan peneliti.</p>
    </div>
    <div class="pub-about-cards">
      <div class="pub-about-card"><span class="stat-icon stat-icon-green"><?= icon('book', 20) ?></span><div><strong>Terstruktur</strong><small>Data koleksi tersimpan rapi dalam basis data relasional.</small></div></div>
      <div class="pub-about-card"><span class="stat-icon stat-icon-gold"><?= icon('search', 20) ?></span><div><strong>Mudah Ditelusuri</strong><small>Pencarian judul dan filter kategori dalam hitungan detik.</small></div></div>
      <div class="pub-about-card"><span class="stat-icon stat-icon-sage"><?= icon('archive', 20) ?></span><div><strong>Terpelihara</strong><small>Koleksi referensi dan kamus tercatat dengan aman.</small></div></div>
    </div>
  </div>
</section>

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
