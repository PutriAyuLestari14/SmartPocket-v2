<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Input Pembayaran Cicilan - Smart Pocket BMT SMKN 11 Bandung</title>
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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Input Pembayaran Cicilan</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Operator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Proses pembayaran angsuran pinjaman untuk guru dan staf.</p>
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

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

        <!-- ============ KOLOM KIRI ============ -->
        <div class="xl:col-span-8 space-y-5 min-w-0">

            <!-- 1. Data Peminjam -->
            <div class="panel">
                <div class="px-5 lg:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-user-tie text-white text-lg"></i></span>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Data Peminjam</h3>
                        <p class="text-[11px] text-slate-500">Cari guru/staf yang akan melakukan pembayaran</p>
                    </div>
                </div>

                <div class="p-5 lg:p-6">
                    <!-- Pencarian real-time -->
                    <div class="mb-4 relative">
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Cari Nasabah</label>
                        <div class="flex gap-2">
                            <div class="flex-1 relative">
                                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                <input type="text" id="searchNama" placeholder="Ketik Nama atau No. Rekening..." class="field pl-9" autocomplete="off">
                            </div>
                            <button type="button" onclick="cariNasabah()" aria-label="Cari" class="px-5 py-2.5 bg-primary hover:bg-primaryDark text-white rounded-full text-sm font-bold transition-colors flex items-center gap-2 shadow-md shadow-primary/30">
                                <i class="fas fa-search text-xs"></i>
                            </button>
                        </div>

                        <!-- Dropdown hasil -->
                        <div id="dropdownNasabah" class="hidden absolute mt-2 w-full bg-white border border-slate-200 rounded-2xl shadow-xl max-h-56 overflow-y-auto z-30">
                            @foreach($nasabahs as $n)
                                <div onclick="pilihNasabah({{ json_encode($n->id_nasabah) }}, {{ json_encode($n->nama) }}, {{ json_encode($n->no_rek ?? '-') }}, {{ json_encode($n->kategori ?? '-') }}, {{ json_encode($n->status ?? '-') }}, {{ $n->id_nasabah }})"
                                     class="nasabah-item px-4 py-3 hover:bg-mintLight cursor-pointer border-b border-slate-100 last:border-0 transition-colors">
                                    <p class="text-sm font-bold text-slate-900 font-mono">No. Rek: {{ $n->no_rek ?? '-' }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Nama: {{ $n->nama }} &middot; NISN: {{ $n->user->username ?? '-' }}</p>
                                </div>
                            @endforeach
                        </div>
                        @error('id_nasabah') <p class="text-xs text-red-600 mt-1.5 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nasabah terpilih -->
                    @if($nasabah)
                        <div class="bg-mintLight/60 border border-primary/20 rounded-2xl p-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 gradient-soft rounded-full flex items-center justify-center flex-shrink-0 shadow-md shadow-primary/20">
                                    <span class="text-white font-black text-base uppercase">{{ substr($nasabah->nama, 0, 2) }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-base font-black text-slate-900 truncate">{{ $nasabah->nama }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">No. Rek: <span class="font-mono font-bold">{{ $nasabah->no_rek }}</span> &bull; {{ ucfirst($nasabah->kategori) }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-[9px] text-slate-500 uppercase font-black tracking-wider">Status</p>
                                    <span class="inline-block mt-0.5 px-2.5 py-1 {{ $nasabah->status == 'aktif' ? 'bg-primary text-white' : 'bg-rose-500 text-white' }} rounded-full text-[10px] font-black">{{ ucfirst($nasabah->status) }}</span>
                                </div>
                            </div>
                            <a href="{{ route('operator.pembayaran.create') }}" class="inline-flex items-center gap-1.5 mt-3 text-[11px] font-black text-primary hover:text-primaryDark transition-colors">
                                <i class="fas fa-rotate-left text-[10px]"></i> Ganti nasabah
                            </a>
                        </div>
                    @elseif(request('cari'))
                        <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl text-amber-800 text-sm flex items-center gap-2">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span class="font-semibold">Data nasabah tidak ditemukan.</span>
                        </div>
                    @else
                        <div class="p-4 bg-slate-50 border border-dashed border-slate-200 rounded-2xl text-center">
                            <p class="text-xs font-semibold text-slate-500"><i class="fas fa-circle-info text-primary mr-1"></i> Belum ada nasabah dipilih. Ketik nama atau no. rekening di atas.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 2. Detail Pembayaran -->
            @if($nasabah && $peminjamanAktif->isNotEmpty())
                <div class="panel overflow-hidden">
                    <div class="px-5 lg:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-file-invoice-dollar text-white text-lg"></i></span>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Detail Pembayaran Angsuran</h3>
                            <p class="text-[11px] text-slate-500">Isi data pembayaran dengan benar</p>
                        </div>
                    </div>

                    <form action="{{ route('operator.pembayaran.store') }}" method="POST" id="formPembayaran" class="p-5 lg:p-6">
                        @csrf

                        <!-- Pilih Pinjaman Aktif -->
                        <div class="mb-4">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Pinjaman Aktif</label>
                            <select name="id_pinjaman" id="selectPinjaman" class="field font-bold cursor-pointer" required>
                                <option value="">-- Pilih Pinjaman --</option>
                                @foreach($peminjamanAktif as $p)
                                    <option value="{{ $p->id_pinjaman }}"
                                        data-jumlah="{{ $p->jumlah_pinjaman }}"
                                        data-sisa="{{ $p->sisa_pinjaman }}"
                                        data-sisa-jasa="{{ $p->sisa_jasa }}"
                                        data-jasa-perbulan="{{ $p->jasa_per_bulan }}"
                                        data-tenor="{{ $p->tenor }}"
                                        data-next-cicilan="{{ $p->next_cicilan_ke }}"
                                        data-jasa-bulan='@json($p->jasa_bulan ?? [])'
                                        {{ $pinjamanTerpilih && $pinjamanTerpilih->id_pinjaman == $p->id_pinjaman ? 'selected' : '' }}>
                                        Pinjaman Rp {{ number_format($p->jumlah_pinjaman, 0, ',', '.') }} (Sisa Pokok: Rp {{ number_format($p->sisa_pinjaman, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Info tagihan bulan ini -->
                        <div id="infoTagihan" class="mb-4 p-4 bg-mintLight/60 rounded-2xl border border-primary/20 hidden">
                            <p class="text-[10px] font-black text-primary uppercase tracking-widest mb-3 flex items-center gap-2"><i class="fas fa-info-circle"></i> Info Tagihan Bulan Ini</p>
                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div class="bg-white/70 rounded-xl p-3">
                                    <span class="text-slate-500 text-[10px] font-semibold block mb-0.5">Pokok/bulan</span>
                                    <span class="font-black text-slate-900 text-sm" id="infoPokokPerBulan">Rp 0</span>
                                </div>
                                <div class="bg-white/70 rounded-xl p-3">
                                    <span class="text-slate-500 text-[10px] font-semibold block mb-0.5">Jasa/bulan (1%)</span>
                                    <span class="font-black text-slate-900 text-sm" id="infoJasaPerBulan">Rp 0</span>
                                </div>
                                <div class="col-span-2 bg-white rounded-xl p-3 border border-primary/20 flex justify-between items-center">
                                    <span class="text-slate-600 font-bold text-xs">Total (Pokok + Jasa)</span>
                                    <span class="font-black text-primary text-sm" id="infoTotalBulanIni">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Cicilan ke & tanggal -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Cicilan Ke-</label>
                                <input type="number" name="cicilan_ke" id="inputCicilanKe" min="1" value="1" class="field font-bold" required>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tanggal Bayar</label>
                                <input type="date" name="tanggal_pembayaran" id="tanggalPembayaran" value="{{ date('Y-m-d') }}" class="field font-bold" required>
                            </div>
                        </div>

                        <!-- Jenis pembayaran -->
                        <div class="mb-4">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Jenis Pembayaran</label>
                            <select name="jenis_pembayaran" id="selectJenis" class="field font-bold cursor-pointer" required>
                                <option value="pokok">Bayar Pokok Saja</option>
                                <option value="jasa">Bayar Jasa (1%) Saja</option>
                                <option value="keduanya">Bayar Pokok &amp; Jasa</option>
                            </select>
                            <p class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1"><i class="fas fa-magic text-primary"></i> Nominal akan otomatis terisi sesuai pilihan</p>
                        </div>

                        <!-- Nominal bayar -->
                        <div class="mb-4">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nominal Pembayaran</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-primary text-sm font-black">Rp</span>
                                <input type="number" name="jumlah" id="nominalBayar" value="0" class="field pl-12 py-3 text-right text-base font-black text-slate-900" required>
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1"><i class="fas fa-pen text-primary"></i> Bisa diubah manual jika ada uang lebih/kurang</p>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-5">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Keterangan <span class="text-slate-400 font-semibold normal-case tracking-normal">(Opsional)</span></label>
                            <input type="text" name="keterangan" placeholder="Contoh: Pembayaran via transfer..." class="field">
                        </div>

                        <!-- Tombol aksi -->
                        <div class="flex flex-col-reverse sm:flex-row gap-3">
                            <a href="{{ route('operator.peminjaman.index') }}" class="flex-1 px-4 py-3 bg-white border border-slate-200 text-slate-700 rounded-full font-bold hover:bg-slate-50 transition-colors text-sm text-center">Batal</a>
                            <button type="button" onclick="openModal()" class="flex-1 px-4 py-3 bg-primary hover:bg-primaryDark text-white rounded-full font-black transition-colors flex items-center justify-center gap-2 text-sm shadow-md shadow-primary/30">
                                <i class="fas fa-check-circle text-xs"></i> Proses Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            @elseif($nasabah)
                <div class="panel p-8 text-center">
                    <div class="w-14 h-14 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-check-circle text-2xl"></i></div>
                    <p class="text-slate-900 font-black">Nasabah ini tidak memiliki pinjaman aktif.</p>
                    <p class="text-xs text-slate-400 mt-1">Semua pinjaman sudah lunas atau belum ada pengajuan.</p>
                </div>
            @endif
        </div>

        <!-- ============ KOLOM KANAN ============ -->
        <div class="xl:col-span-4 space-y-5 min-w-0 xl:sticky xl:top-6">

            <!-- Info pinjaman terpilih -->
            <div class="panel p-5 lg:p-6">
                <h3 class="text-sm font-black text-slate-900 mb-5 flex items-center gap-2">
                    <span class="w-8 h-8 bg-mintLight rounded-xl flex items-center justify-center text-primary"><i class="fas fa-info-circle text-xs"></i></span>
                    Info Pinjaman Terpilih
                </h3>

                <div class="space-y-3" id="infoPinjaman">
                    <div class="flex justify-between items-center pb-3 border-b border-slate-100 gap-3">
                        <span class="text-xs text-slate-500 font-semibold">Total Pinjaman</span>
                        <span class="text-sm font-black text-slate-900" id="infoTotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-slate-100 gap-3">
                        <span class="text-xs text-slate-500 font-semibold">Sisa Pokok</span>
                        <span class="text-sm font-black text-slate-900" id="infoSisaPokok">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center gap-3">
                        <span class="text-xs text-slate-500 font-semibold">Sisa Jasa</span>
                        <span class="text-sm font-black text-amber-600" id="infoSisaJasa">Rp 0</span>
                    </div>
                </div>
            </div>

            <!-- Estimasi total sisa -->
            <div class="gradient-primary rounded-3xl p-5 lg:p-6 text-white relative overflow-hidden">
                <div class="absolute -top-12 -right-12 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-16 -left-10 w-48 h-48 bg-white/5 rounded-full"></div>
                <div class="relative z-10">
                    <p class="text-[10px] text-emerald-100 uppercase font-black tracking-widest mb-2">Estimasi Total Sisa</p>
                    <p class="text-3xl font-black text-white mb-2 break-all" id="estimasiSisa">Rp 0</p>
                    <p class="text-[10px] text-emerald-100 flex items-center gap-1.5"><i class="fas fa-sync-alt text-[8px]"></i> Akan terupdate saat nominal diisi</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══ MODAL KONFIRMASI PEMBAYARAN ═══ -->
<div id="confirmModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-primaryDark/60 backdrop-blur-sm backdrop-in" onclick="closeModal()"></div>

    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden modal-in">
        <div class="gradient-primary px-6 py-6 text-white relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0"><i class="fas fa-receipt text-lg"></i></div>
                <div>
                    <h3 class="text-base font-black">Konfirmasi Pembayaran</h3>
                    <p class="text-xs text-emerald-100 mt-0.5">Pastikan data sudah benar sebelum diproses</p>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-3 max-h-[60vh] overflow-y-auto">
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold">Nama Peminjam</span><span id="modalNama" class="text-sm font-black text-slate-900 text-right max-w-[180px] truncate">-</span></div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold">Cicilan Ke-</span><span id="modalCicilan" class="text-sm font-black text-slate-900">-</span></div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold">Tanggal Bayar</span><span id="modalTanggal" class="text-sm font-black text-slate-900">-</span></div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold">Jenis Pembayaran</span><span id="modalJenis" class="text-xs font-black text-primary px-2.5 py-1 bg-mintLight rounded-full">-</span></div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3"><span class="text-xs text-slate-500 font-semibold">Nominal Bayar</span><span id="modalNominal" class="text-base font-black text-primary">Rp 0</span></div>
            <div class="flex justify-between items-center bg-mintLight rounded-2xl px-4 py-3 border border-primary/20 gap-3"><span class="text-xs text-primary font-black">Estimasi Sisa Pinjaman</span><span id="modalSisa" class="text-base font-black text-primary">Rp 0</span></div>
        </div>

        <div class="p-6 pt-0 flex gap-3">
            <button type="button" onclick="closeModal()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full font-bold text-sm transition-colors">Batal</button>
            <button type="button" onclick="submitForm()" class="flex-1 py-3 bg-primary hover:bg-primaryDark text-white rounded-full font-black text-sm transition-colors flex items-center justify-center gap-2 shadow-md shadow-primary/30">
                <i class="fas fa-check text-xs"></i> Ya, Proses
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


<!-- ═══ SCRIPT UTAMA (LOGIKA TIDAK DIUBAH) ═══ -->
<script>
    const selectPinjaman = document.getElementById('selectPinjaman');
    const selectJenis = document.getElementById('selectJenis');
    const nominalBayar = document.getElementById('nominalBayar');

    const infoTotal = document.getElementById('infoTotal');
    const infoSisaPokok = document.getElementById('infoSisaPokok');
    const infoSisaJasa = document.getElementById('infoSisaJasa');
    const estimasiSisa = document.getElementById('estimasiSisa');

    const infoTagihan = document.getElementById('infoTagihan');
    const infoPokokPerBulan = document.getElementById('infoPokokPerBulan');
    const infoJasaPerBulan = document.getElementById('infoJasaPerBulan');
    const infoTotalBulanIni = document.getElementById('infoTotalBulanIni');

    let currentSisaPokok = 0;
    let currentSisaJasa = 0;
    let currentPokokPerBulan = 0;
    let currentJasaPerBulan = 0;

    const formatRupiah = (angka) => {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka || 0);
    };

    if (selectPinjaman) {
        selectPinjaman.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            if (this.value) {
                const total = parseInt(selectedOption.dataset.jumlah) || 0;
                currentSisaPokok = parseInt(selectedOption.dataset.sisa) || 0;
                currentSisaJasa = parseInt(selectedOption.dataset.sisaJasa) || 0;
                const tenor = parseInt(selectedOption.dataset.tenor) || 1;

                const nextCicilan = parseInt(selectedOption.dataset.nextCicilan) || 1;
                document.getElementById('inputCicilanKe').value = nextCicilan;

                currentJasaPerBulan = parseInt(selectedOption.dataset.jasaPerbulan) || (total * 0.01);
                currentPokokPerBulan = Math.ceil(total / tenor);

                infoTotal.textContent = formatRupiah(total);
                infoSisaPokok.textContent = formatRupiah(currentSisaPokok);
                infoSisaJasa.textContent = formatRupiah(currentSisaJasa);

                infoPokokPerBulan.textContent = formatRupiah(currentPokokPerBulan);
                infoJasaPerBulan.textContent = formatRupiah(currentJasaPerBulan);
                infoTotalBulanIni.textContent = formatRupiah(currentPokokPerBulan + currentJasaPerBulan);
                infoTagihan.classList.remove('hidden');

                updateNominalOtomatis();
                updateEstimasi();
            } else {
                infoTotal.textContent = 'Rp 0';
                infoSisaPokok.textContent = 'Rp 0';
                infoSisaJasa.textContent = 'Rp 0';
                estimasiSisa.textContent = 'Rp 0';
                infoTagihan.classList.add('hidden');
                nominalBayar.value = '';
                currentSisaPokok = 0;
                currentSisaJasa = 0;
                currentJasaPerBulan = 0;
                currentPokokPerBulan = 0;
            }
        });
    }

    if (selectJenis) {
        selectJenis.addEventListener('change', function () {
            updateNominalOtomatis();
            updateEstimasi();
        });
    }

    function updateNominalOtomatis() {
        if (!selectPinjaman || !selectPinjaman.value) return;

        const jenis = selectJenis.value;
        let nominal = 0;

        if (jenis === 'jasa') {
            nominal = currentJasaPerBulan;
        } else if (jenis === 'pokok') {
            nominal = currentPokokPerBulan;
        } else if (jenis === 'keduanya') {
            const selectedOption = selectPinjaman.options[selectPinjaman.selectedIndex];
            const tanggal = document.getElementById('tanggalPembayaran').value;
            let jasaSudahDibayar = false;

            if (tanggal && selectedOption.dataset.jasaBulan) {
                const jasaBulan = JSON.parse(selectedOption.dataset.jasaBulan);
                const bulanPembayaran = tanggal.substring(0, 7);
                jasaSudahDibayar = jasaBulan.includes(bulanPembayaran);
            }

            if (jasaSudahDibayar) {
                nominal = currentPokokPerBulan;
            } else {
                nominal = currentPokokPerBulan + currentJasaPerBulan;
            }
        }
        nominalBayar.value = nominal;
    }

    if (nominalBayar) {
        nominalBayar.addEventListener('input', updateEstimasi);
    }

    function updateEstimasi() {
        if (currentSisaPokok > 0 || currentSisaJasa > 0) {
            const bayar = parseInt(nominalBayar.value) || 0;
            const jenis = selectJenis.value;

            let sisaSetelahBayarPokok = currentSisaPokok;
            let sisaSetelahBayarJasa = currentSisaJasa;

            if (jenis === 'jasa') {
                sisaSetelahBayarJasa = Math.max(0, currentSisaJasa - bayar);
            } else if (jenis === 'pokok') {
                sisaSetelahBayarPokok = Math.max(0, currentSisaPokok - bayar);
            } else if (jenis === 'keduanya') {
                if (bayar <= currentSisaJasa) {
                    sisaSetelahBayarJasa = currentSisaJasa - bayar;
                } else {
                    sisaSetelahBayarJasa = 0;
                    sisaSetelahBayarPokok = Math.max(0, currentSisaPokok - (bayar - currentSisaJasa));
                }
            }

            const totalSisa = sisaSetelahBayarPokok + sisaSetelahBayarJasa;
            estimasiSisa.textContent = formatRupiah(totalSisa);

            if (bayar > (currentSisaPokok + currentSisaJasa)) {
                estimasiSisa.classList.add('text-red-200');
            } else {
                estimasiSisa.classList.remove('text-red-200');
            }
        }
    }

    if (selectPinjaman && selectPinjaman.value) {
        selectPinjaman.dispatchEvent(new Event('change'));
    }

    const tanggalPembayaran = document.getElementById('tanggalPembayaran');
    if (tanggalPembayaran) {
        tanggalPembayaran.addEventListener('change', function () {
            updateNominalOtomatis();
            updateEstimasi();
        });
    }

    // ═══ MODAL ═══
    function openModal() {
        if (!selectPinjaman || !selectPinjaman.value) {
            alert('Silakan pilih pinjaman terlebih dahulu!');
            return;
        }
        const nominal = parseInt(nominalBayar.value) || 0;
        if (nominal <= 0) {
            alert('Nominal pembayaran harus lebih dari 0!');
            return;
        }

        const nama = {!! json_encode($nasabah->nama ?? '-') !!};
        const cicilan = document.getElementById('inputCicilanKe').value;
        const tanggal = document.getElementById('tanggalPembayaran').value;
        const jenisText = selectJenis.options[selectJenis.selectedIndex].text;
        const sisaText = estimasiSisa.textContent;

        const tglFormat = new Date(tanggal).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });

        document.getElementById('modalNama').textContent = nama;
        document.getElementById('modalCicilan').textContent = 'Ke-' + cicilan;
        document.getElementById('modalTanggal').textContent = tglFormat;
        document.getElementById('modalJenis').textContent = jenisText;
        document.getElementById('modalNominal').textContent = formatRupiah(nominal);
        document.getElementById('modalSisa').textContent = sisaText;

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
        document.getElementById('formPembayaran').submit();
    }

    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
</script>

<!-- ═══ AUTO SEARCH NASABAH (REAL-TIME) ═══ -->
<script>
    // Karena pakai data dari $nasabahs, search real-time dilakukan lewat JS
    const searchNama = document.getElementById('searchNama');
    const dropdownNasabah = document.getElementById('dropdownNasabah');

    function filterNasabah() {
        const searchValue = searchNama.value.toLowerCase().trim();
        const items = dropdownNasabah.getElementsByClassName('nasabah-item');

        let hasVisible = false;
        for (let item of items) {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchValue)) {
                item.style.display = 'block';
                hasVisible = true;
            } else {
                item.style.display = 'none';
            }
        }

        if (searchValue.length > 0 && hasVisible) {
            dropdownNasabah.classList.remove('hidden');
        } else {
            dropdownNasabah.classList.add('hidden');
        }
    }

    function cariNasabah() {
        filterNasabah();
    }

    // Event listener saat mengetik
    searchNama.addEventListener('keyup', filterNasabah);

    // Tutup dropdown kalau klik di luar
    document.addEventListener('click', function (event) {
        if (searchNama && dropdownNasabah && !searchNama.contains(event.target) && !dropdownNasabah.contains(event.target)) {
            dropdownNasabah.classList.add('hidden');
        }
    });

    // Pilih nasabah
    function pilihNasabah(id, nama, noRek, kategori, status, nasabahId) {
        // Redirect ke halaman dengan parameter cari
        window.location.href = "{{ route('operator.pembayaran.create') }}?cari=" + encodeURIComponent(nama);
    }
</script>

</body>
</html>