
<?php

session_start();

require_once 'classes/Peminjaman.php';
require_once 'classes/Authorization.php';

$akses = new Authorization();
$akses->requireRole(['admin']);

$peminjaman = new Peminjaman();
$dataPeminjaman = $peminjaman->tampilkanPeminjaman();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <h1>Perpustakaan</h1>
    <h2>Data Peminjaman Buku</h2>

    <div class="welcome">
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</p>
        <p>Berikut merupakan daftar anggota yang melakukan peminjaman buku.</p>
    </div>

    <h3>Riwayat Peminjaman</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Judul Buku</th>
            <th>Tanggal Peminjaman</th>
        </tr>

        <?php $no = 1; ?>

        <?php while ($row = $dataPeminjaman->fetch_assoc()) : ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['judul']); ?></td>
            <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

    <a class="logout" href="index.php">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>
