<?php
require_once 'auth.php';
cek_login();

$page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? 'kasir';
$nama_user = $_SESSION['nama_lengkap'] ?? 'Pengguna';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Kopi Senja</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background-color: #f4f4f5; color: #18181b; }

        .navbar { background-color: #000000; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .nav-left { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
        .navbar .brand-wrap { display: flex; align-items: center; gap: 10px; margin-right: 10px; text-decoration: none; }
        .navbar .nav-logo { width: 32px; height: 32px; object-fit: contain; background: #fff; border-radius: 5px; padding: 2px; }
        .navbar .brand { color: #fff; font-weight: bold; font-size: 18px; }
        .navbar a.nav-link { color: #d4d4d8; text-decoration: none; padding: 8px 14px; border-radius: 5px; font-size: 14px; }
        .navbar a.nav-link:hover { color: #fff; background: #27272a; }
        .navbar a.nav-link.active { background-color: #3f3f46; color: #fff; font-weight: bold; }

        .nav-right { display: flex; align-items: center; gap: 10px; color: #e4e4e7; font-size: 13px; flex-wrap: wrap; }
        .role-badge { background: #3f3f46; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .btn-logout { background: #dc2626; color: #fff; padding: 6px 11px; border-radius: 5px; text-decoration: none; font-size: 13px; }

        .container { max-width: 1000px; margin: 30px auto; padding: 0 15px; }
        .card { background: #fff; border: 1px solid #e4e4e7; border-radius: 8px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 10px; flex-wrap: wrap; }
        .card-header h2 { margin: 0; font-size: 20px; color: #000000; }

        .filter-box { background: #f1f5f9; padding: 15px; border-radius: 6px; margin-bottom: 20px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        input[type="text"], input[type="number"], input[type="file"], select { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px; background: #fff; }

        .btn { padding: 8px 14px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
        .btn-dark { background: #000000; color: #fff; }
        .btn-primary { background: #27272a; color: #fff; }
        .btn-warning { background: #d97706; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-light { background: #e4e4e7; color: #000000; border: 1px solid #cbd5e1; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #000000; color: #fff; text-align: left; padding: 12px; font-size: 14px; }
        td { padding: 12px; border-bottom: 1px solid #e4e4e7; font-size: 14px; vertical-align: middle; }
        tr.total-row { background-color: #e4e4e7; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .alert { padding: 12px 15px; border-radius: 5px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }

        @media print {
            .navbar, .no-print { display: none !important; }
            body { background: #fff; }
            .container { margin: 0; max-width: 100%; padding: 0; }
            .card { border: none; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="nav-left">
        <a href="index.php" class="brand-wrap">
            <img src="logo-kopi.png" alt="Logo Kopi Senja" class="nav-logo" onerror="this.style.display='none'">
            <span class="brand">Kedai Kopi Senja</span>
        </a>
        <a href="index.php" class="nav-link <?= $page == 'index.php' ? 'active' : '' ?>">Kasir</a>

        <?php if (in_array($role, ['admin', 'owner'], true)): ?>
            <a href="menu.php" class="nav-link <?= $page == 'menu.php' ? 'active' : '' ?>">Manajemen Menu</a>
        <?php endif; ?>

        <a href="riwayat.php" class="nav-link <?= ($page == 'riwayat.php' || $page == 'detail.php') ? 'active' : '' ?>">Riwayat Transaksi</a>

        <?php if ($role === 'owner'): ?>
            <a href="laporan.php" class="nav-link <?= $page == 'laporan.php' ? 'active' : '' ?>">Rekap Bulanan</a>
        <?php endif; ?>
    </div>

    <div class="nav-right">
        <span><?= htmlspecialchars($nama_user) ?> <span class="role-badge"><?= htmlspecialchars(label_role($role)) ?></span></span>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<div class="container">
    <div style="display: flex; justify-content: flex-end; margin-bottom: 8px; font-size: 13px; color: #52525b;">
        <span><strong>Fathiyah Rahmah</strong> &mdash; 2024804031</span>
    </div>