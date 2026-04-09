<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Saya | PINGU LIB</title>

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
            
            <!-- Bagian Header Judul -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 45px;">
                <div>
                    <h2 style="font-weight: 800; letter-spacing: -1.5px; margin: 0;">Buku yang Sedang Kamu Pinjam <i class="bi bi-journal-bookmark-fill" style="color: #0ea5e9;"></i></h2>
                    <p style="color: #64748b; margin: 5px 0 0 0; font-weight: 500;">Pastikan kembalikan tepat waktu ya!</p>
                </div>
                <div style="background: white; padding: 10px 25px; border-radius: 100px; display: flex; align-items: center; gap: 15px; border: 1px solid rgba(14, 165, 233, 0.15); box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <div style="width: 38px; height: 38px; background: #0ea5e9; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800;">
                        {{ substr(Auth::guard('siswa')->user()->nama_siswa, 0, 1) }}
                    </div>
                    <div>
                        <p style="margin: 0; font-weight: 800; font-size: 0.95rem;">
                            {{ Auth::guard('siswa')->user()->nama_siswa }}
                        </p>
                        <p style="margin: 0; color: #64748b; font-size: 0.75rem; font-weight: 600;">NIS:
                            {{ Auth::guard('siswa')->user()->nis }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Notifikasi Jika Berhasil -->
            @if(session('success'))
                <div style="background: #ecfdf5; border-radius: 20px; padding: 20px; border: 1px solid #10b981; color: #047857; margin-bottom: 40px; display: flex; align-items: center; gap: 15px; font-weight: 700;">
                    <i class="bi bi-check-circle-fill" style="font-size: 1.5rem;"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Susunan Daftar Buku -->
            <div class="row g-4">
                @forelse($peminjamans as $p)
                    <div class="col-md-6 col-lg-4">
                        <div style="background: white; border-radius: 30px; padding: 25px; border: 1px solid rgba(14, 165, 233, 0.1); box-shadow: 0 10px 30px rgba(0,0,0,0.02); display: flex; gap: 20px; align-items: center; transition: 0.3s;"
                             onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 35px rgba(14, 165, 233, 0.1)'"
                             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.02)'">

                            <div style="width: 100px; height: 140px; border-radius: 15px; overflow: hidden; background: #f8fafc; flex-shrink: 0; border: 1px solid #f1f5f9;">
                                @if($p->details->first()->buku->foto)
                                    <img src="{{ asset('images/buku/' . $p->details->first()->buku->foto) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #cbd5e1;">
                                        <i class="bi bi-book" style="font-size: 2rem;"></i>
                                    </div>
                                @endif
                            </div>

                            <div style="flex-grow: 1;">
                                <h6 style="font-weight: 800; color: #0f172a; margin-bottom: 5px; line-height: 1.4;">
                                    {{ $p->details->first()->buku->judul_buku }}
                                </h6>
                                <p style="color: #64748b; font-size: 0.75rem; font-weight: 600; margin-bottom: 12px;">
                                    <i class="bi bi-calendar-event me-1"></i> Dipinjam:
                                    {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->translatedFormat('d M Y') }}
                                </p>

                                <div style="margin-bottom: 15px;">
                                    <span style="padding: 5px 12px; border-radius: 8px; font-size: 0.65rem; font-weight: 800; background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5;">
                                        SEDANG DIPINJAM
                                    </span>
                                </div>

                                <form action="{{ route('siswa.pinjam.kembali', $p->id_peminjaman) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button type="submit"
                                            style="width: 100%; background: #0ea5e9; color: white; border: none; padding: 10px; border-radius: 12px; font-weight: 800; font-size: 0.8rem; transition: 0.3s;"
                                            onmouseover="this.style.background='#0284c7'"
                                            onmouseout="this.style.background='#0ea5e9'"
                                            onclick="return confirm('Apakah kamu yakin ingin mengembalikan buku ini?')">
                                        Kembalikan Buku
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div style="background: white; border-radius: 35px; padding: 80px 40px; text-align: center; border: 1px solid rgba(14, 165, 233, 0.1); box-shadow: 0 15px 40px rgba(0,0,0,0.02);">
                            <div style="width: 120px; height: 120px; background: #f0f9ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                                <i class="bi bi-journal-check" style="font-size: 3.5rem; color: #0ea5e9;"></i>
                            </div>
                            <h4 style="font-weight: 800; color: #0f172a; margin-bottom: 10px;">Wah, koleksimu kosong nih!</h4>
                            <p style="color: #64748b; font-weight: 500; margin-bottom: 30px;">Kamu tidak sedang meminjam buku apapun saat ini.</p>
                            <a href="{{ route('siswa.dashboard') }}"
                               style="display: inline-flex; align-items: center; gap: 10px; background: #0ea5e9; color: white; text-decoration: none; padding: 15px 35px; border-radius: 18px; font-weight: 800; transition: 0.3s; box-shadow: 0 10px 25px rgba(14, 165, 233, 0.3);"
                               onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 30px rgba(14, 165, 233, 0.4)'"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 25px rgba(14, 165, 233, 0.3)'">
                                Mulai Jelajah Buku <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

        </main>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>