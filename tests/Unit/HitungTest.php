<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

function hitung($harga, $jumlah)
{
    return $harga * $jumlah;
}

class HitungTest extends TestCase
{
    public function test_hitung_total_harga()
    {
        $hasil = hitung(5000, 3);
        $this->assertEquals(15000, $hasil);
    }
    public function test_example(): void
    {
        $this->assertTrue(true);
    }
}
