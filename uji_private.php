<?php
// Eksperimen: akses property private dari luar class (modul bagian 6).
// File terpisah, jadi tidak perlu menghapus baris percobaan dari uji_oop.php.
require 'Mahasiswa.php';
$m = new MahasiswaReguler('2530521033', 'Nawal', 'Teknik Informatika');
try {
    echo $m->nama;   // nama bersifat private -> error
} catch (Error $e) {
    echo get_class($e) . ': ' . $e->getMessage() . '<br>';
}
echo 'Lewat getter: ' . $m->getNama() . '<br>';
