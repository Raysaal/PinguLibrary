<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalSiswa = Siswa::count();
        $totalDipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $totalTerlambat = Peminjaman::where('status', 'Dipinjam')
            ->where('tanggal_kembali', '<', now()->startOfDay())
            ->count();

        $peminjamanTerbaru = Peminjaman::with(['siswa', 'details.buku'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalSiswa',
            'totalDipinjam',
            'totalTerlambat',
            'peminjamanTerbaru'
        ));
    }
}
