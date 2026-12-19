<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Menampilkan interface baru: LAPOR BANJIR (User/Mahasiswa, Dosen, Admin)
     */
    public function create()
    {
        $myReports = Report::when(Auth::check(), fn ($q) => $q->where('user_id', Auth::id()))
            ->latest()
            ->take(5)
            ->get();

        return view('lapor-banjir.index', compact('myReports'));
    }

    /**
     * Menyimpan laporan banjir dari interface LAPOR BANJIR
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'          => 'required|string|max:100',
            'nim'           => ['required', 'regex:/^[0-9]{10}$/'],
            'jurusan'       => 'required|string|max:100',
            'lokasi'        => 'required|string|max:150',
            'location_type' => 'required|in:gedung,taman,lapangan',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'photo'         => 'required|image|mimes:jpeg,png,jpg,webp|max:10240', // Max 10MB
            'pengaduan'     => 'required|string|min:10',
        ], [
            'nim.regex'   => 'NIM harus tepat 10 digit angka resmi Telkom University (contoh: 1301213088).',
            'photo.max'   => 'Ukuran foto maksimal adalah 10 MB!',
            'photo.image' => 'File yang diunggah harus berupa gambar (JPG, PNG, atau WEBP).',
        ]);

        // Simpan foto ke storage/app/public/reports
        $photoPath = $request->file('photo')->store('reports', 'public');

        // Simpan ke tabel reports (latitude & longitude diberi fallback agar kolom DB tetap terisi)
        Report::create([
            'user_id'        => Auth::id(),
            'nama'           => $validated['nama'],
            'nim'            => $validated['nim'],
            'jurusan'        => $validated['jurusan'],
            'lokasi'         => $validated['lokasi'],
            'location_type'  => $validated['location_type'],
            'latitude'       => $request->input('latitude', -6.9733000),
            'longitude'      => $request->input('longitude', 107.6305000),
            'photo_path'     => $photoPath,
            'pengaduan'      => $validated['pengaduan'],
            'water_depth_cm' => 30,
            'status'         => 'pending',
        ]);

        return redirect()->route('reports.create')
            ->with('success', 'Laporan banjir berhasil dikirim! Terima kasih atas laporannya.');
    }
}