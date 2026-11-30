<?php
// Eksperimen: class baru dengan UKT 80% dari UKT dasar (modul bagian 6).
require_once 'Mahasiswa.php';
class MahasiswaPrestasi extends Mahasiswa {
    public function hitungUKT(): int { return (int) (parent::hitungUKT() * 0.8); }
    public function jenis(): string { return 'prestasi'; }
}
