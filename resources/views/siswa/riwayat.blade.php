<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pinjam | PINGU LIB</title>

    <!-- Link Panggil Bootstrap -->
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link href="{{ asset('assets/fonts/plus-jakarta-sans/plus-jakarta-sans.css') }}" rel="stylesheet">
</head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f9ff; color: #0f172a; overflow-x: hidden;">

    <div style="display: flex; width: 100%;">

        <!-- Menu Samping Kiri -->
        <aside style="background-color: #ffffff; display: flex; flex-direction: column; flex-shrink: 0; padding: 1.5rem; width: 280px; height: 100vh; position: fixed; border-right: 1px solid rgba(14, 165, 233, 0.1); z-index: 1050;">
            
            <div style="display: flex; align-items: center; margin-bottom: 3rem; gap: 0.5rem;">
                <img src="{{ asset('image/Logo.png') }}" width="45">
                <span style="font-weight: 800; font-size: 1.6rem; letter-spacing: -1.5px;">PINGU<span style="color: #0ea5e9;">LIB</span></span>
            </div>

            <nav style="flex-grow: 1;">
                <p style="text-transform: uppercase; font-weight: 800; margin-bottom: 1.5rem; padding-left: 0.5rem; color: #64748b; font-size: 0.75rem;">Menu Siswa</p>

                <ul style="display: flex; flex-direction: column; margin-bottom: auto; gap: 0.5rem; list-style: none; padding: 0;">
                    <li>
                        <a href="{{ route('siswa.dashboard') }}"
                           style="display: flex; align-items: center; font-weight: bold; border-radius: 1rem; padding: 1rem; text-decoration: none; {{ request()->routeIs('siswa.dashboard') ? 'color: #ffffff; background-color: #0ea5e9; box-shadow: 0 10px 25px rgba(14, 165, 233, 0.25);' : 'color: #6c757d; transition: all 0.3s ease;' }}"
                           onmouseover="{{ request()->routeIs('siswa.dashboard') ? '' : 'this.style.transform=\'translateX(8px)\'; this.style.color=\'#0ea5e9\'; this.style.backgroundColor=\'#f8fafc\'' }}"
                           onmouseout="{{ request()->routeIs('siswa.dashboard') ? '' : 'this.style.transform=\'translateX(0)\'; this.style.color=\'#6c757d\'; this.style.backgroundColor=\'transparent\'' }}">
                            <i class="bi bi-collection-fill" style="font-size: 1.25rem; margin-right: 1rem;"></i> Daftar Buku
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('siswa.koleksi') }}"
                           style="display: flex; align-items: center; font-weight: bold; border-radius: 1rem; padding: 1rem; text-decoration: none; {{ request()->routeIs('siswa.koleksi') ? 'color: #ffffff; background-color: #0ea5e9; box-shadow: 0 10px 25px rgba(14, 165, 233, 0.25);' : 'color: #6c757d; transition: all 0.3s ease;' }}"
                           onmouseover="{{ request()->routeIs('siswa.koleksi') ? '' : 'this.style.transform=\'translateX(8px)\'; this.style.color=\'#0ea5e9\'; this.style.backgroundColor=\'#f8fafc\'' }}"
                           onmouseout="{{ request()->routeIs('siswa.koleksi') ? '' : 'this.style.transform=\'translateX(0)\'; this.style.color=\'#6c757d\'; this.style.backgroundColor=\'transparent\'' }}">
                            <i class="bi bi-heart-fill" style="font-size: 1.25rem; margin-right: 1rem;"></i> Koleksi Saya
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('siswa.riwayat') }}"
                           style="display: flex; align-items: center; font-weight: bold; border-radius: 1rem; padding: 1rem; text-decoration: none; {{ request()->routeIs('siswa.riwayat') ? 'color: #ffffff; background-color: #0ea5e9; box-shadow: 0 10px 25px rgba(14, 165, 233, 0.25);' : 'color: #6c757d; transition: all 0.3s ease;' }}"
                           onmouseover="{{ request()->routeIs('siswa.riwayat') ? '' : 'this.style.transform=\'translateX(8px)\'; this.style.color=\'#0ea5e9\'; this.style.backgroundColor=\'#f8fafc\'' }}"
                           onmouseout="{{ request()->routeIs('siswa.riwayat') ? '' : 'this.style.transform=\'translateX(0)\'; this.style.color=\'#6c757d\'; this.style.backgroundColor=\'transparent\'' }}">
                            <i class="bi bi-clock-history" style="font-size: 1.25rem; margin-right: 1rem;"></i> Riwayat Pinjam
                        </a>
                    </li>
                </ul>
            </nav>

            <form action="{{ route('siswa.logout') }}" method="POST" style="margin-top: auto;">
                @csrf
                <button type="submit" style="display: flex; align-items: center; justify-content: flex-start; font-weight: bold; width: 100%; color: #dc3545; border-radius: 1rem; padding: 1rem; text-decoration: none; border: none; background: transparent; transition: all 0.3s ease;"
                        onmouseover="this.style.transform='translateX(8px)'; this.style.color='#dc3545'; this.style.backgroundColor='#f8fafc'"
                        onmouseout="this.style.transform='translateX(0)'; this.style.color='#dc3545'; this.style.backgroundColor='transparent'">
                    <i class="bi bi-box-arrow-left" style="font-size: 1.25rem; margin-right: 1rem;"></i> Keluar
                </button>
            </form>
        </aside>

        <!-- Area Konten Utama -->
        <main style="flex-grow: 1; min-height: 100vh; padding: 3rem; margin-left: 280px; width: calc(100% - 280px);">
            
            <div style="background: white; padding: 10px 20px; border-radius: 100px; display: flex; align-items: center; gap: 12px; border: 1px solid rgba(14, 165, 233, 0.15); margin-bottom: 40px; width: fit-content;">
                <div style="width: 32px; height: 32px; background: #0ea5e9; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem;">
                    {{ substr(auth()->guard('siswa')->user()->nama_siswa, 0, 1) }}
                </div>
                <span style="font-weight: 700; font-size: 0.9rem;">Riwayat Transaksi: {{ auth()->guard('siswa')->user()->nama_siswa }}</span>
            </div>

            <div style="background: white; border-radius: 35px; border: 1px solid rgba(14, 165, 233, 0.1); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.03); padding: 35px;">
                <div style="margin-bottom: 30px;">
                    <h3 style="font-weight: 800; letter-spacing: -1px; margin: 0;">Catatan Peminjaman</h3>
                    <p style="color: #64748b; margin: 0;">Berikut adalah detail buku yang pernah kamu pinjam.</p>
                </div>

                <div class="table-responsive">
                    <table class="table" style="margin-bottom: 0;">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th style="padding: 20px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; border-radius: 20px 0 0 20px;">
                                    Detail Buku
                                </th>
                                <th style="padding: 20px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: center;">
                                    Tgl Pinjam
                                </th>
                                <th style="padding: 20px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: center;">
                                    Tgl Kembali
                                </th>
                                <th style="padding: 20px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: center; border-radius: 0 20px 20px 0;">
                                    Status
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayats as $r)
                                <tr>
                                    <td style="padding: 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9;">
                                        <div style="font-weight: 800; color: #0f172a; font-size: 1rem;">
                                            {{ $r->details->first()->buku->judul_buku }}
                                        </div>
                                        <div style="color: #64748b; font-size: 0.8rem; font-weight: 600;">
                                            {{ $r->details->first()->buku->kategori->nama_kategori }}
                                        </div>
                                    </td>
                                    <td style="padding: 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; text-align: center; color: #64748b; font-weight: 700;">
                                        {{ $r->tanggal_pinjam }}
                                    </td>
                                    <td style="padding: 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; text-align: center; color: #64748b;">
                                        {{ $r->tanggal_kembali ?: '-' }}
                                    </td>
                                    <td style="padding: 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; text-align: center;">
                                        @php
                                            $terlambat = false;
                                            $hariTerlambat = 0;
                                            $denda = 0;
                                            if($r->status === 'Dipinjam' && $r->tanggal_kembali && \Carbon\Carbon::now()->startOfDay()->gt(\Carbon\Carbon::parse($r->tanggal_kembali)->startOfDay())) {
                                                $terlambat = true;
                                                $hariTerlambat = \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($r->tanggal_kembali)->startOfDay());
                                                $denda = $hariTerlambat * 5000;
                                            }
                                        @endphp

                                        @if($r->status == 'Dipinjam')
                                            @if($terlambat)
                                                <div style="display: flex; flex-direction: column; gap: 4px; align-items: center;">
                                                    <span style="padding: 8px 16px; border-radius: 12px; font-weight: 800; font-size: 0.75rem; background: #ef4444; color: white; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);">
                                                        LATE ({{ $hariTerlambat }} Hari)
                                                    </span>
                                                    <span style="font-size: 0.7rem; font-weight: 800; color: #dc3545;">Denda: Rp {{ number_format($denda, 0, ',', '.') }}</span>
                                                </div>
                                            @else
                                                <span style="padding: 8px 16px; border-radius: 12px; font-weight: 800; font-size: 0.75rem; background: #0ea5e9; color: white;">
                                                    DIPINJAM
                                                </span>
                                            @endif
                                        @else
                                            <span style="padding: 8px 16px; border-radius: 12px; font-weight: 800; font-size: 0.75rem; background: #10b981; color: white;">
                                                KEMBALI
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 60px; color: #64748b;">
                                        <i class="bi bi-clock-history" style="font-size: 3rem; display: block; margin-bottom: 15px; opacity: 0.2;"></i>
                                        <p style="margin: 0; font-weight: 700;">Belum ada riwayat peminjaman buku.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>