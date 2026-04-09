<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Koleksi Buku | PINGU LIBRARY</title>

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
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; background: #0ea5e9; color: #ffffff; font-weight: 700; border-radius: 16px; margin-bottom: 8px; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);">
                <i class="bi bi-collection-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Daftar Buku
            </a>

            <a href="{{ route('admin.siswa') }}"
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; color: #64748b; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: 0.3s;"
                onmouseover="this.style.background='#f1f5f9'; this.style.color='#0ea5e9'"
                onmouseout="this.style.background='transparent'; this.style.color='#64748b'">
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
            <h2 style="font-weight: 800; letter-spacing: -1px; margin: 0;">Kelola Koleksi Buku</h2>
            <p style="color: #64748b; margin: 0;">Atur ketersediaan dan informasi pustaka PINGULIB.</p>
        </div>

        <!-- Area Tabel & Pencarian -->
        <div
            style="background: white; border-radius: 35px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02); padding: 35px;">
            <div
                style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; margin-bottom: 30px;">
                <div style="position: relative; flex: 1; max-width: 400px;">
                    <i class="bi bi-search"
                        style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 1.1rem;"></i>
                    <input type="text" id="searchBuku" placeholder="Cari judul, ISBN, atau kategori..."
                        style="width: 100%; padding: 14px 20px 14px 55px; border-radius: 20px; border: 1px solid #e2e8f0; background: #f8fafc; font-weight: 600; outline: none; transition: 0.3s;"
                        onfocus="this.style.borderColor='#0ea5e9'; this.style.background='#fff'"
                        onblur="this.style.borderColor='#e2e8f0'; this.style.background='#f8fafc'"
                        onkeyup="filterTable('searchBuku', 'bukuTable')">
                </div>
                <button
                    style="background: #0ea5e9; color: white; border: none; padding: 14px 28px; border-radius: 18px; font-weight: 800; font-size: 0.95rem; display: flex; align-items: center; gap: 10px; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2); transition: 0.3s;"
                    onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 30px rgba(14, 165, 233, 0.3)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 20px rgba(14, 165, 233, 0.2)'"
                    data-bs-toggle="modal" data-bs-target="#addBukuModal">
                    <i class="bi bi-plus-lg" style="font-size: 1.2rem;"></i> Tambah Buku Baru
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
                <table class="table" style="margin-bottom: 0;" id="bukuTable">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th
                                style="padding: 18px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; border-radius: 20px 0 0 20px;">
                                Informasi Buku</th>
                            <th
                                style="padding: 18px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">
                                Penerbit (Thn)</th>
                            <th
                                style="padding: 18px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: center;">
                                ID/ISBN</th>
                            <th
                                style="padding: 18px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: center;">
                                Stok</th>
                            <th
                                style="padding: 18px 25px; border: none; color: #64748b; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; text-align: center; border-radius: 0 20px 20px 0;">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bukus as $b)
                            <tr>
                                <td style="padding: 22px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9;">
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <div
                                            style="width: 55px; height: 75px; border-radius: 10px; overflow: hidden; background: #f1f5f9; flex-shrink: 0; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                                            @if($b->foto)
                                                <img src="{{ asset('images/buku/' . $b->foto) }}"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            @else
                                                <div
                                                    style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #cbd5e1;">
                                                    <i class="bi bi-book"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div style="font-weight: 800; color: #0f172a; font-size: 0.95rem;">
                                                {{ $b->judul_buku }}</div>
                                            <div style="font-weight: 600; color: #0ea5e9; font-size: 0.8rem;">
                                                {{ $b->kategori->nama_kategori }}</div>
                                            <div style="color: #64748b; font-size: 0.75rem;">Pengarang: {{ $b->pengarang }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: #64748b; font-weight: 600;">
                                    {{ $b->penerbit }} ({{ $b->tahun_terbit }})
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; text-align: center; font-weight: 700; color: #1e293b;">
                                    {{ $b->isbn }}
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; text-align: center;">
                                    <span
                                        style="padding: 6px 14px; border-radius: 10px; font-weight: 800; font-size: 0.75rem; background: {{ $b->stok > 0 ? '#10b981' : '#ef4444' }}; color: white;">
                                        {{ $b->stok }}
                                    </span>
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; text-align: center;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <button
                                            style="border: none; width: 38px; height: 38px; border-radius: 12px; background: #f1f5f9; color: #0ea5e9; transition: 0.3s; display: flex; align-items: center; justify-content: center;"
                                            onmouseover="this.style.background='#0ea5e9'; this.style.color='#fff'"
                                            onmouseout="this.style.background='#f1f5f9'; this.style.color='#0ea5e9'"
                                            data-bs-toggle="modal" data-bs-target="#editBukuModal{{ $b->id_buku }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <form action="{{ route('admin.buku.destroy', $b->id_buku) }}" method="POST"
                                            style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                style="border: none; width: 38px; height: 38px; border-radius: 12px; background: #f1f5f9; color: #ef4444; transition: 0.3s; display: flex; align-items: center; justify-content: center;"
                                                onmouseover="this.style.background='#ef4444'; this.style.color='#fff'"
                                                onmouseout="this.style.background='#f1f5f9'; this.style.color='#ef4444'"
                                                onclick="return confirm('Hapus koleksi buku ini?')">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Jendela Popup Edit -->
                            <div class="modal fade" id="editBukuModal{{ $b->id_buku }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content"
                                        style="border-radius: 35px; border: none; box-shadow: 0 25px 50px rgba(0,0,0,0.15);">
                                        <div class="modal-header"
                                            style="border-bottom: 1px solid #f1f5f9; padding: 25px 35px;">
                                            <h5 class="modal-title" style="font-weight: 800; color: #0f172a;">Perbarui
                                                Informasi Buku</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.buku.update', $b->id_buku) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf @method('PUT')
                                            <div class="modal-body" style="padding: 35px;">
                                                <div class="row g-4">
                                                    <div class="col-md-4 text-center">
                                                        <label
                                                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 15px; text-transform: uppercase;">Cover
                                                            Saat Ini</label>
                                                        <div
                                                            style="width: 180px; height: 250px; border-radius: 20px; overflow: hidden; background: #f8fafc; border: 2px dashed #e2e8f0; margin: 0 auto 20px;">
                                                            @if($b->foto)
                                                                <img id="previewEdit{{ $b->id_buku }}"
                                                                    src="{{ asset('images/buku/' . $b->foto) }}"
                                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                                            @else
                                                                <div id="placeholderEdit{{ $b->id_buku }}"
                                                                    style="height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #cbd5e1;">
                                                                    <i class="bi bi-image" style="font-size: 2rem;"></i>
                                                                    <span style="font-size: 0.7rem; font-weight: 700;">No
                                                                        Image</span>
                                                                </div>
                                                                <img id="previewEdit{{ $b->id_buku }}" src=""
                                                                    style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                                            @endif
                                                        </div>
                                                        <input type="file" name="foto"
                                                            onchange="previewImage(this, 'previewEdit{{ $b->id_buku }}', 'placeholderEdit{{ $b->id_buku }}')"
                                                            class="form-control form-control-sm"
                                                            style="border-radius: 10px;">
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label
                                                                    style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">ISBN
                                                                    / Kode Buku</label>
                                                                <input type="text" name="isbn" value="{{ $b->isbn }}"
                                                                    required
                                                                    style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label
                                                                    style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Judul
                                                                    Buku</label>
                                                                <input type="text" name="judul_buku"
                                                                    value="{{ $b->judul_buku }}" required
                                                                    style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label
                                                                    style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Kategori</label>
                                                                <select name="id_kategori" required
                                                                    style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600; appearance: none; background: #fff;">
                                                                    @foreach($kategoris as $k)
                                                                        <option value="{{ $k->id_kategori }}" {{ $b->id_kategori == $k->id_kategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label
                                                                    style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Pengarang</label>
                                                                <input type="text" name="pengarang"
                                                                    value="{{ $b->pengarang }}" required
                                                                    style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label
                                                                    style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Penerbit</label>
                                                                <input type="text" name="penerbit"
                                                                    value="{{ $b->penerbit }}" required
                                                                    style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label
                                                                    style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Tahun</label>
                                                                <input type="number" name="tahun_terbit"
                                                                    value="{{ $b->tahun_terbit }}" required
                                                                    style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label
                                                                    style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Stok</label>
                                                                <input type="number" name="stok" value="{{ $b->stok }}"
                                                                    required
                                                                    style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                                            </div>
                                                            <div class="col-12">
                                                                <label
                                                                    style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Deskripsi
                                                                    / Sinopsis</label>
                                                                <textarea name="deskripsi" rows="3"
                                                                    style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">{{ $b->deskripsi }}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer"
                                                style="border-top: 1px solid #f1f5f9; padding: 25px 35px;">
                                                <button type="button" class="btn" style="color: #64748b; font-weight: 700;"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <button type="submit"
                                                    style="background: #0ea5e9; color: white; border: none; padding: 14px 35px; border-radius: 15px; font-weight: 800;">Simpan
                                                    Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 60px; color: #64748b;">
                                    <i class="bi bi-journal-x"
                                        style="font-size: 3.5rem; display: block; margin-bottom: 15px; opacity: 0.2;"></i>
                                    <p style="margin: 0; font-weight: 700;">Belum ada koleksi buku di perpustakaan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Jendela Popup Tambah -->
    <div class="modal fade" id="addBukuModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content"
                style="border-radius: 35px; border: none; box-shadow: 0 25px 50px rgba(0,0,0,0.15);">
                <div class="modal-header" style="border-bottom: 1px solid #f1f5f9; padding: 25px 35px;">
                    <h5 class="modal-title" style="font-weight: 800; color: #0f172a;">Tambahkan Koleksi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body" style="padding: 35px;">
                        <div class="row g-4">
                            <div class="col-md-4 text-center">
                                <label
                                    style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 15px; text-transform: uppercase;">Cover
                                    Buku</label>
                                <div
                                    style="width: 180px; height: 250px; border-radius: 20px; overflow: hidden; background: #f8fafc; border: 2px dashed #e2e8f0; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                                    <img id="previewAdd" src=""
                                        style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                    <div id="placeholderAdd" style="text-align: center; color: #cbd5e1;">
                                        <i class="bi bi-image" style="font-size: 2.5rem;"></i>
                                        <p style="font-size: 0.75rem; font-weight: 800; margin: 5px 0 0 0;">Klik upload
                                        </p>
                                    </div>
                                </div>
                                <input type="file" name="foto" required
                                    onchange="previewImage(this, 'previewAdd', 'placeholderAdd')"
                                    class="form-control form-control-sm" style="border-radius: 10px;">
                            </div>
                            <div class="col-md-8">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label
                                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">ISBN
                                            / Kode Buku</label>
                                        <input type="text" name="isbn" required placeholder="Contoh: 978..."
                                            style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                    </div>
                                    <div class="col-md-6">
                                        <label
                                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Judul
                                            Buku</label>
                                        <input type="text" name="judul_buku" required
                                            placeholder="Judul lengkap buku..."
                                            style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                    </div>
                                    <div class="col-md-6">
                                        <label
                                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Kategori</label>
                                        <select name="id_kategori" required
                                            style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600; appearance: none; background: #fff;">
                                            <option value="" disabled selected>Pilih Kategori</option>
                                            @foreach($kategoris as $k)
                                                <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label
                                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Pengarang</label>
                                        <input type="text" name="pengarang" required
                                            placeholder="Nama lengkap pengarang..."
                                            style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                    </div>
                                    <div class="col-md-6">
                                        <label
                                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Penerbit</label>
                                        <input type="text" name="penerbit" required placeholder="Nama penerbit..."
                                            style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                    </div>
                                    <div class="col-md-3">
                                        <label
                                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Tahun</label>
                                        <input type="number" name="tahun_terbit" required placeholder="2026"
                                            style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                    </div>
                                    <div class="col-md-3">
                                        <label
                                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Stok</label>
                                        <input type="number" name="stok" required placeholder="0"
                                            style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;">
                                    </div>
                                    <div class="col-12">
                                        <label
                                            style="display: block; font-size: 0.75rem; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Deskripsi
                                            / Sinopsis</label>
                                        <textarea name="deskripsi" rows="3"
                                            placeholder="Ketik deskripsi singkat buku di sini..."
                                            style="width: 100%; padding: 12px 20px; border-radius: 15px; border: 1px solid #e2e8f0; font-weight: 600;"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid #f1f5f9; padding: 25px 35px;">
                        <button type="button" class="btn" style="color: #64748b; font-weight: 700;"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit"
                            style="background: #0ea5e9; color: white; border: none; padding: 14px 35px; border-radius: 15px; font-weight: 800;">Daftarkan
                            Koleksi</button>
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
        function previewImage(input, previewId, placeholderId) {
            const preview = document.getElementById(previewId);
            const placeholder = placeholderId ? document.getElementById(placeholderId) : null;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (placeholder) placeholder.style.display = 'none';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>