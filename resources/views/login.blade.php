<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | PINGU LIBRARY</title>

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
                <img src="{{ asset('image/Logo.png') }}" style="width:500px;">
            </div>

            <!-- Bagian Kanan Form -->
            <div class="col-lg-7" style="padding: 60px;">
                <div style="margin-bottom: 40px; text-align: center;">
                    <div style="margin-bottom: 15px;" class="d-lg-none">
                        <img src="{{ asset('image/Logo.png') }}" width="80">
                    </div>
                    <h2
                        style="font-weight: 800; color: #0c4a6e; letter-spacing: -2px; font-size: 2.5rem; margin-bottom: 10px;">
                        Selamat Datang!</h2>
                    <p style="color: #64748b; font-weight: 600;">Silakan pilih jenis akses dan masukkan akun kamu.</p>
                </div>

                <!-- Tombol Pilih Pengguna -->
                <div
                    style="background-color: #f0f9ff; padding: 6px; border-radius: 20px; display: flex; margin-bottom: 40px;">
                    <button type="button" id="btnSiswa" onclick="switchRole('siswa')"
                        style="flex: 1; border: none; background-color: #ffffff; color: #0ea5e9; padding: 14px; border-radius: 16px; font-weight: 800; font-size: 0.9rem; box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: 0.3s;">SISWA</button>
                    <button type="button" id="btnAdmin" onclick="switchRole('admin')"
                        style="flex: 1; border: none; background-color: transparent; color: #64748b; padding: 14px; border-radius: 16px; font-weight: 800; font-size: 0.9rem; transition: 0.3s;">PETUGAS</button>
                </div>

                <!-- Form Login Untuk Siswa -->
                <form id="formSiswa" action="{{ route('siswa.login') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 25px;">
                        <label
                            style="display: block; font-size: 0.8rem; font-weight: 800; color: #64748b; margin-bottom: 8px; padding-left: 10px;">NOMOR
                            INDUK SISWA (NIS)</label>
                        <div
                            style="display: flex; align-items: center; background-color: #f0f9ff; border-radius: 18px; padding: 5px 20px;">
                            <i class="bi bi-person-fill"
                                style="color: #0ea5e9; font-size: 1.25rem; margin-right: 15px;"></i>
                            <input type="text" name="nis" placeholder="Masukkan NIS..." required
                                style="width: 100%; border: none; background: transparent; padding: 12px 0; font-weight: 600; color: #0c4a6e; outline: none;">
                        </div>
                    </div>
                    <div style="margin-bottom: 30px;">
                        <label
                            style="display: block; font-size: 0.8rem; font-weight: 800; color: #64748b; margin-bottom: 8px; padding-left: 10px;">PASSWORD
                            </label>
                        <div
                            style="display: flex; align-items: center; background-color: #f0f9ff; border-radius: 18px; padding: 5px 20px;">
                            <i class="bi bi-lock-fill"
                                style="color: #0ea5e9; font-size: 1.25rem; margin-right: 15px;"></i>
                            <input type="password" id="passSiswa" name="password" placeholder="********" required
                                style="width: 100%; border: none; background: transparent; padding: 12px 0; font-weight: 600; color: #0c4a6e; outline: none;">
                            <button type="button" onclick="togglePass('passSiswa', this)"
                                style="border: none; background: transparent; color: #94a3b8; padding: 0; outline: none;">
                                <i class="bi bi-eye-slash-fill"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit"
                        style="width: 100%; background-color: #0ea5e9; color: #ffffff; border: none; padding: 18px; border-radius: 20px; font-weight: 800; font-size: 1rem; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.15); transition: 0.4s; margin-bottom: 30px;">MASUK
                        DASHBOARD</button>
                </form>

                <!-- Form Login Untuk Petugas -->
                <form id="formAdmin" action="{{ route('admin.login') }}" method="POST" style="display: none;">
                    @csrf
                    <div style="margin-bottom: 25px;">
                        <label
                            style="display: block; font-size: 0.8rem; font-weight: 800; color: #64748b; margin-bottom: 8px; padding-left: 10px;">EMAIL
                            PETUGAS</label>
                        <div
                            style="display: flex; align-items: center; background-color: #f0f9ff; border-radius: 18px; padding: 5px 20px;">
                            <i class="bi bi-envelope-at-fill"
                                style="color: #0ea5e9; font-size: 1.25rem; margin-right: 15px;"></i>
                            <input type="email" name="email" placeholder="admin@pingu.com" required
                                style="width: 100%; border: none; background: transparent; padding: 12px 0; font-weight: 600; color: #0c4a6e; outline: none;">
                        </div>
                    </div>
                    <div style="margin-bottom: 30px;">
                        <label
                            style="display: block; font-size: 0.8rem; font-weight: 800; color: #64748b; margin-bottom: 8px; padding-left: 10px;">PASSWORD
                            </label>
                        <div
                            style="display: flex; align-items: center; background-color: #f0f9ff; border-radius: 18px; padding: 5px 20px;">
                            <i class="bi bi-shield-lock-fill"
                                style="color: #0ea5e9; font-size: 1.25rem; margin-right: 15px;"></i>
                            <input type="password" id="passAdmin" name="password" placeholder="********" required
                                style="width: 100%; border: none; background: transparent; padding: 12px 0; font-weight: 600; color: #0c4a6e; outline: none;">
                            <button type="button" onclick="togglePass('passAdmin', this)"
                                style="border: none; background: transparent; color: #94a3b8; padding: 0; outline: none;">
                                <i class="bi bi-eye-slash-fill"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit"
                        style="width: 100%; background-color: #0c4a6e; color: #ffffff; border: none; padding: 18px; border-radius: 20px; font-weight: 800; font-size: 1rem; box-shadow: 0 10px 20px rgba(12, 74, 110, 0.15); transition: 0.4s; margin-bottom: 20px;">LOGIN
                        AKSES ADMIN</button>
                    <div style="text-align: center; margin-bottom: 30px;">
                        <p style="color: #64748b; font-weight: 600; font-size: 0.85rem; margin-bottom: 0;">Akun petugas belum terdaftar?
                            <a href="{{ route('admin.register.view') }}" style="color: #0c4a6e; font-weight: 800; text-decoration: none;">Daftar Akun Petugas</a>
                        </p>
                    </div>
                </form>

                @if(session('error'))
                    <div
                        style="background-color: #fee2e2; color: #ef4444; padding: 15px 25px; border-radius: 16px; font-weight: 700; font-size: 0.9rem; text-align: center; margin-bottom: 30px; border: 1px solid rgba(239, 68, 68, 0.1);">
                        <i class="bi bi-exclamation-circle-fill" style="margin-right: 10px;"></i> {{ session('error') }}
                    </div>
                @endif

                @if(session('register_success'))
                    <div
                        style="background-color: #ecfdf5; color: #059669; padding: 15px 25px; border-radius: 16px; font-weight: 700; font-size: 0.9rem; text-align: center; margin-bottom: 30px; border: 1px solid rgba(16, 185, 129, 0.1);">
                        <i class="bi bi-check-circle-fill" style="margin-right: 10px;"></i> {{ session('register_success') }}
                    </div>
                @endif

                <div style="text-align: center;">
                    <a href="{{ route('landing') }}"
                        style="color: #94a3b8; font-weight: 700; text-decoration: none; font-size: 0.9rem; transition: 0.3s;">
                        <i class="bi bi-arrow-left" style="margin-right: 8px;"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function switchRole(role) {
            const fs = document.getElementById('formSiswa'), fa = document.getElementById('formAdmin');
            const bs = document.getElementById('btnSiswa'), ba = document.getElementById('btnAdmin');

            if (role === 'siswa') {
                fs.style.display = 'block'; fa.style.display = 'none';
                bs.style.backgroundColor = '#ffffff'; bs.style.color = '#0ea5e9'; bs.style.boxShadow = '0 4px 10px rgba(0,0,0,0.05)';
                ba.style.backgroundColor = 'transparent'; ba.style.color = '#64748b'; ba.style.boxShadow = 'none';
            } else {
                fs.style.display = 'none'; fa.style.display = 'block';
                ba.style.backgroundColor = '#ffffff'; ba.style.color = '#0ea5e9'; ba.style.boxShadow = '0 4px 10px rgba(0,0,0,0.05)';
                bs.style.backgroundColor = 'transparent'; bs.style.color = '#64748b'; bs.style.boxShadow = 'none';
            }
        }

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
