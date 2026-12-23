<?php

namespace Tests\Feature;

use App\Models\Report;
use Tests\TestCase;

/**
 * TPA-22 (PBI-05): patokan visual tinggi air dan keselarasannya dengan tingkat bahaya.
 */
class WaterLevelTest extends TestCase
{
    public function test_nilai_tersimpan_diterjemahkan_ke_patokan_visual(): void
    {
        $expected = [
            0   => 'Belum dinilai',
            5   => 'Di bawah mata kaki',
            10  => 'Setinggi mata kaki',
            30  => 'Setinggi betis',
            50  => 'Setinggi lutut',
            70  => 'Setinggi paha',
            100 => 'Setinggi pinggang atau lebih',
        ];

        foreach ($expected as $cm => $label) {
            $this->assertSame($label, (new Report(['water_depth_cm' => $cm]))->depthLabel(), "cm = {$cm}");
        }
    }

    public function test_setiap_patokan_kembali_ke_patokan_yang_sama(): void
    {
        foreach (Report::WATER_LEVELS as $key => $level) {
            $report = new Report(['water_depth_cm' => Report::depthFromLevel($key)]);

            $this->assertSame($level['label'], $report->depthLabel(), $key);
        }
    }

    public function test_patokan_selaras_dengan_tingkat_bahaya(): void
    {
        $expected = [
            'tipis'     => 'Rendah',
            'mata_kaki' => 'Sedang',
            'betis'     => 'Tinggi',
            'lutut'     => 'Tinggi',
            'paha'      => 'Bahaya',
            'pinggang'  => 'Bahaya',
        ];

        foreach ($expected as $key => $danger) {
            $report = new Report(['water_depth_cm' => Report::depthFromLevel($key)]);

            $this->assertSame($danger, $report->waterLevel()['label'], $key);
        }
    }

    public function test_kunci_tidak_dikenal_bernilai_nol(): void
    {
        $this->assertSame(0, Report::depthFromLevel('tidak-ada'));
    }
}