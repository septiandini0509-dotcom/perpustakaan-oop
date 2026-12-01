
<?php
session_start();

require_once 'classes/Authorization.php';

$akses = new Authorization();
$akses->requireLogin();
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <h1>APLIKASI PERPUSTAKAAN</h1>
    <hr>

    <div class="welcome">
        <h2>Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</h2>
        <p>Role: <?= htmlspecialchars($_SESSION['role']); ?></p>
    </div>

    <h3>Menu Utama</h3>

    <div class="menu-container">

        <?php if ($akses->isAdmin()) : ?>

            <div class="menu-card">
                <h4>Menu Admin</h4>
                <a href="buku.php">Kelola Data Buku</a>
                <a href="data_peminjaman.php">Data Peminjaman</a>
            </div>

        <?php elseif ($akses->isAnggota()) : ?>

            <div class="menu-card">
                <h4>Menu Anggota</h4>
                <a href="pinjam.php">Peminjaman Buku</a>
                <a href="lihat_buku.php">Lihat Data Buku</a>
            </div>

        <?php endif; ?>

    </div>

    <a class="logout" href="logout.php">Logout</a>

</div>

</body>
</html>
