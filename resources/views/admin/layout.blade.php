<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | PINGU LIBRARY ADMIN</title>

    <!-- Link Panggil Bootstrap -->
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.min.css') }}">

    <!-- Link Font Teks -->
    <link href="{{ asset('assets/fonts/plus-jakarta-sans/plus-jakarta-sans.css') }}"
        rel="stylesheet">
    @yield('styles')
</head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #0f172a; margin: 0; overflow-x: hidden;">

    <aside style="width: 280px; height: 100vh; position: fixed; left: 0; top: 0; background: #ffffff; border-right: 1px solid rgba(14, 165, 233, 0.1); padding: 30px; z-index: 1050; display: flex; flex-direction: column; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 40px; padding-left: 10px;">
            <img src="{{ asset('image/Logo.png') }}" width="40" alt="Logo">
            <span style="font-size: 1.5rem; font-weight: 800; letter-spacing: -1px; color: #0f172a;">PINGU<span style="color: #0ea5e9;">LIB</span></span>
        </div>

        <nav style="flex-grow: 1;">
            <p style="color: #64748b; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; margin-bottom: 20px; padding-left: 15px; letter-spacing: 1px;">
                Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}"
               style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: all 0.3s ease; {{ request()->routeIs('admin.dashboard') ? 'background: #0ea5e9; color: #ffffff; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);' : 'color: #64748b;' }}"
               onmouseover="{{ request()->routeIs('admin.dashboard') ? '' : 'this.style.background=\'#f1f5f9\'; this.style.color=\'#0ea5e9\'; this.style.transform=\'translateX(5px)\'' }}"
               onmouseout="{{ request()->routeIs('admin.dashboard') ? '' : 'this.style.background=\'transparent\'; this.style.color=\'#64748b\'; this.style.transform=\'translateX(0)\'' }}">
                <i class="bi bi-grid-1x2-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Dashboard
            </a>

            <a href="{{ route('admin.buku') }}"
               style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: all 0.3s ease; {{ request()->routeIs('admin.buku*') ? 'background: #0ea5e9; color: #ffffff; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);' : 'color: #64748b;' }}"
               onmouseover="{{ request()->routeIs('admin.buku*') ? '' : 'this.style.background=\'#f1f5f9\'; this.style.color=\'#0ea5e9\'; this.style.transform=\'translateX(5px)\'' }}"
               onmouseout="{{ request()->routeIs('admin.buku*') ? '' : 'this.style.background=\'transparent\'; this.style.color=\'#64748b\'; this.style.transform=\'translateX(0)\'' }}">
                <i class="bi bi-collection-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Daftar Buku
            </a>

            <a href="{{ route('admin.siswa') }}"
               style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: all 0.3s ease; {{ request()->routeIs('admin.siswa*') ? 'background: #0ea5e9; color: #ffffff; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);' : 'color: #64748b;' }}"
               onmouseover="{{ request()->routeIs('admin.siswa*') ? '' : 'this.style.background=\'#f1f5f9\'; this.style.color=\'#0ea5e9\'; this.style.transform=\'translateX(5px)\'' }}"
               onmouseout="{{ request()->routeIs('admin.siswa*') ? '' : 'this.style.background=\'transparent\'; this.style.color=\'#64748b\'; this.style.transform=\'translateX(0)\'' }}">
                <i class="bi bi-people-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Data Siswa
            </a>

            <a href="{{ route('admin.peminjaman') }}"
               style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: all 0.3s ease; {{ request()->routeIs('admin.peminjaman*') ? 'background: #0ea5e9; color: #ffffff; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);' : 'color: #64748b;' }}"
               onmouseover="{{ request()->routeIs('admin.peminjaman*') ? '' : 'this.style.background=\'#f1f5f9\'; this.style.color=\'#0ea5e9\'; this.style.transform=\'translateX(5px)\'' }}"
               onmouseout="{{ request()->routeIs('admin.peminjaman*') ? '' : 'this.style.background=\'transparent\'; this.style.color=\'#64748b\'; this.style.transform=\'translateX(0)\'' }}">
                <i class="bi bi-arrow-left-right" style="font-size: 1.25rem; margin-right: 12px;"></i> Transaksi
            </a>
        </nav>

        <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit" style="display: flex; align-items: center; width: 100%; border: none; background: transparent; color: #ef4444; padding: 14px 18px; font-weight: 700; cursor: pointer; transition: 0.3s;">
                <i class="bi bi-box-arrow-left" style="font-size: 1.25rem; margin-right: 12px;"></i> Keluar
            </button>
        </form>
    </aside>

    <main style="margin-left: 280px; padding: 40px; min-height: 100vh;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); padding: 15px 25px; border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.5); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);">
            <div>
                <h4 style="font-weight: 800; margin: 0; letter-spacing: -0.5px;">@yield('header_title')</h4>
                <p class="text-muted small m-0" style="color: #64748b;">@yield('header_subtitle')</p>
            </div>
            <div style="display: flex; align-items: center; gap: 12px; background: white; padding: 8px 16px; border-radius: 100px; border: 1px solid rgba(14, 165, 233, 0.1);">
                <div style="width: 35px; height: 35px; border-radius: 50%; background: #0ea5e9; color: white; display: flex; align-items: center; justify-content: center; font-weight: 800;">
                    {{ substr(auth()->guard('admin')->user()->nama, 0, 1) }}
                </div>
                <div class="d-none d-md-block">
                    <p style="margin: 0; font-weight: bold; font-size: 0.9rem;">{{ auth()->guard('admin')->user()->nama }}</p>
                    <p style="margin: 0; color: #64748b; font-size: 0.7rem;">Administrator</p>
                </div>
            </div>
        </div>

        @yield('content')
    </main>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @yield('scripts')
</body>

</html>