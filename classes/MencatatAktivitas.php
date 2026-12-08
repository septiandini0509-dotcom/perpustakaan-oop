<?php

trait MencatatAktivitas {
    private array $riwayatAktivitas = [];

    public function catatAktivitas($aktivitas) {
        $this->riwayatAktivitas[] = $aktivitas;
    }

    public function tampilkanRiwayatAktivitas() {
        echo "<h3>Riwayat Aktivitas</h3>";

        if (empty($this->riwayatAktivitas)) {
            echo "Belum ada aktivitas.";
            return;
        }

        echo "<ul>";
        foreach ($this->riwayatAktivitas as $aktivitas) {
            echo "<li>" . htmlspecialchars($aktivitas) . "</li>";
        }
        echo "</ul>";
    }
}