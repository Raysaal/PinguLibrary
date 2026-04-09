<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Siswa | PINGU LIBRARY</title>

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
        style="width: 280px; height: 100vh; position: fixed; left: 0; top: 0; background: #ffffff; border-right: 1px solid rgba(0,0,0,0.05); padding: 30px; z-index: 1050; display: flex; flex-direction: column;">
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
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; color: #64748b; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: 0.3s;"
                onmouseover="this.style.background='#f1f5f9'; this.style.color='#0ea5e9'"
                onmouseout="this.style.background='transparent'; this.style.color='#64748b'">
                <i class="bi bi-grid-1x2-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Beranda
            </a>

            <a href="{{ route('admin.buku') }}"
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; color: #64748b; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: 0.3s;"
                onmouseover="this.style.background='#f1f5f9'; this.style.color='#0ea5e9'"
                onmouseout="this.style.background='transparent'; this.style.color='#64748b'">
                <i class="bi bi-collection-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Daftar Buku
            </a>

            <a href="{{ route('admin.siswa') }}"
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; background: #0ea5e9; color: #ffffff; font-weight: 700; border-radius: 16px; margin-bottom: 8px; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);">
                <i class="bi bi-people-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Data Siswa
            </a>

            <a href="{{ route('admin.peminjaman') }}"
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; color: #64748b; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: 0.3s;"
                onmouseover="this.style.background='#f1f5f9'; this.style.color='#0ea5e9'"
                onmouseout="this.style.background='transparent'; this.style.color='#64748b'">
                <i class="bi bi-arrow-left-right" style="font-size: 1.25rem; margin-right: 12px;"></i> Transaksi
            </a>
        </div>

        <div style="margin-top: auto;">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                    style="width: 100%; border: none; background: transparent; color: #ef4444; font-weight: 700; display: flex; align-items: center; padding: 14px 18px; gap: 12px; cursor: pointer;">
                    <i class="bi bi-box-arrow-left" style="font-size: 1.25rem;"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    <!-- Area Konten Utama -->
    <div style="margin-left: 280px; padding: 40px; min-height: 100vh;">
        <div style="margin-bottom: 40px;">
            <h2 style="font-weight: 800; letter-spacing: -1px; margin: 0;">Kelola Data Siswa</h2>
            <p style="color: #64748b; margin: 0;">Manajemen data anggota perpustakaan PINGULIB.</p>
        </div>

        <!-- Area Tabel & Pencarian -->
        <div
            style="background: white; border-radius: 35px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02); padding: 35px;">
            <div
                style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; margin-bottom: 30px;">
                <div style="position: relative; flex: 1; max-width: 400px;">
                    <i class="bi bi-search"
                        style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 1.1rem;"></i>
                    <input type="text" id="searchSiswa" placeholder="Cari NIS, Nama, atau Kelas..."
                        style="width: 100%; padding: 14px 20px 14px 55px; border-radius: 20px; border: 1px solid #e2e8f0; background: #f8fafc; font-weight: 600; outline: none; transition: 0.3s;"
                        onfocus="this.style.borderColor='#0ea5e9'; this.style.background='#fff'"
                        onblur="this.style.borderColor='#e2e8f0'; this.style.background='#f8fafc'"
                        onkeyup="filterTable('searchSiswa', 'siswaTable')">
                </div>
                <button
                    style="background: #0ea5e9; color: white; border: none; padding: 14px 28px; border-radius: 18px; font-weight: 800; font-size: 0.95rem; display: flex; align-items: center; gap: 10px; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2); transition: 0.3s;"
                    onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 30px rgba(14, 165, 233, 0.3)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 20px rgba(14, 165, 233, 0.2)'"
                    data-bs-toggle="modal" data-bs-target="#addSiswaModal">
                    <i class="bi bi-person-plus-fill" style="font-size: 1.2rem;"></i> Tambah Anggota
                </button>
            </div>

            @if ($errors->any())
                <div
                    style="background: #fee2e2; border-left: 5px solid #ef4444; color: #ef4444; padding: 15px; border-radius: 12px; margin-bottom: 25px;">
                    <ul style="margin: 0; padding-left: 20px; font-weight: 700; font-size: 0.85rem;">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table" style="margin-bottom: 0;" id="siswaTable">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th
                                style="padding: 18px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; border-radius: 20px 0 0 20px;">
                                NIS (ID)</th>
                            <th
                                style="padding: 18px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">
                                Nama Lengkap</th>
                            <th
                                style="padding: 18px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">
                                Kelas</th>
                            <th
                                style="padding: 18px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">
                                Jurusan</th>
                            <th
                                style="padding: 18px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: center; border-radius: 0 20px 20px 0;">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $s)
                            <tr>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: #0ea5e9; font-weight: 800;">
                                    {{ $s->nis }}
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; font-weight: 700;">
                                    {{ $s->nama_siswa }}
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: #64748b; font-weight: 600;">
                                    {{ $s->kelas }}
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: #64748b; font-weight: 600;">
                                    {{ $s->jurusan }}
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; text-align: center;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <button
                                            style="border: none; width: 38px; height: 38px; border-radius: 12px; background: #f1f5f9; color: #0ea5e9; transition: 0.3s; display: flex; align-items: center; justify-content: center;"
                                            onmouseover="this.style.background='#0ea5e9'; this.style.color='#fff'"
                                            onmouseout="this.style.background='#f1f5f9'; this.style.color='#0ea5e9'"
                                            data-bs-toggle="modal" data-bs-target="#editSiswaModal{{ $s->nis }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form action="{{ route('admin.siswa.destroy', $s->nis) }}" method="POST"
                                            style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                style="border: none; width: 38px; height: 38px; border-radius: 12px; background: #f1f5f9; color: #ef4444; transition: 0.3s; display: flex; align-items: center; justify-content: center;"
                                                onmouseover="this.style.background='#ef4444'; this.style.color='#fff'"
                                                onmouseout="this.style.background='#f1f5f9'; this.style.color='#ef4444'"
                                                onclick="return confirm('Hapus data siswa ini?')">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Jendela Popup Edit -->
                            <div class="modal fade" id="editSiswaModal{{ $s->nis }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content"
                                        style="border-radius: 30px; border: none; box-shadow: 0 25px 50px rgba(0,0,0,0.15);">
                                        <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 25px;">
                                            <h5 class="modal-title" style="font-weight: 800; color: #0f172a;">Edit Anggota
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.siswa.update', $s->nis) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-body" style="padding: 25px;">
                                                <div style="margin-bottom: 20px;">
                                                    <label
                                                        style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Nomor
                                                        Induk Siswa (Fixed)</label>
                                                    <input type="text" value="{{ $s->nis }}" disabled
                                                        style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; background: #f8fafc; color: #94a3b8; font-weight: 700;">
                                                </div>
                                                <div style="margin-bottom: 20px;">
                                                    <label
                                                        style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Nama
                                                        Lengkap</label>
                                                    <input type="text" name="nama_siswa" value="{{ $s->nama_siswa }}"
                                                        required
                                                        style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                                </div>
                                                <div style="margin-bottom: 20px;">
                                                    <label
                                                        style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Kelas</label>
                                                    <input type="text" name="kelas" value="{{ $s->kelas }}" required
                                                        style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                                </div>
                                                <div style="margin-bottom: 20px;">
                                                    <label
                                                        style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Jurusan</label>
                                                    <input type="text" name="jurusan" value="{{ $s->jurusan }}" required
                                                        style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                                </div>
                                                <div style="margin-bottom: 10px;">
                                                    <label
                                                        style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Password
                                                        Baru (Opsional)</label>
                                                    <input type="password" name="password"
                                                        placeholder="Kosongkan jika tidak ganti"
                                                        style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 20px;">
                                                <button type="button" class="btn" style="color: #64748b; font-weight: 700;"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <button type="submit"
                                                    style="background: #0ea5e9; color: white; border: none; padding: 12px 30px; border-radius: 15px; font-weight: 800;">Simpan
                                                    Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 50px; color: #64748b;">
                                    <i class="bi bi-people"
                                        style="font-size: 3rem; display: block; margin-bottom: 15px; opacity: 0.2;"></i>
                                    <p style="margin: 0; font-weight: 700;">Belum ada data anggota perpustakaan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Jendela Popup Tambah -->
    <div class="modal fade" id="addSiswaModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content"
                style="border-radius: 30px; border: none; box-shadow: 0 25px 50px rgba(0,0,0,0.15);">
                <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 25px;">
                    <h5 class="modal-title" style="font-weight: 800; color: #0f172a;">Daftarkan Anggota Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.siswa.store') }}" method="POST">
                    @csrf
                    <div class="modal-body" style="padding: 25px;">
                        <div style="margin-bottom: 20px;">
                            <label
                                style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Nomor
                                Induk Siswa (NIS)</label>
                            <input type="text" name="nis" required placeholder="Contoh: 2122001"
                                style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label
                                style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Nama
                                Lengkap</label>
                            <input type="text" name="nama_siswa" required placeholder="Masukkan nama siswa..."
                                style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label
                                style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Kelas</label>
                            <input type="text" name="kelas" required placeholder="Contoh: XII RPL 1"
                                style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                        </div>
                        <div style="margin-bottom: 20px;">
                            <label
                                style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Jurusan</label>
                            <input type="text" name="jurusan" required placeholder="Contoh: RPL"
                                style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                        </div>
                        <div style="margin-bottom: 10px;">
                            <label
                                style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Password
                                Akses</label>
                            <input type="password" name="password" required placeholder="Minimal 4 karakter"
                                style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 20px;">
                        <button type="button" class="btn" style="color: #64748b; font-weight: 700;"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit"
                            style="background: #0ea5e9; color: white; border: none; padding: 12px 30px; border-radius: 15px; font-weight: 800;">Daftarkan
                            Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function filterTable(inputId, tableId) {
            let input = document.getElementById(inputId);
            let filter = input.value.toLowerCase();
            let table = document.getElementById(tableId);
            let tr = table.getElementsByTagName("tr");
            for (let i = 1; i < tr.length; i++) {
                let text = tr[i].innerText.toLowerCase();
                tr[i].style.display = text.indexOf(filter) > -1 ? "" : "none";
            }
        }
    </script>
</body>

</html>