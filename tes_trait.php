
<?php
require_once 'classes/Buku.php';
require_once 'classes/Majalah.php';

$buku1 = new Buku();
$buku2 = new Buku();
$majalah1 = new Majalah("Majalah Teknologi");

$buku1->catatAktivitas("Buku ditambahkan");
$buku1->catatAktivitas("Buku ditampilkan");

$buku2->catatAktivitas("Buku kedua ditambahkan");

$majalah1->tampilkanMajalah();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktikum Trait</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="halaman-tes-trait">

<div class="container-trait">

    <h1>Praktikum Trait PHP</h1>
    <p class="subtitle">Riwayat Aktivitas Perpustakaan</p>

    <div class="card-trait">
        <h2>Riwayat Buku 1</h2>
        <?php $buku1->tampilkanRiwayatAktivitas(); ?>
    </div>

    <div class="card-trait">
        <h2>Riwayat Buku 2</h2>
        <?php $buku2->tampilkanRiwayatAktivitas(); ?>
    </div>

    <div class="card-trait">
        <h2>Riwayat Majalah</h2>
        <?php $majalah1->tampilkanRiwayatAktivitas(); ?>
    </div>

</div>

</body>
</html>
