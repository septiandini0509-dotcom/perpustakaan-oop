
<?php

require_once __DIR__ . '/MencatatAktivitas.php';

class Majalah {

    use MencatatAktivitas;

    private $judul;

    public function __construct($judul) {
        $this->judul = $judul;
    }

    public function tampilkanMajalah() {
        $this->catatAktivitas("Menampilkan majalah: " . $this->judul);

        echo "Judul Majalah: " . htmlspecialchars($this->judul);
    }
}
