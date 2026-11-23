<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Peminjaman - Smart Pocket BMT SMKN 11 Bandung</title>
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

        @keyframes modalIn { from { opacity: 0; transform: scale(.95) translateY(10px); } to { opacity: 1; transform: none; } }
        @keyframes backdropIn { from { opacity: 0; } to { opacity: 1; } }
        .modal-in { animation: modalIn .25s cubic-bezier(.4, 0, .2, 1); }
        .backdrop-in { animation: backdropIn .2s ease-out; }
        .gradient-red { background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); }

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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Verifikasi Transaksi</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Operator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Kelola dan setujui permintaan transaksi yang tertunda dari nasabah.</p>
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


<div class="space-y-5">

    <!-- Tab -->
    <div class="flex gap-1.5 p-1 bg-white border border-slate-200/80 rounded-full shadow-sm w-full sm:w-fit">
        <a href="{{ route('operator.verifikasi.index') }}"
           class="flex-1 sm:flex-initial px-4 sm:px-6 py-2.5 rounded-full text-xs sm:text-sm font-black transition-all text-center {{ request()->routeIs('operator.verifikasi.index') ? 'bg-primaryDark text-white shadow-md shadow-primary/25' : 'text-slate-600 hover:bg-mintLight/60' }}">
            <i class="fas fa-money-bill-wave text-[10px] mr-1"></i> Penarikan ({{ $pendingCount }})
        </a>
        <a href="{{ route('operator.verifikasi.peminjaman') }}"
           class="flex-1 sm:flex-initial px-4 sm:px-6 py-2.5 rounded-full text-xs sm:text-sm font-black transition-all text-center {{ request()->routeIs('operator.verifikasi.peminjaman') ? 'bg-primaryDark text-white shadow-md shadow-primary/25' : 'text-slate-600 hover:bg-mintLight/60' }}">
            <i class="fas fa-hand-holding-usd text-[10px] mr-1"></i> Pinjaman
        </a>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

        <!-- Tabel pengajuan -->
        <div class="xl:col-span-8 min-w-0">
            <div class="panel overflow-hidden">

                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <h3 class="text-sm font-black text-slate-900">Pengajuan Pinjaman Pending</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Periksa data lalu setujui atau tolak</p>
                    </div>
                    <div class="relative sm:w-72">
                        <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" id="searchVerifikasi" placeholder="Cari nama atau no. rekening..." class="field pl-9" autocomplete="off">
                    </div>
                </div>

                <!-- Tabel desktop -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">No</th>
                                <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Nasabah</th>
                                <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Nominal</th>
                                <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-5 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($peminjamans as $index => $item)
                                <tr class="hover:bg-mintLight/20 transition-colors verif-row">
                                    <td class="px-5 py-4 text-xs font-black text-slate-900">{{ $peminjamans->firstItem() + $index }}</td>
                                    <td class="px-5 py-4 text-xs font-bold text-slate-700 whitespace-nowrap">{{ $item->tanggal_ajuan->format('d M Y') }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                                <span class="text-[10px] font-black text-primary">{{ strtoupper(substr($item->nasabah->nama ?? 'N', 0, 1)) }}</span>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-slate-900 truncate max-w-[160px]">{{ $item->nasabah->nama ?? 'Data tidak tersedia' }}</p>
                                                <p class="text-[10px] text-slate-500 font-medium">NIS: {{ $item->nasabah->user->username ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-sm font-black text-slate-900 whitespace-nowrap">Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-700 rounded-full text-[10px] font-black border border-amber-200">
                                            <i class="fas fa-clock text-[8px]"></i> Tertunda
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <div class="flex justify-center gap-1.5">
                                            <button type="button" onclick="openApproveModal('{{ $item->id_pinjaman }}', '{{ $item->jumlah_pinjaman }}', {{ json_encode($item->nasabah->nama ?? 'Nasabah') }})"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary hover:bg-primaryDark text-white rounded-full text-[11px] font-black transition-colors shadow-md shadow-primary/25" title="Setujui">
                                                <i class="fas fa-check text-[10px]"></i> Setujui
                                            </button>
                                            <button type="button" onclick="openRejectModal('{{ $item->id_pinjaman }}', {{ json_encode($item->nasabah->nama ?? 'Nasabah') }})"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-500 hover:text-white text-red-600 rounded-full text-[11px] font-black transition-colors" title="Tolak">
                                                <i class="fas fa-times text-[10px]"></i> Tolak
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-14 text-center">
                                        <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-check-double text-lg"></i></div>
                                        <p class="text-sm font-bold text-primary">Tidak ada pengajuan pending</p>
                                        <p class="text-xs text-slate-400 mt-1">Semua pengajuan peminjaman telah diproses.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Kartu mobile -->
                <div class="md:hidden divide-y divide-slate-100">
                    @forelse($peminjamans as $index => $item)
                        <div class="p-4 verifikasi-card">
                            <div class="flex justify-between items-start gap-3 mb-3">
                                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-sm font-black text-primary">{{ strtoupper(substr($item->nasabah->nama ?? 'N', 0, 1)) }}</span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-bold text-slate-900 truncate">{{ $item->nasabah->nama ?? 'Data tidak tersedia' }}</p>
                                        <p class="text-[10px] text-slate-500 truncate font-medium">NIS: {{ $item->nasabah->user->username ?? '-' }} &middot; {{ $item->tanggal_ajuan->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 text-amber-700 rounded-full text-[9px] font-black border border-amber-200 flex-shrink-0">
                                    <i class="fas fa-clock text-[7px]"></i> Tertunda
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 mb-3">
                                <div class="bg-sky-50 rounded-xl px-3 py-2">
                                    <p class="text-[9px] font-bold text-sky-600 uppercase tracking-wider mb-0.5">Jenis</p>
                                    <p class="text-xs font-black text-sky-700">Peminjaman</p>
                                </div>
                                <div class="bg-mintLight rounded-xl px-3 py-2">
                                    <p class="text-[9px] font-bold text-primary uppercase tracking-wider mb-0.5">Nominal</p>
                                    <p class="text-xs font-black text-primary truncate">Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <button type="button" onclick="openApproveModal('{{ $item->id_pinjaman }}', '{{ $item->jumlah_pinjaman }}', {{ json_encode($item->nasabah->nama ?? 'Nasabah') }})"
                                    class="flex-1 py-2.5 bg-primary hover:bg-primaryDark text-white rounded-full flex items-center justify-center gap-1.5 text-xs font-black transition-colors shadow-md shadow-primary/25">
                                    <i class="fas fa-check text-[10px]"></i> Setujui
                                </button>
                                <button type="button" onclick="openRejectModal('{{ $item->id_pinjaman }}', {{ json_encode($item->nasabah->nama ?? 'Nasabah') }})"
                                    class="flex-1 py-2.5 bg-red-50 hover:bg-red-500 hover:text-white text-red-600 rounded-full flex items-center justify-center gap-1.5 text-xs font-black transition-colors">
                                    <i class="fas fa-times text-[10px]"></i> Tolak
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-14 text-center">
                            <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-check-double text-lg"></i></div>
                            <p class="text-sm font-bold text-primary">Tidak ada pengajuan pending</p>
                            <p class="text-xs text-slate-400 mt-1">Semua pengajuan peminjaman telah diproses.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Hasil pencarian kosong -->
                <div id="noResult" class="hidden px-4 py-12 text-center">
                    <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3 text-slate-400"><i class="fas fa-search text-lg"></i></div>
                    <p class="text-sm font-bold text-slate-700">Data tidak ditemukan</p>
                    <p class="text-xs text-slate-400 mt-1">Coba kata kunci yang berbeda.</p>
                </div>

                <!-- Pagination -->
                @if($peminjamans->hasPages())
                    <div class="p-4 lg:p-5 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-3">
                        <p class="text-[11px] text-slate-500 font-semibold">
                            Menampilkan {{ $peminjamans->firstItem() }}&ndash;{{ $peminjamans->lastItem() }} dari {{ $peminjamans->total() }} pengajuan
                        </p>
                        <div class="flex gap-1">{{ $peminjamans->links('pagination::tailwind') }}</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Kolom kanan -->
        <div class="xl:col-span-4 space-y-5 min-w-0">

            @php
                $nPending = (int) ($pendingCount ?? 0);
                $nSetuju  = (int) ($approvedToday ?? 0);
                $nTolak   = (int) ($rejectedToday ?? 0);
                $nTotal   = max(1, $nPending + $nSetuju + $nTolak);
            @endphp

            <!-- Ringkasan hari ini -->
            <div class="panel p-5">
                <h3 class="text-sm font-black text-slate-900">Ringkasan Hari Ini</h3>
                <p class="text-xs text-slate-500 mt-0.5">Perbandingan status pengajuan</p>

                <div class="mt-4 space-y-3">
                    <div class="p-3.5 bg-amber-50 rounded-2xl border border-amber-200">
                        <div class="flex justify-between items-center mb-2">
                            <span class="flex items-center gap-2 text-xs font-black text-amber-800"><i class="fas fa-hourglass-half text-[10px]"></i> Menunggu</span>
                            <span class="text-lg font-black text-amber-600">{{ $nPending }}</span>
                        </div>
                        <div class="w-full bg-amber-200/70 rounded-full h-1.5 overflow-hidden"><div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ round($nPending / $nTotal * 100) }}%"></div></div>
                    </div>

                    <div class="p-3.5 bg-mintLight/70 rounded-2xl border border-primary/20">
                        <div class="flex justify-between items-center mb-2">
                            <span class="flex items-center gap-2 text-xs font-black text-primary"><i class="fas fa-check-circle text-[10px]"></i> Disetujui</span>
                            <span class="text-lg font-black text-primary">{{ $nSetuju }}</span>
                        </div>
                        <div class="w-full bg-emerald-200 rounded-full h-1.5 overflow-hidden"><div class="bg-primary h-1.5 rounded-full" style="width: {{ round($nSetuju / $nTotal * 100) }}%"></div></div>
                    </div>

                    <div class="p-3.5 bg-rose-50 rounded-2xl border border-rose-200">
                        <div class="flex justify-between items-center mb-2">
                            <span class="flex items-center gap-2 text-xs font-black text-rose-800"><i class="fas fa-times-circle text-[10px]"></i> Ditolak</span>
                            <span class="text-lg font-black text-rose-600">{{ $nTolak }}</span>
                        </div>
                        <div class="w-full bg-rose-200 rounded-full h-1.5 overflow-hidden"><div class="bg-rose-500 h-1.5 rounded-full" style="width: {{ round($nTolak / $nTotal * 100) }}%"></div></div>
                    </div>
                </div>
            </div>

            <!-- SOP -->
            <div class="panel p-5">
                <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                    <span class="w-8 h-8 bg-mintLight rounded-xl flex items-center justify-center"><i class="fas fa-file-contract text-primary text-xs"></i></span>
                    SOP Peminjaman
                </h3>
                <div class="mt-4 space-y-3">
                    <div class="flex gap-3"><span class="w-6 h-6 bg-mintLight text-primary rounded-full flex items-center justify-center flex-shrink-0 text-[10px] font-black">1</span><p class="text-xs text-slate-600 leading-relaxed pt-0.5 font-medium">Peminjaman <strong>hanya untuk Guru &amp; Staf</strong> (Siswa tidak dapat mengajukan).</p></div>
                    <div class="flex gap-3"><span class="w-6 h-6 bg-mintLight text-primary rounded-full flex items-center justify-center flex-shrink-0 text-[10px] font-black">2</span><p class="text-xs text-slate-600 leading-relaxed pt-0.5 font-medium">Pastikan <strong>tenor &amp; jatuh tempo</strong> realistis sesuai kemampuan bayar peminjam.</p></div>
                    <div class="flex gap-3"><span class="w-6 h-6 bg-mintLight text-primary rounded-full flex items-center justify-center flex-shrink-0 text-[10px] font-black">3</span><p class="text-xs text-slate-600 leading-relaxed pt-0.5 font-medium">Setelah disetujui, <strong>dana pinjaman dapat dicairkan</strong> sesuai prosedur BMT.</p></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══ MODAL SETUJUI ═══ -->
<div id="approveModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-primaryDark/60 backdrop-blur-sm backdrop-in" onclick="closeApproveModal()"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden modal-in">
        <div class="gradient-primary px-6 py-6 text-white relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0"><i class="fas fa-check-circle text-lg"></i></div>
                <div>
                    <h3 class="text-base font-black">Setujui Peminjaman?</h3>
                    <p class="text-xs text-emerald-100 mt-0.5">Konfirmasi persetujuan</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="text-center mb-4">
                <p id="approveName" class="text-sm font-bold text-slate-800 mb-1"></p>
                <p class="text-xs text-slate-500 mb-2 font-medium">Nominal pinjaman</p>
                <p id="approveAmount" class="text-3xl font-black text-primary break-all">Rp 0</p>
            </div>
            <div class="p-3 bg-amber-50 border border-amber-200 rounded-2xl flex gap-2">
                <i class="fas fa-exclamation-triangle text-amber-600 text-xs mt-0.5"></i>
                <p class="text-[11px] text-amber-800 leading-relaxed font-bold">Pastikan data peminjaman sudah sesuai sebelum disetujui.</p>
            </div>
        </div>

        <div class="p-6 pt-0 flex gap-3">
            <button type="button" onclick="closeApproveModal()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full font-bold text-sm transition-colors">Batal</button>
            <form id="approveForm" method="POST" class="flex-1" onsubmit="this.querySelector('button[type=submit]').disabled = true">
                @csrf
                <button type="submit" class="w-full py-3 bg-primary hover:bg-primaryDark disabled:opacity-60 text-white rounded-full font-black text-sm transition-colors flex items-center justify-center gap-2 shadow-md shadow-primary/30">
                    <i class="fas fa-check text-xs"></i> Ya, Setujui
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ═══ MODAL TOLAK ═══ -->
<div id="rejectModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-primaryDark/60 backdrop-blur-sm backdrop-in" onclick="closeRejectModal()"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden modal-in">
        <div class="gradient-red px-6 py-6 text-white relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0"><i class="fas fa-times-circle text-lg"></i></div>
                <div>
                    <h3 class="text-base font-black">Tolak Peminjaman?</h3>
                    <p class="text-xs text-rose-100 mt-0.5">Konfirmasi penolakan</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <p class="text-sm text-slate-600 text-center leading-relaxed font-medium">
                Apakah kamu yakin ingin <span class="font-black text-rose-600">menolak</span> pengajuan peminjaman <span id="rejectName" class="font-bold text-slate-900"></span>?
            </p>
            <div class="p-3 bg-rose-50 border border-rose-200 rounded-2xl mt-4 flex gap-2">
                <i class="fas fa-exclamation-circle text-rose-600 text-xs mt-0.5"></i>
                <p class="text-[11px] text-rose-700 leading-relaxed font-bold">Pengajuan yang ditolak akan berstatus ditolak.</p>
            </div>
        </div>

        <div class="p-6 pt-0 flex gap-3">
            <button type="button" onclick="closeRejectModal()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full font-bold text-sm transition-colors">Batal</button>
            <form id="rejectForm" method="POST" class="flex-1" onsubmit="this.querySelector('button[type=submit]').disabled = true">
                @csrf
                <button type="submit" class="w-full py-3 bg-red-500 hover:bg-red-600 disabled:opacity-60 text-white rounded-full font-black text-sm transition-colors flex items-center justify-center gap-2 shadow-md shadow-red-500/30">
                    <i class="fas fa-times text-xs"></i> Ya, Tolak
                </button>
            </form>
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


<script>
    const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n || 0);

    function bukaModal(id)  { const m = document.getElementById(id); m.classList.remove('hidden'); m.classList.add('flex'); }
    function tutupModal(id) { const m = document.getElementById(id); m.classList.add('hidden'); m.classList.remove('flex'); }

    /* SETUJUI */
    function openApproveModal(id, amount, name) {
        document.getElementById('approveForm').action = `/operator/peminjaman/${id}/approve`;
        document.getElementById('approveName').textContent = name || '';
        document.getElementById('approveAmount').textContent = rupiah(amount);
        const btn = document.querySelector('#approveForm button[type=submit]'); btn.disabled = false;
        bukaModal('approveModal');
    }
    function closeApproveModal() { tutupModal('approveModal'); }

    /* TOLAK */
    function openRejectModal(id, name) {
        document.getElementById('rejectForm').action = `/operator/peminjaman/${id}/reject`;
        document.getElementById('rejectName').textContent = name || '';
        const btn = document.querySelector('#rejectForm button[type=submit]'); btn.disabled = false;
        bukaModal('rejectModal');
    }
    function closeRejectModal() { tutupModal('rejectModal'); }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { closeApproveModal(); closeRejectModal(); }
    });

    /* PENCARIAN */
    document.getElementById('searchVerifikasi').addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        const items = document.querySelectorAll('.verif-row, .verifikasi-card');
        let tampil = 0;
        items.forEach(el => {
            const show = el.textContent.toLowerCase().includes(keyword);
            el.style.display = show ? '' : 'none';
            if (show && el.classList.contains('verif-row')) tampil++;
        });
        document.getElementById('noResult').classList.toggle('hidden', items.length === 0 || tampil > 0);
    });
</script>

</body>
</html>