<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::with('kategori')->get();
        $kategoris = KategoriBuku::all();
        return view('admin.buku', compact('bukus', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|unique:bukus,isbn',
            'judul_buku' => 'required',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi' => 'nullable',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $imageName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('images/buku'), $imageName);
            $data['foto'] = $imageName;
        }

        Buku::create($data);

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'isbn' => 'required|unique:bukus,isbn,' . $id . ',id_buku',
            'judul_buku' => 'required',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi' => 'nullable',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($buku->foto && file_exists(public_path('images/buku/' . $buku->foto))) {
                unlink(public_path('images/buku/' . $buku->foto));
            }

            $imageName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('images/buku'), $imageName);
            $data['foto'] = $imageName;
        }

        $buku->update($data);

        return redirect()->route('admin.buku')->with('success', 'Data buku berhasil diubah');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // Hapus foto jika ada
        if ($buku->foto && file_exists(public_path('images/buku/' . $buku->foto))) {
            unlink(public_path('images/buku/' . $buku->foto));
        }

        $buku->delete();

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil dihapus');
    }
}
