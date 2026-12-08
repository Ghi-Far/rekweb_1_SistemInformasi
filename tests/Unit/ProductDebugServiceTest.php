<?php

namespace Tests\Unit;

use App\Services\ProductDebugService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ProductDebugServiceTest extends TestCase
{
    public function test_hitung_harga_setelah_diskon_produk(): void
    {
        $service = new ProductDebugService();
        $this->assertEquals(80000, $service->hitungHargaSetelahDiskon(100000, 20));
    }
    public function test_hitung_harga_diskon_melempar_exception_jika_persen_tidak_valid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $service = new ProductDebugService();
        $service->hitungHargaSetelahDiskon(100000, 150);
    }

    public function test_hitung_total_nilai_aset_stok_produk(): void
    {
        $service = new ProductDebugService();
        $this->assertEquals(500000, $service->hitungTotalNilaiAset(50000, 10));
    }

    public function test_cek_status_stok_produk(): void
    {
        $service = new ProductDebugService();
        $this->assertEquals('Tersedia', $service->cekStatusStok(5));
        $this->assertEquals('Habis', $service->cekStatusStok(0));
    }
    public function test_example(): void
    {
        $this->assertTrue(true);
    }
}
