<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/icons.php';

$user = current_user();
$pageTitle = $pageTitle ?? 'Dashboard';
$active = $active ?? 'dashboard';
$flashSuccess = take_flash('success');
$flashError = take_flash('error');

$menu = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => 'dashboard.php', 'icon' => 'dashboard'],
    ['key' => 'katalog', 'label' => 'Katalog Koleksi', 'href' => 'katalog.php', 'icon' => 'book'],
    ['key' => 'peminjaman', 'label' => 'Peminjaman', 'href' => 'peminjaman.php', 'icon' => 'loan'],
    ['key' => 'tambah', 'label' => 'Tambah Koleksi', 'href' => 'tambah_koleksi.php', 'icon' => 'plus'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> &middot; Perpustakaan SMK Negeri 6 Malang</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-mark">G</div>
      <div class="brand-text">
        <strong>Perpustakaan SMK Negeri 6 Malang</strong>
        <span>Perpustakaan Digital</span>
      </div>
    </div>

    <div class="library-chip">
      <span class="library-chip-label">NPSN Sekolah</span>
      <strong>20533818</strong>
    </div>

    <nav class="nav">
      <span class="nav-caption">Menu Utama</span>
      <?php foreach ($menu as $item): ?>
        <a class="nav-item <?= $active === $item['key'] ? 'is-active' : '' ?>" href="<?= $item['href'] ?>">
          <span class="nav-icon"><?= icon($item['icon'], 19) ?></span>
          <span><?= $item['label'] ?></span>
          <?php if ($active === $item['key']): ?><span class="nav-dot"></span><?php endif; ?>
        </a>
      <?php endforeach; ?>

      <span class="nav-caption nav-caption-spaced">Sistem</span>
      <a class="nav-item" href="#"><span class="nav-icon"><?= icon('settings', 19) ?></span><span>Pengaturan</span></a>
    </nav>

    <div class="sidebar-foot">
      <div class="sidebar-note">
        <span class="sidebar-note-icon"><?= icon('archive', 17) ?></span>
        <div>
          <strong>Arsip Terpelihara</strong>
          <small>Katalog terintegrasi &amp; aman</small>
        </div>
      </div>
      <span class="version">Versi 1.0 &middot; 2026</span>
    </div>
  </aside>

  <div class="main">
    <header class="topbar">
      <div class="topbar-title">
        <span class="eyebrow">Perpustakaan SMK Negeri 6 Malang</span>
        <h1><?= e($pageTitle) ?></h1>
      </div>
      <div class="topbar-actions">
        <div class="topbar-date"><?= icon('clock', 16) ?><span><?= date('d M Y') ?></span></div>
        <a class="topbar-user" href="logout.php" title="Keluar">
          <span class="avatar"><?= e(strtoupper(substr($user['nama_lengkap'] ?? 'SA', 0, 2))) ?></span>
          <span class="user-meta">
            <strong><?= e($user['nama_lengkap'] ?? 'Administrator') ?></strong>
            <small><?= e(ucfirst($user['role'] ?? 'admin')) ?></small>
          </span>
          <span class="logout-icon"><?= icon('logout', 17) ?></span>
        </a>
      </div>
    </header>

    <main class="content">
      <?php if ($flashSuccess): ?>
        <div class="alert alert-success">
          <span class="alert-icon"><?= icon('check', 18) ?></span>
          <div><strong>Berhasil.</strong> <?= e($flashSuccess) ?></div>
        </div>
      <?php endif; ?>
      <?php if ($flashError): ?>
        <div class="alert alert-error">
          <span class="alert-icon"><?= icon('alert', 18) ?></span>
          <div><strong>Perhatian.</strong> <?= e($flashError) ?></div>
        </div>
      <?php endif; ?>
