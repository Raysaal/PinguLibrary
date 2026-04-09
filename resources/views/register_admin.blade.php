<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Petugas | PINGU LIBRARY</title>

    <!-- Link Panggil Bootstrap -->
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.min.css') }}">

    <!-- Link Font Teks -->
    <link href="{{ asset('assets/fonts/plus-jakarta-sans/plus-jakarta-sans.css') }}"
        rel="stylesheet">
</head>

<body
    style="font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 20px;">

    <div
        style="width: 100%; max-width: 1100px; background-color: #ffffff; border-radius: 40px; overflow: hidden; box-shadow: 0 40px 80px rgba(0, 0, 0, 0.05); border: 1px solid #bae6fd; display: flex;">
        <div class="row g-0 w-100">
            <!-- Bagian Kiri Gambar -->
            <div class="col-lg-5 d-none d-lg-flex"
                style="background-color: #bae6fd; padding: 60px; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
                <img src="{{ asset('image/Logo.png') }}" style="width:400px; margin-bottom: 20px;">
                <h3 style="font-weight: 800; color: #0c4a6e; letter-spacing: -1px;">Sistem Admin PINGU</h3>
                <p style="color: #0c4a6e; opacity: 0.8; font-weight: 600;">Daftar sebagai petugas perpustakaan untuk mengelola data buku dan siswa.</p>
            </div>

            <!-- Bagian Kanan Form -->
            <div class="col-lg-7" style="padding: 60px;">
                <div style="margin-bottom: 30px; text-align: center;">
                    <div style="margin-bottom: 15px;" class="d-lg-none">
                        <img src="{{ asset('image/Logo.png') }}" width="80">
                    </div>
                    <h2
                        style="font-weight: 800; color: #0c4a6e; letter-spacing: -1.5px; font-size: 2rem; margin-bottom: 10px;">
                        Pendaftaran Petugas</h2>
                    <p style="color: #64748b; font-weight: 600;">Lengkapi data diri kamu (Hanya untuk Admin).</p>
                </div>

                <!-- Isian Form Mendaftar -->
                <form action="{{ route('admin.register') }}" method="POST">
                    @csrf

                    <div style="margin-bottom: 20px;">
                        <label
                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 6px; padding-left: 10px;">NAMA LENGKAP</label>
                        <div
                            style="display: flex; align-items: center; background-color: #f0f9ff; border-radius: 15px; padding: 5px 20px;">
                            <i class="bi bi-person-workspace"
                                style="color: #0ea5e9; font-size: 1.1rem; margin-right: 12px;"></i>
                            <input type="text" name="nama" placeholder="Tuliskan nama lengkap..." required value="{{ old('nama') }}"
                                style="width: 100%; border: none; background: transparent; padding: 10px 0; font-weight: 600; color: #0c4a6e; outline: none;">
                        </div>
                        @error('nama') <span style="color: #ef4444; font-size: 0.75rem; font-weight: 700; margin-left: 10px;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label
                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 6px; padding-left: 10px;">ALAMAT EMAIL</label>
                        <div
                            style="display: flex; align-items: center; background-color: #f0f9ff; border-radius: 15px; padding: 5px 20px;">
                            <i class="bi bi-envelope-at-fill"
                                style="color: #0ea5e9; font-size: 1.1rem; margin-right: 12px;"></i>
                            <input type="email" name="email" placeholder="admin@pingu.com" required value="{{ old('email') }}"
                                style="width: 100%; border: none; background: transparent; padding: 10px 0; font-weight: 600; color: #0c4a6e; outline: none;">
                        </div>
                        @error('email') <span style="color: #ef4444; font-size: 0.75rem; font-weight: 700; margin-left: 10px;">{{ $message }}</span> @enderror
                    </div>

                    <div style="margin-bottom: 30px;">
                        <label
                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 6px; padding-left: 10px;">PASSWORD
                            </label>
                        <div
                            style="display: flex; align-items: center; background-color: #f0f9ff; border-radius: 15px; padding: 5px 20px;">
                            <i class="bi bi-shield-lock-fill"
                                style="color: #0ea5e9; font-size: 1.1rem; margin-right: 12px;"></i>
                            <input type="password" id="passReg" name="password" placeholder="Min. 6 karakter" required
                                style="width: 100%; border: none; background: transparent; padding: 10px 0; font-weight: 600; color: #0c4a6e; outline: none;">
                            <button type="button" onclick="togglePass('passReg', this)"
                                style="border: none; background: transparent; color: #94a3b8; padding: 0; outline: none;">
                                <i class="bi bi-eye-slash-fill"></i>
                            </button>
                        </div>
                        @error('password') <span style="color: #ef4444; font-size: 0.75rem; font-weight: 700; margin-left: 10px;">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit"
                        style="width: 100%; background-color: #0c4a6e; color: #ffffff; border: none; padding: 15px; border-radius: 18px; font-weight: 800; font-size: 1rem; box-shadow: 0 10px 20px rgba(12, 74, 110, 0.15); transition: 0.4s; margin-bottom: 25px;">DAFTAR SEBAGAI ADMIN</button>
                </form>

                <div style="text-align: center;">
                    <a href="{{ route('login') }}"
                        style="color: #94a3b8; font-weight: 700; text-decoration: none; font-size: 0.85rem; transition: 0.3s;">
                        <i class="bi bi-arrow-left" style="margin-right: 8px;"></i> Kembali ke Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function togglePass(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
                btn.style.color = '#0ea5e9';
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
                btn.style.color = '#94a3b8';
            }
        }
    </script>
</body>

</html>
