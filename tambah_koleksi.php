<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_login();

$user = current_user();
$pageTitle = 'Tambah Koleksi';
$active = 'tambah';

$errors = [];
$values = [
    'nomor_inventaris' => '',
    'judul_koleksi' => '',
    'id_kategori_fk' => '',
    'tahun_perolehan' => '',
    'deskripsi' => '',
];

$kategoriList = mysqli_query($conn, 'SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $default) {
        $values[$key] = trim($_POST[$key] ?? '');
    }

    if ($values['nomor_inventaris'] === '') {
        $errors[] = 'Nomor inventaris wajib diisi.';
    }
    if (mb_strlen($values['judul_koleksi']) < 3) {
        $errors[] = 'Judul koleksi minimal 3 karakter.';
    }
    if ($values['id_kategori_fk'] === '') {
        $errors[] = 'Kategori wajib dipilih.';
    }
    if (!ctype_digit($values['tahun_perolehan']) || (int) $values['tahun_perolehan'] < 1900 || (int) $values['tahun_perolehan'] > 2100) {
        $errors[] = 'Tahun perolehan harus berupa angka antara 1900 dan 2100.';
    }

    // Periksa duplikasi nomor inventaris.
    if ($values['nomor_inventaris'] !== '') {
        $cek = mysqli_prepare($conn, 'SELECT nomor_inventaris FROM koleksi WHERE nomor_inventaris = ? LIMIT 1');
        mysqli_stmt_bind_param($cek, 's', $values['nomor_inventaris']);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);
        if (mysqli_stmt_num_rows($cek) > 0) {
            $errors[] = 'Nomor inventaris tersebut sudah terdaftar.';
        }
        mysqli_stmt_close($cek);
    }

    $fileName = null;
    if (!empty($_FILES['file_gambar']['name'])) {
        if ($_FILES['file_gambar']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Berkas gambar gagal diunggah.';
        } else {
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $mime = mime_content_type($_FILES['file_gambar']['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Format berkas harus JPG, PNG, atau WEBP.';
            } elseif ($_FILES['file_gambar']['size'] > 2 * 1024 * 1024) {
                $errors[] = 'Ukuran berkas maksimal 2 MB.';
            } else {
                $fileName = 'koleksi_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
                if (!move_uploaded_file($_FILES['file_gambar']['tmp_name'], __DIR__ . '/uploads/' . $fileName)) {
                    $errors[] = 'Berkas gambar tidak dapat disimpan.';
                    $fileName = null;
                }
            }
        }
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, '
            INSERT INTO koleksi (nomor_inventaris, judul_koleksi, tahun_perolehan, deskripsi, file_gambar, id_kategori_fk)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        $tahun = (int) $values['tahun_perolehan'];
        $kategoriId = (int) $values['id_kategori_fk'];
        mysqli_stmt_bind_param($stmt, 'ssissi', $values['nomor_inventaris'], $values['judul_koleksi'], $tahun, $values['deskripsi'], $fileName, $kategoriId);

        if (mysqli_stmt_execute($stmt)) {
            set_flash('success', 'Data koleksi "' . $values['judul_koleksi'] . '" berhasil disimpan ke katalog.');
            header('Location: tambah_koleksi.php');
            exit;
        }
        $errors[] = 'Data gagal disimpan: ' . mysqli_error($conn);
    }
}

