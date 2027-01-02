<?php
class AturanPanggil {
    public function __construct(private int $batasLansia = 2) {}

    public function golonganBerikutnya(bool $darurat, bool $lansia,
                                       bool $biasa, int $hitung): ?string {
        if ($darurat) return 'D';
        if ($lansia && ($hitung < $this->batasLansia || !$biasa)) return 'L';
        return $biasa ? 'B' : null;
    }
}