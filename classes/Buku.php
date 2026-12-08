
<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/MencatatAktivitas.php';

class Buku extends Database {

    use MencatatAktivitas;

    public function __construct() {
        parent::__construct();
    }

    public function tampilkanBuku() {
        $this->catatAktivitas("Menampilkan daftar buku");

        $sql = "SELECT * FROM buku";
        return $this->conn->query($sql);
    }

    public function tambahBuku($judul, $penulis, $stok) {
        $sql = "INSERT INTO buku (judul, penulis, stok)
                VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $judul, $penulis, $stok);

        $hasil = $stmt->execute();

        if ($hasil) {
            $this->catatAktivitas("Menambahkan buku: " . $judul);
        }

        return $hasil;
    }

    public function hapusBuku($id) {
        $sql = "DELETE FROM buku WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        $hasil = $stmt->execute();

        if ($hasil) {
            $this->catatAktivitas("Menghapus buku dengan ID: " . $id);
        }

        return $hasil;
    }

    public function editBuku($id, $judul, $penulis, $stok) {
        $sql = "UPDATE buku
                SET judul = ?, penulis = ?, stok = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssii", $judul, $penulis, $stok, $id);

        $hasil = $stmt->execute();

        if ($hasil) {
            $this->catatAktivitas("Mengedit buku: " . $judul);
        }

        return $hasil;
    }
}
