<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_login();

$user = current_user();
$pageTitle = 'Pinjam Koleksi';
$active = 'peminjaman';

$today = date('Y-m-d');
$defaultDue = date('Y-m-d', strtotime('+7 days'));
$values = [
    'nim_fk' => '',
    'tgl_pinjam' => $today,
    'tgl_jatuh_tempo' => $defaultDue,
];
$selectedBooks = [];
$errors = [];

$anggotaList = mysqli_query($conn, 'SELECT nim, nama FROM anggota ORDER BY nama');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['nim_fk'] = trim($_POST['nim_fk'] ?? '');
    $values['tgl_pinjam'] = trim($_POST['tgl_pinjam'] ?? '');
    $values['tgl_jatuh_tempo'] = trim($_POST['tgl_jatuh_tempo'] ?? '');
    $selectedBooks = array_values(array_unique(array_map('strval', (array) ($_POST['buku'] ?? []))));

    if ($values['nim_fk'] === '') {
        $errors[] = 'Anggota peminjam wajib dipilih.';
    } else {
        $cek = mysqli_prepare($conn, 'SELECT nim FROM anggota WHERE nim = ? LIMIT 1');
        mysqli_stmt_bind_param($cek, 's', $values['nim_fk']);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);
        if (mysqli_stmt_num_rows($cek) === 0) {
            $errors[] = 'Anggota peminjam tidak ditemukan.';
        }
        mysqli_stmt_close($cek);
    }
    if ($values['tgl_pinjam'] === '' || $values['tgl_jatuh_tempo'] === '' || strtotime($values['tgl_jatuh_tempo']) < strtotime($values['tgl_pinjam'])) {
        $errors[] = 'Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam.';
    }
    if (!$selectedBooks) {
        $errors[] = 'Pilih minimal satu koleksi yang akan dipinjam.';
    }

    if (!$errors) {
        mysqli_begin_transaction($conn);
        foreach ($selectedBooks as $inv) {
            $cekBuku = mysqli_prepare($conn, "
                SELECT k.nomor_inventaris FROM koleksi k
                WHERE k.nomor_inventaris = ?
                  AND NOT EXISTS (
                      SELECT 1 FROM detail_peminjaman d
                      JOIN peminjaman p ON p.no_tx = d.no_tx_fk
                      WHERE d.nomor_inventaris_fk = k.nomor_inventaris AND p.status = 'dipinjam'
                  )
                LIMIT 1
            ");
            mysqli_stmt_bind_param($cekBuku, 's', $inv);
            mysqli_stmt_execute($cekBuku);
            mysqli_stmt_store_result($cekBuku);
            if (mysqli_stmt_num_rows($cekBuku) === 0) {
                $errors[] = 'Koleksi ' . $inv . ' tidak tersedia (tidak ditemukan atau sedang dipinjam).';
            }
            mysqli_stmt_close($cekBuku);
        }

        if ($errors) {
            mysqli_rollback($conn);
        } else {
            $stmt = mysqli_prepare($conn, 'INSERT INTO peminjaman (tgl_pinjam, tgl_jatuh_tempo, nim_fk, id_user_fk) VALUES (?, ?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'sssi', $values['tgl_pinjam'], $values['tgl_jatuh_tempo'], $values['nim_fk'], $user['id_user']);
            mysqli_stmt_execute($stmt);
            $noTx = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);

            $detail = mysqli_prepare($conn, 'INSERT INTO detail_peminjaman (no_tx_fk, nomor_inventaris_fk) VALUES (?, ?)');
            foreach ($selectedBooks as $inv) {
                mysqli_stmt_bind_param($detail, 'is', $noTx, $inv);
                mysqli_stmt_execute($detail);
            }
            mysqli_stmt_close($detail);

            mysqli_commit($conn);
            set_flash('success', 'Peminjaman #' . $noTx . ' berhasil dicatat untuk ' . count($selectedBooks) . ' koleksi.');
            header('Location: peminjaman_detail.php?id=' . $noTx);
            exit;
        }
    }
}

// Koleksi yang tersedia (belum dipinjam aktif). Pencarian dilakukan client-side (JS) di dalam form.
$sql = "
    SELECT k.nomor_inventaris, k.judul_koleksi, k.tahun_perolehan, k.file_gambar, kat.nama_kategori
    FROM koleksi k
    JOIN kategori kat ON k.id_kategori_fk = kat.id_kategori
    WHERE NOT EXISTS (
        SELECT 1 FROM detail_peminjaman d
        JOIN peminjaman p ON p.no_tx = d.no_tx_fk
        WHERE d.nomor_inventaris_fk = k.nomor_inventaris AND p.status = 'dipinjam'
    )
    ORDER BY kat.nama_kategori ASC, k.judul_koleksi ASC
";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_execute($stmt);
$books = mysqli_stmt_get_result($stmt);
$bookCount = mysqli_num_rows($books);

require __DIR__ . '/partials/layout_top.php';
?>
<div class="page-intro">
  <div>
    <span class="eyebrow">Transaksi Peminjaman</span>
    <h2>Catat peminjaman koleksi</h2>
    <p>Pilih anggota dan satu atau lebih buku yang tersedia, lalu tentukan tanggal pinjam dan jatuh tempo.</p>
  </div>
  <a class="btn btn-outline" href="peminjaman.php"><?= icon('loan', 17) ?> Daftar Peminjaman</a>
