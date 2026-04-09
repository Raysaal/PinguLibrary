<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku | PINGU LIB</title>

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
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bolder m-0" style="letter-spacing: -1.5px;">Hai, {{ explode(' ', Auth::guard('siswa')->user()->nama_siswa)[0] }}! <i class="bi bi-book-half text-primary fs-3"></i></h2>
                <p class="fw-medium mt-1 mb-0" style="color: #64748b;">Mau baca buku apa kamu hari ini?</p>
            </div>
            <div class="bg-white px-4 py-2 d-flex align-items-center gap-3 rounded-pill border shadow-sm">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bolder" style="width: 38px; height: 38px; background: #0ea5e9;">
                    {{ substr(Auth::guard('siswa')->user()->nama_siswa, 0, 1) }}
                </div>
                <div>
                    <p class="m-0 fw-bolder" style="font-size: 0.95rem;">{{ Auth::guard('siswa')->user()->nama_siswa }}</p>
                    <p class="m-0 fw-semibold" style="color: #64748b; font-size: 0.75rem;">NIS: {{ Auth::guard('siswa')->user()->nis }}</p>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-3 fw-bold rounded-4 border" role="alert" style="background: #ecfdf5; border-color: #10b981; color: #047857;">
                <i class="bi bi-check-circle-fill fs-4"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-3 fw-bold rounded-4 border" role="alert" style="background: #fee2e2; border-color: #ef4444; color: #b91c1c;">
                <i class="bi bi-exclamation-circle-fill fs-4"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Banner Peringatan Denda Siswa -->
        @if($totalTerlambat > 0)
        <div class="alert shadow-sm border-0 mb-4 p-4" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 25px; color: white;">
            <div class="d-flex align-items-center flex-wrap gap-4">
                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; min-width: 60px;">
                    <i class="bi bi-exclamation-octagon-fill fs-1"></i>
                </div>
                <div class="flex-grow-1">
                    <h5 class="fw-bolder mb-1" style="letter-spacing: -0.5px;">PENTING: KAMU MEMILIKI DENDA!</h5>
                    <p class="mb-0 fw-semibold opacity-75" style="font-size: 0.9rem;">Terdapat <b>{{ $totalTerlambat }} buku</b> yang belum kamu kembalikan melewati batas waktu. Segera kunjungi perpustakaan untuk mengembalikan buku dan melunasi denda agar dapat meminjam kembali.</p>
                </div>
                <div>
                    <a href="{{ route('siswa.riwayat') }}" class="btn btn-light rounded-pill px-4 fw-bold py-2 shadow-sm" style="color: #dc2626; transition: 0.3s; transform: scale(1);" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">Lihat Tagihan</a>
                </div>
            </div>
        </div>
        @endif

        <!-- Kotak Pencarian Buku -->
        <div class="mb-5" style="position: relative; max-width: 600px;">
            <i class="bi bi-search" style="position: absolute; left: 25px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 1.2rem;"></i>
            <input type="text" id="searchBook" class="form-control" placeholder="Cari judul buku atau penulis..."
                   style="padding: 20px 30px 20px 65px; border-radius: 25px; border: 1px solid rgba(14, 165, 233, 0.2); font-weight: 600; box-shadow: 0 15px 35px rgba(14, 165, 233, 0.05); transition: 0.3s;"
                   onfocus="this.style.borderColor='#0ea5e9'; this.style.boxShadow='0 15px 40px rgba(14, 165, 233, 0.15)'; this.style.outline='none';"
                   onblur="this.style.borderColor='rgba(14, 165, 233, 0.2)'; this.style.boxShadow='0 15px 35px rgba(14, 165, 233, 0.05)';">
        </div>

        <!-- Smart Info Card (Ketentuan Pustaka) -->
        <div style="background: linear-gradient(135deg, #e0f2fe 0%, #f0f9ff 100%); border: 1px solid rgba(14, 165, 233, 0.1); border-radius: 25px; padding: 25px; margin-bottom: 40px; display: flex; align-items: center; gap: 25px; box-shadow: 0 10px 30px rgba(14, 165, 233, 0.05);">
            <div style="width: 60px; height: 60px; background: #ffffff; color: #0ea5e9; border-radius: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.1);">
                <i class="bi bi-info-circle-fill" style="font-size: 1.8rem;"></i>
            </div>
            <div>
                <h6 style="margin: 0; font-weight: 800; color: #0f172a; letter-spacing: -0.5px;">Ketentuan Layanan PINGULIB</h6>
                <p style="margin: 5px 0 0 0; color: #64748b; font-size: 0.85rem; font-weight: 500; line-height: 1.5;">
                    Siswa wajib <span style="color: #0ea5e9; font-weight: 700;">merawat buku</span> agar tetap dalam kondisi baik. Batas peminjaman adalah 3 hari, 
                    setiap keterlambatan akan dikenakan denda administrasi sebesar <span style="color: #ef4444; font-weight: 800;">Rp 5.000 / hari</span>.
                </p>
            </div>
        </div>

        <!-- Deretan Katalog Buku -->
        <div class="row g-4" id="bookCatalog">
            @forelse($bukus as $b)
                <div class="col-md-4 col-lg-3">
                    <div class="bg-white h-100 d-flex flex-column" 
                         style="border-radius: 30px; overflow: hidden; border: 1px solid rgba(14, 165, 233, 0.08); transition: 0.4s; cursor: pointer;"
                         onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 25px 50px rgba(14, 165, 233, 0.1)';"
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='transparent';">
                        
                        <div class="position-relative" style="height: 320px; background: #f8fafc; border-bottom: 1px solid #f1f5f9; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $b->id_buku }}">
                            @if($b->foto)
                                <img src="{{ asset('images/buku/' . $b->foto) }}" class="w-100 h-100 object-fit-cover" alt="Cover">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="color: #cbd5e1;">
                                    <i class="bi bi-book" style="font-size: 4rem;"></i>
                                </div>
                            @endif
                            <div style="position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.9); padding: 5px 15px; border-radius: 100px; font-size: 0.7rem; font-weight: 800; color: #0ea5e9; backdrop-filter: blur(5px);">{{ $b->kategori->nama_kategori }}</div>
                        </div>

                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <h6 class="fw-bolder mb-2 text-dark lh-sm" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $b->id_buku }}">{{ $b->judul_buku }}</h6>
                            <p class="fw-semibold mb-0" style="color: #64748b; font-size: 0.8rem;">Oleh: {{ $b->pengarang }}</p>
                            
                            <div class="fw-bolder mt-3 mb-3" style="font-size: 0.8rem; color: {{ $b->stok > 0 ? '#10b981' : '#ef4444' }};">
                                <i class="bi bi-box-seam-fill me-1"></i> Stok Tersedia: {{ $b->stok }} Buku
                            </div>

                            <div class="mt-auto">
                                @if($b->stok > 0)
                                    <form action="{{ route('siswa.pinjam.store') }}" method="POST" onsubmit="return confirm('DENGAN MEMINJAM: Saya berjanji akan menjaga buku ini dengan baik dan bersedia membayar denda jika terlambat mengembalikan. Lanjutkan?')">
                                        @csrf
                                        <input type="hidden" name="id_buku" value="{{ $b->id_buku }}">
                                        <button type="submit" class="btn w-100 py-2 fw-bolder" style="background: #0ea5e9; color: white; border-radius: 12px; transition: 0.3s;" onmouseover="this.style.background='#0284c7'" onmouseout="this.style.background='#0ea5e9'">
                                            <i class="bi bi-hand-index-thumb me-1"></i> Pinjam Sekarang
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="btn w-100 py-2 fw-bolder" style="background: #e2e8f0; color: #94a3b8; border-radius: 12px; cursor: not-allowed;">
                                        Sedang Dipinjam / Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jendela Detail Buku -->
                <div class="modal fade" id="modalDetail{{ $b->id_buku }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content" style="border-radius: 40px; border: none; overflow: hidden; box-shadow: 0 25px 80px rgba(0,0,0,0.2);">
                            <div class="modal-body p-0">
                                <div class="row g-0">
                                    <div class="col-md-5">
                                        <div class="h-100" style="min-height: 450px; background: #f8fafc;">
                                            @if($b->foto)
                                                <img src="{{ asset('images/buku/' . $b->foto) }}" class="w-100 h-100 object-fit-cover" alt="Cover">
                                            @else
                                                <div class="h-100 d-flex align-items-center justify-content-center" style="color: #cbd5e1;">
                                                    <i class="bi bi-book" style="font-size: 5rem;"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-7 p-5 bg-white">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <span class="badge rounded-pill fw-bolder px-3 py-2" style="background: #f0f9ff; color: #0ea5e9; font-size: 0.75rem;">{{ $b->kategori->nama_kategori }}</span>
                                            <button type="button" class="btn-close rounded-circle p-2" style="background-color: #f1f5f9; opacity: 1;" data-bs-dismiss="modal"></button>
                                        </div>
                                        
                                        <h3 class="fw-bolder mb-1" style="letter-spacing: -1px;">{{ $b->judul_buku }}</h3>
                                        <p class="fw-semibold mb-4" style="color: #64748b;">Pengarang: {{ $b->pengarang }}</p>
                                        
                                        <div class="bg-light rounded-4 p-4 mb-4" style="background: #f8fafc !important;">
                                            <div class="row g-3">
                                                <div class="col-6">
                                                    <p class="m-0 fw-bolder text-uppercase" style="font-size: 0.7rem; color: #94a3b8;">Penerbit</p>
                                                    <p class="m-0 fw-bold text-dark">{{ $b->penerbit }}</p>
                                                </div>
                                                <div class="col-6">
                                                    <p class="m-0 fw-bolder text-uppercase" style="font-size: 0.7rem; color: #94a3b8;">Tahun Terbit</p>
                                                    <p class="m-0 fw-bold text-dark">{{ $b->tahun_terbit }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <h6 class="fw-bolder mb-2">Deskripsi Buku:</h6>
                                        <p class="mb-4" style="color: #64748b; font-size: 0.9rem; line-height: 1.6;">{{ $b->deskripsi ?: 'Buku ini belum memiliki deskripsi singkat.' }}</p>
                                        
                                        <div style="background: #fff7ed; border: 1px solid #ffedd5; border-radius: 15px; padding: 15px; margin-bottom: 20px;">
                                            <div class="d-flex gap-3">
                                                <i class="bi bi-exclamation-triangle-fill" style="color: #ea580c; font-size: 1.2rem;"></i>
                                                <div>
                                                    <h6 class="fw-bolder mb-1" style="color: #9a3412; font-size: 0.85rem;">Peringatan Siswa:</h6>
                                                    <p class="m-0" style="color: #c2410c; font-size: 0.75rem; line-height: 1.4;">
                                                        Jaga buku ini dengan baik (jangan dicoret/rusak). Keterlambatan pengembalian dikenakan denda resmi <b>Rp 5.000 / hari</b>.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center gap-3">
                                            @if($b->stok > 0)
                                                <form action="{{ route('siswa.pinjam.store') }}" method="POST" class="flex-grow-1" onsubmit="return confirm('Siswa bersedia menjaga buku dan mematuhi aturan denda?')">
                                                    @csrf
                                                    <input type="hidden" name="id_buku" value="{{ $b->id_buku }}">
                                                    <button type="submit" class="btn w-100 py-3 fw-bolder" style="background: #0ea5e9; color: white; border-radius: 20px; font-weight: 800; box-shadow: 0 10px 25px rgba(14, 165, 233, 0.3); transition: 0.3s; border: none;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 30px rgba(14, 165, 233, 0.4)'; this.style.background='#0284c7';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 25px rgba(14, 165, 233, 0.3)'; this.style.background='#0ea5e9';">
                                                        <i class="bi bi-journal-plus me-2"></i> Pinjam Sekarang
                                                    </button>
                                                </form>
                                            @else
                                                <button disabled class="btn border-0 w-100 flex-grow-1 fw-bold" style="background: #e2e8f0; color: #94a3b8; padding: 18px; border-radius: 20px; cursor: not-allowed;">
                                                    Stok Sedang Kosong
                                                </button>
                                            @endif
                                            
                                            <button type="button" class="btn d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; border-radius: 20px; border: 2px solid #f1f5f9; background: white; color: #64748b; transition: 0.3s;" onmouseover="this.style.borderColor='#ef4444'; this.style.color='#ef4444';" onmouseout="this.style.borderColor='#f1f5f9'; this.style.color='#64748b';" onclick="alert('Fitur koleksi belum tersedia.')" title="Koleksi Buku">
                                                <i class="bi bi-heart fs-4"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-journal-x" style="font-size: 5rem; color: #cbd5e1;"></i>
                    <h5 class="fw-bolder mt-4" style="color: #64748b;">Katalog Buku Kosong</h5>
                    <p style="color: #94a3b8;">Belum ada buku yang tersedia untuk dipinjam.</p>
                </div>
            @endforelse
        </div>
    </div>
        </main>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.getElementById('searchBook').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let cards = document.querySelectorAll('#bookCatalog > div.col-md-4');
            
            cards.forEach(card => {
                let text = card.innerText.toLowerCase();
                card.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
</body>
</html>