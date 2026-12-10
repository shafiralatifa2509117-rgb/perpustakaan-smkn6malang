<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/service/database.php';

if (current_user()) {
    header('Location: dashboard.php');
    exit;
}

$loginStats = ['koleksi' => 0, 'kategori' => 0, 'anggota' => 0];
$statResult = mysqli_query($conn, '
    SELECT
        (SELECT COUNT(*) FROM koleksi) AS koleksi,
        (SELECT COUNT(*) FROM kategori) AS kategori,
        (SELECT COUNT(*) FROM anggota) AS anggota
');
if ($statResult) {
    $loginStats = mysqli_fetch_assoc($statResult);
}

$error = take_flash('error');
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT id_user, username, password_hash, nama_lengkap, role FROM users WHERE username = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id_user' => $user['id_user'],
                'username' => $user['username'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role' => $user['role'],
            ];
            set_flash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '.');
            header('Location: dashboard.php');
            exit;
        }

        $error = 'Akun tidak cocok. Periksa kembali username dan password Anda.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk &middot; Perpustakaan SMK Negeri 6 Malang</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
<div class="login-shell">
  <section class="login-visual">
    <div class="login-visual-inner">
      <div class="brand brand-light">
        <div class="brand-mark">G</div>
        <div class="brand-text">
          <strong>Perpustakaan SMK Negeri 6 Malang</strong>
          <span>Galleries &middot; Libraries<br>Archives &middot; Museums</span>
        </div>
      </div>

      <div class="login-copy">
        <span class="login-kicker">Perpustakaan Digital</span>
        <h1>Merawat koleksi,<br>membuka pengetahuan.</h1>
        <p>Satu pintu untuk mengelola katalog buku teknik, fiksi, dan referensi Perpustakaan SMK Negeri 6 Malang.</p>
      </div>

      <div class="login-stats">
        <div><strong><?= number_format((int) $loginStats['koleksi'], 0, ',', '.') ?></strong><span>Koleksi</span></div>
        <div><strong><?= number_format((int) $loginStats['kategori'], 0, ',', '.') ?></strong><span>Kategori</span></div>
        <div><strong><?= number_format((int) $loginStats['anggota'], 0, ',', '.') ?></strong><span>Anggota</span></div>
      </div>

      <div class="login-quote">
        <span class="quote-mark">&ldquo;</span>
        <p>Perpustakaan adalah jantung sekolah: tempat pengetahuan dirawat dan diteruskan.</p>
      </div>
    </div>
    <div class="login-orbit login-orbit-one"></div>
    <div class="login-orbit login-orbit-two"></div>
  </section>

  <section class="login-panel">
    <div class="login-card">
      <div class="login-heading">
        <span class="eyebrow">Portal Petugas</span>
        <h2>Masuk ke Sistem</h2>
        <p>Gunakan akun petugas atau admin perpustakaan untuk melanjutkan.</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-error login-alert">
          <span class="alert-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg>
          </span>
          <div><strong><?= str_contains($error, 'Silakan login') ? 'Akses dibatasi.' : 'Login gagal.' ?></strong> <?= e($error) ?></div>
        </div>
      <?php endif; ?>

      <form method="post" class="login-form" autocomplete="off">
        <label class="field">
          <span class="field-label">Username</span>
          <span class="field-control">
            <span class="field-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
            <input type="text" name="username" id="username" value="<?= e($username) ?>" placeholder="Masukkan username" required autofocus>
          </span>
        </label>

        <label class="field">
          <span class="field-label">Password</span>
          <span class="field-control">
            <span class="field-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </span>
            <input type="password" name="password" id="password" placeholder="Masukkan password" required>
          </span>
        </label>

        <div class="login-options">
          <label class="check"><input type="checkbox" name="remember"> <span>Ingat perangkat ini</span></label>
          <a href="#">Lupa password?</a>
        </div>

        <button class="btn btn-primary btn-login" type="submit">
          <span>Masuk ke Dashboard</span>
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </button>
      </form>

      <div class="login-hint">
        <span class="login-hint-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
        </span>
        <p>Akun demo: <strong>admin</strong> / <strong>rahasia</strong>. Hubungi petugas TI sekolah apabila akun Anda belum aktif.</p>
      </div>

      <p class="login-foot">Perpustakaan SMK Negeri 6 Malang &middot; Jl. Ki Ageng Gribig No. 28, Madyopuro, Kedungkandang, Kota Malang &middot; (0341) 722216</p>
    </div>
  </section>
</div>
</body>
</html>
