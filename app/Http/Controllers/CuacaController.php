<?php

namespace App\Http\Controllers;

use App\Models\Cuaca;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class CuacaController extends Controller
{
    private const CACHE_TTL_SECONDS = 600;

    public function index(Request $request): View
    {
        $kota = '';
        $lokasi = null;
        $cuaca = null;
        $error = null;

        if ($request->has('kota')) {
            $validated = $request->validate([
                'kota' => ['required', 'string', 'min:2', 'max:100'],
            ], [
                'kota.required' => 'Nama kota wajib diisi.',
                'kota.min' => 'Nama kota minimal 2 karakter.',
                'kota.max' => 'Nama kota maksimal 100 karakter.',
            ]);

            $kota = trim($validated['kota']);

            if (mb_strlen($kota) < 2) {
                $error = 'Nama kota minimal 2 karakter.';
            } else {
                try {
                    $geoKey = 'cuaca:geo:'.md5(mb_strtolower($kota));
                    $hasil = Cache::get($geoKey);

                    if ($hasil === null) {
                        $geoResponse = Http::timeout(8)->get('https://geocoding-api.open-meteo.com/v1/search', [
                            'name' => $kota,
                            'count' => 1,
                            'language' => 'id',
                            'format' => 'json',
                        ]);

                        if (! $geoResponse->successful()) {
                            $error = 'Gagal mencari lokasi kota. Silakan coba lagi.';
                        } else {
                            $hasil = $geoResponse->json('results.0');
                            if (is_array($hasil) && isset($hasil['latitude'], $hasil['longitude'])) {
                                Cache::put($geoKey, $hasil, self::CACHE_TTL_SECONDS);
                            } else {
                                $hasil = false;
                            }
                        }
                    }

                    if ($error === null) {
                        if (! is_array($hasil) || ! isset($hasil['latitude'], $hasil['longitude'])) {
                            $error = "Kota \"{$kota}\" tidak ditemukan.";
                        } else {
                            $lokasi = $hasil;
                            $forecastKey = sprintf(
                                'cuaca:forecast:%.3f:%.3f',
                                (float) $lokasi['latitude'],
                                (float) $lokasi['longitude']
                            );

                            $data = Cache::get($forecastKey);

                            if ($data === null) {
                                $forecastResponse = Http::timeout(8)->get('https://api.open-meteo.com/v1/forecast', [
                                    'latitude' => $lokasi['latitude'],
                                    'longitude' => $lokasi['longitude'],
                                    'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m',
                                    'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max',
                                    'timezone' => 'auto',
                                    'forecast_days' => 7,
                                ]);

                                $data = $forecastResponse->successful() ? $forecastResponse->json() : null;

                                if ($this->isValidForecast($data)) {
                                    Cache::put($forecastKey, $data, self::CACHE_TTL_SECONDS);
                                }
                            }

                            if ($this->isValidForecast($data)) {
                                $cuaca = $data;
                                $kota = $lokasi['name'] ?? $kota;

                                $record = Cuaca::updateOrCreate(
                                    ['kota' => $kota],
                                    ['negara' => $lokasi['country'] ?? null]
                                );

                                if (! $record->wasRecentlyCreated) {
                                    $record->touch();
                                }
                            } else {
                                $error = 'Data prakiraan cuaca tidak tersedia. Silakan coba lagi.';
                            }
                        }
                    }
                } catch (ConnectionException $e) {
                    $error = 'Tidak dapat terhubung ke layanan cuaca. Periksa koneksi internet lalu coba lagi.';
                }
            }
        }

        $riwayat = Cuaca::query()
            ->latest('updated_at')
            ->limit(10)
            ->get();

        return view('cuaca.index', compact('kota', 'lokasi', 'cuaca', 'riwayat', 'error'));
    }

    public function destroy(Cuaca $cuaca): RedirectResponse
    {
        $cuaca->delete();

        return redirect()
            ->route('cuaca.index')
            ->with('status', 'Riwayat kota dihapus.');
    }

    private function isValidForecast(mixed $data): bool
    {
        return is_array($data)
            && isset($data['current'], $data['daily']['time'], $data['daily']['temperature_2m_min'], $data['daily']['temperature_2m_max'], $data['daily']['weather_code'])
            && count($data['daily']['time']) > 0
            && count($data['daily']['temperature_2m_min']) > 0
            && count($data['daily']['temperature_2m_max']) > 0;
    }
}
