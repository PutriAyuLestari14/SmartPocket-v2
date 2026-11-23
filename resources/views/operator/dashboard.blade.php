<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Smart Pocket BMT SMKN 11 Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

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

        body { background-color: #FAFAFA; font-family: 'Plus Jakarta Sans', sans-serif; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #FAFAFA; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }

        .gradient-primary { background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); box-shadow: 0 12px 28px -6px rgba(21, 128, 61, 0.25); }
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

        /* input & select seragam untuk semua halaman operator */
        .field {
            width: 100%;
            padding: .625rem 1rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: .75rem;
            font-size: .875rem;
            transition: all .2s;
        }
        .field:focus { outline: none; background: #fff; border-color: #15803d; box-shadow: 0 0 0 3px rgba(21, 128, 61, .15); }

        /* sapaan di sidebar disembunyikan di layar yang pendek supaya menu tidak terpotong */
        @media (max-height: 760px) { .sb-greeting { display: none; } }
    </style>
</head>

<body class="bg-bgMain text-slate-800 antialiased selection:bg-mintLight selection:text-primary">

    @php
        $user         = auth()->user();
        $namaOp       = $user->petugas->nama_lengkap ?? $user->name;
        $namaDepan    = explode(' ', trim($namaOp))[0];
        $inisial      = strtoupper(substr($namaOp, 0, 1));
        $pendingNotif = \App\Models\DetailTabungan::where('status', 'pending')->count();
        $badgeText    = $pendingNotif > 99 ? '99+' : $pendingNotif;

        $menu = [
            ['route' => 'operator.dashboard',         'match' => 'operator.dashboard',     'icon' => 'home',             'label' => 'Dashboard'],
            ['route' => 'operator.nasabah.index',     'match' => 'operator.nasabah.*',     'icon' => 'users',            'label' => 'Data Nasabah'],
            ['route' => 'operator.transaksi.index',   'match' => 'operator.transaksi.*',   'icon' => 'exchange-alt',     'label' => 'Transaksi'],
            ['route' => 'operator.peminjaman.index',  'match' => 'operator.peminjaman.*',  'icon' => 'hand-holding-usd', 'label' => 'Peminjaman'],
            ['route' => 'operator.verifikasi.index',  'match' => 'operator.verifikasi.*',  'icon' => 'check-circle',     'label' => 'Verifikasi', 'badge' => true],
            ['route' => 'operator.laporan.index',     'match' => 'operator.laporan.*',     'icon' => 'chart-pie',        'label' => 'Laporan'],
        ];

        $cepat = [
            ['route' => 'operator.setoran.create',    'match' => 'operator.setoran.*',    'icon' => 'plus-circle',     'label' => 'Setoran Tunai'],
            ['route' => 'operator.penarikan.create',  'match' => 'operator.penarikan.*',  'icon' => 'minus-circle',    'label' => 'Penarikan Tunai'],
            ['route' => 'operator.pembayaran.create', 'match' => 'operator.pembayaran.*', 'icon' => 'hand-holding-usd','label' => 'Pembayaran Cicilan'],
        ];
    @endphp

    <div id="sidebarBackdrop" onclick="toggleSidebar()"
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
                <p class="text-xs text-slate-500 font-medium mt-1">Siap melayani nasabah hari ini.</p>
            </div>

            <!-- Menu -->
            <nav class="px-3 pt-5 pb-2 flex-1 overflow-y-auto space-y-1">
                <p class="px-3 pb-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Menu Utama</p>

                @foreach($menu as $m)
                    @php $aktif = request()->routeIs($m['match']); @endphp
                    <a href="{{ route($m['route']) }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-full text-sm transition-all {{ $aktif ? 'bg-primaryDark text-white font-bold shadow-md shadow-primary/25' : 'text-slate-500 hover:bg-mintLight/60 hover:text-primary font-semibold' }}">
                        <i class="fas fa-{{ $m['icon'] }} w-4 text-center text-xs"></i>
                        <span class="flex-1">{{ $m['label'] }}</span>
                        @if(!empty($m['badge']) && $pendingNotif > 0)
                            <span class="min-w-[20px] h-5 px-1.5 rounded-full text-[10px] font-black flex items-center justify-center {{ $aktif ? 'bg-white text-primaryDark' : 'bg-red-500 text-white' }}">{{ $badgeText }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <!-- Profil + logout -->
            <div class="m-3 p-2.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full overflow-hidden gradient-vibrant text-white font-black text-sm flex items-center justify-center border-2 border-white shadow-md shadow-primary/20 flex-shrink-0">
                    {{ $inisial }}
                </div>
                <div class="min-w-0 flex-1 leading-tight">
                    <p class="text-xs font-black text-slate-800 truncate">{{ $namaOp }}</p>
                    <p class="text-[10px] font-semibold text-slate-400 truncate">Operator</p>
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
                    <p class="text-[9px] font-bold text-primaryDark tracking-wider mt-0.5">BMT SMKN 11 &middot; OPERATOR</p>
                </div>
            </div>
        </div>

        <a href="{{ route('operator.notifikasi.index') }}" aria-label="Notifikasi"
           class="w-8 h-8 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-center text-slate-600 relative flex-shrink-0">
            <i class="far fa-bell text-xs"></i>
            @if($pendingNotif > 0)
                <span class="absolute -top-1.5 -right-1.5 min-w-[16px] h-4 px-1 rounded-full bg-red-500 text-white text-[9px] font-black flex items-center justify-center ring-2 ring-white">{{ $badgeText }}</span>
            @endif
        </a>
    </div>

    <!-- ===================== KONTEN ===================== -->
    <main class="lg:ml-72 p-4 sm:p-6 lg:p-8 lg:pl-4 min-w-0">

        <!-- Judul halaman -->
        <header class="flex items-center justify-between gap-4 mb-6">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Dashboard</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Operator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Selamat datang, {{ $namaOp }}. Pantau kas dan aktivitas BMT SMKN 11 Bandung.</p>
            </div>

            <div class="hidden lg:flex items-center gap-2.5 flex-shrink-0">
                <div class="h-10 px-4 bg-white border border-slate-200 rounded-xl flex items-center gap-2 text-xs font-bold text-slate-600 shadow-sm">
                    <i class="far fa-calendar text-primary"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
                <a href="{{ route('operator.notifikasi.index') }}" aria-label="Notifikasi" title="Notifikasi"
                   class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-600 hover:text-primary hover:border-primary transition-all relative shadow-sm">
                    <i class="far fa-bell text-base"></i>
                    @if($pendingNotif > 0)
                        <span class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-red-500 text-white text-[10px] font-black flex items-center justify-center ring-2 ring-white">{{ $badgeText }}</span>
                    @endif
                </a>
            </div>
        </header>

        <!-- Pesan sukses / error dari controller -->
        @if(session('success'))
            <div class="mb-5 p-4 bg-mintLight border border-primary/20 rounded-2xl flex items-start gap-3">
                <span class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-white text-xs"></i></span>
                <p class="text-sm font-bold text-primaryDark pt-1">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-2xl flex items-start gap-3">
                <span class="w-8 h-8 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-exclamation text-white text-xs"></i></span>
                <p class="text-sm font-bold text-red-700 pt-1">{{ session('error') }}</p>
            </div>
        @endif

@php
    $tz = 'Asia/Jakarta';

    // ---------- Olah satu transaksi menjadi data siap tampil ----------
    $olah = function ($trx) {
        $ket   = strtolower(trim((string) ($trx->keterangan ?? '')));
        $lain  = (bool) ($trx->is_pendapatan_lain_lain ?? false);
        $bagi  = !$lain && str_contains($ket, 'bagi hasil');
        $setor = strtolower(trim($trx->jenisTransaksi->setoran ?? ''));
        $tarik = strtolower(trim($trx->jenisTransaksi->penarikan ?? ''));

        if ($lain)                      $kind = 'pendapatan';
        elseif ($bagi)                  $kind = 'bagihasil';
        elseif ($setor === 'setoran')   $kind = 'setoran';
        elseif ($tarik === 'penarikan') $kind = 'penarikan';
        else                            $kind = 'lain';

        $meta = [
            'pendapatan' => ['Pendapatan Lain-lain', 'wallet',        'bg-sky-50 text-sky-600',     'text-sky-600',  '+'],
            'bagihasil'  => ['Bagi Hasil',           'coins',         'bg-amber-50 text-amber-600', 'text-primary',  '+'],
            'setoran'    => ['Setoran',              'arrow-down',    'bg-mintLight text-primary',  'text-primary',  '+'],
            'penarikan'  => ['Penarikan',            'arrow-up',      'bg-red-50 text-red-600',     'text-red-600',  '-'],
            'lain'       => ['Lainnya',              'exchange-alt',  'bg-slate-100 text-slate-600','text-slate-700','+'],
        ][$kind];

        $status = $trx->status ?? null;
        if ($status === 'pending')        { $sTxt = 'Pending';  $sCls = 'bg-amber-50 text-amber-700 border-amber-200'; }
        elseif ($status === 'berhasil')   { $sTxt = 'Sukses';   $sCls = 'bg-mintLight text-primary border-primary/20'; }
        elseif ($status === 'ditolak')    { $sTxt = 'Ditolak';  $sCls = 'bg-rose-50 text-rose-700 border-rose-200'; }
        else                              { $sTxt = ucfirst($status ?? 'Tidak diketahui'); $sCls = 'bg-slate-100 text-slate-700 border-slate-200'; }

        $tgl = \Carbon\Carbon::parse($trx->tanggal_transaksi, 'UTC')->setTimezone('Asia/Jakarta');

        return (object) [
            'kind' => $kind, 'label' => $meta[0], 'icon' => $meta[1], 'iconClass' => $meta[2],
            'amountClass' => $meta[3], 'sign' => $meta[4],
            'statusText' => $sTxt, 'statusClass' => $sCls,
            'nama'     => $trx->rekening->nasabah->nama ?? 'Nasabah Tidak Ditemukan',
            'kategori' => $trx->rekening->nasabah->kategori ?? '-',
            'waktu'    => $kind === 'bagihasil' ? $tgl->translatedFormat('F Y') : $tgl->format('d M Y, H:i') . ' WIB',
        ];
    };

    // ---------- Arus bulan ini (dari controller) ----------
    $bulanMasuk  = (float) ($totalSetoranBulanIni ?? 0);
    $bulanKeluar = (float) ($totalPenarikanBulanIni ?? 0);
    $selisih     = $bulanMasuk - $bulanKeluar;
    $adaBulanIni = ($bulanMasuk + $bulanKeluar) > 0;
    $maks        = max($bulanMasuk, $bulanKeluar);
    $pctMasuk    = $maks > 0 ? round($bulanMasuk / $maks * 100) : 0;
    $pctKeluar   = $maks > 0 ? round($bulanKeluar / $maks * 100) : 0;
    $totalTrxBulan = \App\Models\DetailTabungan::whereMonth('tanggal_transaksi', now()->month)->count();

    // ---------- Data diagram 6 bulan ----------
    // Bisa dikirim dari controller: $grafikAktivitas = ['labels'=>[], 'masuk'=>[], 'keluar'=>[]]
    if (isset($grafikAktivitas) && is_array($grafikAktivitas)) {
        $chartLabels = $grafikAktivitas['labels'] ?? [];
        $chartMasuk  = $grafikAktivitas['masuk'] ?? [];
        $chartKeluar = $grafikAktivitas['keluar'] ?? [];
    } else {
        $bulan = collect(range(5, 0))->map(fn($i) => now($tz)->startOfMonth()->subMonths($i));
        $awal  = $bulan->first()->copy()->setTimezone('UTC');
        $data  = \App\Models\DetailTabungan::where('status', 'berhasil')
                    ->where('tanggal_transaksi', '>=', $awal)
                    ->whereIn('id_jenis_transaksi', [1, 2])
                    ->get(['id_jenis_transaksi', 'jumlah', 'tanggal_transaksi'])
                    ->map(function ($r) use ($tz) {
                        $r->ym = \Carbon\Carbon::parse($r->tanggal_transaksi, 'UTC')->setTimezone($tz)->format('Y-m');
                        return $r;
                    });

        $chartLabels = $bulan->map(fn($d) => $d->translatedFormat('M'))->all();
        $chartMasuk  = $bulan->map(fn($d) => (float) $data->where('ym', $d->format('Y-m'))->where('id_jenis_transaksi', 1)->sum('jumlah'))->all();
        $chartKeluar = $bulan->map(fn($d) => (float) $data->where('ym', $d->format('Y-m'))->where('id_jenis_transaksi', 2)->sum('jumlah'))->all();
    }
    $chartAdaData = (array_sum($chartMasuk) + array_sum($chartKeluar)) > 0;
@endphp

<div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

    <!-- ============ KOLOM KIRI ============ -->
    <div class="xl:col-span-8 space-y-5 min-w-0">

        <!-- Perlu tindakan (hanya muncul jika ada yang pending) -->
        @if(($penarikanPending ?? 0) > 0)
            <div class="panel p-4 flex items-center justify-between gap-3 border-amber-200 bg-amber-50/60">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-2.5 h-2.5 bg-amber-500 rounded-full animate-ping flex-shrink-0"></span>
                    <p class="text-sm font-bold text-slate-800 truncate">
                        Ada <span class="text-amber-700">{{ $penarikanPending }}</span> pengajuan yang menunggu verifikasi Anda.
                    </p>
                </div>
                <a href="{{ route('operator.verifikasi.index') }}"
                   class="flex-shrink-0 bg-primary hover:bg-primaryDark text-white text-xs font-black px-4 py-2 rounded-full transition-colors">
                    Verifikasi
                </a>
            </div>
        @endif

        <!-- 4 kartu ringkasan -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="rounded-3xl p-4 bg-mintLight/70 border border-green-200/70">
                <span class="w-9 h-9 rounded-xl bg-white text-primary flex items-center justify-center text-sm shadow-sm"><i class="fas fa-users"></i></span>
                <p class="text-xs font-semibold text-slate-600 mt-3">Total Nasabah</p>
                <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($totalNasabah ?? 0, 0, ',', '.') }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Siswa dan guru terdaftar</p>
            </div>

            <div class="rounded-3xl p-4 bg-lime-50 border border-lime-200/70">
                <span class="w-9 h-9 rounded-xl bg-white text-primaryLight flex items-center justify-center text-sm shadow-sm"><i class="fas fa-check-circle"></i></span>
                <p class="text-xs font-semibold text-slate-600 mt-3">Transaksi Sukses</p>
                <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($transaksiHariIni ?? 0, 0, ',', '.') }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">{{ $transaksiMingguIni ?? 0 }} minggu ini</p>
            </div>

            <div class="rounded-3xl p-4 bg-sky-50 border border-sky-100">
                <span class="w-9 h-9 rounded-xl bg-white text-sky-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-arrow-down"></i></span>
                <p class="text-xs font-semibold text-slate-600 mt-3">Setoran Bulan Ini</p>
                <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5 break-words">Rp {{ number_format($bulanMasuk, 0, ',', '.') }}</p>
                <p class="text-[10px] text-slate-500 mt-0.5">{{ now()->translatedFormat('F Y') }}</p>
            </div>

            <a href="{{ route('operator.verifikasi.index') }}" class="rounded-3xl p-4 bg-amber-50 border border-amber-100 hover-lift block">
                <span class="w-9 h-9 rounded-xl bg-white text-amber-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-hourglass-half"></i></span>
                <p class="text-xs font-semibold text-slate-600 mt-3">Menunggu Verifikasi</p>
                <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ $penarikanPending ?? 0 }} <span class="text-xs font-semibold text-slate-500">pengajuan</span></p>
                <p class="text-[10px] text-slate-500 mt-0.5">{{ ($penarikanPending ?? 0) > 0 ? 'Butuh tindakan' : 'Semua sudah diproses' }}</p>
            </a>
        </div>

        <!-- Aksi cepat -->
        <div class="panel p-5">
            <h3 class="text-sm font-black text-slate-900 mb-3">Aksi Cepat</h3>
            <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                <a href="{{ route('operator.setoran.create') }}" class="group rounded-2xl p-3 sm:p-4 text-center bg-mintLight/60 border border-green-200/70 hover:bg-mintLight hover-lift">
                    <span class="w-10 h-10 mx-auto rounded-xl bg-primary text-white flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-plus"></i></span>
                    <p class="text-[11px] sm:text-sm font-bold text-slate-800 mt-2">Setoran</p>
                    <p class="hidden sm:block text-[10px] text-slate-500">Setor tunai</p>
                </a>
                <a href="{{ route('operator.penarikan.create') }}" class="group rounded-2xl p-3 sm:p-4 text-center bg-red-50/80 border border-red-100 hover:bg-red-50 hover-lift">
                    <span class="w-10 h-10 mx-auto rounded-xl bg-red-500 text-white flex items-center justify-center shadow-md shadow-red-500/25"><i class="fas fa-minus"></i></span>
                    <p class="text-[11px] sm:text-sm font-bold text-slate-800 mt-2">Penarikan</p>
                    <p class="hidden sm:block text-[10px] text-slate-500">Tarik tunai</p>
                </a>
                <a href="{{ route('operator.pembayaran.create') }}" class="group rounded-2xl p-3 sm:p-4 text-center bg-amber-50 border border-amber-100 hover:bg-amber-100/60 hover-lift">
                    <span class="w-10 h-10 mx-auto rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-md shadow-amber-500/25"><i class="fas fa-hand-holding-usd"></i></span>
                    <p class="text-[11px] sm:text-sm font-bold text-slate-800 mt-2">Pembayaran</p>
                    <p class="hidden sm:block text-[10px] text-slate-500">Cicilan pinjaman</p>
                </a>
            </div>
        </div>

        <!-- Diagram aktivitas + komposisi -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

            <div class="panel p-5 lg:col-span-3 min-w-0">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Aktivitas 6 Bulan Terakhir</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Setoran dan penarikan seluruh nasabah</p>
                    </div>
                    <div class="flex items-center gap-3 text-[11px] font-bold text-slate-500 flex-shrink-0">
                        <span class="flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-primaryLight inline-block"></i> Setoran</span>
                        <span class="flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded-full bg-red-300 inline-block"></i> Penarikan</span>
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
                <h3 class="text-sm font-black text-slate-900">Perbandingan Bulan Ini</h3>
                <p class="text-xs text-slate-500 mt-0.5">Setoran dibanding penarikan</p>

                @if($adaBulanIni)
                    <div class="relative h-40 mt-4"><canvas id="komposisiChart"></canvas></div>
                @else
                    <div class="h-40 mt-4 flex flex-col items-center justify-center text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                        <span class="w-10 h-10 bg-mintLight text-primary rounded-xl flex items-center justify-center mb-2"><i class="fas fa-chart-pie"></i></span>
                        <p class="text-xs font-bold text-slate-600">Belum ada data bulan ini</p>
                    </div>
                @endif

                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full bg-primary flex-shrink-0"></span>
                        <div class="min-w-0 leading-tight">
                            <p class="text-[11px] text-slate-500">Setoran</p>
                            <p class="text-xs font-black text-slate-800 truncate">Rp {{ number_format($bulanMasuk, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-400 flex-shrink-0"></span>
                        <div class="min-w-0 leading-tight">
                            <p class="text-[11px] text-slate-500">Penarikan</p>
                            <p class="text-xs font-black text-slate-800 truncate">Rp {{ number_format($bulanKeluar, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaksi terkini -->
        <div class="panel overflow-hidden">
            <div class="p-5 pb-3 flex justify-between items-center gap-3">
                <div class="min-w-0">
                    <h3 class="text-sm font-black text-slate-900 truncate">Transaksi Terkini</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Aktivitas terbaru seluruh nasabah</p>
                </div>
                <a href="{{ route('operator.transaksi.index') }}"
                   class="text-xs font-black text-primary hover:text-primaryDark flex items-center gap-1.5 transition-colors whitespace-nowrap flex-shrink-0">
                    Lihat Semua <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
            </div>

            <div class="px-3 pb-3 space-y-2">
                @forelse(collect($transaksiTerkini ?? []) as $trx)
                    @php $r = $olah($trx); @endphp
                    <div class="flex items-center justify-between gap-3 p-3 rounded-2xl border border-slate-100 hover:bg-bgMain hover:border-slate-200 transition-colors">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-10 h-10 {{ $r->iconClass }} rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-{{ $r->icon }} text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-800 leading-snug truncate">{{ $r->nama }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ $r->label }} &middot; {{ $r->waktu }}</p>
                            </div>
                        </div>

                        <span class="hidden sm:inline-flex items-center gap-1.5 border text-[10px] font-black px-2.5 py-1 rounded-full flex-shrink-0 {{ $r->statusClass }}">
                            <i class="w-1.5 h-1.5 rounded-full bg-current inline-block"></i>{{ $r->statusText }}
                        </span>

                        <div class="text-right flex-shrink-0 sm:w-36">
                            <p class="text-sm font-black {{ $r->amountClass }} whitespace-nowrap">{{ $r->sign }} Rp {{ number_format($trx->jumlah, 0, ',', '.') }}</p>
                            <span class="sm:hidden inline-block border text-[10px] font-black px-2 py-0.5 rounded-full mt-1 {{ $r->statusClass }}">{{ $r->statusText }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 px-4">
                        <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary">
                            <i class="fas fa-receipt text-lg"></i>
                        </div>
                        <h4 class="text-sm font-bold text-primary mb-1">Belum ada transaksi</h4>
                        <p class="text-xs text-slate-400 max-w-sm mx-auto">Transaksi akan muncul di sini secara otomatis.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ============ KOLOM KANAN ============ -->
    <div class="xl:col-span-4 space-y-5 min-w-0">

        <!-- Kartu saldo kas -->
        <div class="gradient-primary rounded-3xl p-5 sm:p-6 text-white relative overflow-hidden flex flex-col justify-between min-h-[190px] hover-lift group">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
            <div class="absolute -bottom-16 -left-10 w-48 h-48 bg-white/5 rounded-full"></div>

            <div class="flex justify-between items-start relative z-10 gap-3">
                <span class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center"><i class="fas fa-wallet"></i></span>
                <span class="px-3 py-1 bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-[10px] font-bold uppercase tracking-wider text-emerald-200 flex items-center gap-1.5 whitespace-nowrap">
                    <i class="fas fa-landmark text-accent"></i> Kas BMT
                </span>
            </div>

            <div class="mt-6 relative z-10">
                <p class="text-[10px] text-emerald-100 uppercase tracking-widest font-bold mb-1">Saldo Transaksi BMT</p>
                <h3 class="text-2xl sm:text-3xl font-black tracking-tight text-white break-all">Rp {{ number_format($totalSaldo ?? 0, 0, ',', '.') }}</h3>
            </div>

            <div class="pt-3 mt-4 border-t border-white/15 relative z-10 text-[11px] text-emerald-100 flex items-center gap-2">
                <i class="fas fa-rotate"></i> Diperbarui {{ now()->timezone('Asia/Jakarta')->format('H:i') }} WIB
            </div>
        </div>

        <!-- Arus bulan ini -->
        <div class="panel p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-sm font-black text-slate-900">Statistik Bulan Ini</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ now()->translatedFormat('F Y') }} &middot; {{ $totalTrxBulan }} transaksi</p>
                </div>
                @if(!$adaBulanIni)
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-500 flex-shrink-0">Belum ada</span>
                @elseif($selisih >= 0)
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary flex items-center gap-1.5 flex-shrink-0"><i class="fas fa-arrow-trend-up"></i> Surplus</span>
                @else
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-red-50 text-red-600 flex items-center gap-1.5 flex-shrink-0"><i class="fas fa-arrow-trend-down"></i> Defisit</span>
                @endif
            </div>

            <p class="mt-4 text-[11px] font-semibold text-slate-400">Selisih (setoran dikurangi penarikan)</p>
            <p class="text-2xl font-black tracking-tight break-all {{ $selisih < 0 ? 'text-red-600' : 'text-primary' }}">
                {{ $selisih < 0 ? '-' : '' }}Rp {{ number_format(abs($selisih), 0, ',', '.') }}
            </p>

            <div class="mt-5 space-y-4">
                <div>
                    <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                        <span class="flex items-center gap-2 font-semibold text-slate-600"><i class="w-2 h-2 rounded-full bg-primaryLight inline-block"></i> Total Setoran</span>
                        <b class="text-slate-800">Rp {{ number_format($bulanMasuk, 0, ',', '.') }}</b>
                    </div>
                    <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full rounded-full bg-primaryLight" style="width: {{ $pctMasuk }}%"></div></div>
                </div>
                <div>
                    <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                        <span class="flex items-center gap-2 font-semibold text-slate-600"><i class="w-2 h-2 rounded-full bg-red-400 inline-block"></i> Total Penarikan</span>
                        <b class="text-slate-800">Rp {{ number_format($bulanKeluar, 0, ',', '.') }}</b>
                    </div>
                    <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full rounded-full bg-red-400" style="width: {{ $pctKeluar }}%"></div></div>
                </div>
            </div>
        </div>

        <!-- Informasi -->
        <div class="panel p-5">
            <h3 class="text-sm font-black text-slate-900 mb-3">Informasi Sistem</h3>
            <div class="space-y-2.5">
                <div class="flex items-start gap-3 p-3 bg-mintLight/60 rounded-2xl border border-primary/15">
                    <span class="w-8 h-8 gradient-soft rounded-lg flex items-center justify-center flex-shrink-0 shadow-md shadow-primary/30"><i class="fas fa-shield-alt text-white text-xs"></i></span>
                    <div>
                        <p class="text-xs font-black text-primary mb-0.5">Sistem Aman</p>
                        <p class="text-[11px] text-slate-600 leading-relaxed">Semua transaksi tersimpan dengan aman.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 p-3 bg-slate-50 rounded-2xl border border-slate-100">
                    <span class="w-8 h-8 bg-slate-700 rounded-lg flex items-center justify-center flex-shrink-0"><i class="fas fa-headset text-white text-xs"></i></span>
                    <div>
                        <p class="text-xs font-black text-slate-800 mb-0.5">Butuh Bantuan?</p>
                        <p class="text-[11px] text-slate-600 leading-relaxed">Hubungi admin utama untuk bantuan teknis.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebarBackdrop').classList.toggle('hidden');
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !document.getElementById('sidebar').classList.contains('-translate-x-full') && window.innerWidth < 1024) toggleSidebar();
        });
    </script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function () {
        if (typeof Chart === 'undefined') return;

        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.color = '#94a3b8';

        function rpShort(v) {
            var a = Math.abs(v);
            if (a >= 1000000) return 'Rp ' + (v / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt';
            if (a >= 1000) return 'Rp ' + (v / 1000).toLocaleString('id-ID', { maximumFractionDigits: 0 }) + ' rb';
            return 'Rp ' + v.toLocaleString('id-ID');
        }

        var tooltipBase = { backgroundColor: '#166534', padding: 10, cornerRadius: 10 };

        var bar = document.getElementById('aktivitasChart');
        if (bar) {
            new Chart(bar.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        { label: 'Setoran',   data: @json($chartMasuk),  backgroundColor: '#16a34a', hoverBackgroundColor: '#15803d', borderRadius: 8, borderSkipped: false, maxBarThickness: 22 },
                        { label: 'Penarikan', data: @json($chartKeluar), backgroundColor: '#fca5a5', hoverBackgroundColor: '#f87171', borderRadius: 8, borderSkipped: false, maxBarThickness: 22 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: Object.assign({}, tooltipBase, {
                            callbacks: { label: function (c) { return ' ' + c.dataset.label + ': Rp ' + c.parsed.y.toLocaleString('id-ID'); } }
                        })
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: rpShort, maxTicksLimit: 5 }, grid: { color: '#f1f5f9' }, border: { display: false } },
                        x: { grid: { display: false }, border: { display: false } }
                    }
                }
            });
        }

        var donut = document.getElementById('komposisiChart');
        if (donut) {
            new Chart(donut.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Setoran', 'Penarikan'],
                    datasets: [{ data: [{{ $bulanMasuk }}, {{ $bulanKeluar }}], backgroundColor: ['#16a34a', '#f87171'], borderWidth: 4, borderColor: '#ffffff', hoverOffset: 4 }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { display: false },
                        tooltip: Object.assign({}, tooltipBase, {
                            callbacks: { label: function (c) { return ' ' + c.label + ': Rp ' + c.parsed.toLocaleString('id-ID'); } }
                        })
                    }
                }
            });
        }
    })();
</script>

</body>
</html>