<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin - Smart Pocket BMT SMKN 11 Bandung</title>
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

        @keyframes softPulse { 0%, 100% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.15); opacity: .7; } }
        .pulse-dot { animation: softPulse 1.8s ease-in-out infinite; }

    </style>
</head>

<body class="bg-bgMain text-slate-800 antialiased selection:bg-mintLight selection:text-primary">

    @php
        $user      = auth()->user();
        $namaAdm   = $user->name ?? 'Admin';
        $namaDepan = explode(' ', trim($namaAdm))[0];
        $inisial   = strtoupper(substr($namaAdm, 0, 1));

        $menu = [
            ['route' => 'admin.dashboard',        'match' => 'admin.dashboard',      'icon' => 'chart-line',         'label' => 'Dashboard'],
            ['route' => 'admin.nasabah.index',    'match' => 'admin.nasabah.*',      'icon' => 'users',              'label' => 'Kelola Nasabah'],
            ['route' => 'admin.petugas.index',    'match' => 'admin.petugas.*',      'icon' => 'user-tie',           'label' => 'Data Teller'],
            ['route' => 'admin.update.saldo.index', 'match' => 'admin.update.saldo.*', 'icon' => 'wallet',           'label' => 'Bagi Hasil'],
            ['route' => 'admin.laporan.index',    'match' => 'admin.laporan.*',      'icon' => 'money-bill-transfer', 'label' => 'Laporan'],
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
                        <p class="text-[10px] font-bold text-primaryDark tracking-wider mt-1">ADMIN PANEL</p>
                    </div>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-primary p-1" aria-label="Tutup menu">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <!-- Sapaan -->
            <div class="sb-greeting px-5 pt-6">
                <p class="text-2xl font-black text-slate-900 leading-tight tracking-tight">Halo, {{ $namaDepan }}!</p>
                <p class="text-xs text-slate-500 font-medium mt-1">Kelola sistem Smart Pocket dengan mudah.</p>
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
                    </a>
                @endforeach
            </nav>

            <!-- Profil + logout -->
            <div class="m-3 p-2.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full overflow-hidden gradient-vibrant text-white font-black text-sm flex items-center justify-center border-2 border-white shadow-md shadow-primary/20 flex-shrink-0">
                    {{ $inisial }}
                </div>
                <div class="min-w-0 flex-1 leading-tight">
                    <p class="text-xs font-black text-slate-800 truncate">{{ $namaAdm }}</p>
                    <p class="text-[10px] font-semibold text-slate-400 truncate">Administrator</p>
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
                    <p class="text-[9px] font-bold text-primaryDark tracking-wider mt-0.5">ADMIN PANEL</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================== KONTEN ===================== -->
    <main class="lg:ml-72 p-4 sm:p-6 lg:p-8 lg:pl-4 min-w-0">

        <!-- Judul halaman -->
        <header class="flex items-center justify-between gap-4 mb-6">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Dashboard Admin</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Administrator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Pantau performa sistem dan aktivitas pengguna Smart Pocket.</p>
            </div>

            <div class="hidden lg:flex items-center gap-2.5 flex-shrink-0">
                <div class="h-10 px-4 bg-white border border-slate-200 rounded-xl flex items-center gap-2 text-xs font-bold text-slate-600 shadow-sm">
                    <i class="far fa-calendar text-primary"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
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
    // ---------- Data turunan dari variabel controller (tanpa query tambahan) ----------
    $hariIni   = collect($transaksiHariIniList ?? []);
    $sumMasuk  = (float) $hariIni->filter(fn($t) => ($t->jenisTransaksi->id_jenis_transaksi ?? null) == 1)->sum('jumlah');
    $sumKeluar = (float) $hariIni->filter(fn($t) => ($t->jenisTransaksi->id_jenis_transaksi ?? null) == 2)->sum('jumlah');
    $adaArus   = ($sumMasuk + $sumKeluar) > 0;
    $maksArus  = max($sumMasuk, $sumKeluar);
    $pctMasuk  = $maksArus > 0 ? round($sumMasuk / $maksArus * 100) : 0;
    $pctKeluar = $maksArus > 0 ? round($sumKeluar / $maksArus * 100) : 0;
    $selisih   = $sumMasuk - $sumKeluar;

    $gh         = collect($grafikHarian ?? [])->map(fn($v) => (int) $v)->values();
    $totalGh    = (int) $gh->sum();
    $rataGh     = $gh->count() ? round($totalGh / $gh->count(), 1) : 0;
    $puncakVal  = $gh->count() ? (int) $gh->max() : 0;
    $puncakIdx  = $gh->count() ? $gh->search($puncakVal) : null;
    $puncakHari = ($puncakIdx !== false && $puncakIdx !== null && $puncakVal > 0)
        ? \Carbon\Carbon::today()->subDays(($gh->count() - 1) - $puncakIdx)->locale('id')->translatedFormat('l')
        : '-';
@endphp

<div class="space-y-5">

    <!-- ===== 4 KARTU RINGKASAN ===== -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="rounded-3xl p-4 bg-mintLight/70 border border-green-200/70">
            <span class="w-9 h-9 rounded-xl bg-white text-primary flex items-center justify-center text-sm shadow-sm"><i class="fas fa-users"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Total Nasabah</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($totalNasabah ?? 0, 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Siswa dan guru terdaftar</p>
        </div>

        <div class="rounded-3xl p-4 bg-sky-50 border border-sky-100">
            <span class="w-9 h-9 rounded-xl bg-white text-sky-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-money-bill-transfer"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Total Transaksi</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Seluruh transaksi tercatat</p>
        </div>

        <div class="gradient-primary rounded-3xl p-4 text-white relative overflow-hidden hover-lift group">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
            <span class="relative w-9 h-9 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-sm"><i class="fas fa-wallet"></i></span>
            <p class="relative text-xs font-semibold text-emerald-100 mt-3">Total Saldo Kas</p>
            <p class="relative text-base sm:text-lg font-black tracking-tight mt-0.5 break-all">Rp {{ number_format($totalSaldo ?? 0, 0, ',', '.') }}</p>
            <p class="relative text-[10px] text-emerald-100 mt-0.5"><i class="fas fa-rotate text-[8px]"></i> Diperbarui {{ now()->format('H:i') }}</p>
        </div>

        <div class="rounded-3xl p-4 bg-lime-50 border border-lime-200/70">
            <div class="flex items-center justify-between">
                <span class="w-9 h-9 rounded-xl bg-white text-primaryLight flex items-center justify-center text-sm shadow-sm"><i class="fas fa-user-tie"></i></span>
                <span class="w-2.5 h-2.5 bg-primary rounded-full pulse-dot ring-4 ring-primary/20"></span>
            </div>
            <p class="text-xs font-semibold text-slate-600 mt-3">Operator Aktif</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($operatorAktif ?? 0, 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Teller yang bertugas</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

        <!-- ============ KOLOM KIRI ============ -->
        <div class="xl:col-span-8 space-y-5 min-w-0">

            <!-- Grafik transaksi -->
            <div class="panel p-5 lg:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Grafik Transaksi</h3>
                        <p class="text-xs text-slate-500 mt-0.5" id="chartSubtitle">Statistik 7 hari terakhir</p>
                    </div>

                    <!-- Filter rentang -->
                    <div class="flex gap-1 p-1 bg-slate-100 rounded-full self-start sm:self-auto">
                        <button type="button" onclick="setRange('harian')" id="btn-harian" class="px-4 py-1.5 text-[11px] font-black rounded-full bg-white text-primary shadow-sm transition-all">Harian</button>
                        <button type="button" onclick="setRange('mingguan')" id="btn-mingguan" class="px-4 py-1.5 text-[11px] font-bold rounded-full text-slate-500 hover:text-slate-700 transition-all">Mingguan</button>
                        <button type="button" onclick="setRange('bulanan')" id="btn-bulanan" class="px-4 py-1.5 text-[11px] font-bold rounded-full text-slate-500 hover:text-slate-700 transition-all">Bulanan</button>
                    </div>
                </div>

                <div class="relative h-64 lg:h-72"><canvas id="chartTransaksi"></canvas></div>

                <!-- Ringkasan 7 hari -->
                <div class="mt-5 grid grid-cols-3 gap-2.5 sm:gap-3">
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 px-3 py-2.5">
                        <p class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total 7 hari</p>
                        <p class="text-sm sm:text-base font-black text-slate-900 mt-0.5">{{ number_format($totalGh, 0, ',', '.') }} <span class="text-[10px] font-semibold text-slate-400">trx</span></p>
                    </div>
                    <div class="rounded-2xl bg-mintLight/60 border border-primary/15 px-3 py-2.5">
                        <p class="text-[9px] sm:text-[10px] font-bold text-primary uppercase tracking-wider">Rata-rata / hari</p>
                        <p class="text-sm sm:text-base font-black text-primaryDark mt-0.5">{{ str_replace('.', ',', (string) $rataGh) }} <span class="text-[10px] font-semibold text-primary/70">trx</span></p>
                    </div>
                    <div class="rounded-2xl bg-amber-50 border border-amber-100 px-3 py-2.5">
                        <p class="text-[9px] sm:text-[10px] font-bold text-amber-600 uppercase tracking-wider">Hari tersibuk</p>
                        <p class="text-sm sm:text-base font-black text-slate-900 mt-0.5 truncate">{{ $puncakHari }}</p>
                    </div>
                </div>
            </div>

            <!-- Aktivitas terbaru -->
            <div class="panel overflow-hidden">
                <div class="p-5 pb-3">
                    <h3 class="text-sm font-black text-slate-900">Aktivitas Terbaru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Log aktivitas operator &amp; nasabah</p>
                </div>

                <div class="px-3 pb-3 space-y-1">
                    @forelse($aktivitasTerbaru ?? [] as $log)
                        <div class="p-3 rounded-2xl hover:bg-slate-50 transition-colors flex items-start gap-3.5">
                            <div class="w-9 h-9 bg-{{ $log->warna ?? 'slate' }}-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-{{ $log->icon ?? 'circle' }} text-{{ $log->warna ?? 'slate' }}-600 text-xs"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs lg:text-sm font-semibold text-slate-800 leading-snug">{!! $log->deskripsi ?? '' !!}</p>
                                <p class="text-[10px] text-slate-400 mt-1 font-medium">
                                    <i class="far fa-clock text-[9px]"></i>
                                    {{ $log->created_at ? $log->created_at->diffForHumans() : '' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 px-4">
                            <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-clock-rotate-left text-lg"></i></div>
                            <h4 class="text-sm font-bold text-primary mb-1">Belum ada aktivitas</h4>
                            <p class="text-xs text-slate-400 max-w-sm mx-auto">Aktivitas operator dan nasabah akan tercatat di sini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ============ KOLOM KANAN ============ -->
        <div class="xl:col-span-4 space-y-5 min-w-0">

            <!-- Arus kas hari ini -->
            <div class="panel p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Arus Kas Hari Ini</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ now()->translatedFormat('l, d F Y') }}</p>
                    </div>
                    @if(!$adaArus)
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-500 flex-shrink-0">Belum ada</span>
                    @elseif($selisih >= 0)
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary flex items-center gap-1.5 flex-shrink-0"><i class="fas fa-arrow-trend-up"></i> Surplus</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-red-50 text-red-600 flex items-center gap-1.5 flex-shrink-0"><i class="fas fa-arrow-trend-down"></i> Defisit</span>
                    @endif
                </div>

                @if($adaArus)
                    <div class="relative h-40 mt-4"><canvas id="chartArusHariIni"></canvas></div>
                @else
                    <div class="h-40 mt-4 flex flex-col items-center justify-center text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                        <span class="w-10 h-10 bg-mintLight text-primary rounded-xl flex items-center justify-center mb-2"><i class="fas fa-chart-pie"></i></span>
                        <p class="text-xs font-bold text-slate-600">Belum ada transaksi hari ini</p>
                    </div>
                @endif

                <div class="mt-4 space-y-3.5">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                            <span class="flex items-center gap-2 font-semibold text-slate-600"><i class="w-2 h-2 rounded-full bg-primaryLight inline-block"></i> Setoran</span>
                            <b class="text-slate-800">Rp {{ number_format($sumMasuk, 0, ',', '.') }}</b>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full rounded-full bg-primaryLight" style="width: {{ $pctMasuk }}%"></div></div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                            <span class="flex items-center gap-2 font-semibold text-slate-600"><i class="w-2 h-2 rounded-full bg-red-400 inline-block"></i> Penarikan</span>
                            <b class="text-slate-800">Rp {{ number_format($sumKeluar, 0, ',', '.') }}</b>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full rounded-full bg-red-400" style="width: {{ $pctKeluar }}%"></div></div>
                    </div>
                </div>
            </div>

            <!-- Transaksi hari ini -->
            <div class="panel p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-black text-slate-900">Transaksi Hari Ini</h3>
                    <span class="text-[10px] font-black text-primary bg-mintLight px-2.5 py-1 rounded-full border border-primary/20">{{ $hariIni->count() }}</span>
                </div>

                <div class="space-y-1 max-h-72 overflow-y-auto pr-1">
                    @forelse($transaksiHariIniList ?? [] as $trx)
                        @php
                            $jenisId = $trx->jenisTransaksi->id_jenis_transaksi ?? null;
                            $isSetoran = $jenisId == 1;
                            $isPenarikan = $jenisId == 2;
                        @endphp

                        <div class="flex items-start gap-3 p-3 rounded-2xl hover:bg-slate-50 transition-colors">
                            <div class="w-9 h-9 {{ $isSetoran ? 'bg-mintLight' : 'bg-rose-50' }} rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas {{ $isSetoran ? 'fa-arrow-down text-primary' : 'fa-arrow-up text-rose-600' }} text-xs"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-slate-900 leading-snug truncate">{{ $trx->rekening->nasabah->nama ?? 'Nasabah' }}</p>
                                <p class="text-[10px] text-slate-500 mt-0.5 leading-relaxed truncate font-medium">
                                    {{ $isSetoran ? 'Setoran' : ($isPenarikan ? 'Penarikan' : 'Transaksi') }}
                                    &middot; {{ $trx->tanggal_transaksi ? $trx->tanggal_transaksi->timezone('Asia/Jakarta')->format('H:i') : '' }} WIB
                                </p>
                                <p class="text-xs font-black {{ $isSetoran ? 'text-primary' : 'text-rose-600' }} mt-1">
                                    {{ $isSetoran ? '+' : '-' }} Rp {{ number_format($trx->jumlah ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-10 px-4 text-center">
                            <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mb-3 text-primary"><i class="fas fa-receipt text-lg"></i></div>
                            <p class="text-xs font-bold text-slate-700">Belum ada transaksi hari ini</p>
                            <p class="text-[10px] text-slate-400 mt-1">Transaksi baru akan muncul di sini.</p>
                        </div>
                    @endforelse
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


<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

    // ═══ CHART SETUP ═══
    const ctx = document.getElementById('chartTransaksi').getContext('2d');

    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(21, 128, 61, 0.25)');
    gradient.addColorStop(1, 'rgba(21, 128, 61, 0.0)');

    const chartConfig = {
        borderColor: '#15803d',
        backgroundColor: gradient,
        borderWidth: 2.5,
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#fff',
        pointBorderColor: '#15803d',
        pointBorderWidth: 2,
        pointRadius: 4,
        pointHoverRadius: 6,
    };

    const dataHarian = {
        labels: [
            @for ($i = 6; $i >= 0; $i--)
                '{{ \Carbon\Carbon::today()->subDays($i)->locale("id")->translatedFormat("D") }}',
            @endfor
        ],
        datasets: [{
            label: 'Transaksi',
            data: @json($grafikHarian ?? []),
            ...chartConfig
        }]
    };

    const dataMingguan = {
        labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
        datasets: [{
            label: 'Transaksi',
            data: @json($grafikMingguan ?? []),
            ...chartConfig
        }]
    };

    const dataBulanan = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [{
            label: 'Transaksi',
            data: @json($grafikBulanan ?? []),
            ...chartConfig
        }]
    };

    const chart = new Chart(ctx, {
        type: 'line',
        data: dataHarian,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#166534',
                    titleColor: '#dcfce7',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 10,
                    titleFont: { size: 11, weight: 'bold' },
                    bodyFont: { size: 12, weight: 'bold' },
                    displayColors: false,
                    callbacks: {
                        label: function (context) {
                            return context.parsed.y + ' transaksi';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#F1F5F9', drawBorder: false },
                    ticks: { color: '#94A3B8', font: { size: 10, weight: '600' }, padding: 8, precision: 0 }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94A3B8', font: { size: 10, weight: '600' }, padding: 8 }
                }
            }
        }
    });

    function setRange(range) {
        const buttons = ['harian', 'mingguan', 'bulanan'];
        buttons.forEach(b => {
            const btn = document.getElementById('btn-' + b);
            if (b === range) {
                btn.classList.add('bg-white', 'text-primary', 'shadow-sm', 'font-black');
                btn.classList.remove('text-slate-500', 'font-bold');
            } else {
                btn.classList.remove('bg-white', 'text-primary', 'shadow-sm', 'font-black');
                btn.classList.add('text-slate-500', 'font-bold');
            }
        });

        const subtitle = { harian: 'Statistik 7 hari terakhir', mingguan: 'Statistik per minggu', bulanan: 'Statistik per bulan tahun ini' };
        document.getElementById('chartSubtitle').textContent = subtitle[range];

        if (range === 'harian') chart.data = dataHarian;
        if (range === 'mingguan') chart.data = dataMingguan;
        if (range === 'bulanan') chart.data = dataBulanan;
        chart.update();
    }

    // ═══ DONAT: ARUS KAS HARI INI ═══
    const donut = document.getElementById('chartArusHariIni');
    if (donut) {
        new Chart(donut.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Setoran', 'Penarikan'],
                datasets: [{ data: [{{ $sumMasuk }}, {{ $sumKeluar }}], backgroundColor: ['#16a34a', '#f87171'], borderWidth: 4, borderColor: '#ffffff', hoverOffset: 4 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#166534',
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: { label: function (c) { return ' ' + c.label + ': Rp ' + c.parsed.toLocaleString('id-ID'); } }
                    }
                }
            }
        });
    }
</script>

</body>
</html>