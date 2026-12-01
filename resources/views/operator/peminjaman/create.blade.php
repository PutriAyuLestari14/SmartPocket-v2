<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Input Peminjaman Baru - Smart Pocket BMT SMKN 11 Bandung</title>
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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Input Peminjaman Baru</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Operator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Proses peminjaman langsung melalui teller BMT.</p>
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

    <a href="{{ route('operator.peminjaman.index') }}" class="inline-flex items-center gap-2 text-xs font-black text-primary hover:text-primaryDark transition-colors">
        <i class="fas fa-arrow-left text-[10px]"></i> Kembali ke Daftar Peminjaman
    </a>

    <!-- Pesan kesalahan validasi -->
    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-exclamation text-white text-xs"></i></div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-black text-red-700 mb-2">Data belum lengkap</p>
                    <ul class="list-disc list-inside text-xs text-red-700 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Info Saldo Kas BMT -->
    <div class="rounded-3xl p-4 lg:p-5 bg-mintLight/70 border border-green-200/70 flex items-center gap-4">
        <span class="w-12 h-12 gradient-soft rounded-2xl flex items-center justify-center shadow-lg shadow-primary/25 flex-shrink-0"><i class="fas fa-vault text-white text-lg"></i></span>
        <div class="flex-1 min-w-0">
            <p class="text-[10px] text-primaryDark font-black uppercase tracking-widest mb-0.5">Saldo Kas BMT Tersedia</p>
            <p class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight break-all" id="saldoKasDisplay">Rp {{ number_format($saldoKas ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Peringatan saldo kas (muncul otomatis lewat JavaScript) -->
    <div id="warningSaldo" class="hidden"></div>

    <!-- Form -->
    <form id="formPeminjaman" action="{{ route('operator.peminjaman.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

            <!-- ============ KOLOM KIRI ============ -->
            <div class="xl:col-span-8 space-y-5 min-w-0">

                <!-- Identitas Peminjam -->
                <div class="panel">
                    <div class="px-5 lg:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-user-circle text-white text-lg"></i></span>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Identitas Peminjam</h3>
                            <p class="text-[11px] text-slate-500">Cari dan pilih nasabah peminjam</p>
                        </div>
                    </div>

                    <div class="p-5 lg:p-6">
                        <!-- Pencarian -->
                        <div class="mb-4 relative">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Cari Nasabah</label>
                            <div class="flex gap-2">
                                <div class="flex-1 relative">
                                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                    <input type="text" id="searchNasabah" placeholder="Ketik nama atau no. rekening..."
                                           class="field pl-9" onkeyup="filterNasabah()" autocomplete="off">
                                </div>
                                <button type="button" onclick="filterNasabah()" class="px-5 py-2.5 bg-primary hover:bg-primaryDark text-white rounded-full text-sm font-bold transition-colors flex items-center gap-2 shadow-md shadow-primary/30" aria-label="Cari">
                                    <i class="fas fa-search text-xs"></i>
                                </button>
                            </div>

                            <!-- Dropdown hasil -->
                            <div id="dropdownNasabah" class="hidden absolute mt-2 w-full bg-white border border-slate-200 rounded-2xl shadow-xl max-h-56 overflow-y-auto z-30">
                                @foreach($nasabahs as $n)
                                    <div onclick="pilihNasabah({{ json_encode($n->id_nasabah) }}, {{ json_encode($n->nama) }}, {{ json_encode($n->rekening->no_rek ?? '-') }}, {{ json_encode($n->kategori) }}, {{ json_encode($n->rekening->saldo ?? 0) }})"
                                         class="nasabah-item px-4 py-3 hover:bg-mintLight cursor-pointer border-b border-slate-100 last:border-0 transition-colors">
                                        <p class="text-sm font-bold text-slate-900">{{ $n->nama }}</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">
                                            No. Rek: <span class="font-mono font-bold">{{ $n->rekening->no_rek ?? '-' }}</span> &middot; {{ ucfirst($n->kategori) }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                            @error('id_nasabah')
                                <p class="text-xs text-red-600 mt-1.5 font-bold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Data terpilih -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                                <input type="hidden" name="id_nasabah" id="id_nasabah">
                                <div class="px-4 py-3 bg-mintLight/70 border border-primary/20 rounded-xl min-h-[46px] flex items-center">
                                    <p id="displayNama" class="text-sm font-bold text-primary">-</p>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">No. Rekening</label>
                                <div class="px-4 py-3 bg-mintLight/70 border border-primary/20 rounded-xl min-h-[46px] flex items-center">
                                    <p id="displayNoRek" class="text-sm font-bold text-primary font-mono">-</p>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Saldo Saat Ini</label>
                                <div class="px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl min-h-[46px] flex items-center">
                                    <p id="displaySaldo" class="text-sm font-bold text-slate-700">Rp 0</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Peminjaman -->
                <div class="panel overflow-hidden">
                    <div class="px-5 lg:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-hand-holding-usd text-white text-lg"></i></span>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Detail Peminjaman</h3>
                            <p class="text-[11px] text-slate-500">Nominal, tenor, dan tanggal</p>
                        </div>
                    </div>

                    <div class="p-5 lg:p-6 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Nominal -->
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nominal Pinjaman <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-primary text-sm font-black">Rp</span>
                                    <input type="number" name="jumlah_pinjaman" id="nominal" value="{{ old('jumlah_pinjaman') }}" min="50000" step="10000" required
                                           class="field pl-12 text-right font-black text-slate-900">
                                </div>
                                <div class="flex flex-wrap gap-1.5 mt-2">
                                    <button type="button" onclick="setNominal(500000)"  class="px-3 py-1 rounded-full bg-mintLight/70 hover:bg-primary hover:text-white text-primary text-[10px] font-black transition-colors">500 rb</button>
                                    <button type="button" onclick="setNominal(1000000)" class="px-3 py-1 rounded-full bg-mintLight/70 hover:bg-primary hover:text-white text-primary text-[10px] font-black transition-colors">1 jt</button>
                                    <button type="button" onclick="setNominal(2000000)" class="px-3 py-1 rounded-full bg-mintLight/70 hover:bg-primary hover:text-white text-primary text-[10px] font-black transition-colors">2 jt</button>
                                    <button type="button" onclick="setNominal(5000000)" class="px-3 py-1 rounded-full bg-mintLight/70 hover:bg-primary hover:text-white text-primary text-[10px] font-black transition-colors">5 jt</button>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1"><i class="fas fa-info-circle text-primary"></i> Minimal Rp 50.000</p>
                                @error('jumlah_pinjaman')
                                    <p class="text-xs text-red-600 mt-1.5 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tenor -->
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tenor <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="number" name="tenor" id="tenor" value="{{ old('tenor') }}" min="1" max="24" required placeholder="Contoh: 10"
                                           class="field pr-20 font-bold">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-500 font-bold">Bulan</span>
                                </div>
                                <div class="flex flex-wrap gap-1.5 mt-2">
                                    <button type="button" onclick="setTenor(6)"  class="px-3 py-1 rounded-full bg-mintLight/70 hover:bg-primary hover:text-white text-primary text-[10px] font-black transition-colors">6 bln</button>
                                    <button type="button" onclick="setTenor(10)" class="px-3 py-1 rounded-full bg-mintLight/70 hover:bg-primary hover:text-white text-primary text-[10px] font-black transition-colors">10 bln</button>
                                    <button type="button" onclick="setTenor(12)" class="px-3 py-1 rounded-full bg-mintLight/70 hover:bg-primary hover:text-white text-primary text-[10px] font-black transition-colors">12 bln</button>
                                    <button type="button" onclick="setTenor(24)" class="px-3 py-1 rounded-full bg-mintLight/70 hover:bg-primary hover:text-white text-primary text-[10px] font-black transition-colors">24 bln</button>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1"><i class="fas fa-info-circle text-primary"></i> Maksimal 24 bulan</p>
                                @error('tenor')
                                    <p class="text-xs text-red-600 mt-1.5 font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Tanggal Pinjam -->
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tanggal Pinjam <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_ajuan" id="tanggalPinjam" value="{{ old('tanggal_ajuan', date('Y-m-d')) }}" required class="field font-semibold">
                                @error('tanggal_ajuan')
                                    <p class="text-xs text-red-600 mt-1.5 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Jatuh Tempo -->
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tanggal Jatuh Tempo <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_jatuh_tempo" id="tanggalJatuhTempo" value="{{ old('tanggal_jatuh_tempo') }}" required class="field font-semibold">
                                <p class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1"><i class="fas fa-wand-magic-sparkles text-primary"></i> Terisi otomatis dari tanggal pinjam + tenor</p>
                                @error('tanggal_jatuh_tempo')
                                    <p class="text-xs text-red-600 mt-1.5 font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Keterangan <span class="text-slate-400 font-bold normal-case tracking-normal">(Opsional)</span></label>
                            <textarea name="keterangan" rows="3" placeholder="Contoh: Peminjaman untuk kebutuhan rumah tangga..." class="field resize-none">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ KOLOM KANAN: RINGKASAN ============ -->
            <div class="xl:col-span-4 min-w-0">
                <div class="gradient-primary rounded-3xl p-5 lg:p-6 text-white relative overflow-hidden xl:sticky xl:top-6">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                    <div class="absolute -bottom-16 -left-10 w-48 h-48 bg-white/5 rounded-full"></div>

                    <div class="relative z-10">
                        <h3 class="text-sm font-black mb-5 flex items-center gap-2"><i class="fas fa-receipt text-accent"></i> Ringkasan Peminjaman</h3>

                        <div class="space-y-3 mb-5 text-sm">
                            <div class="flex justify-between items-center pb-3 border-b border-white/10 gap-3">
                                <span class="text-xs text-emerald-100 font-medium flex-shrink-0">Peminjam</span>
                                <span id="summaryNama" class="text-xs font-black text-white text-right max-w-[150px] truncate">-</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b border-white/10 gap-3">
                                <span class="text-xs text-emerald-100 font-medium flex-shrink-0">No. Rekening</span>
                                <span id="summaryRek" class="text-xs font-black text-white font-mono">-</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b border-white/10 gap-3">
                                <span class="text-xs text-emerald-100 font-medium flex-shrink-0">Nominal</span>
                                <span id="summaryNominal" class="text-sm font-black text-white">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b border-white/10 gap-3">
                                <span class="text-xs text-emerald-100 font-medium flex-shrink-0">Tenor</span>
                                <span id="summaryTenor" class="text-xs font-black text-white">0 Bulan</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b border-white/10 gap-3">
                                <span class="text-xs text-emerald-100 font-medium flex-shrink-0">Provisi</span>
                                <span id="summaryProvisi" class="text-xs font-black text-white">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b border-white/10 gap-3">
                                <span class="text-xs text-emerald-100 font-medium flex-shrink-0">Jasa / Bulan</span>
                                <span id="summaryJasa" class="text-xs font-black text-white">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center bg-white/10 border border-white/10 rounded-2xl px-3 py-2.5 gap-3">
                                <span class="text-xs text-emerald-50 font-bold flex-shrink-0">Angsuran / Bulan</span>
                                <span id="summaryAngsuran" class="text-sm font-black text-accent">Rp 0</span>
                            </div>
                        </div>

                        <div class="p-3 bg-white/10 rounded-2xl mb-4 flex gap-2">
                            <i class="fas fa-info-circle text-accent text-xs mt-0.5"></i>
                            <p class="text-[10px] text-emerald-50 leading-relaxed">Peminjaman yang diproses melalui teller langsung tercatat sebagai peminjaman yang disetujui.</p>
                        </div>

                        <button type="button" onclick="openModal()" class="w-full py-3 bg-white text-primaryDark hover:bg-mintLight rounded-full font-black transition-colors flex items-center justify-center gap-2 text-sm shadow-lg mb-2">
                            <i class="fas fa-save text-xs"></i> Simpan Peminjaman
                        </button>
                        <a href="{{ route('operator.peminjaman.index') }}" class="w-full py-2.5 border border-white/25 text-white/90 rounded-full font-bold hover:bg-white/10 transition-colors text-sm text-center block">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- ═══ MODAL KONFIRMASI PEMINJAMAN ═══ -->
<div id="confirmModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-primaryDark/60 backdrop-blur-sm backdrop-in" onclick="closeModal()"></div>

    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden modal-in">
        <div class="gradient-primary px-6 py-6 text-white relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0"><i class="fas fa-hand-holding-usd text-lg"></i></div>
                <div>
                    <h3 class="text-base font-black">Konfirmasi Peminjaman</h3>
                    <p class="text-xs text-emerald-100 mt-0.5">Pastikan data sudah benar sebelum disimpan</p>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-3 max-h-[60vh] overflow-y-auto">
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold flex-shrink-0">Peminjam</span><span id="modalNama" class="text-sm font-black text-slate-900 text-right truncate">-</span></div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold flex-shrink-0">No. Rekening</span><span id="modalRek" class="text-sm font-black text-primary font-mono text-right">-</span></div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold flex-shrink-0">Nominal Pinjaman</span><span id="modalNominal" class="text-base font-black text-primary">Rp 0</span></div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold flex-shrink-0">Tenor</span><span id="modalTenor" class="text-sm font-black text-slate-900">-</span></div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold flex-shrink-0">Tanggal Pinjam</span><span id="modalTanggal" class="text-sm font-black text-slate-900 text-right">-</span></div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold flex-shrink-0">Jatuh Tempo</span><span id="modalJatuhTempo" class="text-sm font-black text-slate-900 text-right">-</span></div>
            <div class="flex justify-between items-center bg-mintLight rounded-2xl px-4 py-3 border border-primary/20 gap-3"><span class="text-xs text-primary font-black flex-shrink-0">Angsuran / Bulan</span><span id="modalAngsuran" class="text-base font-black text-primary">Rp 0</span></div>
        </div>

        <div class="p-6 pt-0 flex gap-3">
            <button type="button" onclick="closeModal()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full font-bold text-sm transition-colors">Batal</button>
            <button type="button" onclick="submitForm()" class="flex-1 py-3 bg-primary hover:bg-primaryDark text-white rounded-full font-black text-sm transition-colors flex items-center justify-center gap-2 shadow-md shadow-primary/30">
                <i class="fas fa-check text-xs"></i> Ya, Simpan
            </button>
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
    let currentSaldo = 0;

    // Ambil nilai saldo kas dari PHP
    const saldoKas = {{ $saldoKas ?? 0 }};

    /* SEARCH NASABAH */
    function filterNasabah() {
        const searchValue = document.getElementById('searchNasabah').value.toLowerCase().trim();
        const dropdown = document.getElementById('dropdownNasabah');
        const items = dropdown.querySelectorAll('.nasabah-item');
        let adaHasil = false;

        items.forEach(function (item) {
            const text = item.textContent.toLowerCase();
            if (searchValue === '' || text.includes(searchValue)) {
                item.style.display = 'block';
                if (searchValue !== '') adaHasil = true;
            } else {
                item.style.display = 'none';
            }
        });

        if (searchValue !== '' && adaHasil) {
            dropdown.classList.remove('hidden');
        } else {
            dropdown.classList.add('hidden');
        }
    }

    /* PILIH NASABAH */
    function pilihNasabah(id, nama, norek, kategori, saldo) {
        document.getElementById('id_nasabah').value = id;
        document.getElementById('displayNama').textContent = nama;
        document.getElementById('displayNoRek').textContent = norek;
        document.getElementById('displaySaldo').textContent = 'Rp ' + Number(saldo).toLocaleString('id-ID');
        document.getElementById('searchNasabah').value = nama;
        document.getElementById('dropdownNasabah').classList.add('hidden');

        currentSaldo = Number(saldo) || 0;

        document.getElementById('summaryNama').textContent = nama;
        document.getElementById('summaryRek').textContent = norek;

        updateSummary();
    }

    /* HITUNG SIMULASI */
    function updateSummary() {
        const nominal = Number(document.getElementById('nominal').value) || 0;
        const tenor = Number(document.getElementById('tenor').value) || 0;

        const provisi = nominal * 0.01;
        const jasaPerBulan = nominal * 0.01;
        const pokokPerBulan = tenor > 0 ? nominal / tenor : 0;
        const angsuran = pokokPerBulan + jasaPerBulan;

        document.getElementById('summaryNominal').textContent = 'Rp ' + nominal.toLocaleString('id-ID');
        document.getElementById('summaryTenor').textContent = tenor + ' Bulan';
        document.getElementById('summaryProvisi').textContent = 'Rp ' + Math.round(provisi).toLocaleString('id-ID');
        document.getElementById('summaryJasa').textContent = 'Rp ' + Math.round(jasaPerBulan).toLocaleString('id-ID');
        document.getElementById('summaryAngsuran').textContent = 'Rp ' + Math.round(angsuran).toLocaleString('id-ID');
    }

    /* HITUNG JATUH TEMPO */
    function calculateJatuhTempo() {
        const tanggalPinjam = document.getElementById('tanggalPinjam').value;
        const tenor = Number(document.getElementById('tenor').value) || 0;

        if (!tanggalPinjam || tenor <= 0) return;

        const tanggal = new Date(tanggalPinjam);
        tanggal.setMonth(tanggal.getMonth() + tenor);

        const year = tanggal.getFullYear();
        const month = String(tanggal.getMonth() + 1).padStart(2, '0');
        const day = String(tanggal.getDate()).padStart(2, '0');

        document.getElementById('tanggalJatuhTempo').value = `${year}-${month}-${day}`;
    }

    /* Helper format rupiah untuk JS */
    function formatRupiah(angka) {
        return Number(angka).toLocaleString('id-ID');
    }

    /* Validasi real-time saldo kas */
    document.getElementById('nominal').addEventListener('input', function () {
        const jumlah = parseInt(this.value) || 0;
        const warningBox = document.getElementById('warningSaldo');

        if (jumlah > saldoKas) {
            warningBox.classList.remove('hidden');
            warningBox.innerHTML = `
                <div class="p-4 bg-red-50 border-2 border-red-300 rounded-2xl">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-white text-lg"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-black text-red-700">
                                ⚠️ PERINGATAN: Jumlah pinjaman melebihi saldo kas!
                            </p>
                            <div class="mt-2 grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                                <div class="bg-white rounded-xl px-3 py-2">
                                    <p class="text-red-500 font-bold">Saldo Kas</p>
                                    <p class="font-black text-red-700">Rp ${formatRupiah(saldoKas)}</p>
                                </div>
                                <div class="bg-white rounded-xl px-3 py-2">
                                    <p class="text-red-500 font-bold">Pinjaman</p>
                                    <p class="font-black text-red-700">Rp ${formatRupiah(jumlah)}</p>
                                </div>
                                <div class="bg-red-100 rounded-xl px-3 py-2">
                                    <p class="text-red-600 font-bold">Kekurangan</p>
                                    <p class="font-black text-red-800">Rp ${formatRupiah(jumlah - saldoKas)}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            warningBox.classList.add('hidden');
        }
    });

    /* EVENT */
    document.getElementById('nominal').addEventListener('input', updateSummary);
    document.getElementById('tenor').addEventListener('change', function () {
        updateSummary();
        calculateJatuhTempo();
    });
    document.getElementById('tanggalPinjam').addEventListener('change', calculateJatuhTempo);

    /* PILIHAN CEPAT NOMINAL & TENOR */
    function setNominal(nilai) {
        const el = document.getElementById('nominal');
        el.value = nilai;
        el.dispatchEvent(new Event('input'));
    }

    function setTenor(bulan) {
        const el = document.getElementById('tenor');
        el.value = bulan;
        el.dispatchEvent(new Event('change'));
    }

    /* TUTUP DROPDOWN */
    document.addEventListener('click', function (event) {
        const searchBox = document.getElementById('searchNasabah');
        const dropdown = document.getElementById('dropdownNasabah');
        if (searchBox && dropdown && !searchBox.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });

    /* ═══ MODAL HANDLER ═══ */
    function openModal() {
        const idNasabah = document.getElementById('id_nasabah').value;
        const nama = document.getElementById('displayNama').textContent;
        const norek = document.getElementById('displayNoRek').textContent;
        const nominal = Number(document.getElementById('nominal').value) || 0;
        const tenor = Number(document.getElementById('tenor').value) || 0;
        const tglPinjam = document.getElementById('tanggalPinjam').value;
        const tglJatuhTempo = document.getElementById('tanggalJatuhTempo').value;

        if (!idNasabah) { alert('Silakan pilih nasabah terlebih dahulu!'); return; }
        if (nominal < 50000) { alert('Nominal pinjaman minimal Rp 50.000!'); return; }
        if (tenor < 1 || tenor > 24) { alert('Tenor harus antara 1-24 bulan!'); return; }
        if (!tglPinjam) { alert('Tanggal pinjam wajib diisi!'); return; }
        if (!tglJatuhTempo) { alert('Tanggal jatuh tempo wajib diisi!'); return; }

        // Validasi saldo kas di modal sebelum submit
        if (nominal > saldoKas) {
            alert(`⚠️ PERINGATAN!\n\nJumlah pinjaman (Rp ${formatRupiah(nominal)}) melebihi saldo kas BMT yang tersedia (Rp ${formatRupiah(saldoKas)}).\n\nKekurangan: Rp ${formatRupiah(nominal - saldoKas)}\n\nMohon hubungi admin untuk menambah saldo kas.`);
            return; // Hentikan proses, jangan buka modal
        }

        const formatTanggal = (tgl) => {
            if (!tgl) return '-';
            return new Date(tgl).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        };

        const angsuran = tenor > 0 ? Math.round(nominal / tenor) : 0;

        document.getElementById('modalNama').textContent = nama;
        document.getElementById('modalRek').textContent = norek;
        document.getElementById('modalNominal').textContent = 'Rp ' + nominal.toLocaleString('id-ID');
        document.getElementById('modalTenor').textContent = tenor + ' Bulan';
        document.getElementById('modalTanggal').textContent = formatTanggal(tglPinjam);
        document.getElementById('modalJatuhTempo').textContent = formatTanggal(tglJatuhTempo);
        document.getElementById('modalAngsuran').textContent = 'Rp ' + angsuran.toLocaleString('id-ID');

        const modal = document.getElementById('confirmModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('confirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function submitForm() {
        document.getElementById('formPeminjaman').submit();
    }

    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

    /* INIT */
    updateSummary();
    calculateJatuhTempo();
</script>

</body>
</html>