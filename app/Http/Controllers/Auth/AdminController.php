<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;


class AdminController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()
                ->withInput()
                ->with('error', 'Email atau Password salah!');
        }

        auth()->guard('siswa')->logout();
        auth()->guard('admin')->login($admin);

        return redirect()->route('admin.dashboard');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'unique:admins,email',
            ],
            'password' => 'required|min:6',
        ], [
            'nama.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        // BUAT USERNAME OTOMATIS DARI EMAIL
        $username = explode('@', $request->email)[0] . rand(10, 99);

        // SIMPAN ADMIN BARU KEDALAM VARIABEL
        $adminBaru = Admin::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $username,
            'role' => 'petugas', // Default pendaftar baru adalah petugas
            'password' => Hash::make($request->password),
        ]);

        // LANGSUNG LOGIN TANPA PERLU ISI FORM LOGIN LAGI
        auth()->guard('admin')->login($adminBaru);

        // ARAHKAN KE DASHBOARD ADMIN
        return redirect()->route('admin.dashboard')->with('success', 'Selamat datang! Registrasi akun Anda berhasil.');
    }

    public function logout()
    {
        auth()->guard('admin')->logout();
        return redirect()->route('login');
    }
}
