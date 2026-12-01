@php
    $sudahDiproses = $sudahDiproses ?? false;
    $periodeBelumSelesai = $periodeBelumSelesai ?? false;
    $simulasiPembagian = $simulasiPembagian ?? [];
    $nasabahs = $nasabahs ?? collect();
    $periodeStr = $periodeStr ?? now()->format('Y-m');
    $totalJasaMasuk = $totalJasaMasuk ?? 0;
    $danaDibagikan = $danaDibagikan ?? 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Saldo & Bagi Hasil - Admin Smart Pocket BMT SMKN 11 Bandung</title>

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

        /* input & select seragam untuk semua halaman admin */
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
        $user      = auth()->user();
        $namaAdm   = $user->name ?? 'Admin';
        $namaDepan = explode(' ', trim($namaAdm))[0];
        $inisial   = strtoupper(substr($namaAdm, 0, 1));

        $rBagiHasil = \Illuminate\Support\Facades\Route::has('admin.saldo.index') ? 'admin.saldo.index' : 'admin.update.saldo.index';

        $menu = [
            ['route' => 'admin.dashboard',        'match' => 'admin.dashboard',      'icon' => 'chart-line',         'label' => 'Dashboard'],
            ['route' => 'admin.nasabah.index',    'match' => 'admin.nasabah.*',      'icon' => 'users',              'label' => 'Kelola Nasabah'],
            ['route' => 'admin.petugas.index',    'match' => 'admin.petugas.*',      'icon' => 'user-tie',           'label' => 'Data Teller'],
            ['route' => $rBagiHasil, 'match' => 'admin.*saldo*', 'icon' => 'wallet',           'label' => 'Bagi Hasil'],
            ['route' => 'admin.laporan.index',    'match' => 'admin.laporan.*',      'icon' => 'money-bill-transfer', 'label' => 'Laporan'],
        ];

        $adaSimulasi = count($simulasiPembagian ?? []) > 0 && ($danaDibagikan ?? 0) > 0;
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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Distribusi Bagi Hasil Jasa</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Administrator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Hitung dan bagikan 20% dari total jasa pinjaman ke saldo nasabah secara proporsional.</p>
            </div>

            <div class="hidden lg:flex items-center gap-2.5 flex-shrink-0">
                <div class="h-10 px-4 bg-white border border-slate-200 rounded-xl flex items-center gap-2 text-xs font-bold text-slate-600 shadow-sm">
                    <i class="far fa-calendar text-primary"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </header>

        <div class="space-y-5">

            <!-- Pesan -->
            @if(session('success'))
                <div class="p-4 bg-mintLight border border-primary/20 rounded-2xl flex items-start gap-3">
                    <span class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-white text-xs"></i></span>
                    <p class="text-sm font-bold text-primaryDark pt-1">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-red-50 border border-red-200 rounded-2xl flex items-start gap-3">
                    <span class="w-8 h-8 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-exclamation text-white text-xs"></i></span>
                    <p class="text-sm font-bold text-red-700 pt-1">{{ session('error') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-red-50 border border-red-200 rounded-2xl">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-exclamation text-white text-xs"></i></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-black text-red-700 mb-2">Ada kesalahan input:</p>
                            <ul class="list-disc list-inside text-xs text-red-700 space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Filter periode -->
            <div class="panel p-5 lg:p-6">
                <div class="flex items-center gap-3 mb-5">
                    <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25">
                        <i class="fas fa-calendar-days text-white"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Periode Pembagian</h3>
                        <p class="text-[11px] text-slate-500 font-medium">Pilih bulan untuk menghitung pembagian hasil jasa.</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.update.saldo.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Bulan Target</label>
                            <input type="month"
                                   name="periode"
                                   value="{{ $periodeStr ?? now()->format('Y-m') }}"
                                   class="field font-bold">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Total Jasa Terkumpul</label>
                            <div class="w-full rounded-xl bg-mintLight border border-primary/20 px-4 py-2.5 text-sm font-black text-primary">
                                Rp {{ number_format($totalJasaMasuk ?? 0, 0, ',', '.') }}
                            </div>
                        </div>

                        <div>
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-primary hover:bg-primaryDark text-white rounded-full text-sm font-black transition-colors shadow-md shadow-primary/30">
                                <i class="fas fa-calculator text-xs"></i>
                                Hitung Simulasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Kartu ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">

                <div class="rounded-3xl p-5 bg-lime-50 border border-lime-200/70 hover-lift">
                    <span class="w-10 h-10 rounded-xl bg-white text-primaryLight flex items-center justify-center text-sm shadow-sm"><i class="fas fa-hand-holding-dollar"></i></span>
                    <p class="text-xs font-semibold text-slate-600 mt-3">Total Jasa Masuk</p>
                    <p class="text-lg lg:text-xl font-black text-slate-900 tracking-tight mt-0.5 break-all">
                        Rp {{ number_format($totalJasaMasuk ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Periode {{ $periodeStr }}</p>
                </div>

                <div class="gradient-primary rounded-3xl p-5 text-white relative overflow-hidden hover-lift group">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <span class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-sm"><i class="fas fa-users text-white"></i></span>
                        <p class="text-xs font-semibold text-emerald-100 mt-3">Dana Siap Dibagi (20%)</p>
                        <p class="text-lg lg:text-xl font-black text-white tracking-tight mt-0.5 break-all">
                            Rp {{ number_format($danaDibagikan ?? 0, 0, ',', '.') }}
                        </p>
                        <p class="text-[10px] text-emerald-100/80 mt-0.5">Dibagi proporsional ke saldo nasabah</p>
                    </div>
                </div>

                <div class="rounded-3xl p-5 bg-mintLight/70 border border-green-200/70 hover-lift">
                    <span class="w-10 h-10 rounded-xl bg-white text-primary flex items-center justify-center text-sm shadow-sm"><i class="fas fa-user-group"></i></span>
                    <p class="text-xs font-semibold text-slate-600 mt-3">Penerima Manfaat</p>
                    <p class="text-lg lg:text-xl font-black text-slate-900 tracking-tight mt-0.5">
                        {{ $nasabahs->count() }} Orang
                    </p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Nasabah dengan saldo aktif</p>
                </div>
            </div>

            <!-- Status eksekusi -->
            <div class="panel p-5 lg:p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Eksekusi</p>

                        @if($sudahDiproses)
                            <div class="flex items-center gap-2 mt-2 text-primary font-black text-sm">
                                <div class="w-7 h-7 bg-mintLight border border-primary/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check text-primary text-xs"></i>
                                </div>
                                Sudah Diproses
                            </div>

                            <p class="text-xs text-slate-500 mt-1.5">
                                Bagi hasil periode <strong>{{ $periodeStr }}</strong>
                                sudah dibagikan. Proses tidak dapat diulang.
                            </p>

                        @elseif($periodeBelumSelesai)
                            <div class="flex items-center gap-2 mt-2 text-slate-500 font-black text-sm">
                                <div class="w-7 h-7 bg-slate-100 border border-slate-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-minus text-slate-400 text-xs"></i>
                                </div>
                                Periode Belum Berakhir
                            </div>

                            <p class="text-xs text-slate-500 mt-1.5">
                                Periode <strong>{{ $periodeStr }}</strong> belum berakhir.
                                Simulasi dan pembagian belum tersedia.
                            </p>

                        @elseif(count($simulasiPembagian ?? []) > 0 && ($danaDibagikan ?? 0) > 0)
                            <div class="flex items-center gap-2 mt-2 text-amber-600 font-black text-sm">
                                <div class="w-7 h-7 bg-amber-50 border border-amber-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-clock text-amber-500 text-xs"></i>
                                </div>
                                Menunggu Proses
                            </div>

                            <p class="text-xs text-slate-500 mt-1.5">
                                Terdapat <strong>{{ count($simulasiPembagian ?? []) }} nasabah</strong>
                                yang siap menerima bagi hasil periode ini.
                            </p>

                        @else
                            <div class="flex items-center gap-2 mt-2 text-slate-500 font-black text-sm">
                                <div class="w-7 h-7 bg-slate-100 border border-slate-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-minus text-slate-400 text-xs"></i>
                                </div>
                                Tidak Ada Aktivitas
                            </div>

                            <p class="text-xs text-slate-500 mt-1.5">
                                @if(($totalJasaMasuk ?? 0) <= 0)
                                    Belum ada jasa masuk pada periode terpilih.
                                @elseif(count($simulasiPembagian ?? []) === 0)
                                    Belum ada nasabah dengan saldo aktif untuk menerima bagi hasil.
                                @else
                                    Tidak ada pembagian yang dapat dilakukan pada periode ini.
                                @endif
                            </p>
                        @endif
                    </div>

                    <!-- Tombol eksekusi -->
                    @if(!$sudahDiproses && count($simulasiPembagian ?? []) > 0 && ($danaDibagikan ?? 0) > 0)
                        <form method="POST"
                              action="{{ route('admin.update.saldo.store') }}"
                              onsubmit="return confirm('PERINGATAN:\n\nAnda akan mengubah saldo {{ count($simulasiPembagian ?? []) }} nasabah secara permanen.\nPastikan data sudah benar!\n\nLanjut proses?')"
                              class="flex-shrink-0">
                            @csrf

                            <input type="hidden" name="periode" value="{{ $periodeStr }}">

                            <button type="submit"
                                    class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-7 py-3 bg-primary hover:bg-primaryDark text-white rounded-full text-sm font-black transition-all shadow-md shadow-primary/30 hover:-translate-y-0.5">
                                <i class="fas fa-play-circle text-xs"></i>
                                Proses Bagi Hasil
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Tabel penerima -->
            <div class="panel overflow-hidden">

                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="text-sm font-black text-slate-900">Daftar Penerima Bagi Hasil</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Simulasi distribusi dana berdasarkan proporsi saldo.</p>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-mintLight text-primary border border-primary/20 rounded-full text-[11px] font-black whitespace-nowrap self-start sm:self-auto">
                        <i class="far fa-calendar text-[10px]"></i> Periode: {{ $periodeStr }}
                    </span>
                </div>

                <!-- Tabel desktop -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Nama Nasabah</th>
                                <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">No. Rekening</th>
                                <th class="px-5 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-wider">Saldo Saat Ini</th>
                                <th class="px-5 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-wider">Estimasi Bagi Hasil</th>
                                <th class="px-5 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-wider">Saldo Akhir</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($simulasiPembagian as $row)
                                <tr class="hover:bg-mintLight/20 transition-colors">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                                <span class="text-[11px] font-black text-primary">
                                                    {{ strtoupper(substr($row['nama_nasabah'] ?? 'N', 0, 1)) }}
                                                </span>
                                            </div>

                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-slate-900 truncate">{{ $row['nama_nasabah'] }}</p>
                                                <p class="text-[10px] text-slate-400 truncate font-medium">Bobot: {{ $row['porsi_persen'] }}%</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-xs font-bold text-slate-600 font-mono">{{ $row['no_rek'] }}</td>

                                    <td class="px-5 py-4 text-sm font-bold text-slate-700 text-right whitespace-nowrap">
                                        Rp {{ number_format($row['saldo_sekarang'], 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-mintLight text-primary rounded-full text-xs font-black border border-primary/20">
                                            <i class="fas fa-plus text-[9px]"></i>
                                            Rp {{ number_format($row['estimasi_bagian'], 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-sm font-black text-primary text-right whitespace-nowrap bg-mintLight/20">
                                        Rp {{ number_format($row['saldo_sekarang'] + $row['estimasi_bagian'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-14 text-center">
                                        <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-users text-lg"></i></div>
                                        <p class="text-sm font-bold text-primary">Belum ada data simulasi</p>
                                        <p class="text-xs text-slate-400 mt-1">Pastikan ada jasa masuk dan saldo nasabah aktif.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Kartu mobile -->
                <div class="md:hidden divide-y divide-slate-100">
                    @forelse($simulasiPembagian as $row)
                        <div class="p-4">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                    <span class="text-sm font-black text-primary">
                                        {{ strtoupper(substr($row['nama_nasabah'] ?? 'N', 0, 1)) }}
                                    </span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $row['nama_nasabah'] }}</p>
                                    <p class="text-[10px] text-slate-500 font-mono truncate">{{ $row['no_rek'] }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="bg-slate-50 rounded-xl px-3 py-2">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Saldo Awal</p>
                                    <p class="text-xs font-bold text-slate-700 truncate">Rp {{ number_format($row['saldo_sekarang'], 0, ',', '.') }}</p>
                                </div>

                                <div class="bg-mintLight rounded-xl px-3 py-2">
                                    <p class="text-[9px] font-bold text-primary uppercase tracking-wider mb-0.5">Bagi Hasil</p>
                                    <p class="text-xs font-black text-primary truncate">+ Rp {{ number_format($row['estimasi_bagian'], 0, ',', '.') }}</p>
                                </div>

                                <div class="col-span-2 bg-white rounded-xl px-3 py-2 border border-slate-200">
                                    <p class="text-[9px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">Saldo Setelah Update</p>
                                    <p class="text-sm font-black text-primary truncate">
                                        Rp {{ number_format($row['saldo_sekarang'] + $row['estimasi_bagian'], 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-14 text-center">
                            <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-users text-lg"></i></div>
                            <p class="text-sm font-bold text-primary">Belum ada data simulasi</p>
                            <p class="text-xs text-slate-400 mt-1">Pastikan ada jasa masuk dan saldo nasabah aktif.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Footer -->
            <p class="text-center text-[10px] text-slate-400 font-bold pt-2">
                Smart Pocket • Admin Panel • BMT SMKN 11 Bandung
            </p>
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