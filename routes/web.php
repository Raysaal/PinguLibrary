<?php

use App\Http\Controllers\Auth\AdminController;
use App\Http\Controllers\Auth\SiswaController;
use Illuminate\Support\Facades\Route;
use App\Models\Siswa;

Route::get('/', function () {
    return view('landingpage');
})->name('landing');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register-admin', function () {
    return view('register_admin');
})->name('admin.register.view');

// ADMIN
Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/register', [AdminController::class, 'register'])->name('register');

    Route::middleware('auth:admin')->group(
        function () {
            Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

            // CRUD BUKU
            Route::get('/buku', [App\Http\Controllers\Admin\BukuController::class, 'index'])->name('buku');
            Route::post('/buku', [App\Http\Controllers\Admin\BukuController::class, 'store'])->name('buku.store');
            Route::put('/buku/{id}', [App\Http\Controllers\Admin\BukuController::class, 'update'])->name('buku.update');
            Route::delete('/buku/{id}', [App\Http\Controllers\Admin\BukuController::class, 'destroy'])->name('buku.destroy');

            // CRUD SISWA (ANGGOTA)
            Route::get('/siswa', [App\Http\Controllers\Admin\SiswaController::class, 'index'])->name('siswa');
            Route::post('/siswa', [App\Http\Controllers\Admin\SiswaController::class, 'store'])->name('siswa.store');
            Route::put('/siswa/{nis}', [App\Http\Controllers\Admin\SiswaController::class, 'update'])->name('siswa.update');
            Route::delete('/siswa/{nis}', [App\Http\Controllers\Admin\SiswaController::class, 'destroy'])->name('siswa.destroy');

            // TRANSAKSI (PEMINJAMAN)
            Route::get('/peminjaman', [App\Http\Controllers\Admin\PeminjamanController::class, 'index'])->name('peminjaman');
            Route::post('/peminjaman', [App\Http\Controllers\Admin\PeminjamanController::class, 'store'])->name('peminjaman.store');
            Route::put('/peminjaman/{id}/kembali', [App\Http\Controllers\Admin\PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
            Route::delete('/peminjaman/{id}', [App\Http\Controllers\Admin\PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');

            Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        }
    );
});

// SISWA
Route::prefix('siswa')->name('siswa.')->group(function () {
    Route::post('/login', [SiswaController::class, 'login'])->name('login');

    Route::middleware('auth:siswa')->group(
        function () {
            Route::get(
                '/dashboard',
                function () {
                    $bukus = \App\Models\Buku::all();
                    $totalTerlambat = \App\Models\Peminjaman::where('id_siswa', auth()->guard('siswa')->user()->id_siswa)
                        ->where('status', 'Dipinjam')
                        ->where('tanggal_kembali', '<', now()->startOfDay())
                        ->count();
                    return view('siswa.dashboard', compact('bukus', 'totalTerlambat'));
                }
            )->name('dashboard');

            Route::get('/koleksi', [App\Http\Controllers\Siswa\PeminjamanController::class, 'index'])->name('koleksi');
            Route::get('/riwayat', [App\Http\Controllers\Siswa\PeminjamanController::class, 'riwayat'])->name('riwayat');

            Route::post('/pinjam', [App\Http\Controllers\Siswa\PeminjamanController::class, 'store'])->name('pinjam.store');
            Route::put('/kembali/{id}', [App\Http\Controllers\Siswa\PeminjamanController::class, 'kembali'])->name('pinjam.kembali');

            Route::post('/logout', [SiswaController::class, 'logout'])->name('logout');
        }
    );
});
