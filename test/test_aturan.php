<?php
require __DIR__ . '/../services/AturanPanggil.php';
echo "<pre>";
echo "=== UJI TIAP ATURAN ===" . PHP_EOL;

$kasus = [
    ['Ada darurat',                 true,  true,  true,  0, 'D'],
    ['Darurat setelah 2 lansia',    true,  true,  true,  2, 'D'],
    ['Lansia pertama',              false, true,  true,  0, 'L'],
    ['Lansia kedua',                false, true,  true,  1, 'L'],
    ['Sudah 2 lansia, ada biasa',   false, true,  true,  2, 'B'],
    ['Sudah 2 lansia, tanpa biasa', false, true,  false, 2, 'L'],
    ['Hanya pasien biasa',          false, false, true,  0, 'B'],
    ['Antrean kosong',              false, false, false, 0, null],
];

$aturan = new AturanPanggil();
$lulus = 0;

foreach ($kasus as [$judul, $d, $l, $b, $hitung, $harapan]) {
    $hasil = $aturan->golonganBerikutnya($d, $l, $b, $hitung);

    if ($hasil === $harapan) {
        $status = 'LULUS';
        $lulus++;
    } else {
        $status = 'GAGAL';
    }
    echo "$status - $judul: " . ($hasil ?? 'kosong') . PHP_EOL;
}
echo PHP_EOL . "Lulus $lulus dari " . count($kasus);

echo PHP_EOL . PHP_EOL . "=== UJI URUTAN PANGGIL ===" . PHP_EOL;

$antrean = ['D' => [], 'L' => ['L1', 'L2', 'L3'], 'B' => ['B1']];
$hitung = 0;
$urutan = [];

while ($antrean['D'] || $antrean['L'] || $antrean['B']) {
    $gol = $aturan->golonganBerikutnya(
        (bool)$antrean['D'], (bool)$antrean['L'],
        (bool)$antrean['B'], $hitung);

    $kode = array_shift($antrean[$gol]);
    $urutan[] = $kode;

    if ($gol === 'L') {
        $hitung++;
    } elseif ($gol === 'B') {
        $hitung = 0;
    }

    if ($kode === 'L1') {
        $antrean['D'][] = 'D1';
    }
}

$status = $urutan === ['L1', 'D1', 'L2', 'B1', 'L3'] ? 'LULUS' : 'GAGAL';
echo "$status - " . implode(', ', $urutan);