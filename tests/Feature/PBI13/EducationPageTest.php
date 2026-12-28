<?php

namespace Tests\Feature\PBI13;

use Tests\TestCase;

class EducationPageTest extends TestCase
{
    public function test_pengunjung_dapat_membuka_halaman_edukasi(): void
    {
        $response = $this->get(route('edukasi.index'));

        $response->assertOk();
        $response->assertViewIs('edukasi.index');
    }

    public function test_halaman_edukasi_menampilkan_konten_utama(): void
    {
        $response = $this->get(route('edukasi.index'));

        $response->assertOk();

        $response->assertSee('Pusat Edukasi Bencana');
    }

    public function test_halaman_edukasi_memiliki_navigasi_lapor_banjir(): void
    {
        $response = $this->get(route('edukasi.index'));

        $response->assertOk();

        $response->assertSee(route('reports.create'), false);
    }

    public function test_halaman_edukasi_memiliki_navigasi_inventaris(): void
    {
        $response = $this->get(route('edukasi.index'));

        $response->assertOk();

        $response->assertSee(route('inventories.index'), false);
    }
}