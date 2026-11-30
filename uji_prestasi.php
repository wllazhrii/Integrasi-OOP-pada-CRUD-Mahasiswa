<?php
// Membuktikan polimorfisme: tampilUKT() tidak diubah, tetapi class baru langsung bekerja.
require 'Mahasiswa.php';
require 'MahasiswaPrestasi.php';
$daftar = [
    new MahasiswaReguler('001', 'Andi', 'Informatika'),
    new MahasiswaBeasiswa('002', 'Siti', 'Informatika'),
    new MahasiswaPrestasi('005', 'Dewi', 'Informatika'),
];
foreach ($daftar as $m) {
    echo $m->tampil('lengkap') . ' | ' . $m->jenis() . ' | ' . tampilUKT($m) . '<br>';
}
