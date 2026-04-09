<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Transaksi | PINGU LIBRARY</title>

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
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; color: #64748b; font-weight: 700; border-radius: 16px; margin-bottom: 8px; transition: 0.3s;"
                onmouseover="this.style.background='#f1f5f9'; this.style.color='#0ea5e9'"
                onmouseout="this.style.background='transparent'; this.style.color='#64748b'">
                <i class="bi bi-people-fill" style="font-size: 1.25rem; margin-right: 12px;"></i> Data Siswa
            </a>

            <a href="{{ route('admin.peminjaman') }}"
                style="display: flex; align-items: center; padding: 14px 18px; text-decoration: none; background: #0ea5e9; color: #ffffff; font-weight: 700; border-radius: 16px; margin-bottom: 8px; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);">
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
            <h2 style="font-weight: 800; letter-spacing: -1px; margin: 0;">Kelola Transaksi</h2>
            <p style="color: #64748b; margin: 0;">Monitoring sirkulasi peminjaman dan pengembalian buku.</p>
        </div>

        <!-- Area Tabel & Pencarian -->
        <div
            style="background: white; border-radius: 35px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03); padding: 40px;">
            <div
                style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; margin-bottom: 35px;">
                <div style="position: relative; flex: 1; max-width: 450px;">
                    <i class="bi bi-funnel"
                        style="position: absolute; left: 22px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 1.1rem;"></i>
                    <input type="text" id="searchTransaksi" placeholder="Cari NIS, Nama, atau Judul Buku..."
                        style="width: 100%; padding: 16px 20px 16px 60px; border-radius: 22px; border: 1px solid #e2e8f0; background: #f8fafc; font-weight: 600; font-size: 0.95rem; outline: none; transition: 0.3s; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);"
                        onfocus="this.style.borderColor='#0ea5e9'; this.style.background='#fff'; this.style.boxShadow='0 0 0 4px rgba(14, 165, 233, 0.1)'"
                        onblur="this.style.borderColor='#e2e8f0'; this.style.background='#f8fafc'; this.style.boxShadow='inset 0 2px 4px rgba(0,0,0,0.02)'"
                        onkeyup="filterTable('searchTransaksi', 'transaksiTable')">
                </div>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div
                        style="background: #ffffff; padding: 12px 22px; border-radius: 18px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 12px;">
                        <div
                            style="width: 40px; height: 40px; background: #f0f9ff; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-activity" style="color: #0ea5e9; font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <span
                                style="font-size: 0.65rem; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block;">Total
                                Aktivitas</span>
                            <span
                                style="font-weight: 800; font-size: 1.1rem; color: #0f172a; line-height: 1.2;">{{ count($peminjamans) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table" style="margin-bottom: 0; border-collapse: separate; border-spacing: 0 12px;"
                    id="transaksiTable">
                    <thead>
                        <tr>
                            <th
                                style="padding: 15px 25px; border: none; color: #64748b; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px;">
                                Informasi Peminjam</th>
                            <th
                                style="padding: 15px 25px; border: none; color: #64748b; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px;">
                                Detail Pustaka</th>
                            <th
                                style="padding: 15px 25px; border: none; color: #64748b; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; text-align: center;">
                                Timeline</th>
                            <th
                                style="padding: 15px 25px; border: none; color: #64748b; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; text-align: center;">
                                Status</th>
                            <th
                                style="padding: 15px 25px; border: none; color: #64748b; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; text-align: center;">
                                Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $p)
                            <tr style="transition: 0.3s;"
                                onmouseover="this.querySelector('td').parentElement.style.transform='scale(1.005)'"
                                onmouseout="this.querySelector('td').parentElement.style.transform='scale(1)'">
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; background: #fcfcfd; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; border-left: 1px solid #f1f5f9; border-radius: 20px 0 0 20px;">
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <div
                                            style="width: 45px; height: 45px; background: #e0f2fe; color: #0ea5e9; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; border: 1px solid rgba(14, 165, 233, 0.1);">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div>
                                            <div
                                                style="font-weight: 800; color: #0f172a; font-size: 0.95rem; line-height: 1.2;">
                                                {{ $p->siswa->nama_siswa }}</div>
                                            <div
                                                style="font-weight: 600; color: #64748b; font-size: 0.8rem; margin-top: 4px;">
                                                NIS: {{ $p->siswa->nis }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; background: #fcfcfd; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <i class="bi bi-book-half"
                                            style="color: #0ea5e9; font-size: 1.2rem; opacity: 0.6;"></i>
                                        <div>
                                            <div
                                                style="font-weight: 700; color: #0f172a; font-size: 0.9rem; line-height: 1.2;">
                                                {{ $p->details->first()->buku->judul_buku }}</div>
                                            <div style="color: #94a3b8; font-size: 0.75rem; margin-top: 2px;">
                                                {{ $p->details->first()->buku->pengarang }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; background: #fcfcfd; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; text-align: center;">
                                    <div style="display: inline-block; text-align: left;">
                                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                                            <div style="width: 8px; height: 8px; border-radius: 50%; background: #0ea5e9;">
                                            </div>
                                            <span style="font-size: 0.75rem; font-weight: 700; color: #1e293b;">Pinjam:
                                                {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <div
                                                style="width: 8px; height: 8px; border-radius: 50%; background: {{ $p->tanggal_kembali ? '#10b981' : '#cbd5e1' }};">
                                            </div>
                                            <span
                                                style="font-size: 0.75rem; font-weight: 700; color: {{ $p->tanggal_kembali ? '#059669' : '#94a3b8' }};">
                                                Kembali:
                                                {{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->translatedFormat('d M Y') : '---' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; background: #fcfcfd; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; text-align: center;">
                                    @php
                                        $terlambat = false;
                                        $hariTerlambat = 0;
                                        $denda = 0;
                                        if($p->status === 'Dipinjam' && $p->tanggal_kembali && \Carbon\Carbon::now()->startOfDay()->gt(\Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay())) {
                                            $terlambat = true;
                                            $hariTerlambat = \Carbon\Carbon::now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($p->tanggal_kembali)->startOfDay());
                                            $denda = $hariTerlambat * 5000;
                                        }
                                    @endphp

                                    @if($p->status === 'Dipinjam')
                                        @if($terlambat)
                                            <div
                                                style="display: inline-flex; align-items: center; justify-content: center; gap: 4px; padding: 6px 14px; border-radius: 12px; font-weight: 800; font-size: 0.7rem; background: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; flex-direction: column;">
                                                <div>
                                                    <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #ef4444; animation: pulse 2s infinite; vertical-align: middle; margin-right: 4px;"></span>
                                                    TERLAMBAT {{ $hariTerlambat }} HARI
                                                </div>
                                                <div style="font-size: 0.65rem; color: #b91c1c; font-weight: 800;">Denda: Rp {{ number_format($denda, 0, ',', '.') }}</div>
                                            </div>
                                        @else
                                            <div
                                                style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 100px; font-weight: 800; font-size: 0.7rem; background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5;">
                                                <span
                                                    style="width: 6px; height: 6px; border-radius: 50%; background: #ea580c; animation: pulse 2s infinite;"></span>
                                                DIPINJAM
                                            </div>
                                        @endif
                                    @else
                                        <div
                                            style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 100px; font-weight: 800; font-size: 0.7rem; background: #ecfdf5; color: #059669; border: 1px solid #d1fae5;">
                                            <i class="bi bi-check2-circle"></i>
                                            SUDAH KEMBALI
                                        </div>
                                    @endif
                                </td>
                                <td
                                    style="padding: 22px 25px; vertical-align: middle; background: #fcfcfd; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9; border-radius: 0 20px 20px 0; text-align: center;">
                                    <div style="display: flex; gap: 10px; justify-content: center; align-items: center;">
                                        @if($p->status === 'Dipinjam')
                                            <form action="{{ route('admin.peminjaman.kembali', $p->id_peminjaman) }}" method="POST">
                                                @csrf @method('PUT')
                                                <button type="submit"
                                                    style="border: none; padding: 10px 20px; border-radius: 14px; background: #0ea5e9; color: #fff; font-weight: 800; font-size: 0.75rem; transition: 0.3s; display: flex; align-items: center; gap: 8px;"
                                                    onmouseover="this.style.background='#0284c7'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(14, 165, 233, 0.25)'"
                                                    onmouseout="this.style.background='#0ea5e9'; this.style.transform='translateY(0)'; this.style.boxShadow='none'"
                                                    onclick="return confirm('Selesaikan transaksi dan tandai buku sebagai kembali?')">
                                                    <i class="bi bi-arrow-return-left"></i> Selesaikan
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.peminjaman.destroy', $p->id_peminjaman) }}" method="POST"
                                            style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                style="border: 1px solid #fee2e2; width: 42px; height: 42px; border-radius: 14px; background: #fffcfc; color: #ef4444; transition: 0.3s; display: flex; align-items: center; justify-content: center;"
                                                onmouseover="this.style.background='#ef4444'; this.style.color='#fff'; this.style.borderColor='#ef4444'"
                                                onmouseout="this.style.background='#fffcfc'; this.style.color='#ef4444'; this.style.borderColor='#fee2e2'"
                                                onclick="return confirm('Hapus permanen riwayat transaksi ini?')">
                                                <i class="bi bi-trash3" style="font-size: 1.1rem;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    style="text-align: center; padding: 100px 40px; color: #94a3b8; background: #fcfcfd; border: 1px dashed #e2e8f0; border-radius: 30px;">
                                    <div
                                        style="width: 80px; height: 80px; background: #f8fafc; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                                        <i class="bi bi-clipboard-x" style="font-size: 2.5rem; opacity: 0.3;"></i>
                                    </div>
                                    <h5 style="font-weight: 800; color: #475569; margin-bottom: 8px;">Belum Ada Data
                                        Transaksi</h5>
                                    <p style="margin: 0; font-size: 0.9rem; font-weight: 500;">Sirkulasi buku yang aktif
                                        atau selesai akan tercatat di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <style>
            @keyframes pulse {
                0% {
                    transform: scale(0.95);
                    opacity: 0.7;
                }

                50% {
                    transform: scale(1.2);
                    opacity: 1;
                }

                100% {
                    transform: scale(0.95);
                    opacity: 0.7;
                }
            }

            .table tr td {
                transition: all 0.2s ease;
            }
        </style>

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
