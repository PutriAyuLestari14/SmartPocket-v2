<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Smart Pocket BMT SMKN 11 Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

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
        /* ===== SKALA TAMPILAN (ZOOM) =====
           Ubah angka 0.9 untuk mengatur ukuran tampilan di desktop.
           0.9 = 90% | 1 = 100% | 0.85 = 85%. Tidak berlaku di HP/tablet. */
        @media (min-width: 1024px) { html { zoom: 0.9; } }

        body {
            background-color: #FAFAFA;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #FAFAFA; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }

        .gradient-primary {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            box-shadow: 0 12px 28px -6px rgba(21, 128, 61, 0.25);
        }
        .gradient-soft { background: linear-gradient(135deg, #22c55e 0%, #16a34a 50%, #15803d 100%); }
        .gradient-vibrant { background: linear-gradient(135deg, #15803d 0%, #16a34a 50%, #22c55e 100%); }

        .chip {
            background: linear-gradient(135deg, #FCD34D 0%, #FBBF24 50%, #D97706 100%);
            border-radius: 4px;
            position: relative;
        }
        .chip::before {
            content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px;
            background: rgba(0,0,0,0.15);
        }
        .chip::after {
            content: ''; position: absolute; left: 33%; right: 33%; top: 0; bottom: 0;
            border-left: 1px solid rgba(0,0,0,0.15); border-right: 1px solid rgba(0,0,0,0.15);
        }

        .hover-lift { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 12px 20px -5px rgba(21, 128, 61, 0.12); }

        .panel {
            background: #fff;
            border: 1px solid rgba(226, 232, 240, .8);
            border-radius: 1.5rem;
            box-shadow: 0 8px 24px -8px rgba(15, 23, 42, .07);
        }

        /* sapaan di sidebar disembunyikan di layar yang pendek supaya menu tidak terpotong */
        @media (max-height: 760px) { .sb-greeting { display: none; } }

        /* animasi popup konfirmasi logout */
        @keyframes logoutPop {
            from { opacity: 0; transform: scale(.92) translateY(8px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        .logout-pop { animation: logoutPop .2s ease-out; }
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
        $photoUrl  = null;
        if ($photoPath && file_exists(storage_path('app/public/' . $photoPath))) {
            $photoUrl = asset('storage/' . $photoPath);
        }

        $saldo       = $rekening->saldo ?? 0;
        $sisaPokok   = $totalSisaPokok ?? 0;
        $noRek       = $nasabah->rekening->no_rek ?? '--- --- ---';
        $pendingNotif = \App\Models\DetailTabungan::where('status', 'pending')->count();

        $pnarikan  = $pengajuanPenarikan ?? null;
        $ppinjaman = $pengajuanPeminjaman ?? null;
        $jmlPending = ($pnarikan ? 1 : 0) + ($ppinjaman ? 1 : 0);

        // ---------- Olah transaksi terbaru ----------
        $items = collect($transaksiTerbaru ?? [])->map(function ($t) {
            $tipe   = $t->tipe ?? null;
            $ket    = strtolower(trim((string) ($t->keterangan ?? '')));
            $isTab  = $tipe === 'tabungan';
            $isBagi = $isTab && str_contains($ket, 'bagi hasil');
            $jenis  = $t->id_jenis_transaksi ?? null;
            $status = $t->status ?? null;

            $kind = 'lain';
            if ($tipe === 'peminjaman')      $kind = 'peminjaman';
            elseif ($tipe === 'angsuran')    $kind = 'angsuran';
            elseif ($isBagi)                 $kind = 'bagihasil';
            elseif ($isTab && $jenis == 1)   $kind = 'setoran';
            elseif ($isTab && $jenis == 2)   $kind = 'penarikan';

            $meta = [
                'peminjaman' => ['Pengajuan Peminjaman', 'hand-holding-usd', 'bg-primary text-white',      'text-primary',   ''],
                'angsuran'   => ['Pembayaran Cicilan',   'check-circle',     'bg-mintLight text-primary', 'text-red-600',   '-'],
                'bagihasil'  => ['Keuntungan',           'gift',             'bg-mintLight text-primary', 'text-primary',   '+'],
                'setoran'    => ['Setoran Tabungan',     'arrow-down',       'bg-mintLight text-primary', 'text-primary',   '+'],
                'penarikan'  => ['Penarikan Saldo',      'arrow-up',         'bg-red-50 text-red-600',    'text-red-600',   '-'],
                'lain'       => ['Transaksi',            'receipt',          'bg-slate-100 text-slate-600','text-slate-800', ''],
            ][$kind];

            $statusClass = 'bg-slate-100 text-slate-700 border-slate-200';
            if (in_array($status, ['berhasil', 'disetujui'], true))      $statusClass = 'bg-mintLight text-primary border-primary/30';
            elseif ($status === 'pending')                               $statusClass = 'bg-amber-50 text-amber-800 border-amber-200';
            elseif (in_array($status, ['ditolak', 'gagal'], true))       $statusClass = 'bg-red-50 text-red-700 border-red-200';

            $tgl = !empty($t->tanggal_transaksi) ? \Carbon\Carbon::parse($t->tanggal_transaksi) : null;

            return (object) [
                'kind'        => $kind,
                'label'       => $meta[0],
                'icon'        => $meta[1],
                'iconClass'   => $meta[2],
                'amountClass' => $meta[3],
                'sign'        => $meta[4],
                'status'      => $status,
                'statusClass' => $statusClass,
                'jumlah'      => (float) ($t->jumlah ?? 0),
                'tgl'         => $tgl,
                'tglText'     => $tgl ? ($kind === 'bagihasil' ? $tgl->translatedFormat('F Y') : $tgl->format('d M Y, H:i') . ' WIB') : '',
                'counted'     => !in_array($status, ['pending', 'ditolak', 'gagal'], true),
            ];
        });

        $sumKind = fn($k) => $items->where('kind', $k)->where('counted', true)->sum('jumlah');
        $cntKind = fn($k) => $items->where('kind', $k)->where('counted', true)->count();

        // Total bisa dikirim dari controller ($totalSetoran, $totalPenarikan, $totalBagiHasil).
        // Kalau belum ada, dihitung dari transaksi terbaru.
        $statPartial   = !isset($totalSetoran);
        $statSetoran   = $totalSetoran   ?? $sumKind('setoran');
        $statPenarikan = $totalPenarikan ?? $sumKind('penarikan');
        $statBagiHasil = $totalBagiHasil ?? $sumKind('bagihasil');
        $statNote      = $statPartial ? 'Dari transaksi terbaru' : 'Total keseluruhan';

        // ---------- Data diagram 6 bulan ----------
        // Bisa dikirim dari controller: $grafikAktivitas = ['labels'=>[], 'masuk'=>[], 'keluar'=>[]]
        if (isset($grafikAktivitas) && is_array($grafikAktivitas)) {
            $chartLabels = $grafikAktivitas['labels'] ?? [];
            $chartMasuk  = $grafikAktivitas['masuk'] ?? [];
            $chartKeluar = $grafikAktivitas['keluar'] ?? [];
        } else {
            $bulan = collect(range(5, 0))->map(fn($i) => now()->startOfMonth()->subMonths($i));
            $chartLabels = $bulan->map(fn($d) => $d->translatedFormat('M'))->all();
            $chartMasuk  = $bulan->map(fn($d) => $items->filter(fn($x) => $x->counted && $x->tgl && $x->tgl->format('Y-m') === $d->format('Y-m') && in_array($x->kind, ['setoran', 'bagihasil'], true))->sum('jumlah'))->all();
            $chartKeluar = $bulan->map(fn($d) => $items->filter(fn($x) => $x->counted && $x->tgl && $x->tgl->format('Y-m') === $d->format('Y-m') && in_array($x->kind, ['penarikan', 'angsuran'], true))->sum('jumlah'))->all();
        }
        $chartAdaData = (array_sum($chartMasuk) + array_sum($chartKeluar)) > 0;

        // ---------- Arus bulan ini (bulan terakhir pada data diagram) ----------
        $bulanMasuk   = (float) (collect($chartMasuk)->last() ?? 0);
        $bulanKeluar  = (float) (collect($chartKeluar)->last() ?? 0);
        $selisihBulan = $bulanMasuk - $bulanKeluar;
        $adaBulanIni  = ($bulanMasuk + $bulanKeluar) > 0;
        $maksBulan    = max($bulanMasuk, $bulanKeluar);
        $pctMasuk     = $maksBulan > 0 ? round($bulanMasuk / $maksBulan * 100) : 0;
        $pctKeluar    = $maksBulan > 0 ? round($bulanKeluar / $maksBulan * 100) : 0;

        // ---------- Komposisi aktivitas ----------
        $komposisi = [
            ['label' => 'Setoran',    'kind' => 'setoran',   'color' => '#15803d'],
            ['label' => 'Keuntungan', 'kind' => 'bagihasil', 'color' => '#4ade80'],
            ['label' => 'Penarikan',  'kind' => 'penarikan', 'color' => '#ef4444'],
        ];
        if ($isGuru) { $komposisi[] = ['label' => 'Cicilan', 'kind' => 'angsuran', 'color' => '#f59e0b']; }
        // Jumlah dikirim dari controller ($jumlahTransaksi = semua transaksi berhasil).
        // Kalau belum ada, dihitung dari transaksi terbaru.
        foreach ($komposisi as $i => $k) {
            $komposisi[$i]['n'] = isset($jumlahTransaksi)
                ? (int) ($jumlahTransaksi[$k['kind']] ?? 0)
                : $cntKind($k['kind']);
        }
        $totalKomposisi = array_sum(array_column($komposisi, 'n'));
    @endphp

    <div id="sidebarBackdrop"
         onclick="toggleSidebar()"
         class="fixed inset-0 bg-primaryDark/50 backdrop-blur-sm z-30 hidden lg:hidden transition-opacity"></div>

    <!-- ===================== SIDEBAR ===================== -->
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 w-72 p-3 lg:p-4 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="h-full bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-200/60 flex flex-col overflow-hidden">

            <!-- Brand -->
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

            <!-- Sapaan -->
            <div class="sb-greeting px-5 pt-6">
                <p class="text-2xl font-black text-slate-900 leading-tight tracking-tight">Halo, {{ $namaDepan }}!</p>
                <p class="text-xs text-slate-500 font-medium mt-1">Senang melihat Anda kembali.</p>
            </div>

            <!-- Menu -->
            <nav class="px-3 pt-5 pb-2 flex-1 overflow-y-auto space-y-1">
                <p class="px-3 pb-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Menu Utama</p>

                <a href="{{ route('nasabah.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 bg-primaryDark text-white rounded-full text-sm font-bold shadow-md shadow-primary/25">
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
                   class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
                    <i class="fas fa-history w-4 text-center text-xs"></i> Riwayat Transaksi
                </a>

                <p class="px-3 pt-5 pb-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Sistem</p>

                <a href="{{ route('nasabah.profile.edit') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
                    <i class="fas fa-cog w-4 text-center text-xs"></i> Pengaturan Profile
                </a>
            </nav>

            <!-- Saldo -->
            <div class="px-5 pt-3 pb-3">
                <p class="text-[11px] font-semibold text-slate-400">Saldo Rekening Saat Ini</p>
                <div class="flex items-center justify-between gap-2 mt-0.5">
                    <p class="text-xl font-black text-primary tracking-tight truncate">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
                    <span class="w-7 h-7 rounded-full bg-mintLight text-primary flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-wallet text-[11px]"></i>
                    </span>
                </div>
            </div>

            <!-- Profil + logout -->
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
                <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="button" onclick="openLogoutModal()" title="Logout" aria-label="Logout"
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

        <!-- Judul -->
        <header class="flex items-center justify-between gap-4 mb-6">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Dashboard</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        {{ $kategori }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Pantau saldo dan aktivitas keuangan BMT SMKN 11 Bandung Anda.</p>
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

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

            <!-- ============ KOLOM KIRI ============ -->
            <div class="xl:col-span-8 space-y-5 min-w-0">

                <!-- 4 kartu ringkasan -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <div class="rounded-3xl p-4 bg-mintLight/70 border border-green-200/70">
                        <span class="w-9 h-9 rounded-xl bg-white text-primary flex items-center justify-center text-sm shadow-sm"><i class="fas fa-arrow-down"></i></span>
                        <p class="text-xs font-semibold text-slate-600 mt-3">Total Setoran</p>
                        <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5 break-words">Rp {{ number_format($statSetoran, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-slate-500 mt-0.5">{{ $statNote }}</p>
                    </div>

                    <div class="rounded-3xl p-4 bg-red-50/80 border border-red-100">
                        <span class="w-9 h-9 rounded-xl bg-white text-red-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-arrow-up"></i></span>
                        <p class="text-xs font-semibold text-slate-600 mt-3">Total Penarikan</p>
                        <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5 break-words">Rp {{ number_format($statPenarikan, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-slate-500 mt-0.5">{{ $statNote }}</p>
                    </div>

                    <div class="rounded-3xl p-4 bg-lime-50 border border-lime-200/70">
                        <span class="w-9 h-9 rounded-xl bg-white text-primaryLight flex items-center justify-center text-sm shadow-sm"><i class="fas fa-gift"></i></span>
                        <p class="text-xs font-semibold text-slate-600 mt-3">Keuntungan</p>
                        <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5 break-words">Rp {{ number_format($statBagiHasil, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-slate-500 mt-0.5">{{ $statNote }}</p>
                    </div>

                    <div class="rounded-3xl p-4 bg-amber-50 border border-amber-100">
                        <span class="w-9 h-9 rounded-xl bg-white text-amber-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-hourglass-half"></i></span>
                        <p class="text-xs font-semibold text-slate-600 mt-3">Pengajuan Pending</p>
                        <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ $jmlPending }} <span class="text-xs font-semibold text-slate-500">pengajuan</span></p>
                        <p class="text-[10px] text-slate-500 mt-0.5">{{ $jmlPending > 0 ? 'Menunggu verifikasi' : 'Semua sudah diproses' }}</p>
                    </div>
                </div>

                <!-- Pengajuan menunggu verifikasi (hanya muncul jika ada) -->
                @if($pnarikan || $ppinjaman)
                    <div class="panel p-5">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-2.5 h-2.5 bg-amber-500 rounded-full animate-ping flex-shrink-0"></span>
                            <h3 class="text-sm font-black text-slate-800">Menunggu Verifikasi Operator</h3>
                        </div>

                        <div class="space-y-2.5">
                            @if($pnarikan)
                                <div class="flex items-center justify-between gap-3 bg-amber-50 border border-amber-200 rounded-2xl p-3.5">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-10 h-10 bg-red-100 text-red-600 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-money-bill-wave text-sm"></i></span>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-800">Pengajuan Penarikan</p>
                                            <p class="text-sm font-black text-red-600">Rp {{ number_format($pnarikan->jumlah ?? 0, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 bg-amber-100 text-amber-700 border border-amber-200 rounded-full text-[10px] font-black uppercase flex-shrink-0">Pending</span>
                                </div>
                            @endif

                            @if($ppinjaman)
                                <div class="flex items-center justify-between gap-3 bg-amber-50 border border-amber-200 rounded-2xl p-3.5">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-10 h-10 bg-primary/10 text-primary rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-hand-holding-usd text-sm"></i></span>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-800">Pengajuan Peminjaman</p>
                                            <p class="text-sm font-black text-primary">Rp {{ number_format($ppinjaman->jumlah_pinjaman ?? 0, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 bg-amber-100 text-amber-700 border border-amber-200 rounded-full text-[10px] font-black uppercase flex-shrink-0">Pending</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Diagram aktivitas + komposisi -->
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

                    <div class="panel p-5 lg:col-span-3 min-w-0">
                        <div class="flex items-start justify-between gap-3 mb-4">
                            <div>
                                <h3 class="text-sm font-black text-slate-900">Aktivitas 6 Bulan Terakhir</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Uang masuk dan keluar rekening Anda</p>
                            </div>
                            <div class="flex items-center gap-3 text-[11px] font-bold text-slate-500 flex-shrink-0">
                                <span class="flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-primaryLight inline-block"></i> Masuk</span>
                                <span class="flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-red-300 inline-block"></i> Keluar</span>
                            </div>
                        </div>

                        @if($chartAdaData)
                            <div class="relative h-56"><canvas id="aktivitasChart"></canvas></div>
                        @else
                            <div class="h-56 flex flex-col items-center justify-center text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                                <span class="w-11 h-11 bg-mintLight text-primary rounded-xl flex items-center justify-center mb-2"><i class="fas fa-chart-simple"></i></span>
                                <p class="text-sm font-bold text-slate-700">Belum ada aktivitas</p>
                                <p class="text-xs text-slate-400 mt-0.5 max-w-[220px]">Grafik akan muncul setelah ada setoran atau penarikan.</p>
                            </div>
                        @endif
                    </div>

                    <div class="panel p-5 lg:col-span-2 min-w-0 flex flex-col">
                        <h3 class="text-sm font-black text-slate-900">Ringkasan Aktivitas</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $totalKomposisi }} transaksi {{ isset($jumlahTransaksi) ? 'berhasil' : 'terbaru' }}</p>

                        <div class="mt-5 flex gap-1 h-3.5">
                            @if($totalKomposisi > 0)
                                @foreach($komposisi as $k)
                                    @if($k['n'] > 0)
                                        <div class="rounded-full" style="flex: {{ $k['n'] }} 1 0; background: {{ $k['color'] }}" title="{{ $k['label'] }}: {{ $k['n'] }}"></div>
                                    @endif
                                @endforeach
                            @else
                                <div class="flex-1 rounded-full bg-slate-100"></div>
                            @endif
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-x-3 gap-y-3">
                            @foreach($komposisi as $k)
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background: {{ $k['color'] }}"></span>
                                    <div class="min-w-0 leading-tight">
                                        <p class="text-[11px] text-slate-500 truncate">{{ $k['label'] }}</p>
                                        <p class="text-sm font-black text-slate-800">{{ $k['n'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Riwayat transaksi -->
                <div class="panel overflow-hidden">
                    <div class="p-5 pb-3 flex justify-between items-center gap-3">
                        <div class="min-w-0">
                            <h3 class="text-sm font-black text-slate-900 truncate">Riwayat Transaksi Terbaru</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Aktivitas mutasi rekening Anda</p>
                        </div>
                        <a href="{{ route('nasabah.riwayat') }}"
                           class="text-xs font-black text-primary hover:text-primaryDark flex items-center gap-1.5 transition-colors whitespace-nowrap flex-shrink-0">
                            Lihat Semua <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>

                    <div class="px-3 pb-3 space-y-2">
                        @forelse($items->take(5) as $tr)
                            <div class="flex items-center justify-between gap-3 p-3 rounded-2xl border border-slate-100 hover:bg-bgMain hover:border-slate-200 transition-colors">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <div class="w-10 h-10 {{ $tr->iconClass }} rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-{{ $tr->icon }} text-sm"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-800 leading-snug truncate">{{ $tr->label }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ $tr->tglText }}</p>
                                    </div>
                                </div>

                                <span class="hidden sm:inline-flex items-center gap-1.5 border text-[10px] font-black px-2.5 py-1 rounded-full capitalize flex-shrink-0 {{ $tr->statusClass }}">
                                    <i class="w-1.5 h-1.5 rounded-full bg-current inline-block"></i>{{ ucfirst($tr->status ?? 'Lunas') }}
                                </span>

                                <div class="text-right flex-shrink-0 sm:w-32">
                                    <p class="text-sm font-black {{ $tr->amountClass }} whitespace-nowrap">
                                        {{ $tr->sign }}{{ $tr->sign ? ' ' : '' }}Rp {{ number_format($tr->jumlah, 0, ',', '.') }}
                                    </p>
                                    <span class="sm:hidden inline-block border text-[10px] font-black px-2 py-0.5 rounded-full capitalize mt-1 {{ $tr->statusClass }}">
                                        {{ ucfirst($tr->status ?? 'Lunas') }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10 px-4">
                                <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary">
                                    <i class="fas fa-receipt text-lg"></i>
                                </div>
                                <h4 class="text-sm font-bold text-primary mb-1">Belum Ada Transaksi</h4>
                                <p class="text-xs text-slate-400 max-w-sm mx-auto">
                                    Semua mutasi tabungan dan pinjaman Anda akan tercatat secara otomatis di sini.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- ============ KOLOM KANAN ============ -->
            <div class="xl:col-span-4 space-y-5 min-w-0 order-first xl:order-none">

                <!-- Kartu rekening -->
                <div class="gradient-primary rounded-3xl p-5 sm:p-6 text-white relative overflow-hidden flex flex-col justify-between min-h-[210px] hover-lift group">
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="absolute -bottom-16 -left-10 w-48 h-48 bg-white/5 rounded-full"></div>

                    <div class="flex justify-between items-start relative z-10 gap-3">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="chip w-10 h-7 shadow-inner"></div>
                            <i class="fas fa-wifi text-white/40 text-sm rotate-90"></i>
                        </div>
                        <span class="px-3 py-1 bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-[10px] font-bold uppercase tracking-wider text-emerald-200 flex items-center gap-1.5 whitespace-nowrap">
                            <i class="fas fa-piggy-bank text-accent"></i> Tabungan
                        </span>
                    </div>

                    <div class="my-4 relative z-10">
                        <p class="text-[10px] text-emerald-100 uppercase tracking-widest font-bold mb-1">Saldo Tersedia</p>
                        <h3 class="text-2xl sm:text-3xl font-black tracking-tight text-white break-all">
                            Rp {{ number_format($saldo, 0, ',', '.') }}
                        </h3>
                    </div>

                    <div class="pt-3 border-t border-white/15 flex justify-between items-end gap-3 relative z-10 text-xs">
                        <div class="min-w-0">
                            <p class="text-[9px] text-emerald-200/80 uppercase tracking-widest font-semibold">Nomor Rekening</p>
                            <p class="font-mono tracking-widest font-semibold text-white text-[11px] sm:text-sm truncate">{{ $noRek }}</p>
                        </div>
                        <div class="text-right min-w-0">
                            <p class="text-[9px] text-emerald-200/80 uppercase tracking-widest font-semibold">Pemilik</p>
                            <p class="font-bold uppercase text-[11px] text-white truncate max-w-[130px]">{{ $user->name }}</p>
                        </div>
                    </div>
                </div>

                <!-- Pinjaman (khusus guru) -->
                @if($isGuru)
                    <div class="panel p-5 border-primary/60 hover-lift" style="border-width:1.5px; border-color:#15803d;">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 bg-mintLight border border-primary/30 rounded-xl flex items-center justify-center text-primary flex-shrink-0">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">Sisa Pokok Pinjaman</p>
                                    <p class="text-xl font-black tracking-tight text-primary break-all">Rp {{ number_format($sisaPokok, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 bg-primary/10 rounded-full text-[10px] font-black uppercase tracking-wider text-primary flex-shrink-0 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full {{ $sisaPokok > 0 ? 'bg-primary' : 'bg-slate-300' }}"></span>
                                {{ $sisaPokok > 0 ? 'Berjalan' : 'Lunas' }}
                            </span>
                        </div>
                    </div>
                @endif

                <!-- Arus bulan ini -->
                <div class="panel p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Arus Bulan Ini</h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ now()->translatedFormat('F Y') }}</p>
                        </div>

                        @if(!$adaBulanIni)
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-500 flex-shrink-0">Belum ada</span>
                        @elseif($selisihBulan >= 0)
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary flex items-center gap-1.5 flex-shrink-0"><i class="fas fa-arrow-trend-up"></i> Surplus</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-red-50 text-red-600 flex items-center gap-1.5 flex-shrink-0"><i class="fas fa-arrow-trend-down"></i> Defisit</span>
                        @endif
                    </div>

                    <p class="mt-4 text-[11px] font-semibold text-slate-400">Selisih (masuk dikurangi keluar)</p>
                    <p class="text-2xl font-black tracking-tight break-all {{ $selisihBulan < 0 ? 'text-red-600' : 'text-primary' }}">
                        {{ $selisihBulan < 0 ? '-' : '' }}Rp {{ number_format(abs($selisihBulan), 0, ',', '.') }}
                    </p>

                    <div class="mt-5 space-y-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                                <span class="flex items-center gap-2 font-semibold text-slate-600"><i class="w-2 h-2 rounded-full bg-primaryLight inline-block"></i> Uang Masuk</span>
                                <b class="text-slate-800">Rp {{ number_format($bulanMasuk, 0, ',', '.') }}</b>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-primaryLight" style="width: {{ $pctMasuk }}%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                                <span class="flex items-center gap-2 font-semibold text-slate-600"><i class="w-2 h-2 rounded-full bg-red-400 inline-block"></i> Uang Keluar</span>
                                <b class="text-slate-800">Rp {{ number_format($bulanKeluar, 0, ',', '.') }}</b>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-red-400" style="width: {{ $pctKeluar }}%"></div>
                            </div>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-400 mt-4 leading-relaxed">
                        @if(!$adaBulanIni)
                            Belum ada setoran atau penarikan pada bulan ini.
                        @elseif($selisihBulan >= 0)
                            Bagus, uang masuk Anda lebih besar dari uang keluar bulan ini.
                        @else
                            Uang keluar bulan ini lebih besar dari uang masuk.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </main>

    <!-- ===================== POPUP KONFIRMASI LOGOUT ===================== -->
    <div id="logoutModal"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
         role="dialog" aria-modal="true" aria-labelledby="logoutTitle"
         onclick="if (event.target === this) closeLogoutModal()">
        <div class="logout-pop bg-white rounded-3xl shadow-2xl w-full max-w-sm p-6 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mb-4">
                <i class="fas fa-sign-out-alt text-xl"></i>
            </div>
            <h3 id="logoutTitle" class="text-lg font-black text-slate-900">Keluar dari akun?</h3>
            <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">Apakah Anda yakin ingin keluar dari Smart Pocket? Anda perlu login kembali untuk mengakses akun.</p>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" onclick="closeLogoutModal()"
                        class="py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200 transition-colors">
                    Batal
                </button>
                <button type="button" onclick="confirmLogout()"
                        class="py-2.5 rounded-xl bg-red-500 text-white text-sm font-bold shadow-md shadow-red-500/25 hover:bg-red-600 transition-colors">
                    Ya, Keluar
                </button>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        // ----- Popup konfirmasi logout -----
        function openLogoutModal() {
            var m = document.getElementById('logoutModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }
        function closeLogoutModal() {
            var m = document.getElementById('logoutModal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }
        function confirmLogout() {
            document.getElementById('logoutForm').submit();
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeLogoutModal();
        });

        (function () {
            var el = document.getElementById('aktivitasChart');
            if (!el || typeof Chart === 'undefined') return;

            Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
            Chart.defaults.color = '#94a3b8';

            function rpShort(v) {
                var a = Math.abs(v);
                if (a >= 1000000) return 'Rp ' + (v / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt';
                if (a >= 1000) return 'Rp ' + (v / 1000).toLocaleString('id-ID', { maximumFractionDigits: 0 }) + ' rb';
                return 'Rp ' + v.toLocaleString('id-ID');
            }

            new Chart(el.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        { label: 'Masuk',  data: @json($chartMasuk),  backgroundColor: '#16a34a', hoverBackgroundColor: '#15803d', borderRadius: 8, borderSkipped: false, maxBarThickness: 22 },
                        { label: 'Keluar', data: @json($chartKeluar), backgroundColor: '#fca5a5', hoverBackgroundColor: '#f87171', borderRadius: 8, borderSkipped: false, maxBarThickness: 22 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#166534',
                            padding: 10,
                            cornerRadius: 10,
                            callbacks: { label: function (c) { return ' ' + c.dataset.label + ': Rp ' + c.parsed.y.toLocaleString('id-ID'); } }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: rpShort, maxTicksLimit: 5 }, grid: { color: '#f1f5f9' }, border: { display: false } },
                        x: { grid: { display: false }, border: { display: false } }
                    }
                }
            });
        })();
    </script>
</body>
</html>