$latest = mysqli_query($conn, "
    SELECT k.nomor_inventaris, k.judul_koleksi, k.tahun_perolehan, k.file_gambar, kat.nama_kategori
    FROM koleksi k
    JOIN kategori kat ON k.id_kategori_fk = kat.id_kategori
    ORDER BY k.created_at DESC, k.nomor_inventaris DESC
    LIMIT 5
");

require __DIR__ . '/partials/layout_top.php';
?>
<div class="page-intro">
  <div>
    <span class="eyebrow">Entri Katalog</span>
    <h2>Tambahkan koleksi baru</h2>
    <p>Lengkapi data koleksi dengan teliti agar katalog tetap konsisten dan mudah ditelusuri.</p>
  </div>
  <a class="btn btn-outline" href="katalog.php"><?= icon('book', 17) ?> Buka Katalog</a>
</div>

<?php if ($errors): ?>
  <div class="alert alert-error">
    <span class="alert-icon"><?= icon('alert', 18) ?></span>
    <div>
      <strong>Data belum dapat disimpan.</strong>
      <ul class="alert-list">
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
<?php endif; ?>

<div class="form-layout">
  <section class="card form-card">
    <div class="card-head">
      <div>
        <h3>Formulir Data Koleksi</h3>
        <p>Kolom bertanda <span class="required">*</span> wajib diisi.</p>
      </div>
      <span class="form-step">Langkah 2 dari 2</span>
    </div>

    <form method="post" enctype="multipart/form-data" class="entry-form">
      <div class="form-grid">
        <label class="field">
          <span class="field-label">Nomor Inventaris <span class="required">*</span></span>
          <input type="text" name="nomor_inventaris" value="<?= e($values['nomor_inventaris']) ?>" placeholder="Contoh: INV-051" required>
        </label>

        <label class="field">
          <span class="field-label">Tahun Perolehan <span class="required">*</span></span>
          <input type="number" name="tahun_perolehan" value="<?= e($values['tahun_perolehan']) ?>" placeholder="Contoh: 2026" min="1900" max="2100" required>
        </label>

        <label class="field field-span-2">
          <span class="field-label">Judul Koleksi <span class="required">*</span></span>
          <input type="text" name="judul_koleksi" value="<?= e($values['judul_koleksi']) ?>" placeholder="Contoh: Teknik Instalasi Listrik" maxlength="150" required>
        </label>

        <label class="field">
          <span class="field-label">Kategori <span class="required">*</span></span>
          <span class="select-wrap">
            <select name="id_kategori_fk" required>
              <option value="">Pilih kategori</option>
              <?php mysqli_data_seek($kategoriList, 0); ?>
              <?php while ($kat = mysqli_fetch_assoc($kategoriList)): ?>
                <option value="<?= $kat['id_kategori'] ?>" <?= (string) $values['id_kategori_fk'] === (string) $kat['id_kategori'] ? 'selected' : '' ?>><?= e($kat['nama_kategori']) ?></option>
              <?php endwhile; ?>
            </select>
          </span>
        </label>

        <label class="field">
          <span class="field-label">Berkas Gambar <span class="optional">(opsional)</span></span>
          <span class="file-control">
            <input type="file" name="file_gambar" accept="image/jpeg,image/png,image/webp">
            <span class="file-hint"><?= icon('image', 15) ?> JPG, PNG, atau WEBP &middot; maks. 2 MB</span>
          </span>
        </label>

        <label class="field field-span-2">
          <span class="field-label">Deskripsi Singkat <span class="optional">(opsional)</span></span>
          <textarea name="deskripsi" rows="4" placeholder="Catatan kondisi, asal perolehan, atau ringkasan isi koleksi..."><?= e($values['deskripsi']) ?></textarea>
        </label>
      </div>

      <div class="form-actions">
        <button class="btn btn-primary" type="submit"><?= icon('save', 17) ?> Simpan Koleksi</button>
        <button class="btn btn-outline" type="reset">Bersihkan</button>
        <a class="form-cancel" href="dashboard.php">Kembali ke dashboard</a>
      </div>
    </form>
  </section>

  <aside class="form-aside">
    <div class="card tip-card">
      <span class="tip-icon"><?= icon('book', 20) ?></span>
      <h3>Panduan singkat</h3>
      <ol>
        <li>Pastikan nomor inventaris belum pernah dipakai.</li>
        <li>Pilih kategori yang paling sesuai agar pencarian akurat.</li>
        <li>Unggah foto sampul atau halaman identitas bila tersedia.</li>
        <li>Periksa kembali data sebelum menekan Simpan.</li>
      </ol>
    </div>
    <div class="card aside-meta">
      <span class="aside-label">Petugas aktif</span>
      <div class="aside-user">
        <span class="avatar avatar-sm"><?= e(strtoupper(substr($user['nama_lengkap'], 0, 2))) ?></span>
        <div><strong><?= e($user['nama_lengkap']) ?></strong><small><?= e(ucfirst($user['role'])) ?> &middot; Perpustakaan</small></div>
      </div>
      <div class="aside-line"><span>Tanggal entri</span><strong><?= date('d/m/Y') ?></strong></div>
      <div class="aside-line"><span>Status katalog</span><strong class="text-green">Aktif</strong></div>
    </div>
  </aside>
</div>

<section class="card table-card">
  <div class="card-head">
    <div>
      <h3>Entri Terakhir</h3>
      <p>Lima koleksi yang paling baru ditambahkan.</p>
    </div>
    <a class="link-arrow" href="katalog.php">Lihat katalog <?= icon('arrow', 15) ?></a>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>No. Inventaris</th><th>Judul Koleksi</th><th>Kategori</th><th>Tahun</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($latest)): ?>
          <tr>
            <td><span class="inv-code"><?= e($row['nomor_inventaris']) ?></span></td>
            <td>
              <div class="title-cell">
                <?php if (!empty($row['file_gambar']) && file_exists(__DIR__ . '/uploads/' . $row['file_gambar'])): ?>
                  <img class="mini-cover mini-cover-img" src="uploads/<?= e($row['file_gambar']) ?>" alt="">
                <?php else: ?>
                  <span class="mini-cover"><?= e(strtoupper(substr($row['judul_koleksi'], 0, 1))) ?></span>
                <?php endif; ?>
                <strong><?= e($row['judul_koleksi']) ?></strong>
              </div>
            </td>
            <td><span class="badge badge-soft"><?= e($row['nama_kategori']) ?></span></td>
            <td><?= e($row['tahun_perolehan']) ?></td>
            <td><span class="badge badge-success">Terdaftar</span></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