</div>

<?php if ($errors): ?>
  <div class="alert alert-error">
    <span class="alert-icon"><?= icon('alert', 18) ?></span>
    <div>
      <strong>Peminjaman belum dapat disimpan.</strong>
      <ul class="alert-list">
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
<?php endif; ?>

<section class="card form-card">
  <div class="card-head">
    <div>
      <h3>Formulir Peminjaman</h3>
      <p>Kolom bertanda <span class="required">*</span> wajib diisi.</p>
    </div>
    <span class="form-step">Petugas: <?= e($user['nama_lengkap']) ?></span>
  </div>

  <form method="post" class="entry-form">
    <div class="form-grid">
      <label class="field">
        <span class="field-label">Anggota Peminjam <span class="required">*</span></span>
        <span class="select-wrap">
          <select name="nim_fk" required>
            <option value="">Pilih anggota</option>
            <?php mysqli_data_seek($anggotaList, 0); ?>
            <?php while ($row = mysqli_fetch_assoc($anggotaList)): ?>
              <option value="<?= e($row['nim']) ?>" <?= $values['nim_fk'] === $row['nim'] ? 'selected' : '' ?>><?= e($row['nama']) ?> (<?= e($row['nim']) ?>)</option>
            <?php endwhile; ?>
          </select>
        </span>
      </label>

      <label class="field">
        <span class="field-label">Tanggal Jatuh Tempo <span class="required">*</span></span>
        <input type="date" name="tgl_jatuh_tempo" value="<?= e($values['tgl_jatuh_tempo']) ?>" required>
      </label>

      <label class="field">
        <span class="field-label">Tanggal Pinjam <span class="required">*</span></span>
        <input type="date" name="tgl_pinjam" value="<?= e($values['tgl_pinjam']) ?>" required>
      </label>

    </div>

    <div class="field" style="margin-top:16px;">
      <span class="field-label">Koleksi yang Dipinjam <span class="required">*</span></span>
      <div class="book-search">
        <span class="book-search-icon"><?= icon('search', 18) ?></span>
        <input type="search" id="cariKoleksi" placeholder="Cari koleksi (judul, nomor inventaris, kategori, atau tahun)..." autocomplete="off">
      </div>
      <p class="book-search-count" id="bookSearchCount">Menampilkan <?= $bookCount ?> dari <?= $bookCount ?> koleksi tersedia</p>
      <div class="book-picker">
        <?php while ($b = mysqli_fetch_assoc($books)): ?>
          <label class="book-option" data-search="<?= e(strtolower($b['judul_koleksi'] . ' ' . $b['nomor_inventaris'] . ' ' . $b['nama_kategori'] . ' ' . $b['tahun_perolehan'])) ?>">
            <input type="checkbox" name="buku[]" value="<?= e($b['nomor_inventaris']) ?>" <?= in_array($b['nomor_inventaris'], $selectedBooks, true) ? 'checked' : '' ?>>
            <?php if (!empty($b['file_gambar']) && file_exists(__DIR__ . '/uploads/' . $b['file_gambar'])): ?>
              <img src="uploads/<?= e($b['file_gambar']) ?>" alt="">
            <?php else: ?>
              <span class="mini-cover"><?= e(strtoupper(substr($b['judul_koleksi'], 0, 1))) ?></span>
            <?php endif; ?>
            <span class="book-option-text">
              <strong><?= e($b['judul_koleksi']) ?></strong>
              <small><?= e($b['nomor_inventaris']) ?> &middot; <?= e($b['nama_kategori']) ?> &middot; <?= e($b['tahun_perolehan']) ?></small>
            </span>
          </label>
        <?php endwhile; ?>
      </div>
      <p class="book-search-empty" id="bookSearchEmpty" hidden>Tidak ada koleksi yang cocok dengan kata kunci. Coba kata kunci lain.</p>
    </div>

    <div class="form-actions">
      <button class="btn btn-primary" type="submit"><?= icon('save', 17) ?> Simpan Peminjaman</button>
      <a class="form-cancel" href="peminjaman.php">Batal</a>
    </div>
  </form>

</section>

<script>
(function () {
  var input = document.getElementById('cariKoleksi');
  if (!input) return;
  var options = Array.prototype.slice.call(document.querySelectorAll('.book-option'));
  var countEl = document.getElementById('bookSearchCount');
  var emptyEl = document.getElementById('bookSearchEmpty');

  function filterBooks() {
    var q = input.value.trim().toLowerCase();
    var visible = 0;
    options.forEach(function (opt) {
      var hay = (opt.getAttribute('data-search') || '').toLowerCase();
      var show = !q || hay.indexOf(q) !== -1;
      opt.style.display = show ? '' : 'none';
      if (show) visible++;
    });
    if (countEl) countEl.textContent = 'Menampilkan ' + visible + ' dari ' + options.length + ' koleksi tersedia';
    if (emptyEl) emptyEl.hidden = visible !== 0;
  }

  input.addEventListener('input', filterBooks);
  input.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      filterBooks();
    }
  });
  filterBooks();
})();
</script>
<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
