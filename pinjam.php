
<?php

session_start();

require_once 'classes/Peminjaman.php';
require_once 'config/Database.php';
require_once 'classes/Authorization.php';

$akses = new Authorization();
$akses->requireRole(['anggota']);

$db = new Database();
$conn = $db->getConnection();

$peminjaman = new Peminjaman();

if (isset($_POST['pinjam'])) {

    $user_id = (int) $_SESSION['id'];
    $buku_id = (int) $_POST['buku_id'];

    if ($peminjaman->pinjamBuku($user_id, $buku_id)) {
        $pesan = "Peminjaman berhasil!";
    } else {
        $pesan = "Peminjaman gagal atau stok habis!";
    }
}

$buku = $conn->query(
    "SELECT * FROM buku WHERE stok > 0"
);

$riwayat = $peminjaman->tampilkanPeminjaman();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peminjaman Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <h1>Perpustakaan</h1>
    <h2>Peminjaman Buku</h2>

    <div class="welcome">
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</p>
        <p>Silakan pilih buku yang ingin kamu pinjam.</p>
    </div>

    <?php if (isset($pesan)) : ?>
        <p class="error-message">
            <?= htmlspecialchars($pesan); ?>
        </p>
    <?php endif; ?>

    <div class="form-buku">

        <h3>Form Peminjaman</h3>

        <form method="POST">

            <label>Pilih Buku</label>

            <select name="buku_id" required>
                <?php while ($b = $buku->fetch_assoc()) : ?>
                    <option value="<?= $b['id']; ?>">
                        <?= htmlspecialchars($b['judul']); ?>
                        (Stok: <?= $b['stok']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <button type="submit" name="pinjam">
                Pinjam Buku
            </button>

        </form>

    </div>

    <h3>Riwayat Peminjaman</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Status</th>
        </tr>

        <?php $no = 1; ?>

        <?php while ($row = $riwayat->fetch_assoc()) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['judul']); ?></td>
                <td><?= htmlspecialchars($row['tanggal_pinjam']); ?></td>
                <td><?= htmlspecialchars($row['status']); ?></td>
            </tr>
        <?php endwhile; ?>

    </table>

    <a class="logout" href="lihat_buku.php">
        Kembali ke Daftar Buku
    </a>

</div>

</body>
</html>
