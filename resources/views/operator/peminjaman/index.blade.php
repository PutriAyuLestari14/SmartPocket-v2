<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Peminjaman - Smart Pocket BMT SMKN 11 Bandung</title>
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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Riwayat Peminjaman</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Operator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Kelola data pengajuan dan angsuran pinjaman (Aktif &amp; Lunas).</p>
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

    <!-- Tombol input (mobile) -->
    <a href="{{ route('operator.peminjaman.create') }}"
       class="lg:hidden w-full bg-primary hover:bg-primaryDark text-white text-sm font-black py-3 px-4 rounded-full transition-colors flex items-center justify-center gap-2 shadow-md shadow-primary/30">
        <i class="fas fa-plus text-xs"></i> Input Peminjaman
    </a>

    <!-- Kartu ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
        <div class="col-span-2 lg:col-span-1 gradient-primary rounded-3xl p-4 text-white relative overflow-hidden hover-lift group">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
            <span class="relative w-9 h-9 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-sm"><i class="fas fa-wallet"></i></span>
            <p class="relative text-xs font-semibold text-emerald-100 mt-3">Total Pinjaman Aktif</p>
            <p class="relative text-base sm:text-lg font-black tracking-tight mt-0.5 break-all">Rp {{ number_format($totalAktif ?? 0, 0, ',', '.') }}</p>
            <p class="relative text-[10px] text-emerald-100 mt-0.5">Dari {{ $totalPeminjam ?? 0 }} peminjam</p>
        </div>

        <div class="rounded-3xl p-4 bg-sky-50 border border-sky-100">
            <span class="w-9 h-9 rounded-xl bg-white text-sky-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-calendar-check"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Total Jasa</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5 break-words">Rp {{ number_format($jasaAktif ?? 0, 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Jasa 1% dari peminjaman</p>
        </div>

        <div class="rounded-3xl p-4 bg-amber-50 border border-amber-100">
            <span class="w-9 h-9 rounded-xl bg-white text-amber-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-percent"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Total Provisi</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5 break-words">Rp {{ number_format($provisiAktif ?? 0, 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Provisi 1% di awal</p>
        </div>
    </div>

    <!-- Daftar peminjaman -->
    <div class="panel overflow-hidden">

        <div class="p-5 border-b border-slate-100">
            <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h3 class="text-sm font-black text-slate-900">Daftar Peminjaman</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pinjaman yang sedang berjalan (aktif) dan yang sudah lunas</p>
                </div>
                <a href="{{ route('operator.peminjaman.create') }}"
                   class="hidden lg:inline-flex bg-primary hover:bg-primaryDark text-white text-xs font-black py-2.5 px-5 rounded-full transition-colors items-center gap-2 shadow-md shadow-primary/30">
                    <i class="fas fa-plus text-[10px]"></i> Input Peminjaman
                </a>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-4">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" id="searchPeminjaman" placeholder="Cari nama peminjam..." class="field pl-9" autocomplete="off">
                </div>
                <select id="statusPeminjaman" class="field font-semibold cursor-pointer sm:w-auto sm:min-w-[160px]">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="lunas">Lunas</option>
                </select>
            </div>
        </div>

        <!-- Tabel desktop -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Peminjam</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Nominal Pinjaman</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Tenor</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($peminjamans as $peminjaman)
                        @php $sisaBulan = $peminjaman->sisa_cicilan ?? $peminjaman->tenor; @endphp
                        <tr class="hover:bg-mintLight/20 transition-colors peminjam-row" data-status="{{ $peminjaman->is_lunas ? 'lunas' : 'aktif' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-[10px] font-black text-primary">{{ strtoupper(substr($peminjaman->nasabah->nama ?? 'N', 0, 2)) }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900 truncate max-w-[180px]">{{ $peminjaman->nasabah->nama ?? 'N/A' }}</p>
                                        <p class="text-[10px] text-slate-500 font-medium capitalize">{{ $peminjaman->nasabah->kategori ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-black text-slate-900">Rp {{ number_format($peminjaman->jumlah_pinjaman, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-xs font-bold text-slate-600">{{ $peminjaman->tenor }} Bulan</td>
                            <td class="px-6 py-4">
                                @if($peminjaman->is_lunas)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-mintLight text-primary rounded-full text-[10px] font-black border border-primary/20">
                                        <i class="fas fa-check-circle text-[8px]"></i> LUNAS
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-sky-50 text-sky-700 rounded-full text-[10px] font-black border border-sky-200">
                                        <i class="fas fa-clock text-[8px]"></i> Sisa {{ $sisaBulan }} Bulan
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-1.5">
                                    <button type="button"
                                        onclick="openMutasiPinjaman({{ $peminjaman->id_pinjaman }}, {{ json_encode($peminjaman->nasabah->nama ?? '') }}, {{ json_encode($peminjaman->nasabah->no_rek ?? '') }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-mintLight hover:bg-primary hover:text-white text-primary rounded-full text-[11px] font-black transition-colors"
                                        title="Lihat Mutasi Peminjaman">
                                        <i class="fas fa-eye text-[10px]"></i> Mutasi
                                    </button>
                                    @if(!$peminjaman->is_lunas)
                                        <a href="{{ route('operator.pembayaran.create', ['id_pinjaman' => $peminjaman->id_pinjaman]) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-sky-50 hover:bg-sky-500 hover:text-white text-sky-600 rounded-full text-[11px] font-black transition-colors"
                                           title="Bayar Cicilan">
                                            <i class="fas fa-money-bill-wave text-[10px]"></i> Bayar
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-hand-holding-usd text-lg"></i></div>
                                <p class="text-sm font-bold text-primary">Belum ada pinjaman yang disetujui</p>
                                <p class="text-xs text-slate-400 mt-1">Data pinjaman akan muncul di sini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu mobile -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($peminjamans as $peminjaman)
                @php $sisaBulan = $peminjaman->sisa_cicilan ?? $peminjaman->tenor; @endphp
                <div class="p-4 peminjam-card" data-status="{{ $peminjaman->is_lunas ? 'lunas' : 'aktif' }}">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-sm font-black text-primary">{{ strtoupper(substr($peminjaman->nasabah->nama ?? 'N', 0, 2)) }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ $peminjaman->nasabah->nama ?? 'N/A' }}</p>
                            <p class="text-[10px] text-slate-500 font-medium capitalize">{{ $peminjaman->nasabah->kategori ?? '-' }} &middot; {{ $peminjaman->tenor }} Bulan</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 mb-3">
                        <div class="bg-slate-50 rounded-xl px-3 py-2">
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Pinjaman</p>
                            <p class="text-xs font-black text-slate-900 truncate">Rp {{ number_format($peminjaman->jumlah_pinjaman, 0, ',', '.') }}</p>
                        </div>
                        <div class="{{ $peminjaman->is_lunas ? 'bg-mintLight' : 'bg-sky-50' }} rounded-xl px-3 py-2">
                            <p class="text-[9px] font-bold {{ $peminjaman->is_lunas ? 'text-primary' : 'text-sky-600' }} uppercase tracking-wider mb-0.5">Status</p>
                            <p class="text-xs font-black {{ $peminjaman->is_lunas ? 'text-primary' : 'text-sky-700' }}">{{ $peminjaman->is_lunas ? 'LUNAS' : 'Sisa ' . $sisaBulan . ' Bulan' }}</p>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button type="button"
                            onclick="openMutasiPinjaman({{ $peminjaman->id_pinjaman }}, {{ json_encode($peminjaman->nasabah->nama ?? '') }}, {{ json_encode($peminjaman->nasabah->no_rek ?? '') }})"
                            class="flex-1 py-2 bg-mintLight hover:bg-primary hover:text-white text-primary rounded-full flex items-center justify-center gap-1.5 text-xs font-black transition-colors">
                            <i class="fas fa-eye text-[10px]"></i> Mutasi
                        </button>
                        @if(!$peminjaman->is_lunas)
                            <a href="{{ route('operator.pembayaran.create', ['id_pinjaman' => $peminjaman->id_pinjaman]) }}"
                               class="flex-1 py-2 bg-sky-50 hover:bg-sky-500 hover:text-white text-sky-600 rounded-full flex items-center justify-center gap-1.5 text-xs font-black transition-colors">
                                <i class="fas fa-money-bill-wave text-[10px]"></i> Bayar
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-14 text-center">
                    <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-hand-holding-usd text-lg"></i></div>
                    <p class="text-sm font-bold text-primary">Belum ada pinjaman yang disetujui</p>
                    <p class="text-xs text-slate-400 mt-1">Data pinjaman akan muncul di sini</p>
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
                Menampilkan {{ $peminjamans->firstItem() ?? 0 }}&ndash;{{ $peminjamans->lastItem() ?? 0 }} dari {{ $peminjamans->total() }} data
            </p>
            <div class="flex gap-1">{{ $peminjamans->links() }}</div>
        </div>
    </div>
</div>

<!-- ══ MODAL MUTASI PEMINJAMAN ══ -->
<div id="mutasiModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-primaryDark/60 backdrop-blur-sm backdrop-in" onclick="closeMutasiModal()"></div>

    <div class="relative w-full max-w-5xl max-h-[90vh] overflow-y-auto bg-white rounded-3xl shadow-2xl modal-in">

        <div class="sticky top-0 z-10 gradient-primary text-white px-5 lg:px-6 py-5 flex items-center justify-between rounded-t-3xl overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative flex items-center gap-4 min-w-0">
                <div class="w-11 h-11 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0"><i class="fas fa-receipt"></i></div>
                <div class="min-w-0">
                    <h3 class="text-base lg:text-lg font-black">Mutasi Peminjaman</h3>
                    <p class="text-xs text-emerald-100 mt-0.5 truncate" id="modalNamaNasabah">-</p>
                </div>
            </div>
            <button type="button" onclick="closeMutasiModal()" aria-label="Tutup"
                    class="relative w-9 h-9 rounded-xl bg-white/20 hover:bg-white/30 flex items-center justify-center transition-colors flex-shrink-0">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <div id="modalLoading" class="p-12 text-center">
            <div class="w-12 h-12 border-4 border-mintLight border-t-primary rounded-full animate-spin mx-auto mb-3"></div>
            <p class="text-sm text-slate-500 font-semibold">Memuat data mutasi peminjaman...</p>
        </div>

        <div id="modalContent" class="hidden p-4 lg:p-6">
            <div class="rounded-2xl border border-slate-200/70 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="px-3 py-3 text-left font-black text-slate-500 uppercase text-[10px] tracking-wider w-24">No. Rek</th>
                                <th class="px-3 py-3 text-left font-black text-slate-500 uppercase text-[10px] tracking-wider">Nama</th>
                                <th class="px-3 py-3 text-center font-black text-slate-500 uppercase text-[10px] tracking-wider w-24">Tanggal</th>
                                <th class="px-3 py-3 text-center font-black text-slate-500 uppercase text-[10px] tracking-wider w-28">Jenis</th>
                                <th class="px-3 py-3 text-center font-black text-slate-500 uppercase text-[10px] tracking-wider w-28">Petugas</th>
                                <th class="px-3 py-3 text-right font-black text-slate-500 uppercase text-[10px] tracking-wider w-28">Debet</th>
                                <th class="px-3 py-3 text-right font-black text-slate-500 uppercase text-[10px] tracking-wider w-28">Kredit</th>
                                <th class="px-3 py-3 text-right font-black text-slate-500 uppercase text-[10px] tracking-wider w-32">Saldo</th>
                            </tr>
                        </thead>
                        <tbody id="modalTableBody" class="divide-y divide-slate-100"></tbody>
                        <tfoot class="bg-mintLight border-t-2 border-primary">
                            <tr>
                                <th colspan="5" class="px-3 py-3 text-left font-black text-primary uppercase text-[10px] tracking-wider">Total</th>
                                <th class="px-3 py-3 text-right font-black text-primary text-[10px]" id="totalDebet">0</th>
                                <th class="px-3 py-3 text-right font-black text-primary text-[10px]" id="totalKredit">0</th>
                                <th class="px-3 py-3 text-right font-black text-primary text-[10px]" id="totalSaldo">0</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div id="modalEmptyState" class="hidden p-10 text-center">
                    <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-receipt text-lg"></i></div>
                    <p class="text-sm font-bold text-primary">Belum ada riwayat peminjaman</p>
                    <p class="text-xs text-slate-400 mt-1">Mutasi akan muncul setelah ada transaksi</p>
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


<script>
    const rp = (n) => new Intl.NumberFormat('id-ID').format(n || 0).replace(/\./g, ' ');
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    function openMutasiPinjaman(idPinjaman, namaNasabah, noRek) {
        const modal = document.getElementById('mutasiModal');
        const loading = document.getElementById('modalLoading');
        const content = document.getElementById('modalContent');
        const emptyState = document.getElementById('modalEmptyState');
        const tableBody = document.getElementById('modalTableBody');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        loading.classList.remove('hidden');
        content.classList.add('hidden');
        emptyState.classList.add('hidden');
        tableBody.innerHTML = '';
        ['totalDebet', 'totalKredit', 'totalSaldo'].forEach(id => document.getElementById(id).textContent = '0');
        document.getElementById('modalNamaNasabah').textContent = namaNasabah + (noRek ? ' - ' + noRek : '');

        fetch(`/operator/peminjaman/mutasi/${idPinjaman}`, { headers: { 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => {
                loading.classList.add('hidden');

                if (!data.success) {
                    content.classList.remove('hidden');
                    tableBody.innerHTML = `<tr><td colspan="8" class="px-4 py-6 text-center text-sm text-red-600">${esc(data.message || 'Data tidak ditemukan')}</td></tr>`;
                    return;
                }

                if (!data.transaksi || data.transaksi.length === 0) {
                    emptyState.classList.remove('hidden');
                    content.classList.remove('hidden');
                    return;
                }

                data.transaksi.forEach((t) => {
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-mintLight/20 transition-colors';

                    const badgeJenis = t.jenis === 'pencairan'
                        ? '<span class="inline-block px-2.5 py-1 bg-amber-50 text-amber-700 rounded-full text-[9px] font-black border border-amber-200">PENCAIRAN</span>'
                        : '<span class="inline-block px-2.5 py-1 bg-mintLight text-primary rounded-full text-[9px] font-black border border-primary/20">PEMBAYARAN</span>';

                    row.innerHTML = `
                        <td class="px-3 py-3 text-[10px] font-mono text-slate-600">${esc((data.nasabah && data.nasabah.no_rek) || '-')}</td>
                        <td class="px-3 py-3 text-[10px] font-semibold text-slate-900">${esc(namaNasabah.substring(0, 15))}</td>
                        <td class="px-3 py-3 text-[10px] text-center text-slate-600">${esc(t.tanggal)}</td>
                        <td class="px-3 py-3 text-center">${badgeJenis}</td>
                        <td class="px-3 py-3 text-center text-[10px] font-semibold text-slate-700 w-[130px] min-w-[130px]">
                            ${esc(t.petugas || '-')}
                        </td>
                        <td class="px-3 py-3 text-[10px] font-semibold text-right ${t.debit > 0 ? 'text-primary' : 'text-slate-400'}">${t.debit > 0 ? rp(t.debit) : '0'}</td>
                        <td class="px-3 py-3 text-[10px] font-semibold text-right ${t.kredit > 0 ? 'text-rose-600' : 'text-slate-400'}">${t.kredit > 0 ? rp(t.kredit) : '0'}</td>
                        <td class="px-3 py-3 text-[10px] font-black text-right text-slate-900 bg-slate-50">${rp(t.saldo)}</td>
                    `;
                    tableBody.appendChild(row);
                });

                document.getElementById('totalDebet').textContent = rp(data.total_debet);
                document.getElementById('totalKredit').textContent = rp(data.total_kredit);
                document.getElementById('totalSaldo').textContent = rp(data.saldo_akhir);
                content.classList.remove('hidden');
            })
            .catch(err => {
                console.error('Error fetching data:', err);
                loading.classList.add('hidden');
                content.classList.remove('hidden');
                tableBody.innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-sm text-red-600">Gagal memuat data. Silakan coba lagi.</td></tr>';
            });
    }

    function closeMutasiModal() {
        const modal = document.getElementById('mutasiModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMutasiModal(); });

    /* PENCARIAN + FILTER STATUS */
    (function () {
        const searchInput = document.getElementById('searchPeminjaman');
        const statusSelect = document.getElementById('statusPeminjaman');
        const items = document.querySelectorAll('.peminjam-row, .peminjam-card');
        const noResult = document.getElementById('noResult');

        function filter() {
            const keyword = searchInput.value.toLowerCase().trim();
            const status = statusSelect.value;
            let tampil = 0;
            items.forEach(el => {
                const show = el.textContent.toLowerCase().includes(keyword) && (!status || el.dataset.status === status);
                el.style.display = show ? '' : 'none';
                if (show && el.classList.contains('peminjam-row')) tampil++;
            });
            if (noResult) noResult.classList.toggle('hidden', items.length === 0 || tampil > 0);
        }

        searchInput.addEventListener('input', filter);
        statusSelect.addEventListener('change', filter);
    })();
</script>

</body>
</html>