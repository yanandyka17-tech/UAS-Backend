<?php
require 'AturanPanggil.php';

$aturan = new AturanPanggil();
$antrean = ['D' => [], 'L' => ['L1', 'L2', 'L3'], 'B' => ['B1']];
$hitung = 0;

while ($antrean['D'] || $antrean['L'] || $antrean['B']) {
    $gol = $aturan->golonganBerikutnya(
        (bool)$antrean['D'], (bool)$antrean['L'],
        (bool)$antrean['B'], $hitung);

    $kode = array_shift($antrean[$gol]);
    echo $kode . PHP_EOL;

    if ($gol === 'L') {
        $hitung++;
    } elseif ($gol === 'B') {
        $hitung = 0;
    }   // D tidak mengubah hitungan

    if ($kode === 'L1') {
        $antrean['D'][] = 'D1';   // darurat datang setelah L1
    }
}
