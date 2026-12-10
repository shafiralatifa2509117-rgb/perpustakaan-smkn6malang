<?php
require_once __DIR__ . '/auth.php';

$_SESSION = [];
session_destroy();
session_start();
set_flash('success', 'Anda telah keluar dari sistem dengan aman.');
header('Location: login.php');
exit;
