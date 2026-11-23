<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Nasabah - Smart Pocket BMT SMKN 11 Bandung</title>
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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Data Nasabah</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Operator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Kelola data siswa dan guru SMKN 11 Bandung.</p>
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

    <!-- Tombol tambah (mobile) -->
    <a href="{{ route('operator.nasabah.create') }}"
       class="lg:hidden w-full bg-primary hover:bg-primaryDark text-white text-sm font-black py-3 px-4 rounded-full transition-colors flex items-center justify-center gap-2 shadow-md shadow-primary/30">
        <i class="fas fa-plus text-xs"></i> Tambah Nasabah Baru
    </a>

    <!-- Kartu ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
        <div class="rounded-3xl p-4 bg-mintLight/70 border border-green-200/70">
            <span class="w-9 h-9 rounded-xl bg-white text-primary flex items-center justify-center text-sm shadow-sm"><i class="fas fa-users"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Nasabah Aktif</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($nasabahAktif ?? 0, 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Siswa dan guru</p>
        </div>

        <div class="rounded-3xl p-4 bg-amber-50 border border-amber-100">
            <span class="w-9 h-9 rounded-xl bg-white text-amber-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-user-plus"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Baru Bulan Ini</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($nasabahBaru ?? 0, 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">{{ now()->translatedFormat('F Y') }}</p>
        </div>

        <div class="col-span-2 lg:col-span-1 gradient-primary rounded-3xl p-4 text-white relative overflow-hidden hover-lift group">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
            <span class="relative w-9 h-9 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-sm"><i class="fas fa-wallet"></i></span>
            <p class="relative text-xs font-semibold text-emerald-100 mt-3">Total Saldo Kas</p>
            <p class="relative text-base sm:text-lg font-black tracking-tight mt-0.5 break-all">Rp {{ number_format($totalSaldo ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Daftar nasabah -->
    <div class="panel overflow-hidden">

        <div class="p-5 border-b border-slate-100">
            <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h3 class="text-sm font-black text-slate-900">Daftar Nasabah</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Cari berdasarkan nama, NIS/NIP, atau nomor rekening</p>
                </div>
                <a href="{{ route('operator.nasabah.create') }}"
                   class="hidden lg:inline-flex bg-primary hover:bg-primaryDark text-white text-xs font-black py-2.5 px-5 rounded-full transition-colors items-center gap-2 shadow-md shadow-primary/30">
                    <i class="fas fa-plus text-[10px]"></i> Tambah Nasabah
                </a>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-4">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" id="searchNasabah" placeholder="Cari nama, NIS/NIP, atau no. rekening..." class="field pl-9" autocomplete="off">
                </div>
                <select id="statusNasabah" class="field font-semibold cursor-pointer sm:w-auto sm:min-w-[160px]">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Non-Aktif</option>
                </select>
            </div>
        </div>

        <!-- Tabel desktop -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">No. Rekening</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">NIS / NIP</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Nama Nasabah</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Saldo</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($nasabahs as $n)
                        <tr class="hover:bg-mintLight/20 transition-colors nasabah-row" data-status="{{ $n->status == 'aktif' ? 'aktif' : 'nonaktif' }}">
                            <td class="px-6 py-4 text-xs font-mono font-semibold text-slate-600">{{ $n->rekening->no_rek ?? $n->no_rek ?? '-' }}</td>
                            <td class="px-6 py-4 text-xs text-slate-600 font-medium">{{ $n->user->username ?? $n->username ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-[10px] font-black text-primary uppercase">{{ substr($n->nama, 0, 2) }}</span>
                                    </div>
                                    <span class="text-sm font-bold text-slate-900">{{ $n->nama }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-black text-slate-900">Rp {{ number_format($n->rekening->saldo ?? $n->saldo ?? 0, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($n->status == 'aktif')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-mintLight text-primary rounded-full text-[10px] font-black border border-primary/20">
                                        <span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-700 rounded-full text-[10px] font-black border border-rose-200">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-1.5">
                                    <a href="{{ route('operator.nasabah.edit', $n->id_nasabah) }}" title="Edit"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-mintLight hover:bg-primary hover:text-white text-primary rounded-full text-[11px] font-black transition-colors">
                                        <i class="fas fa-edit text-[10px]"></i> Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-users text-lg"></i></div>
                                <p class="text-sm font-bold text-primary">Tidak ada data nasabah</p>
                                <p class="text-xs text-slate-400 mt-1">Data nasabah akan muncul di sini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu mobile -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($nasabahs as $n)
                <div class="p-4 nasabah-card" data-status="{{ $n->status == 'aktif' ? 'aktif' : 'nonaktif' }}">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-11 h-11 bg-gradient-to-br from-mintLight to-emerald-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                                <span class="text-sm font-black text-primary uppercase">{{ substr($n->nama, 0, 2) }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $n->nama }}</p>
                                <p class="text-[10px] text-slate-500 font-mono truncate font-medium">{{ $n->rekening->no_rek ?? $n->no_rek ?? '-' }}</p>
                            </div>
                        </div>
                        @if($n->status == 'aktif')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-mintLight text-primary rounded-full text-[9px] font-black border border-primary/20 flex-shrink-0">
                                <span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 text-rose-700 rounded-full text-[9px] font-black border border-rose-200 flex-shrink-0">
                                <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span> Nonaktif
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-2 mb-3">
                        <div class="bg-slate-50 rounded-xl px-3 py-2">
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">NIS/NIP</p>
                            <p class="text-xs font-bold text-slate-700 truncate">{{ $n->user->username ?? $n->username ?? '-' }}</p>
                        </div>
                        <div class="bg-mintLight rounded-xl px-3 py-2">
                            <p class="text-[9px] font-bold text-primary uppercase tracking-wider mb-0.5">Saldo</p>
                            <p class="text-xs font-black text-primary truncate">Rp {{ number_format($n->rekening->saldo ?? $n->saldo ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <a href="{{ route('operator.nasabah.edit', $n->id_nasabah) }}"
                       class="w-full py-2 bg-mintLight hover:bg-primary hover:text-white text-primary rounded-full flex items-center justify-center gap-1.5 text-xs font-black transition-colors">
                        <i class="fas fa-edit text-[10px]"></i> Edit
                    </a>
                </div>
            @empty
                <div class="px-4 py-14 text-center">
                    <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-users text-lg"></i></div>
                    <p class="text-sm font-bold text-primary">Tidak ada data nasabah</p>
                    <p class="text-xs text-slate-400 mt-1">Data nasabah akan muncul di sini</p>
                </div>
            @endforelse
        </div>

        <!-- Hasil pencarian kosong -->
        <div id="noResult" class="hidden px-4 py-12 text-center">
            <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3 text-slate-400"><i class="fas fa-search text-lg"></i></div>
            <p class="text-sm font-bold text-slate-700">Data tidak ditemukan</p>
            <p class="text-xs text-slate-400 mt-1">Coba kata kunci atau status yang berbeda.</p>
        </div>

        <!-- Pagination -->
        <div class="p-4 lg:p-5 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-3">
            <p class="text-[11px] text-slate-500 font-semibold">
                Menampilkan {{ $nasabahs->firstItem() ?? 0 }}&ndash;{{ $nasabahs->lastItem() ?? 0 }} dari {{ $nasabahs->total() ?? 0 }} data
            </p>
            <div class="flex gap-1">{{ $nasabahs->links() }}</div>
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
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchNasabah');
        const statusSelect = document.getElementById('statusNasabah');
        const items = document.querySelectorAll('.nasabah-row, .nasabah-card');
        const noResult = document.getElementById('noResult');

        function filterNasabah() {
            const keyword = searchInput.value.toLowerCase().trim();
            const status = statusSelect.value;
            let tampil = 0;

            items.forEach(el => {
                const cocokSearch = el.textContent.toLowerCase().includes(keyword);
                const cocokStatus = !status || el.dataset.status === status;
                const show = cocokSearch && cocokStatus;
                el.style.display = show ? '' : 'none';
                if (show && el.classList.contains('nasabah-row')) tampil++;
            });

            if (noResult) noResult.classList.toggle('hidden', items.length === 0 || tampil > 0);
        }

        searchInput.addEventListener('input', filterNasabah);
        statusSelect.addEventListener('change', filterNasabah);
    });
</script>

</body>
</html>