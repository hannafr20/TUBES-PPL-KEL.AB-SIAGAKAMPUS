<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ReportController extends Controller
{
    public function create(Request $request)
    {
        $myReports = Report::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->take(5)
            ->get();

        return view('lapor-banjir.index', compact('myReports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'regex:/^[0-9]{10}$/'],
            'jurusan' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:150'],
            'location_type' => ['required', 'in:gedung,taman,lapangan'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'pengaduan' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'nim.regex' => 'NIM harus terdiri dari tepat 10 digit angka.',
            'photo.max' => 'Ukuran foto maksimal 10 MB.',
        ]);

        $photoPath = $request->file('photo')->store('reports', 'public');

        try {
            $report = DB::transaction(fn () => Report::create([
                'user_id' => $request->user()->id,
                'nama' => $validated['nama'],
                'nim' => $validated['nim'],
                'jurusan' => $validated['jurusan'],
                'lokasi' => $validated['lokasi'],
                'location_type' => $validated['location_type'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'photo_path' => $photoPath,
                'pengaduan' => $validated['pengaduan'],
                'water_depth_cm' => 0,
                'status' => Report::STATUS_PENDING,
            ]));
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($photoPath);
            throw $exception;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Laporan banjir berhasil dikirim.',
                'data' => $report,
            ], 201);
        }

        return redirect()->route('reports.create')
            ->with('success', 'Laporan banjir berhasil dikirim! Terima kasih atas laporannya.');
    }
}
