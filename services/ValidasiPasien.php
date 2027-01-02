<?php
class ValidasiPasien {
    public function cek($d) {
        $nik = $d['nik'] ?? '';
        $nama = trim($d['nama'] ?? '');
        $tgl = $d['tanggal_lahir'] ?? '';
        $jk = $d['jenis_kelamin'] ?? '';
        $error = [];

        if (!is_string($nik) || !ctype_digit($nik) || strlen($nik) !==16) {
            $error[] = 'NIK harus 16 digit angka';
        }
        if ($nama === '') {
            $error[] = 'Nama wajib diisi';
        }
        if (!$this->tanggalSah($tgl)) {
            $error[] = 'Tanggal lahir tidak sah';
        }
        if (!in_array($jk, ['L','P'], true)) {
            $error[] = 'Jenis kelamin harus L atau P';
        }
        return $error;
}


    private function tanggalSah($tgl) {
        $b = explode('-', $tgl); // tahun-bulan-hari
        if (strlen($tgl) !== 10 || count($b) !== 3) {
            return false;
        }
        if (!ctype_digit($b[0]) || !ctype_digit($b[1]) || !ctype_digit($b[2])) {
            return false;
        }
        return checkdate((int)$b[1], (int)$b[2], (int)$b[0])
            && $tgl <= date('Y-m-d');
    }
}