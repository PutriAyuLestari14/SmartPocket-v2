<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - Smart Pocket BMT SMKN 11 Bandung</title>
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

        .table-scroll { -webkit-overflow-scrolling: touch; scrollbar-width: thin; }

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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Laporan Keuangan</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Administrator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Rekap neraca berdasarkan periode transaksi.</p>
            </div>

            <div class="hidden lg:flex items-center gap-2.5 flex-shrink-0">
                <div class="h-10 px-4 bg-white border border-slate-200 rounded-xl flex items-center gap-2 text-xs font-bold text-slate-600 shadow-sm">
                    <i class="far fa-calendar text-primary"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </header>

        <div class="space-y-5">

            <!-- Filter periode + export -->
            <div class="panel p-4 sm:p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25 flex-shrink-0">
                        <i class="fas fa-calendar-check text-white"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-[10px] text-slate-400 uppercase tracking-widest font-black">Periode Laporan</p>
                        <h3 class="text-base lg:text-lg font-black text-primary leading-tight">
                            {{ $tanggalMulai->translatedFormat('F Y') }}
                        </h3>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">

                    {{-- PILIH BULAN --}}
                    <form
                        action="{{ route('admin.laporan.index') }}"
                        method="GET"
                        class="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-full pl-4 pr-1.5 py-1.5"
                    >
                        <label
                            for="periode"
                            class="text-[10px] font-black text-slate-500 uppercase tracking-widest whitespace-nowrap"
                        >
                            <i class="fas fa-calendar text-primary mr-1"></i> Periode
                        </label>

                        <input
                            type="month"
                            name="periode"
                            id="periode"
                            value="{{ $periode }}"
                            class="border-0 rounded-full px-3 py-1.5 bg-white text-sm font-bold focus:outline-none focus:ring-2 focus:ring-primary/30 transition-all w-full sm:w-auto"
                            onchange="this.form.submit()"
                        >
                    </form>

                    {{-- TOMBOL EXPORT EXCEL --}}
                    <a href="{{ route('admin.laporan.export-neraca', ['periode' => $periode]) }}"
                       class="px-6 py-2.5 rounded-full bg-primary hover:bg-primaryDark text-white text-sm font-black transition-all flex items-center justify-center gap-2 shadow-md shadow-primary/30 whitespace-nowrap">
                        <i class="fas fa-file-excel text-base"></i>
                        <span>Export Excel</span>
                    </a>
                </div>
            </div>

            <!-- Tabel neraca -->
            <div class="panel overflow-hidden">

                <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="text-sm font-black text-slate-900">Neraca Saldo</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Posisi akun awal, mutasi, dan saldo akhir periode</p>
                    </div>
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 bg-mintLight text-primary border border-primary/20 rounded-full text-[11px] font-black whitespace-nowrap">
                        <i class="far fa-calendar text-[10px]"></i> {{ $tanggalMulai->translatedFormat('F Y') }}
                    </span>
                </div>

                <div class="overflow-x-auto table-scroll">
                    <table class="w-full border-collapse min-w-[1000px]">

                        <thead>

                            {{-- HEADER UTAMA --}}
                            <tr class="bg-primaryDark text-white">

                                <th rowspan="2" class="px-3 lg:px-4 py-3 lg:py-4 text-left text-[10px] lg:text-xs font-black uppercase tracking-wider border-r border-white/15 w-20">
                                    Kode
                                </th>

                                <th rowspan="2" class="px-3 lg:px-4 py-3 lg:py-4 text-left text-[10px] lg:text-xs font-black uppercase tracking-wider border-r border-white/15 min-w-[180px]">
                                    Nama Akun
                                </th>

                                <th colspan="2" class="px-3 lg:px-4 py-3 text-center text-[10px] lg:text-xs font-black uppercase tracking-wider border-r border-white/15">
                                    Neraca Awal
                                </th>

                                <th colspan="2" class="px-3 lg:px-4 py-3 text-center text-[10px] lg:text-xs font-black uppercase tracking-wider border-r border-white/15">
                                    Mutasi {{ $tanggalMulai->translatedFormat('F') }}
                                </th>

                                <th colspan="2" class="px-3 lg:px-4 py-3 text-center text-[10px] lg:text-xs font-black uppercase tracking-wider">
                                    Saldo Akhir
                                </th>

                            </tr>

                            {{-- SUB HEADER --}}
                            <tr class="bg-mintLight/60 text-primaryDark">

                                <th class="px-3 lg:px-4 py-2.5 text-center text-[10px] font-black uppercase tracking-wider border-r border-primary/10 w-32">
                                    Debit
                                </th>

                                <th class="px-3 lg:px-4 py-2.5 text-center text-[10px] font-black uppercase tracking-wider border-r border-primary/10 w-32">
                                    Kredit
                                </th>

                                <th class="px-3 lg:px-4 py-2.5 text-center text-[10px] font-black uppercase tracking-wider border-r border-primary/10 w-32">
                                    Debit
                                </th>

                                <th class="px-3 lg:px-4 py-2.5 text-center text-[10px] font-black uppercase tracking-wider border-r border-primary/10 w-32">
                                    Kredit
                                </th>

                                <th class="px-3 lg:px-4 py-2.5 text-center text-[10px] font-black uppercase tracking-wider border-r border-primary/10 w-32">
                                    Debit
                                </th>

                                <th class="px-3 lg:px-4 py-2.5 text-center text-[10px] font-black uppercase tracking-wider w-32">
                                    Kredit
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($akun as $item)

                                <tr class="border-t border-slate-100 hover:bg-mintLight/20 transition-colors">

                                    {{-- KODE --}}
                                    <td class="px-3 lg:px-4 py-4 text-xs lg:text-sm font-black text-primary">
                                        {{ $item['kode'] }}
                                    </td>

                                    {{-- NAMA --}}
                                    <td class="px-3 lg:px-4 py-4 text-xs lg:text-sm font-bold text-slate-800">
                                        {{ $item['nama'] }}
                                    </td>

                                    {{-- NERACA AWAL DEBIT --}}
                                    <td class="px-3 lg:px-4 py-4 text-center border-l border-slate-100">
                                        @if ($item['awal_debit'] > 0)
                                            <div class="text-xs lg:text-sm font-extrabold text-slate-800 whitespace-nowrap">
                                                Rp {{ number_format($item['awal_debit'], 0, ',', '.') }}
                                            </div>
                                            <div class="text-[9px] lg:text-[10px] text-slate-400 mt-1 font-semibold">
                                                saldo awal
                                            </div>
                                        @else
                                            <span class="text-slate-300 text-sm">—</span>
                                        @endif
                                    </td>

                                    {{-- NERACA AWAL KREDIT --}}
                                    <td class="px-3 lg:px-4 py-4 text-center border-r border-slate-100">
                                        @if ($item['awal_kredit'] > 0)
                                            <div class="text-xs lg:text-sm font-extrabold text-slate-800 whitespace-nowrap">
                                                Rp {{ number_format($item['awal_kredit'], 0, ',', '.') }}
                                            </div>
                                            <div class="text-[9px] lg:text-[10px] text-slate-400 mt-1 font-semibold">
                                                saldo awal
                                            </div>
                                        @else
                                            <span class="text-slate-300 text-sm">—</span>
                                        @endif
                                    </td>

                                    {{-- MUTASI DEBIT --}}
                                    <td class="px-3 lg:px-4 py-4 text-center">
                                        @if ($item['mutasi_debit'] > 0)
                                            <div class="text-xs lg:text-sm font-extrabold text-slate-800 whitespace-nowrap">
                                                Rp {{ number_format($item['mutasi_debit'], 0, ',', '.') }}
                                            </div>
                                            <div class="text-[9px] lg:text-[10px] text-slate-400 mt-1 font-semibold">
                                                mutasi bulan
                                            </div>
                                        @else
                                            <span class="text-slate-300 text-sm">—</span>
                                        @endif
                                    </td>

                                    {{-- MUTASI KREDIT --}}
                                    <td class="px-3 lg:px-4 py-4 text-center border-r border-slate-100">
                                        @if ($item['mutasi_kredit'] > 0)
                                            <div class="text-xs lg:text-sm font-extrabold text-slate-800 whitespace-nowrap">
                                                Rp {{ number_format($item['mutasi_kredit'], 0, ',', '.') }}
                                            </div>
                                            <div class="text-[9px] lg:text-[10px] text-slate-400 mt-1 font-semibold">
                                                mutasi bulan
                                            </div>
                                        @else
                                            <span class="text-slate-300 text-sm">—</span>
                                        @endif
                                    </td>

                                    {{-- SALDO AKHIR DEBIT --}}
                                    <td class="px-3 lg:px-4 py-4 text-center bg-mintLight/20">
                                        @if ($item['akhir_debit'] > 0)
                                            <div class="text-xs lg:text-sm font-black text-primary whitespace-nowrap">
                                                Rp {{ number_format($item['akhir_debit'], 0, ',', '.') }}
                                            </div>
                                            <div class="text-[9px] lg:text-[10px] text-slate-400 mt-1 font-semibold">
                                                saldo akhir
                                            </div>
                                        @else
                                            <span class="text-slate-300 text-sm">—</span>
                                        @endif
                                    </td>

                                    {{-- SALDO AKHIR KREDIT --}}
                                    <td class="px-3 lg:px-4 py-4 text-center bg-mintLight/20">
                                        @if ($item['akhir_kredit'] > 0)
                                            <div class="text-xs lg:text-sm font-black text-primary whitespace-nowrap">
                                                Rp {{ number_format($item['akhir_kredit'], 0, ',', '.') }}
                                            </div>
                                            <div class="text-[9px] lg:text-[10px] text-slate-400 mt-1 font-semibold">
                                                saldo akhir
                                            </div>
                                        @else
                                            <span class="text-slate-300 text-sm">—</span>
                                        @endif
                                    </td>

                                </tr>

                            @endforeach

                            {{-- TOTAL --}}
                            <tr class="gradient-primary text-white">

                                <td colspan="2" class="px-3 lg:px-4 py-4 font-black text-xs lg:text-sm uppercase tracking-wider">
                                    Total
                                </td>

                                <td class="px-3 lg:px-4 py-4 text-center text-xs lg:text-sm font-black whitespace-nowrap">
                                    Rp {{ number_format($totalAwalDebit, 0, ',', '.') }}
                                </td>

                                <td class="px-3 lg:px-4 py-4 text-center text-xs lg:text-sm font-black border-r border-white/20 whitespace-nowrap">
                                    Rp {{ number_format($totalAwalKredit, 0, ',', '.') }}
                                </td>

                                <td class="px-3 lg:px-4 py-4 text-center text-xs lg:text-sm font-black whitespace-nowrap">
                                    Rp {{ number_format($totalMutasiDebit, 0, ',', '.') }}
                                </td>

                                <td class="px-3 lg:px-4 py-4 text-center text-xs lg:text-sm font-black border-r border-white/20 whitespace-nowrap">
                                    Rp {{ number_format($totalMutasiKredit, 0, ',', '.') }}
                                </td>

                                <td class="px-3 lg:px-4 py-4 text-center text-xs lg:text-sm font-black whitespace-nowrap">
                                    Rp {{ number_format($totalAkhirDebit, 0, ',', '.') }}
                                </td>

                                <td class="px-3 lg:px-4 py-4 text-center text-xs lg:text-sm font-black whitespace-nowrap">
                                    Rp {{ number_format($totalAkhirKredit, 0, ',', '.') }}
                                </td>

                            </tr>

                        </tbody>

                    </table>
                </div>
            </div>

            <!-- Keterangan -->
            <div class="bg-mintLight/50 border border-primary/20 rounded-2xl p-4 lg:p-5 flex items-start gap-3">
                <span class="w-8 h-8 bg-primary rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-info text-white text-xs"></i>
                </span>
                <p class="text-[11px] lg:text-xs text-primary/80 leading-relaxed font-semibold">
                    <strong>Catatan:</strong>
                    Neraca awal merupakan posisi akun sebelum periode yang dipilih.
                    Mutasi merupakan transaksi yang terjadi selama periode tersebut.
                    Saldo akhir merupakan hasil posisi akun setelah memperhitungkan mutasi periode.
                </p>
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