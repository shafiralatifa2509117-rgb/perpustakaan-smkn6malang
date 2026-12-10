<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';
require_login();

$user = current_user();
$pageTitle = 'Ubah Koleksi';
$active = 'katalog';

$originalId = trim($_POST['id'] ?? $_GET['id'] ?? '');

$stmt = mysqli_prepare($conn, '
    SELECT k.nomor_inventaris, k.judul_koleksi, k.tahun_perolehan, k.deskripsi,
           k.file_gambar, k.id_kategori_fk
    FROM koleksi k
    WHERE k.nomor_inventaris = ?
    LIMIT 1
');
mysqli_stmt_bind_param($stmt, 's', $originalId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$koleksi = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$koleksi) {
    set_flash('error', 'Koleksi yang dimaksud tidak ditemukan.');
    header('Location: katalog.php');
    exit;
}

$errors = [];
$values = [
    'nomor_inventaris' => $koleksi['nomor_inventaris'],
    'judul_koleksi' => $koleksi['judul_koleksi'],
    'id_kategori_fk' => (string) $koleksi['id_kategori_fk'],
    'tahun_perolehan' => (string) $koleksi['tahun_perolehan'],
    'deskripsi' => $koleksi['deskripsi'] ?? '',
];
$fileGambar = $koleksi['file_gambar'];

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

    // Nomor inventaris boleh tetap, tetapi tidak boleh bentrok dengan koleksi lain.
    if ($values['nomor_inventaris'] !== '' && $values['nomor_inventaris'] !== $originalId) {
        $cek = mysqli_prepare($conn, 'SELECT nomor_inventaris FROM koleksi WHERE nomor_inventaris = ? LIMIT 1');
        mysqli_stmt_bind_param($cek, 's', $values['nomor_inventaris']);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);
        if (mysqli_stmt_num_rows($cek) > 0) {
            $errors[] = 'Nomor inventaris tersebut sudah terdaftar.';
        }
        mysqli_stmt_close($cek);
    }

    $newFileName = null;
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
                $newFileName = 'koleksi_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
                if (!move_uploaded_file($_FILES['file_gambar']['tmp_name'], __DIR__ . '/uploads/' . $newFileName)) {
                    $errors[] = 'Berkas gambar tidak dapat disimpan.';
                    $newFileName = null;
                }
            }
        }
    }

    if (!$errors) {
        $fileName = $newFileName ?? $fileGambar;
        $tahun = (int) $values['tahun_perolehan'];
        $kategoriId = (int) $values['id_kategori_fk'];

        $stmt = mysqli_prepare($conn, '
            UPDATE koleksi
            SET nomor_inventaris = ?, judul_koleksi = ?, tahun_perolehan = ?,
                deskripsi = ?, file_gambar = ?, id_kategori_fk = ?
            WHERE nomor_inventaris = ?
        ');
        mysqli_stmt_bind_param($stmt, 'ssissis', $values['nomor_inventaris'], $values['judul_koleksi'],
            $tahun, $values['deskripsi'], $fileName, $kategoriId, $originalId);

        if (mysqli_stmt_execute($stmt)) {
            if ($newFileName && $fileGambar && file_exists(__DIR__ . '/uploads/' . $fileGambar)) {
                unlink(__DIR__ . '/uploads/' . $fileGambar);
            }
            set_flash('success', 'Data koleksi "' . $values['judul_koleksi'] . '" berhasil diperbarui.');
            header('Location: katalog.php');
            exit;
        }

        $errors[] = 'Data gagal diperbarui: ' . mysqli_error($conn);
        if ($newFileName && file_exists(__DIR__ . '/uploads/' . $newFileName)) {
            unlink(__DIR__ . '/uploads/' . $newFileName);
        }
    }
}

require __DIR__ . '/partials/layout_top.php';
?>
<div class="page-intro">
  <div>
    <span class="eyebrow">Perubahan Katalog</span>
    <h2>Ubah data koleksi</h2>
    <p>Perbarui data koleksi tanpa mengubah nomor inventaris bila tidak diperlukan.</p>
  </div>
  <a class="btn btn-outline" href="katalog.php"><?= icon('book', 17) ?> Kembali ke Katalog</a>
</div>

<?php if ($errors): ?>
  <div class="alert alert-error">
    <span class="alert-icon"><?= icon('alert', 18) ?></span>
    <div>
      <strong>Perubahan belum dapat disimpan.</strong>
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
        <h3>Formulir Ubah Koleksi</h3>
        <p>Kolom bertanda <span class="required">*</span> wajib diisi.</p>
      </div>
      <span class="form-step">Nomor: <?= e($originalId) ?></span>
    </div>

    <form method="post" enctype="multipart/form-data" class="entry-form">
      <input type="hidden" name="id" value="<?= e($originalId) ?>">
      <div class="form-grid">
        <label class="field">
          <span class="field-label">Nomor Inventaris <span class="required">*</span></span>
          <input type="text" name="nomor_inventaris" value="<?= e($values['nomor_inventaris']) ?>" placeholder="Contoh: INV-051" maxlength="20" required>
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
          <span class="field-label">Ganti Gambar <span class="optional">(opsional)</span></span>
          <span class="file-control">
            <input type="file" name="file_gambar" accept="image/jpeg,image/png,image/webp">
            <span class="file-hint"><?= icon('image', 15) ?> Kosongkan jika gambar tidak diubah</span>
          </span>
        </label>

        <label class="field field-span-2">
          <span class="field-label">Deskripsi Singkat <span class="optional">(opsional)</span></span>
          <textarea name="deskripsi" rows="4" placeholder="Catatan kondisi, asal perolehan, atau ringkasan isi koleksi..."><?= e($values['deskripsi']) ?></textarea>
        </label>
      </div>

      <div class="form-actions">
        <button class="btn btn-primary" type="submit"><?= icon('save', 17) ?> Simpan Perubahan</button>
        <a class="form-cancel" href="katalog.php">Batal</a>
      </div>
    </form>
  </section>

  <aside class="form-aside">
    <div class="card tip-card">
      <span class="tip-icon"><?= icon('edit', 20) ?></span>
      <h3>Panduan singkat</h3>
      <ol>
        <li>Nomor inventaris hanya diubah bila memang diperlukan.</li>
        <li>Nomor baru tidak boleh sama dengan koleksi lain.</li>
        <li>Gambar lama akan diganti bila Anda mengunggah gambar baru.</li>
      </ol>
    </div>
    <div class="card aside-meta">
      <span class="aside-label">Sampul saat ini</span>
      <?php if ($fileGambar && file_exists(__DIR__ . '/uploads/' . $fileGambar)): ?>
        <img class="edit-preview" src="uploads/<?= e($fileGambar) ?>" alt="Sampul <?= e($values['judul_koleksi']) ?>">
      <?php else: ?>
        <p class="aside-empty">Belum ada gambar untuk koleksi ini.</p>
      <?php endif; ?>
      <div class="aside-line"><span>Ditambahkan</span><strong><?= e($koleksi['nomor_inventaris']) ?></strong></div>
    </div>
  </aside>
</div>
<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
