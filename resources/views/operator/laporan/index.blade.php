<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jurnal Umum - Smart Pocket BMT SMKN 11 Bandung</title>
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

        /* Indentasi standar akuntansi untuk akun Kredit */
        .account-credit { padding-left: 2rem; font-style: italic; }

        @media print {
            #sidebar, #sidebarBackdrop, .no-print, body > div.sticky, main > header > div:last-child { display: none !important; }
            main { margin-left: 0 !important; padding: 0 !important; }
            html { zoom: 1 !important; }
            body { background: #fff !important; }
            .panel { box-shadow: none !important; }
        }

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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Jurnal Umum</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Operator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Catatan transaksi berpasangan (Double-Entry System) BMT.</p>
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
    $seimbang  = (float) $totalDebit === (float) $totalKredit;
    $adaFilter = request()->filled('tanggal_mulai') || request()->filled('tanggal_akhir');
@endphp

<div class="space-y-5">

    <!-- Kartu ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
        <div class="rounded-3xl p-4 bg-mintLight/70 border border-green-200/70">
            <span class="w-9 h-9 rounded-xl bg-white text-primary flex items-center justify-center text-sm shadow-sm"><i class="fas fa-file-invoice"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Total Transaksi</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ $jurnalData->count() }} <span class="text-xs font-semibold text-slate-500">bukti</span></p>
            <p class="text-[10px] text-slate-500 mt-0.5">{{ $adaFilter ? 'Sesuai periode filter' : 'Seluruh periode' }}</p>
        </div>

        <div class="gradient-primary rounded-3xl p-4 text-white relative overflow-hidden hover-lift group">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
            <span class="relative w-9 h-9 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-sm"><i class="fas fa-arrow-down"></i></span>
            <p class="relative text-xs font-semibold text-emerald-100 mt-3">Total Debit</p>
            <p class="relative text-base sm:text-lg font-black tracking-tight mt-0.5 break-all">Rp {{ number_format($totalDebit, 0, ',', '.') }}</p>
        </div>

        <div class="rounded-3xl p-4 bg-amber-50 border border-amber-100">
            <span class="w-9 h-9 rounded-xl bg-white text-amber-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-arrow-up"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Total Kredit</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5 break-all">Rp {{ number_format($totalKredit, 0, ',', '.') }}</p>
            @if($seimbang)
                <span class="inline-flex items-center gap-1 mt-1.5 px-2.5 py-0.5 rounded-full bg-mintLight text-primary text-[10px] font-black"><i class="fas fa-check-circle"></i> Seimbang (balance)</span>
            @else
                <span class="inline-flex items-center gap-1 mt-1.5 px-2.5 py-0.5 rounded-full bg-red-50 text-red-600 text-[10px] font-black"><i class="fas fa-triangle-exclamation"></i> Tidak seimbang</span>
            @endif
        </div>
    </div>

    <!-- Filter + export -->
    <div class="panel p-5 no-print">
        <form action="{{ route('operator.laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="field font-semibold">
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="field font-semibold">
            </div>
            <div class="md:col-span-2 flex flex-wrap gap-2">
                <button type="submit" class="flex-1 min-w-[150px] px-5 py-2.5 rounded-full bg-primary hover:bg-primaryDark text-white text-sm font-black transition-colors shadow-md shadow-primary/30 flex items-center justify-center gap-2">
                    <i class="fas fa-filter text-xs"></i> Terapkan Filter
                </button>

                <a href="{{ route('operator.laporan.export', request()->query()) }}"
                   class="px-5 py-2.5 rounded-full bg-white border-2 border-primary text-primary hover:bg-primary hover:text-white text-sm font-black transition-all flex items-center justify-center gap-2 group">
                    <i class="fas fa-file-excel group-hover:scale-110 transition-transform"></i> Export Excel
                </a>

                <button type="button" onclick="window.print()" title="Cetak laporan"
                        class="px-4 py-2.5 rounded-full bg-slate-100 text-slate-600 text-sm font-bold hover:bg-slate-200 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-print"></i>
                </button>

                <a href="{{ route('operator.laporan.index') }}" title="Reset filter"
                   class="px-4 py-2.5 rounded-full bg-slate-100 text-slate-600 text-sm font-bold hover:bg-red-50 hover:text-red-600 transition-colors flex items-center justify-center">
                    <i class="fas fa-rotate-left"></i>
                </a>
            </div>
        </form>

        @if($adaFilter)
            <p class="mt-3 text-[11px] font-bold text-primary bg-mintLight/70 inline-flex items-center gap-2 px-3 py-1.5 rounded-full">
                <i class="far fa-calendar"></i>
                Periode: {{ request('tanggal_mulai') ? \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d/m/Y') : 'awal' }}
                &ndash;
                {{ request('tanggal_akhir') ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d/m/Y') : 'sekarang' }}
            </p>
        @endif
    </div>

    <!-- Buku jurnal umum -->
    <div class="panel overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center gap-3">
            <span class="w-10 h-10 bg-mintLight rounded-xl flex items-center justify-center text-primary"><i class="fas fa-book-open"></i></span>
            <div>
                <h3 class="text-sm font-black text-slate-900">Buku Jurnal Umum</h3>
                <p class="text-xs text-slate-500">Format standar akuntansi berpasangan (double-entry)</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[760px]">
                <colgroup>
                    <col style="width: 13%">
                    <col style="width: 15%">
                    <col style="width: 30%">
                    <col style="width: 21%">
                    <col style="width: 21%">
                </colgroup>
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">No. Rekening</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Nama Akun (CoA) &amp; Keterangan</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-wider">Debit (Rp)</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-wider">Kredit (Rp)</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($jurnalData as $noBukti => $entries)
                        @php
                            $firstEntry = $entries->first();
                            $groupIdx   = $loop->index;
                        @endphp

                        @foreach ($entries as $index => $entry)
                            <tr class="hover:bg-mintLight/20 transition-colors {{ $index === 0 && $groupIdx > 0 ? 'border-t-2 border-slate-200' : '' }} {{ $groupIdx % 2 === 1 ? 'bg-slate-50/50' : '' }}">

                                {{-- Tanggal: hanya sekali per transaksi --}}
                                <td class="px-6 py-3 align-top whitespace-nowrap font-bold text-slate-700">
                                    @if($index === 0)
                                        {{ \Carbon\Carbon::parse($firstEntry['tanggal'])->format('d/m/Y') }}
                                        <p class="text-[9px] font-semibold text-slate-400 mt-0.5">Bukti {{ $noBukti }}</p>
                                    @endif
                                </td>

                                {{-- No. Rekening: hanya sekali per transaksi --}}
                                <td class="px-6 py-3 align-top whitespace-nowrap font-mono text-xs font-semibold text-slate-600">
                                    @if($index === 0)
                                        {{ $firstEntry['no_rekening'] ?? '-' }}
                                    @endif
                                </td>

                                {{-- Nama akun dan keterangan --}}
                                <td class="px-6 py-3 align-top">
                                    @if(($entry['kredit'] ?? 0) > 0)
                                        <div class="account-credit text-slate-600 font-semibold">{{ $entry['akun'] }}</div>
                                    @else
                                        <div class="text-slate-900 font-bold">{{ $entry['akun'] }}</div>
                                    @endif

                                    @if($index === 0 && !empty($firstEntry['keterangan']))
                                        <p class="text-[10px] text-slate-400 mt-1 italic max-w-[300px] leading-tight whitespace-normal break-words">"{{ $firstEntry['keterangan'] }}"</p>
                                    @endif
                                </td>

                                {{-- Debit --}}
                                <td class="px-6 py-3 text-right align-top font-mono font-semibold text-slate-700">
                                    @if(($entry['debit'] ?? 0) > 0)
                                        {{ number_format($entry['debit'], 0, ',', '.') }}
                                    @endif
                                </td>

                                {{-- Kredit --}}
                                <td class="px-6 py-3 text-right align-top font-mono font-semibold text-slate-700">
                                    @if(($entry['kredit'] ?? 0) > 0)
                                        {{ number_format($entry['kredit'], 0, ',', '.') }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-book-open text-lg"></i></div>
                                <p class="text-sm font-bold text-primary">Belum ada data jurnal</p>
                                <p class="text-xs text-slate-400 mt-1">{{ $adaFilter ? 'Coba ubah periode tanggal.' : 'Jurnal akan muncul setelah ada transaksi.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                {{-- Total keseluruhan --}}
                <tfoot class="bg-primaryDark text-white">
                    <tr>
                        <td colspan="3" class="px-6 py-4 font-black text-sm tracking-wide text-right">TOTAL KESELURUHAN</td>
                        <td class="px-6 py-4 text-right font-black text-accent font-mono text-sm whitespace-nowrap">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right font-black text-amber-300 font-mono text-sm whitespace-nowrap">Rp {{ number_format($totalKredit, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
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


</body>
</html>