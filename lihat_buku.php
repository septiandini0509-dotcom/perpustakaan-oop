
<?php

session_start();

require_once 'classes/Buku.php';
require_once 'classes/Authorization.php';

$akses = new Authorization();
$akses->requireRole(['anggota']);

$buku = new Buku();
$dataBuku = $buku->tampilkanBuku();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <h1>Perpustakaan</h1>
    <h2>Daftar Koleksi Buku</h2>

    <div class="welcome">
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</p>
        <p>Berikut adalah daftar buku yang tersedia di perpustakaan.</p>
    </div>

    <h3>Koleksi Buku</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Stok</th>
        </tr>

        <?php $no = 1; ?>

        <?php while ($row = $dataBuku->fetch_assoc()) : ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['judul']); ?></td>
            <td><?= htmlspecialchars($row['penulis']); ?></td>
            <td><?= $row['stok']; ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

    <a class="logout" href="index.php">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>
