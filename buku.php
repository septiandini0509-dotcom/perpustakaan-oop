
<?php
session_start();

require_once 'classes/Buku.php';
require_once 'classes/Authorization.php';

$akses = new Authorization();
$akses->requireRole(['admin']);

$buku = new Buku();

if (isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $stok = (int) $_POST['stok'];

    if ($buku->tambahBuku($judul, $penulis, $stok)) {
        header("Location: buku.php");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $buku->hapusBuku((int) $_GET['hapus']);
    header("Location: buku.php");
    exit;
}

$dataBuku = $buku->tampilkanBuku();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <h1>Perpustakaan</h1>
    <h2>Data Buku</h2>

    <div class="form-buku">
        <h3>Tambah Buku Baru</h3>

        <form method="POST">

            <label>Judul Buku</label>
            <input type="text" name="judul"
                   placeholder="Masukkan judul buku" required>

            <label>Nama Penulis</label>
            <input type="text" name="penulis"
                   placeholder="Masukkan nama penulis" required>

            <label>Stok Buku</label>
            <input type="number" name="stok"
                   placeholder="Masukkan jumlah stok"
                   min="0" required>

            <button type="submit" name="tambah">
                + Tambah Buku
            </button>

        </form>
    </div>

    <h3>Daftar Koleksi Buku</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; ?>

        <?php while ($row = $dataBuku->fetch_assoc()) : ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['judul']); ?></td>
            <td><?= htmlspecialchars($row['penulis']); ?></td>
            <td><?= $row['stok']; ?></td>

            <td>
                <a class="btn-edit"
                   href="edit_buku.php?id=<?= $row['id']; ?>">
                    Edit
                </a>

                <a class="btn-hapus"
                   href="buku.php?hapus=<?= $row['id']; ?>"
                   onclick="return confirm('Hapus buku ini?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

    <a class="logout" href="index.php">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>
