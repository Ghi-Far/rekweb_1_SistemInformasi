<?php

namespace App\Services;

use InvalidArgumentException;

class ProductDebugService
{
    public function hitungHargaSetelahDiskon(float $harga, float $persenDiskon): float
    {
        if ($persenDiskon < 0 || $persenDiskon > 100) {
            throw new InvalidArgumentException('Persen diskon tidak valid.');
        }

        return $harga - ($harga * ($persenDiskon / 100));
    }

    public function hitungTotalNilaiAset(float $harga, int $stok): float
    {
        return $harga * $stok;
    }

    public function cekStatusStok(int $stok): string
    {
        return $stok > 0 ? 'Tersedia' : 'Habis';
    }
}
