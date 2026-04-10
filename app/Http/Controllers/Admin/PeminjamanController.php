<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Buku;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['siswa', 'details.buku'])->latest()->get();
        return view('admin.peminjaman', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|exists:siswas,nis',
            'id_buku' => 'required|exists:bukus,id_buku',
            'tanggal_pinjam' => 'required|date',
        ]);

        $siswa = Siswa::where('nis', $request->nis)->firstOrFail();
        $buku = Buku::findOrFail($request->id_buku);

        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis!');
        }

        $peminjaman = Peminjaman::create([
            'id_siswa' => $siswa->id_siswa,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => \Carbon\Carbon::parse($request->tanggal_pinjam)->addDays(3), // Batas 3 hari
            'status' => 'Dipinjam',
        ]);

        DetailPeminjaman::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'id_buku' => $request->id_buku,
            'jumlah' => 1,
        ]);

        $buku->decrement('stok');

        return redirect()->route('admin.peminjaman')->with('success', 'Transaksi peminjaman berhasil');
    }

    public function kembali(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status === 'Dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan sebelumnya.');
        }

        $peminjaman->update([
            'status' => 'Dikembalikan',
        ]);

        foreach ($peminjaman->details as $detail) {
            $detail->buku->increment('stok');
        }

        return redirect()->route('admin.peminjaman')->with('success', 'Buku berhasil dikembalikan');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('admin.peminjaman')->with('success', 'Riwayat transaksi dihapus');
    }

}
