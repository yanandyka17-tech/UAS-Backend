<?php
class AturanPanggil {
    private $batasLansia;

    public function __construct($batasLansia = 2) {
        $this->batasLansia = $batasLansia;
    }

    public function golonganBerikutnya($darurat, $lansia, $biasa, $hitung) {
        if ($darurat) {
            return 'D';
        }
        if ($lansia && ($hitung < $this->batasLansia || !$biasa)) {
            return 'L';
        }
        if ($biasa) {
            return 'B';
        }
        return null;
    }
}