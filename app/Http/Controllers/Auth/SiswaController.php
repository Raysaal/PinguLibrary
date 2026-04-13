<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'password' => 'required',
        ]);

        $siswa = Siswa::where('nis', $request->nis)->first();

        if (!$siswa) {
            return back()
                ->withInput()
                ->with('error', 'NIS tidak terdaftar!');
        }

        // CEK PASSWORD
        if (!Hash::check($request->password, $siswa->password)) {
            return back()
                ->withInput()
                ->with('error', 'Password salah!');
        }

        auth()->guard('admin')->logout();
        auth()->guard('siswa')->login($siswa);

        return redirect()->route('siswa.dashboard');
    }
    public function register(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswas,nis',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'password' => 'required|min:6',
        ]);

        Siswa::create([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi Siswa berhasil, silakan login.');
    }

    public function logout()
    {
        auth()->guard('siswa')->logout();
        return redirect()->route('login');
    }
}
