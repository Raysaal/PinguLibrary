<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | PINGU LIB</title>

    <!-- Link Panggil Bootstrap -->
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.min.css') }}">

    <!-- Link Font Teks -->
    <link href="{{ asset('assets/fonts/plus-jakarta-sans/plus-jakarta-sans.css') }}"
        rel="stylesheet">

    @yield('styles')
</head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f9ff; color: #0f172a; overflow-x: hidden;">

    <div style="display: flex; width: 100%;">

        <!-- Menu Samping Kiri -->
        <aside style="background-color: #ffffff; display: flex; flex-direction: column; flex-shrink: 0; padding: 1.5rem; width: 280px; height: 100vh; position: fixed; border-right: 1px solid rgba(14, 165, 233, 0.1); z-index: 1050;">
            
            <div style="display: flex; align-items: center; margin-bottom: 3rem; gap: 0.5rem;">
                <img src="{{ asset('image/Logo.png') }}" width="45">
                <span style="font-weight: 800; font-size: 1.6rem; letter-spacing: -1.5px;">PINGU<span
                        style="color: #0ea5e9;">LIB</span></span>
            </div>

            <nav style="flex-grow: 1;">
                <p style="text-transform: uppercase; font-weight: 800; margin-bottom: 1.5rem; padding-left: 0.5rem; color: #64748b; font-size: 0.75rem;">Menu Siswa</p>

                <ul style="display: flex; flex-direction: column; margin-bottom: auto; gap: 0.5rem; list-style: none; padding: 0;">
                    <li>
                        <a href="{{ route('siswa.dashboard') }}"
                           style="display: flex; align-items: center; font-weight: bold; border-radius: 1rem; padding: 1rem; text-decoration: none; {{ request()->routeIs('siswa.dashboard') ? 'color: #ffffff; background-color: #0ea5e9; box-shadow: 0 10px 25px rgba(14, 165, 233, 0.25);' : 'color: #6c757d; transition: all 0.3s ease;' }}"
                           onmouseover="{{ request()->routeIs('siswa.dashboard') ? '' : 'this.style.transform=\'translateX(8px)\'; this.style.color=\'#0ea5e9\'; this.style.backgroundColor=\'#f8fafc\'' }}"
                           onmouseout="{{ request()->routeIs('siswa.dashboard') ? '' : 'this.style.transform=\'translateX(0)\'; this.style.color=\'#6c757d\'; this.style.backgroundColor=\'transparent\'' }}">
                            <i class="bi bi-compass-fill" style="font-size: 1.25rem; margin-right: 1rem;"></i> Jelajah Buku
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
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @yield('scripts')
</body>

</html>