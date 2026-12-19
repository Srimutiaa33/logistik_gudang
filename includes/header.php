
<?php
require_once __DIR__ . '/../config/app.php';
wajib_login();

$pageTitle = $pageTitle ?? 'Dashboard';
$role = $_SESSION['role'] ?? '';

$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false || strpos($_SERVER['PHP_SELF'], '/gudang/') !== false)
    ? '../'
    : '';

$isAdmin = $role === 'Admin';

$nav = [
    ['Dashboard', 'layout-dashboard', $isAdmin ? 'admin/dashboard.php' : 'gudang/dashboard.php'],
    ['Data Pengguna', 'users', 'admin/pengguna.php', 'admin'],
    ['Kategori Barang', 'tags', 'admin/kategori.php', 'admin'],
    ['Satuan Barang', 'ruler', 'admin/satuan.php', 'admin'],
    ['Supplier', 'truck', 'admin/supplier.php', 'admin'],
    ['Data Barang', 'package', 'admin/barang.php'],
    ['Barang Masuk', 'package-plus', 'gudang/barang_masuk.php'],
    ['Barang Keluar', 'package-minus', 'gudang/barang_keluar.php'],
    ['Stok Barang', 'boxes', 'stok.php'],
    ['Pengiriman', 'send', 'gudang/pengiriman.php'],
    ['Laporan', 'file-chart-column', 'laporan.php'],
];

$current = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> | CV Sumber Makmur</title>

    <!-- FAVICON LOGO GUDANG -->
    <link rel="icon" type="image/svg+xml"
          href="<?= $base ?>assets/css/img/favicon.svg?v=3">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">

    <!-- JAVASCRIPT -->
    <script defer src="<?= $base ?>assets/js/script.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
<div class="app-shell">

    <aside class="sidebar" id="sidebar">

        <!-- LOGO MINIMALIS MODERN SUMBER MAKMUR -->
        <a class="brand" href="<?= $base ?>index.php">

            <span class="brand-icon"
                style="background:transparent;box-shadow:none;border-radius:0;width:48px;height:48px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">

                <svg
                    viewBox="0 0 64 64"
                    width="46"
                    height="46"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                >

                    <!-- Atap bangunan gudang -->
                    <path
                        d="M9 28 L32 10 L55 28"
                        stroke="#FFFFFF"
                        stroke-width="3.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />

                    <!-- Struktur bangunan -->
                    <path
                        d="M15 26 V52 H49 V26"
                        stroke="#FFFFFF"
                        stroke-width="3.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />

                    <!-- Pintu gudang -->
                    <path
                        d="M25 52 V36 H39 V52"
                        stroke="#70D6BD"
                        stroke-width="3.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />

                    <!-- Garis lengkung identitas -->
                    <path
                        d="M5 39 C13 32 19 32 25 35"
                        stroke="#70D6BD"
                        stroke-width="3"
                        stroke-linecap="round"
                    />

                    <path
                        d="M39 35 C46 32 52 32 59 39"
                        stroke="#70D6BD"
                        stroke-width="3"
                        stroke-linecap="round"
                    />

                </svg>

            </span>

            <span>
                <b>SUMBER MAKMUR</b>
                <small>Warehouse System</small>
            </span>

        </a>

        <div class="side-label">MENU UTAMA</div>

        <nav>
            <?php foreach ($nav as $n): ?>

                <?php
                if (
                    (isset($n[3]) && $n[3] === 'admin' && !$isAdmin)
                    || (!$isAdmin && $n[0] === 'Data Barang')
                ) {
                    continue;
                }

                $url = $base . $n[2];
                $active = $current === basename($n[2]);
                ?>

                <a
                    class="nav-link <?= $active ? 'active' : '' ?>"
                    href="<?= $url ?>"
                >
                    <i data-lucide="<?= $n[1] ?>"></i>
                    <span><?= $n[0] ?></span>
                </a>

            <?php endforeach; ?>
        </nav>

        <div class="side-bottom">

            <div class="side-user">

                <div class="avatar">
                    <?= e(strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1))) ?>
                </div>

                <div>
                    <b><?= e($_SESSION['nama'] ?? 'Pengguna') ?></b>
                    <small><?= e($role) ?></small>
                </div>

            </div>

            <a class="logout-link" href="<?= $base ?>auth/logout.php">
                ↪ Keluar
            </a>

        </div>

    </aside>

    <main class="main-area">

        <header class="topbar">

            <button class="menu-toggle" id="menuToggle">☰</button>

            <div>
                <span class="top-kicker">CV SUMBER MAKMUR</span>
                <h1><?= e($pageTitle) ?></h1>
            </div>

            <div class="top-user">

                <span class="online-dot"></span>

                <?= e($_SESSION['nama'] ?? 'Pengguna') ?>

                <span class="avatar small">
                    <?= e(strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1))) ?>
                </span>

            </div>

        </header>

        <section class="content">

            <?php ambil_pesan(); ?>
