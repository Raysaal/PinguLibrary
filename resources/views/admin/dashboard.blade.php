<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | PINGU LIBRARY</title>

    <!-- Link Panggil Bootstrap -->
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.min.css') }}">

    <!-- Link Font Teks -->
    <link href="{{ asset('assets/fonts/plus-jakarta-sans/plus-jakarta-sans.css') }}"
        rel="stylesheet">
</head>

<body
    style="font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; color: #0f172a; margin: 0; overflow-x: hidden;">

    <!-- Menu Samping Kiri -->
    <div
        style="width: 280px; height: 100vh; position: fixed; left: 0; top: 0; background: #ffffff; border-right: 1px solid rgba(0,0,0,0.05); padding: 30px; z-index: 1000; display: flex; flex-direction: column;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 40px; padding-left: 10px;">
            <img src="{{ asset('image/Logo.png') }}" width="40">
            <span style="font-size: 1.5rem; font-weight: 800; letter-spacing: -1.5px; color: #0f172a;">PINGU<span
                    style="color: #0ea5e9;">LIB</span></span>
        </div>

        <div style="flex-grow: 1;">
            <p
                style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: #64748b; margin-bottom: 20px; letter-spacing: 1px; padding-left: 10px;">
                Menu Admin</p>

            <a href="{{ route('admin.dashboard') }}"
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; background: #0ea5e9; color: #ffffff; font-weight: 700; border-radius: 16px; margin-bottom: 8px; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);">
                <i class="bi bi-grid-1x2-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Beranda
            </a>

            <a href="{{ route('admin.buku') }}"
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; color: #64748b; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: 0.3s;"
                onmouseover="this.style.background='#f1f5f9'; this.style.color='#0ea5e9'; this.style.transform='translateX(5px)'"
                onmouseout="this.style.background='transparent'; this.style.color='#64748b'; this.style.transform='translateX(0)'">
                <i class="bi bi-collection-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Daftar Buku
            </a>

            <a href="{{ route('admin.siswa') }}"
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; color: #64748b; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: 0.3s;"
                onmouseover="this.style.background='#f1f5f9'; this.style.color='#0ea5e9'; this.style.transform='translateX(5px)'"
                onmouseout="this.style.background='transparent'; this.style.color='#64748b'; this.style.transform='translateX(0)'">
                <i class="bi bi-people-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Data Siswa
            </a>

            <a href="{{ route('admin.peminjaman') }}"
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; color: #64748b; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: 0.3s;"
                onmouseover="this.style.background='#f1f5f9'; this.style.color='#0ea5e9'; this.style.transform='translateX(5px)'"
                onmouseout="this.style.background='transparent'; this.style.color='#64748b'; this.style.transform='translateX(0)'">
                <i class="bi bi-arrow-left-right" style="font-size: 1.25rem; margin-right: 12px;"></i> Transaksi
            </a>
        </div>

        <div style="margin-top: auto;">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                    style="width: 100%; border: none; background: transparent; color: #ef4444; font-weight: 700; display: flex; align-items: center; padding: 14px 18px; gap: 12px; cursor: pointer; transition: 0.3s;"
                    onmouseover="this.style.transform='translateX(8px)'; this.style.background='#fff1f2'"
                    onmouseout="this.style.transform='translateX(0)'; this.style.background='transparent'">
                    <i class="bi bi-box-arrow-left" style="font-size: 1.25rem;"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    <!-- Area Konten Utama -->
    <div style="margin-left: 280px; padding: 40px; min-height: 100vh;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div>
                <h2 style="font-weight: 800; letter-spacing: -1px; margin: 0;">Halo,
                    {{ explode(' ', auth()->guard('admin')->user()->nama)[0] }}! <i class="bi bi-emoji-smile-fill" style="color: #f59e0b;"></i>
                </h2>
                <p style="color: #64748b; margin: 0;">Inilah ringkasan aktivitas perpustakaan hari ini.</p>
            </div>
            <div
                style="display: flex; align-items: center; gap: 12px; background: white; padding: 8px 20px; border-radius: 100px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); border: 1px solid rgba(0,0,0,0.05);">
                <div
                    style="width: 35px; height: 35px; background: #0ea5e9; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800;">
                    {{ substr(auth()->guard('admin')->user()->nama, 0, 1) }}
                </div>
                <div>
                    <p style="margin: 0; font-weight: 700; font-size: 0.9rem;">
                        {{ auth()->guard('admin')->user()->nama }}
                    </p>
                    <p style="margin: 0; color: #64748b; font-size: 0.75rem;">Administrator</p>
                </div>
            </div>
        </div>
        
        <!-- Peringatan Denda (Muncul jika ada yang telat) -->
        @if($totalTerlambat > 0)
        <div style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); border-radius: 25px; padding: 20px 30px; margin-bottom: 35px; color: white; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 15px 30px rgba(239, 68, 68, 0.2);">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    <i class="bi bi- megaphone-fill"></i>
                </div>
                <div>
                    <h5 style="font-weight: 800; margin: 0; letter-spacing: -0.5px;">WASPADA: ADA {{ $totalTerlambat }} KETERLAMBATAN!</h5>
                    <p style="margin: 0; opacity: 0.9; font-size: 0.85rem; font-weight: 600;">Beberapa siswa melewati batas waktu resmi. Segera tindak lanjuti penagihan denda.</p>
                </div>
            </div>
            <a href="{{ route('admin.peminjaman') }}" style="background: white; color: #ef4444; padding: 10px 24px; border-radius: 12px; font-weight: 800; font-size: 0.85rem; text-decoration: none; transition: 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                Cek Detail
            </a>
        </div>
        @endif

        <!-- Stats Grid -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div style="background: #ffffff; border-radius: 30px; padding: 25px; border-left: 6px solid #0ea5e9; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02); transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-5px)'"
                    onmouseout="this.style.transform='translateY(0)'">
                    <div
                        style="width: 50px; height: 50px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 15px; background: rgba(14, 165, 233, 0.1); color: #0ea5e9;">
                        <i class="bi bi-book"></i>
                    </div>
                    <p
                        style="color: #64748b; font-size: 0.75rem; font-weight: 800; margin-bottom: 5px; text-transform: uppercase;">
                        TOTAL BUKU</p>
                    <h3 style="font-weight: 800; margin: 0;">{{ $totalBuku }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div style="background: #ffffff; border-radius: 30px; padding: 25px; border-left: 6px solid #f59e0b; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02); transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-5px)'"
                    onmouseout="this.style.transform='translateY(0)'">
                    <div
                        style="width: 50px; height: 50px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 15px; background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <p
                        style="color: #64748b; font-size: 0.75rem; font-weight: 800; margin-bottom: 5px; text-transform: uppercase;">
                        DIPINJAM</p>
                    <h3 style="font-weight: 800; margin: 0;">{{ $totalDipinjam }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div style="background: #ffffff; border-radius: 30px; padding: 25px; border-left: 6px solid #10b981; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02); transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-5px)'"
                    onmouseout="this.style.transform='translateY(0)'">
                    <div
                        style="width: 50px; height: 50px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 15px; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                        <i class="bi bi-people"></i>
                    </div>
                    <p
                        style="color: #64748b; font-size: 0.75rem; font-weight: 800; margin-bottom: 5px; text-transform: uppercase;">
                        TOTAL SISWA</p>
                    <h3 style="font-weight: 800; margin: 0;">{{ $totalSiswa }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div style="background: #ffffff; border-radius: 30px; padding: 25px; border-left: 6px solid #ef4444; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02); transition: all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-5px)'"
                    onmouseout="this.style.transform='translateY(0)'">
                    <div
                        style="width: 50px; height: 50px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 15px; background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <p
                        style="color: #64748b; font-size: 0.75rem; font-weight: 800; margin-bottom: 5px; text-transform: uppercase;">
                        TERLAMBAT</p>
                    <h3 style="font-weight: 800; margin: 0;">{{ $totalTerlambat }}</h3>
                </div>
            </div>
        </div>

        <!-- Latest Transactions -->
        <div
            style="background: #ffffff; border-radius: 35px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02); padding: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h5 style="font-weight: 800; margin: 0;">Peminjaman Terbaru</h5>
                <a href="{{ route('admin.peminjaman') }}"
                    style="text-decoration: none; padding: 8px 16px; background: #f1f5f9; color: #0ea5e9; border-radius: 12px; font-weight: 700; font-size: 0.85rem;">Lihat
                    Semua</a>
            </div>

            <div class="table-responsive">
                <table class="table" style="margin-bottom: 0;">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th
                                style="padding: 15px 20px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; border-top-left-radius: 12px;">
                                Peminjam</th>
                            <th
                                style="padding: 15px 20px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">
                                Judul Buku</th>
                            <th
                                style="padding: 15px 20px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">
                                Tanggal</th>
                            <th
                                style="padding: 15px 20px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: center; border-top-right-radius: 12px;">
                                Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamanTerbaru as $p)
                            <tr>
                                <td style="padding: 20px; vertical-align: middle; border-bottom: 1px solid #f1f5f9;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div
                                            style="width: 32px; height: 32px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #64748b;">
                                            <i class="bi bi-person"></i>
                                        </div>
                                        <span style="font-weight: 700;">{{ $p->siswa->nama_siswa ?? 'Umum' }}</span>
                                    </div>
                                </td>
                                <td
                                    style="padding: 20px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: #64748b; font-weight: 600;">
                                    {{ $p->details->first()->buku->judul_buku ?? 'No Book' }}
                                </td>
                                <td
                                    style="padding: 20px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: #64748b; font-size: 0.9rem;">
                                    {{ $p->tanggal_pinjam }}
                                </td>
                                <td
                                    style="padding: 20px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; text-align: center;">
                                    @php
                                        $terlambat = false;
                                        $hariTerlambat = 0;
                                        $denda = 0;
                                        if($p->status === 'Dipinjam' && $p->tanggal_kembali && \Carbon\Carbon::now()->startOfDay()->gt(\Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay())) {
                                            $terlambat = true;
                                            $hariTerlambat = \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay());
                                            $denda = $hariTerlambat * 5000;
                                        }
                                    @endphp

                                    @if($p->status == 'Dipinjam')
                                        @if($terlambat)
                                            <div style="display: flex; flex-direction: column; gap: 4px; align-items: center;">
                                                <span style="padding: 6px 12px; border-radius: 10px; font-weight: 800; font-size: 0.7rem; background: #ef4444; color: white;">
                                                    LATE {{ $hariTerlambat }} HARI
                                                </span>
                                                <span style="font-size: 0.65rem; font-weight: 800; color: #dc3545;">Rp {{ number_format($denda, 0, ',', '.') }}</span>
                                            </div>
                                        @else
                                            <span style="padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.75rem; background: #0ea5e9; color: white;">
                                                DIPINJAM
                                            </span>
                                        @endif
                                    @else
                                        <span style="padding: 8px 16px; border-radius: 10px; font-weight: 700; font-size: 0.75rem; background: #10b981; color: white;">
                                            KEMBALI
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px; color: #64748b;">Belum ada
                                    transaksi terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
