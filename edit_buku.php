
<?php

session_start();

require_once 'classes/Buku.php';
require_once 'classes/Authorization.php';

$akses = new Authorization();
$akses->requireRole(['admin']);

$buku = new Buku();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $buku->getConnection()->prepare(
    "SELECT * FROM buku WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Data buku tidak ditemukan.");
}

if (isset($_POST['update'])) {

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $stok = (int) $_POST['stok'];

    if ($buku->editBuku($id, $judul, $penulis, $stok)) {
        header("Location: buku.php");
        exit;
    }

    $pesan = "Gagal mengubah data buku.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <h1>Edit Data Buku</h1>
    <p>Silakan ubah informasi buku di bawah ini.</p>

    <div class="form-buku">

        <?php if (isset($pesan)) : ?>
            <p class="error-message">
                <?= htmlspecialchars($pesan); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>Judul Buku</label>
            <input type="text" name="judul"
                value="<?= htmlspecialchars($data['judul']); ?>"
                required>

            <label>Penulis</label>
            <input type="text" name="penulis"
                value="<?= htmlspecialchars($data['penulis']); ?>"
                required>

            <label>Stok</label>
            <input type="number" name="stok"
                value="<?= $data['stok']; ?>"
                min="0" required>

            <button type="submit" name="update">
                Simpan Perubahan
            </button>

        </form>

    </div>

    <a class="logout" href="buku.php">
        Kembali ke Data Buku
    </a>

</div>

</body>
</html>
