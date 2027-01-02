<?php
require __DIR__ . '/../services/ValidasiPasien.php';
echo "<pre>";

$benar = ['nik' => '5171010101900001', 'nama' => 'Andi',
          'tanggal_lahir' => '1990-01-01', 'jenis_kelamin' => 'L'];

$kasus = [
    'Data benar'      => $benar,
    'NIK pendek'      => array_merge($benar, ['nik' => '123']),
    'Nama spasi'      => array_merge($benar, ['nama' => '   ']),
    'Tanggal 31 Feb'  => array_merge($benar, ['tanggal_lahir' => '1990-02-31']),
    'Jenis kelamin X' => array_merge($benar, ['jenis_kelamin' => 'X']),
];

$validasi = new ValidasiPasien();
foreach ($kasus as $judul => $data) {
    $error = $validasi->cek($data);
    echo $judul . ': ' . ($error ? implode(', ', $error) : 'VALID') . PHP_EOL;
}