<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PINGU LIBRARY | Beranda</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link href="{{ asset('assets/fonts/plus-jakarta-sans/plus-jakarta-sans.css') }}"
        rel="stylesheet">
</head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #0f172a;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top"
        style="background: rgba(255,255,255,0.9); backdrop-filter: blur(10px); border-bottom: 1px solid #e2e8f0;">
        <div class="container py-2">
            <a class="navbar-brand fw-bolder d-flex align-items-center gap-2" href="#">
                <img src="{{ asset('image/Logo.png') }}" width="36" alt="Logo">
                <span>PINGU<span style="color: #0ea5e9;">LIB</span></span>
            </a>
            <!-- Tombol Menu Untuk HP -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navTogle">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navTogle">
                <div class="ms-auto d-flex flex-column flex-lg-row gap-3 mt-3 mt-lg-0 align-items-lg-center">
                    <a href="#fitur" class="text-secondary fw-bold text-decoration-none px-3 py-2">Layanan Kami</a>
                    <a href="{{ route('login') }}"
                        style="background-color: #0ea5e9; color: white; border-radius: 14px; padding: 10px 25px; font-weight: 800; transition: 0.3s; border: none; text-decoration: none;"
                        onmouseover="this.style.backgroundColor='#0284c7'; this.style.transform='translateY(-2px)';"
                        onmouseout="this.style.backgroundColor='#0ea5e9'; this.style.transform='translateY(0)';">Masuk /
                        Daftar</a>
                </div>
            </div>
        </div>
    </nav>


    <section style="padding: 140px 0 80px; background-color: #e0f2fe;">
        <div class="container">
            <div class="row align-items-center g-5">
                    <div class="col-lg-6 text-center text-lg-start">
                        <h1 class="mb-4 display-4 fw-bolder"
                            style="letter-spacing: -1.5px; line-height: 1.15; color: #0c4a6e;">
                            Cek Daftar Buku dari <span style="color: #0284c7;">Layar HP-mu.</span>
                        </h1>
                        <p class="fw-medium fs-5 mb-5" style="line-height: 1.6; color: #334155;">
                            PINGULIB membantumu mengecek stok buku yang ada di rak perpustakaan sekolah, sekaligus
                            mengingatkan buku apa saja yang sedang kamu pinjam.
                        </p>
                        <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start">
                            <a href="{{ route('login') }}"
                                style="background-color: #0ea5e9; color: white; border-radius: 14px; padding: 16px 30px; font-size: 1.1rem; font-weight: 800; transition: 0.3s; border: none; box-shadow: 0 8px 15px rgba(14, 165, 233, 0.2); text-decoration: none;"
                                onmouseover="this.style.backgroundColor='#0284c7'; this.style.transform='translateY(-2px)';"
                                onmouseout="this.style.backgroundColor='#0ea5e9'; this.style.transform='translateY(0)';">Mulai
                                Meminjam</a>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center text-lg-end">
                        <div class="p-4 bg-white rounded-5 shadow-sm border" style="display: inline-block;">
                            <img src="{{ asset('image/1.png') }}" class="img-fluid rounded-4"
                                style="box-shadow: 0 10px 20px rgba(0,0,0,0.05);" alt="Pingu Library App">
                        </div>
                    </div>
                </div>
        </div>
    </section>

    <!-- Fasilitas web -->
    <section id="fitur" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h5 class="text-info fw-bold mb-2">FASILITAS KAMI</h5>
                <h2 class="fw-bolder text-dark" style="letter-spacing: -1px;">Fitur Aplikasi PINGULIB</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center text-md-start"
                        style="background: white; border-radius: 20px; padding: 35px; border: 1px solid #e2e8f0; transition: 0.3s; height: 100%;"
                        onmouseover="this.style.borderColor='#bae6fd'; this.style.boxShadow='0 15px 30px rgba(14, 165, 233, 0.1)'; this.style.transform='translateY(-5px)';"
                        onmouseout="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                        <div style="width: 60px; height: 60px; border-radius: 16px; background: #f0f9ff; color: #0ea5e9; font-size: 1.7rem; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;"
                            class="mx-auto mx-md-0">
                            <i class="bi bi-search"></i>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Cari Buku Cepat</h4>
                        <p class="text-secondary fw-medium m-0">Ketik judul untuk temukan buku favoritmu dan langsung cek sisa stok rak secara real-time.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center text-md-start"
                        style="background: white; border-radius: 20px; padding: 35px; border: 1px solid #e2e8f0; transition: 0.3s; height: 100%;"
                        onmouseover="this.style.borderColor='#bae6fd'; this.style.boxShadow='0 15px 30px rgba(14, 165, 233, 0.1)'; this.style.transform='translateY(-5px)';"
                        onmouseout="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                        <div style="width: 60px; height: 60px; border-radius: 16px; background: #f0fdf4; color: #10b981; font-size: 1.7rem; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;"
                            class="mx-auto mx-md-0">
                            <i class="bi bi-journal-bookmark-fill"></i>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Pantau Riwayat</h4>
                        <p class="text-secondary fw-medium m-0">Intip buku yang sedang kamu pinjam dan rekap riwayat peminjamanmu agar tidak lupa jadwal kembali.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center text-md-start"
                        style="background: white; border-radius: 20px; padding: 35px; border: 1px solid #e2e8f0; transition: 0.3s; height: 100%;"
                        onmouseover="this.style.borderColor='#bae6fd'; this.style.boxShadow='0 15px 30px rgba(14, 165, 233, 0.1)'; this.style.transform='translateY(-5px)';"
                        onmouseout="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'; this.style.transform='translateY(0)';">
                        <div style="width: 60px; height: 60px; border-radius: 16px; background: #fff1f2; color: #f43f5e; font-size: 1.7rem; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;"
                            class="mx-auto mx-md-0">
                            <i class="bi bi-hand-index-thumb-fill"></i>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Pinjam 1-Klik</h4>
                        <p class="text-secondary fw-medium m-0">Pengajuan peminjaman kini praktis! Tinggal klik tombol Pinjam dari HP-mu, sistem otomatis memproses.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container pt-3">
            <div class="row g-4 mb-5">
                <div class="col-lg-5 text-center text-lg-start">
                    <div class="d-flex align-items-center justify-content-center justify-content-lg-start gap-2 mb-3">
                        <img src="{{ asset('image/Logo.png') }}" width="38" alt="Logo"
                            style="filter: brightness(0) invert(1);">
                        <h4 class="fw-bolder m-0" style="letter-spacing: -1px;">PINGU<span
                                style="color: #0ea5e9;">LIB</span></h4>
                    </div>
                    <p class="text-secondary fw-medium m-0" style="line-height: 1.8;">Aplikasi web sekolah yang dibuat
                        khusus untuk mempermudah peminjaman buku tanpa harus repot mengecek data secara manual.</p>
                </div>
                <div class="col-lg-3 text-center text-lg-start">
                    <h6 class="fw-bold text-white mb-4" style="letter-spacing: 0.5px;">MENU CEPAT</h6>
                    <div class="d-flex flex-column gap-3">
                        <a href="{{ route('login') }}" class="text-secondary text-decoration-none fw-medium"
                            onmouseover="this.style.color='#0ea5e9'" onmouseout="this.style.color='#6c757d'"
                            style="transition: 0.3s;"><i class="bi bi-chevron-right me-1"
                                style="font-size: 0.8rem;"></i> Masuk Siswa</a>
                        <a href="{{ route('login') }}" class="text-secondary text-decoration-none fw-medium"
                            onmouseover="this.style.color='#0ea5e9'" onmouseout="this.style.color='#6c757d'"
                            style="transition: 0.3s;"><i class="bi bi-chevron-right me-1"
                                style="font-size: 0.8rem;"></i> Masuk Admin </a>
                        <a href="{{ route('admin.register.view') }}" class="text-secondary text-decoration-none fw-medium"
                            onmouseover="this.style.color='#0ea5e9'" onmouseout="this.style.color='#6c757d'"
                            style="transition: 0.3s;"><i class="bi bi-chevron-right me-1"
                                style="font-size: 0.8rem;"></i> Daftar Akun Petugas</a>
                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-start">
                    <h6 class="fw-bold text-white mb-4" style="letter-spacing: 0.5px;">KONTAK</h6>
                    <p class="text-secondary fw-medium m-0 mb-3"><i class="bi bi-geo-alt-fill me-2 text-info"></i> SMK
                        Negeri 4 Tangerang</p>
                    <p class="text-secondary fw-medium m-0 mb-3"><i class="bi bi-envelope-at-fill me-2 text-info"></i>
                        info@smkn4tangerang.sch.id</p>
                    <p class="text-secondary fw-medium m-0"><i class="bi bi-telephone-fill me-2 text-info"></i> (021)
                        1234-5678</p>
                </div>
            </div>
            <hr class="border-secondary mb-4" style="opacity: 0.2">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="text-secondary fw-bold mb-3 mb-md-0" style="font-size: 0.9rem;">&copy; 2026 Dikembangkan oleh
                    <span style="color: #0ea5e9;">Raisa al Jahra</span>.</p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-outline-secondary rounded-circle"
                        style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-color: rgba(255,255,255,0.1);"><i
                            class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-outline-secondary rounded-circle"
                        style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-color: rgba(255,255,255,0.1);"><i
                            class="bi bi-browser-chrome"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
