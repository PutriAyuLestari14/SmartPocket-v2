<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Smart Pocket BMT SMKN 11 Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        bgMain: '#FAFAFA',
                        primary: '#15803d',
                        primaryDark: '#166534',
                        primaryLight: '#16a34a',
                        secondary: '#22c55e',
                        accent: '#4ade80',
                        mint: '#15803d',
                        mintLight: '#dcfce7',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>

    <style>
        @media (min-width: 1024px) { html { zoom: 0.9; } }
        body { background-color: #FAFAFA; font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #FAFAFA; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }

        .gradient-soft { background: linear-gradient(135deg, #22c55e 0%, #16a34a 50%, #15803d 100%); }
        .gradient-vibrant { background: linear-gradient(135deg, #15803d 0%, #16a34a 50%, #22c55e 100%); }

        .hover-lift { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 12px 20px -5px rgba(21, 128, 61, 0.12); }

        .panel {
            background: #fff;
            border: 1px solid rgba(226, 232, 240, .8);
            border-radius: 1.5rem;
            box-shadow: 0 8px 24px -8px rgba(15, 23, 42, .07);
        }

        @media (max-height: 760px) { .sb-greeting { display: none; } }
    </style>
</head>

<body class="bg-bgMain text-slate-800 antialiased selection:bg-mintLight selection:text-primary">

    @php
        $user      = auth()->user();
        $nasabah   = $user->nasabah;
        $isGuru    = ($nasabah->kategori ?? null) == 'guru';
        $kategori  = $nasabah->kategori ?? 'Siswa';
        $namaDepan = explode(' ', trim($user->name))[0];
        $inisial   = strtoupper(substr($user->name, 0, 1));

        $photoPath = $nasabah->photo ?? null;
        $photoUrl = null;
        if ($photoPath) {
            if (file_exists(storage_path('app/public/' . $photoPath))) {
                $photoUrl = asset('storage/' . $photoPath);
            }
        }

        $saldoSidebar = $nasabah->rekening->saldo ?? 0;
        $pendingNotif = \App\Models\DetailTabungan::where('status', 'pending')->count();
    @endphp

    <div id="sidebarBackdrop"
         onclick="toggleSidebar()"
         class="fixed inset-0 bg-primaryDark/50 backdrop-blur-sm z-30 hidden lg:hidden transition-opacity"></div>

    <!-- ===================== SIDEBAR ===================== -->
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 w-72 p-3 lg:p-4 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="h-full bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-200/60 flex flex-col overflow-hidden">

            <div class="px-5 pt-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 gradient-vibrant rounded-xl flex items-center justify-center text-white shadow-lg shadow-primary/30">
                        <i class="fas fa-wallet text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-base font-black text-primary tracking-tight leading-none">SmartPocket</h1>
                        <p class="text-[10px] font-bold text-primaryDark tracking-wider mt-1">BMT SMKN 11 BANDUNG</p>
                    </div>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-primary p-1" aria-label="Tutup menu">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <div class="sb-greeting px-5 pt-6">
                <p class="text-2xl font-black text-slate-900 leading-tight tracking-tight">Halo, {{ $namaDepan }}!</p>
                <p class="text-xs text-slate-500 font-medium mt-1">Senang melihat Anda kembali.</p>
            </div>

            <nav class="px-3 pt-5 pb-2 flex-1 overflow-y-auto space-y-1">
                <p class="px-3 pb-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Menu Utama</p>

                <a href="{{ route('nasabah.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
                    <i class="fas fa-home w-4 text-center text-xs"></i> Dashboard
                </a>

                <a href="{{ route('nasabah.penarikan.create') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
                    <i class="fas fa-money-bill-wave w-4 text-center text-xs"></i> Penarikan
                </a>

                @if($isGuru)
                    <a href="{{ route('nasabah.peminjaman.create') }}"
                       class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
                        <i class="fas fa-hand-holding-usd w-4 text-center text-xs"></i> Peminjaman
                    </a>
                @endif

                <a href="{{ route('nasabah.riwayat') }}"
                   class="flex items-center gap-3 px-4 py-2.5 bg-primaryDark text-white rounded-full text-sm font-bold shadow-md shadow-primary/25">
                    <i class="fas fa-history w-4 text-center text-xs"></i> Riwayat Transaksi
                </a>

                <p class="px-3 pt-5 pb-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Sistem</p>

                <a href="{{ route('nasabah.profile.edit') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
                    <i class="fas fa-cog w-4 text-center text-xs"></i> Pengaturan Profile
                </a>
            </nav>

            <div class="px-5 pt-3 pb-3">
                <p class="text-[11px] font-semibold text-slate-400">Saldo Rekening Saat Ini</p>
                <div class="flex items-center justify-between gap-2 mt-0.5">
                    <p class="text-xl font-black text-primary tracking-tight truncate">Rp {{ number_format($saldoSidebar, 0, ',', '.') }}</p>
                    <span class="w-7 h-7 rounded-full bg-mintLight text-primary flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-wallet text-[11px]"></i>
                    </span>
                </div>
            </div>

            <div class="m-3 mt-0 p-2.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full overflow-hidden gradient-vibrant text-white font-black text-sm flex items-center justify-center border-2 border-white shadow-md shadow-primary/20 flex-shrink-0">
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="Profile" class="w-full h-full object-cover">
                    @else
                        {{ $inisial }}
                    @endif
                </div>
                <div class="min-w-0 flex-1 leading-tight">
                    <p class="text-xs font-black text-slate-800 truncate">{{ $user->name }}</p>
                    <p class="text-[10px] font-semibold text-slate-400 truncate capitalize">{{ $kategori }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Logout" aria-label="Logout"
                            class="w-8 h-8 rounded-xl bg-white border border-slate-200 text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-all flex items-center justify-center">
                        <i class="fas fa-sign-out-alt text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- ===================== TOP BAR (mobile) ===================== -->
    <div class="lg:hidden bg-white/90 backdrop-blur-md border-b border-slate-200/80 px-3 py-2.5 flex items-center justify-between sticky top-0 z-20 shadow-sm">
        <div class="flex items-center gap-2.5 min-w-0">
            <button onclick="toggleSidebar()" aria-label="Buka menu"
                    class="w-8 h-8 flex-shrink-0 rounded-lg bg-mintLight text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-colors">
                <i class="fas fa-grip text-xs"></i>
            </button>
            <div class="flex items-center gap-2 min-w-0">
                <div class="w-8 h-8 gradient-soft rounded-lg flex items-center justify-center text-white shadow-sm shadow-primary/30 flex-shrink-0">
                    <i class="fas fa-wallet text-xs"></i>
                </div>
                <div class="min-w-0">
                    <h1 class="text-sm font-black text-primary leading-none truncate">Smart Pocket</h1>
                    <p class="text-[9px] font-bold text-primaryDark tracking-wider mt-0.5">BMT SMKN 11</p>
                </div>
            </div>
        </div>

        <a href="{{ route('nasabah.notifikasi.index') }}" aria-label="Notifikasi"
           class="w-8 h-8 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-center text-slate-600 relative flex-shrink-0">
            <i class="far fa-bell text-xs"></i>
            @if($pendingNotif > 0)
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white animate-pulse"></span>
            @endif
        </a>
    </div>

    <!-- ===================== KONTEN ===================== -->
    <main class="lg:ml-72 p-4 sm:p-6 lg:p-8 lg:pl-4 min-w-0">

        <header class="flex items-center justify-between gap-4 mb-6">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Riwayat Transaksi</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        {{ $kategori }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Daftar lengkap mutasi tabungan, peminjaman, dan pembayaran cicilan Anda.</p>
            </div>

            <div class="hidden lg:flex items-center gap-2.5 flex-shrink-0">
                <div class="h-10 px-4 bg-white border border-slate-200 rounded-xl flex items-center gap-2 text-xs font-bold text-slate-600 shadow-sm">
                    <i class="far fa-calendar text-primary"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
                <a href="{{ route('nasabah.notifikasi.index') }}" aria-label="Notifikasi"
                   class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-600 hover:text-primary hover:border-primary transition-all relative shadow-sm">
                    <i class="far fa-bell text-base"></i>
                    @if($pendingNotif > 0)
                        <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-red-500 rounded-full ring-2 ring-white animate-pulse"></span>
                    @endif
                </a>
            </div>
        </header>

        <!-- Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-5">
            <div class="rounded-3xl p-4 sm:p-5 bg-mintLight/70 border border-green-200/70 hover-lift">
                <span class="w-9 h-9 rounded-xl bg-white text-primary flex items-center justify-center text-sm shadow-sm"><i class="fas fa-arrow-down"></i></span>
                <p class="text-xs font-semibold text-slate-600 mt-3">Total Pemasukan</p>
                <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5 break-words">Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</p>
            </div>

            <div class="rounded-3xl p-4 sm:p-5 bg-red-50/80 border border-red-100 hover-lift">
                <span class="w-9 h-9 rounded-xl bg-white text-red-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-arrow-up"></i></span>
                <p class="text-xs font-semibold text-slate-600 mt-3">Total Pengeluaran</p>
                <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5 break-words">Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</p>
            </div>

            <div class="rounded-3xl p-4 sm:p-5 bg-lime-50 border border-lime-200/70 hover-lift">
                <span class="w-9 h-9 rounded-xl bg-white text-primaryLight flex items-center justify-center text-sm shadow-sm"><i class="fas fa-receipt"></i></span>
                <p class="text-xs font-semibold text-slate-600 mt-3">Total Transaksi</p>
                <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ $transaksi->total() }} <span class="text-xs font-semibold text-slate-500">transaksi</span></p>
            </div>
        </div>

        <!-- Pencarian dan filter -->
        <div class="panel p-4 mb-5">
            <div class="flex flex-col lg:flex-row gap-3">

                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input
                        type="text"
                        id="searchTransaksi"
                        placeholder="Cari transaksi berdasarkan keterangan..."
                        class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-full text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all"
                        autocomplete="off">
                </div>

                <div class="grid grid-cols-2 lg:flex gap-2">
                    <select id="filterTipe" class="w-full lg:w-auto px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-full text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all cursor-pointer">
                        <option value="">Semua Tipe</option>
                        <option value="setoran">Setor Tunai</option>
                        <option value="penarikan">Penarikan Saldo</option>
                        <option value="bagihasil">Bagi Hasil Tabungan</option>

                        @if(!$isSiswa)
                            <option value="peminjaman">Peminjaman Dana</option>
                            <option value="angsuran">Pembayaran Cicilan</option>
                        @endif
                    </select>

                    <select id="filterStatus" class="w-full lg:w-auto px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-full text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="berhasil">Berhasil</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Daftar transaksi -->
        <div class="panel overflow-hidden">
            <div class="p-5 pb-3 flex justify-between items-center gap-3">
                <div class="min-w-0">
                    <h3 class="text-sm font-black text-slate-900 truncate">Mutasi Rekening</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Aktivitas tabungan, pinjaman, dan cicilan Anda</p>
                </div>
                <span id="hasilCount" class="hidden text-[11px] font-black text-primary bg-mintLight border border-primary/20 px-2.5 py-1 rounded-full whitespace-nowrap flex-shrink-0"></span>
            </div>

            <div class="px-3 pb-3 flex flex-col gap-2">

                @forelse($transaksi as $trx)
                    @php
                        $isTabungan = $trx->tipe === 'tabungan';
                        $isPeminjaman = $trx->tipe === 'peminjaman';
                        $isAngsuran = $trx->tipe === 'angsuran';

                        $jenis = $trx->jenisTransaksi->id_jenis_transaksi ?? null;
                        $keterangan = strtolower(trim($trx->keterangan ?? ''));

                        $isBagiHasil = $isTabungan && str_contains($keterangan, 'bagi hasil');

                        $isSetoran = $isTabungan && $jenis == 1 && !$isBagiHasil;
                        $isPenarikan = $isTabungan && $jenis == 2;

                        $isSaldoAwal = $isSetoran && str_contains($keterangan, 'saldo awal');

                        $isBukuPotong = $isSaldoAwal
                            && str_contains($keterangan, 'buku tabungan')
                            && !str_contains($keterangan, 'terpisah');

                        $tglWaktu = \Carbon\Carbon::parse($trx->tanggal_transaksi)->timezone('Asia/Jakarta')->format('d M Y • H:i') . ' WIB';

                        // Tampilan per jenis transaksi
                        if ($isBagiHasil) {
                            $icon = 'gift'; $iconClass = 'bg-mintLight text-primary'; $labelClass = 'text-primary';
                            $label = 'Bagi Hasil';
                            $sub = \Carbon\Carbon::parse($trx->tanggal_transaksi)->translatedFormat('F Y');
                            $sign = '+'; $amountClass = 'text-primary';
                        } elseif ($isSetoran) {
                            $icon = 'arrow-down'; $iconClass = 'bg-mintLight text-primary'; $labelClass = 'text-primary';
                            $label = $isSaldoAwal ? 'Setoran Awal' : 'Setoran Tunai';
                            $sub = $tglWaktu;
                            $sign = '+'; $amountClass = 'text-primary';
                        } elseif ($isPenarikan) {
                            $icon = 'arrow-up'; $iconClass = 'bg-red-50 text-red-600'; $labelClass = 'text-rose-700';
                            $label = 'Penarikan Tunai';
                            $sub = $tglWaktu;
                            $sign = '-'; $amountClass = 'text-red-600';
                        } elseif ($isPeminjaman) {
                            $icon = 'hand-holding-usd'; $iconClass = 'bg-primary text-white'; $labelClass = 'text-primary';
                            $label = 'Pengajuan Pinjaman';
                            $sub = $tglWaktu;
                            $sign = ''; $amountClass = 'text-primary';
                        } elseif ($isAngsuran) {
                            $icon = 'check-circle'; $iconClass = 'bg-mintLight text-primary'; $labelClass = 'text-primary';
                            $label = 'Pembayaran Cicilan';
                            $sub = $tglWaktu;
                            $sign = '-'; $amountClass = 'text-red-600';
                        } else {
                            $icon = 'receipt'; $iconClass = 'bg-slate-100 text-slate-600'; $labelClass = 'text-slate-800';
                            $label = 'Transaksi';
                            $sub = $tglWaktu;
                            $sign = ''; $amountClass = 'text-slate-800';
                        }

                        // Status
                        if ($isPeminjaman) {
                            $statusOk = in_array($trx->status, ['disetujui', 'berhasil']);
                            $statusLabel = $statusOk ? 'Disetujui' : 'Ditolak';
                        } elseif ($isAngsuran) {
                            $statusOk = true;
                            $statusLabel = 'Berhasil';
                        } else {
                            $statusOk = $trx->status === 'berhasil';
                            $statusLabel = $statusOk ? 'Berhasil' : 'Ditolak';
                        }
                        $statusClass = $statusOk
                            ? 'bg-mintLight text-primary border-primary/30'
                            : 'bg-red-50 text-red-700 border-red-200';
                    @endphp

                    <div
                        class="transaksi-item flex items-center justify-between gap-3 p-3 rounded-2xl border border-slate-100 hover:bg-bgMain hover:border-slate-200 transition-colors"
                        data-tipe="{{ $isBagiHasil ? 'bagihasil' : ($isSetoran ? 'setoran' : ($isPenarikan ? 'penarikan' : ($isPeminjaman ? 'peminjaman' : 'angsuran'))) }}"
                        data-status="{{ strtolower($trx->status ?? 'berhasil') }}">

                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-10 h-10 {{ $iconClass }} rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-{{ $icon }} text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold {{ $labelClass }} leading-snug truncate">{{ $label }}</p>
                                <p class="text-[11px] font-semibold text-slate-400 mt-0.5 truncate">{{ $sub }}</p>

                                @if($isBukuPotong)
                                    <p class="text-[11px] font-bold text-rose-600 mt-0.5">Biaya Buku Tabungan - Rp 5.000</p>
                                @endif
                            </div>
                        </div>

                        <span class="hidden sm:inline-flex items-center gap-1.5 border text-[10px] font-black px-2.5 py-1 rounded-full flex-shrink-0 {{ $statusClass }}">
                            <i class="w-1.5 h-1.5 rounded-full bg-current inline-block"></i>{{ $statusLabel }}
                        </span>

                        <div class="text-right flex-shrink-0 sm:w-36">
                            <p class="text-sm font-black {{ $amountClass }} whitespace-nowrap">
                                {{ $sign }}{{ $sign ? ' ' : '' }}Rp {{ number_format($trx->jumlah ?? 0, 0, ',', '.') }}
                            </p>
                            <span class="sm:hidden inline-block border text-[10px] font-black px-2 py-0.5 rounded-full mt-1 {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>

                @empty
                    <div class="text-center py-12 px-4">
                        <div class="w-14 h-14 bg-mintLight text-primary rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-sm">
                            <i class="fas fa-receipt text-xl"></i>
                        </div>
                        <h4 class="text-sm font-black text-primary mb-1">Belum Ada Transaksi</h4>
                        <p class="text-xs text-slate-400 max-w-sm mx-auto">
                            Seluruh riwayat transaksi tabungan, peminjaman, dan pembayaran cicilan Anda akan ditampilkan di sini.
                        </p>
                    </div>
                @endforelse

                <!-- Tampil jika filter tidak menemukan hasil -->
                <div id="filterEmpty" class="hidden text-center py-10 px-4">
                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-search text-lg"></i>
                    </div>
                    <h4 class="text-sm font-black text-slate-700 mb-1">Tidak Ada Hasil</h4>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto">Coba ubah kata kunci atau filter yang Anda gunakan.</p>
                </div>
            </div>

            @if($transaksi->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $transaksi->links() }}
                </div>
            @endif
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchTransaksi');
            const filterTipe = document.getElementById('filterTipe');
            const filterStatus = document.getElementById('filterStatus');
            const transaksiItems = document.querySelectorAll('.transaksi-item');
            const filterEmpty = document.getElementById('filterEmpty');
            const hasilCount = document.getElementById('hasilCount');

            function filterTransaksi() {
                const keyword = searchInput.value.toLowerCase().trim();
                const tipe = filterTipe.value.toLowerCase();
                const status = filterStatus.value.toLowerCase();
                let tampil = 0;

                transaksiItems.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    const itemTipe = item.dataset.tipe.toLowerCase();
                    const itemStatus = item.dataset.status.toLowerCase();

                    const cocokSearch = text.includes(keyword);
                    const cocokTipe = !tipe || itemTipe === tipe;
                    const cocokStatus = !status || itemStatus === status;
                    const cocok = cocokSearch && cocokTipe && cocokStatus;

                    item.style.display = cocok ? '' : 'none';
                    if (cocok) tampil++;
                });

                const adaFilter = keyword || tipe || status;

                if (filterEmpty) {
                    filterEmpty.classList.toggle('hidden', !(transaksiItems.length > 0 && tampil === 0));
                }
                if (hasilCount) {
                    hasilCount.textContent = tampil + ' hasil';
                    hasilCount.classList.toggle('hidden', !adaFilter);
                }
            }

            searchInput.addEventListener('input', filterTransaksi);
            filterTipe.addEventListener('change', filterTransaksi);
            filterStatus.addEventListener('change', filterTransaksi);
        });

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (!sidebar || !backdrop) return;

            const isClosed = sidebar.classList.contains('-translate-x-full');

            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
</body>
</html>