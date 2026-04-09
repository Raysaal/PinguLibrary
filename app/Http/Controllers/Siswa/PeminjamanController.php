<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Koleksi Saya: Hanya yang sedang dipinjam
        $peminjamans = Peminjaman::with('details.buku.kategori')
            ->where('id_siswa', Auth::guard('siswa')->user()->id_siswa)
            ->where('status', 'Dipinjam')
            ->latest()
            ->get();
        return view('siswa.koleksi', compact('peminjamans'));
    }

    public function riwayat()
    {
        // Riwayat Transaksi: Semua transaksi (dipinjam & dikembalikan)
        $riwayats = Peminjaman::with('details.buku.kategori')
            ->where('id_siswa', Auth::guard('siswa')->user()->id_siswa)
            ->latest()
            ->get();
        return view('siswa.riwayat', compact('riwayats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku' => 'required|exists:bukus,id_buku',
        ]);

        $buku = Buku::findOrFail($request->id_buku);

        if ($buku->stok <= 0) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        $exists = Peminjaman::where('id_siswa', Auth::guard('siswa')->user()->id_siswa)
            ->where('status', 'Dipinjam')
            ->whereHas('details', function ($q) use ($request) {
                $q->where('id_buku', $request->id_buku);
            })
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kamu sudah meminjam buku ini.');
        }

        $peminjaman = Peminjaman::create([
            'id_siswa' => Auth::guard('siswa')->user()->id_siswa,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(3), // Batas pengembalian 3 hari
            'status' => 'Dipinjam',
        ]);

        DetailPeminjaman::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_buku' => $request->id_buku,
            'jumlah' => 1,
        ]);

        $buku->decrement('stok');

        return redirect()->route('siswa.koleksi')->with('success', 'Buku berhasil dipinjam! Silakan ambil di perpustakaan.');
    }

    public function kembali($id)
    {
        $peminjaman = Peminjaman::where('id_peminjaman', $id)
            ->where('id_siswa', Auth::guard('siswa')->user()->id_siswa)
            ->firstOrFail();

        if ($peminjaman->status === 'Dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $peminjaman->update([
            'status' => 'Dikembalikan',
        ]);

        foreach ($peminjaman->details as $detail) {
            $detail->buku->increment('stok');
        }

        return redirect()->route('siswa.koleksi')->with('success', 'Buku berhasil dikembalikan. Terima kasih!');
    }
}
