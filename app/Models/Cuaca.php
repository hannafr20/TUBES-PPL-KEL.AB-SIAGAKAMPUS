<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuaca extends Model
{
    protected $table = 'riwayat_cuaca';

    protected $fillable = [
        'kota',
        'negara',
    ];

    /**
     * Peta kode cuaca WMO (Open-Meteo) ke pasangan [ikon, keterangan].
     *
     * @return array{0: string, 1: string}
     */
    public static function keterangan(?int $kode): array
    {
        return match ($kode) {
            0 => ['☀️', 'Cerah'],
            1 => ['🌤️', 'Cerah berawan'],
            2 => ['⛅', 'Berawan sebagian'],
            3 => ['☁️', 'Mendung'],
            45, 48 => ['🌫️', 'Berkabut'],
            51, 53, 55 => ['🌦️', 'Gerimis'],
            56, 57 => ['🌧️', 'Gerimis beku'],
            61 => ['🌧️', 'Hujan ringan'],
            63 => ['🌧️', 'Hujan sedang'],
            65 => ['🌧️', 'Hujan lebat'],
            66, 67 => ['🌧️', 'Hujan beku'],
            71, 73, 75, 77 => ['❄️', 'Salju'],
            80, 81, 82 => ['🌦️', 'Hujan lokal'],
            85, 86 => ['🌨️', 'Hujan salju'],
            95 => ['⛈️', 'Badai petir'],
            96, 99 => ['⛈️', 'Badai petir & hujan es'],
            default => ['🌡️', 'Tidak diketahui'],
        };
    }
}
