<?php
define('DEBUG_PBO', true);
require 'Mahasiswa.php';
$m = new MahasiswaReguler('2530521033', 'Nawal', 'Teknik Informatika');
echo $m->tampil() . '<br>';
echo $m->tampil('lengkap') . '<br>';
$m->setNama('Nawal Azhari Baru');
echo $m->getNama() . '<br>';
$b = new MahasiswaBeasiswa('2530521033', 'Nawal Azhari', 'Teknik Informatika');
foreach ([$m, $b] as $objek) {
    echo tampilUKT($objek) . '<br>';
}
unset($objek, $m, $b);
