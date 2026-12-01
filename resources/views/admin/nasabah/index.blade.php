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

        @keyframes modalIn { from { opacity: 0; transform: scale(.95) translateY(10px); } to { opacity: 1; transform: none; } }
        @keyframes backdropIn { from { opacity: 0; } to { opacity: 1; } }
        .modal-in { animation: modalIn .25s cubic-bezier(.4, 0, .2, 1); }
        .backdrop-in { animation: backdropIn .2s ease-out; }

    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Data Master Nasabah</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Administrator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Kelola dan pantau data seluruh nasabah BMT.</p>
            </div>

            <div class="hidden lg:flex items-center gap-2.5 flex-shrink-0">
                <div class="h-10 px-4 bg-white border border-slate-200 rounded-xl flex items-center gap-2 text-xs font-bold text-slate-600 shadow-sm">
                    <i class="far fa-calendar text-primary"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </header>



@php
    $itemHal    = collect($nasabahs->items());
    $nAktifHal  = $itemHal->where('status', 'aktif')->count();
    $saldoHal   = $itemHal->sum(fn($n) => $n->rekening->saldo ?? 0);
@endphp

<div class="space-y-5">

    <!-- Kartu ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
        <div class="rounded-3xl p-4 bg-mintLight/70 border border-green-200/70">
            <span class="w-9 h-9 rounded-xl bg-white text-primary flex items-center justify-center text-sm shadow-sm"><i class="fas fa-users"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Total Nasabah</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($nasabahs->total(), 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Seluruh data terdaftar</p>
        </div>

        <div class="rounded-3xl p-4 bg-lime-50 border border-lime-200/70">
            <span class="w-9 h-9 rounded-xl bg-white text-primaryLight flex items-center justify-center text-sm shadow-sm"><i class="fas fa-user-check"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Nasabah Aktif</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ $nAktifHal }} <span class="text-xs font-semibold text-slate-500">dari {{ $itemHal->count() }}</span></p>
            <p class="text-[10px] text-slate-500 mt-0.5">Pada halaman ini</p>
        </div>

        <div class="col-span-2 lg:col-span-1 gradient-primary rounded-3xl p-4 text-white relative overflow-hidden hover-lift group">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
            <span class="relative w-9 h-9 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-sm"><i class="fas fa-wallet"></i></span>
            <p class="relative text-xs font-semibold text-emerald-100 mt-3">Total Saldo</p>
            <p class="relative text-base sm:text-lg font-black tracking-tight mt-0.5 break-all">Rp {{ number_format($saldoHal, 0, ',', '.') }}</p>
            <p class="relative text-[10px] text-emerald-100 mt-0.5">Pada halaman ini</p>
        </div>
    </div>

    <!-- Daftar nasabah -->
    <div class="panel overflow-hidden">

        <div class="p-5 border-b border-slate-100">
            <div class="min-w-0">
                <h3 class="text-sm font-black text-slate-900">Daftar Nasabah</h3>
                <p class="text-xs text-slate-500 mt-0.5">Lihat mutasi, pindahkan saldo mengendap, atau tutup rekening</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-4">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" id="searchNasabah" placeholder="Cari nama, username, atau no. rekening..." class="field pl-9" autocomplete="off">
                </div>
                <select id="statusNasabah" class="field font-semibold cursor-pointer sm:w-auto sm:min-w-[160px]">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>

        <!-- Tabel desktop -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">No</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Nasabah</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">No. Rekening</th>
                        <th class="px-5 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-wider">Saldo</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Tgl Daftar</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($nasabahs as $index => $n)
                        <tr class="hover:bg-mintLight/20 transition-colors nasabah-row" data-status="{{ $n->status === 'aktif' ? 'aktif' : 'nonaktif' }}">
                            <td class="px-5 py-4 text-xs font-bold text-slate-400">{{ $loop->iteration }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-[10px] font-black text-primary">{{ strtoupper(substr($n->nama ?? 'N', 0, 2)) }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900 truncate max-w-[180px]">{{ $n->nama }}</p>
                                        <p class="text-[10px] text-slate-500 font-medium">{{ $n->user->username ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs font-bold text-primary font-mono">{{ $n->rekening->no_rek ?? '-' }}</td>
                            <td class="px-5 py-4 text-sm font-black text-slate-900 text-right whitespace-nowrap">Rp {{ number_format($n->rekening->saldo ?? 0, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 text-xs text-slate-600 max-w-[170px] truncate" title="{{ $n->alamat }}">{{ $n->alamat }}</td>
                            <td class="px-5 py-4 text-xs font-semibold text-slate-600 whitespace-nowrap">{{ \Carbon\Carbon::parse($n->tanggal_daftar)->format('d M Y') }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 {{ $n->status === 'aktif' ? 'bg-mintLight text-primary border-primary/20' : 'bg-rose-50 text-rose-700 border-rose-200' }} rounded-full text-[10px] font-black border">
                                    <span class="w-1.5 h-1.5 {{ $n->status === 'aktif' ? 'bg-primary' : 'bg-rose-500' }} rounded-full"></span>
                                    {{ ucfirst($n->status) }}
                                </span>
                            </td>
                            <!-- AKSI -->
                            <td class="px-5 py-4">
                                <div class="flex justify-center items-center gap-1.5">
                                    <button type="button"
                                        onclick="openMutasiNasabah({{ $n->id_nasabah }}, {{ json_encode($n->nama ?? '-') }}, {{ json_encode($n->rekening->no_rek ?? '-') }})"
                                        class="w-8 h-8 bg-mintLight hover:bg-primary hover:text-white text-primary rounded-xl flex items-center justify-center transition-colors"
                                        title="Lihat Mutasi Nasabah">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>

                                    <form action="{{ route('admin.nasabah.pindahkanSaldo', $n->id_nasabah) }}" method="POST" class="form-pindah-saldo">
                                        @csrf
                                        <button type="button" onclick="confirmPindahSaldo(this.closest('form'))" class="w-8 h-8 bg-amber-50 hover:bg-amber-500 hover:text-white text-amber-600 rounded-xl flex items-center justify-center transition-colors" title="Pindahkan Saldo">
                                            <i class="fas fa-wallet text-xs"></i>
                                        </button>
                                    </form>

                                    @if($n->status === 'aktif')
                                        <form action="{{ route('admin.nasabah.destroy', $n->id_nasabah) }}" method="POST" class="form-hapus-nasabah" data-nama="{{ $n->nama }}" data-rek="{{ $n->rekening->no_rek ?? '-' }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmHapusNasabah(this.closest('form'))" class="w-8 h-8 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 rounded-xl flex items-center justify-center transition-colors" title="Tutup Rekening">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-14 text-center">
                                <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-users text-lg"></i></div>
                                <p class="text-sm font-bold text-primary">Belum ada data nasabah</p>
                                <p class="text-xs text-slate-400 mt-1">Data nasabah akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu mobile -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($nasabahs as $index => $n)
                <div class="p-4 nasabah-card" data-status="{{ $n->status === 'aktif' ? 'aktif' : 'nonaktif' }}">
                    <div class="flex justify-between items-start gap-3 mb-3">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-sm font-black text-primary">{{ strtoupper(substr($n->nama ?? 'N', 0, 2)) }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $n->nama }}</p>
                                <p class="text-[10px] text-slate-500 font-mono truncate">{{ $n->rekening->no_rek ?? '-' }} &middot; {{ $n->user->username ?? '-' }}</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 {{ $n->status === 'aktif' ? 'bg-mintLight text-primary border-primary/20' : 'bg-rose-50 text-rose-700 border-rose-200' }} rounded-full text-[9px] font-black border flex-shrink-0">
                            {{ ucfirst($n->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 mb-3">
                        <div class="bg-mintLight rounded-xl px-3 py-2">
                            <p class="text-[9px] font-bold text-primary uppercase tracking-wider mb-0.5">Saldo</p>
                            <p class="text-xs font-black text-primary truncate">Rp {{ number_format($n->rekening->saldo ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl px-3 py-2">
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Tgl Daftar</p>
                            <p class="text-xs font-bold text-slate-700">{{ \Carbon\Carbon::parse($n->tanggal_daftar)->format('d M Y') }}</p>
                        </div>
                    </div>

                    @if($n->alamat)
                        <div class="bg-slate-50 rounded-xl px-3 py-2 mb-3">
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Alamat</p>
                            <p class="text-xs font-semibold text-slate-600 line-clamp-2">{{ $n->alamat }}</p>
                        </div>
                    @endif

                    <!-- Aksi mobile -->
                    <div class="flex gap-2">
                        <button type="button" onclick="openMutasiNasabah({{ $n->id_nasabah }}, {{ json_encode($n->nama ?? '-') }}, {{ json_encode($n->rekening->no_rek ?? '-') }})"
                            class="flex-1 py-2 bg-mintLight hover:bg-primary hover:text-white text-primary rounded-full flex items-center justify-center gap-1.5 text-[11px] font-black transition-colors">
                            <i class="fas fa-eye text-[10px]"></i> Mutasi
                        </button>

                        <form action="{{ route('admin.nasabah.pindahkanSaldo', $n->id_nasabah) }}" method="POST" class="form-pindah-saldo flex-1">
                            @csrf
                            <button type="button" onclick="confirmPindahSaldo(this.closest('form'))" class="w-full py-2 bg-amber-50 hover:bg-amber-500 hover:text-white text-amber-600 rounded-full flex items-center justify-center gap-1.5 text-[11px] font-black transition-colors" title="Pindahkan Saldo">
                                <i class="fas fa-wallet text-[10px]"></i> Saldo
                            </button>
                        </form>

                        @if($n->status === 'aktif')
                            <form action="{{ route('admin.nasabah.destroy', $n->id_nasabah) }}" method="POST" class="form-hapus-nasabah flex-1" data-nama="{{ $n->nama }}" data-rek="{{ $n->rekening->no_rek ?? '-' }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmHapusNasabah(this.closest('form'))" class="w-full py-2 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 rounded-full flex items-center justify-center gap-1.5 text-[11px] font-black transition-colors" title="Tutup Rekening">
                                    <i class="fas fa-trash text-[10px]"></i> Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-14 text-center">
                    <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-users text-lg"></i></div>
                    <p class="text-sm font-bold text-primary">Belum ada data nasabah</p>
                    <p class="text-xs text-slate-400 mt-1">Data nasabah akan muncul di sini.</p>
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
        @if($nasabahs->hasPages())
            <div class="p-4 lg:p-5 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-3">
                <p class="text-[11px] text-slate-500 font-semibold">
                    Menampilkan {{ $nasabahs->firstItem() ?? 0 }}&ndash;{{ $nasabahs->lastItem() ?? 0 }} dari {{ $nasabahs->total() }} data
                </p>
                <div>{{ $nasabahs->links() }}</div>
            </div>
        @endif
    </div>
</div>

<!-- ===================================================== -->
<!-- MODAL MUTASI NASABAH -->
<!-- ===================================================== -->
<div id="mutasiNasabahModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-primaryDark/60 backdrop-blur-sm backdrop-in" onclick="closeMutasiNasabah()"></div>

    <div class="relative w-full max-w-6xl max-h-[92vh] overflow-y-auto bg-white rounded-3xl shadow-2xl modal-in">

        <!-- Header -->
        <div class="sticky top-0 z-20 gradient-primary text-white px-5 lg:px-6 py-5 flex items-center justify-between rounded-t-3xl overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative flex items-center gap-4 min-w-0">
                <div class="w-11 h-11 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0"><i class="fas fa-receipt"></i></div>
                <div class="min-w-0">
                    <h3 class="text-base lg:text-lg font-black">Mutasi Nasabah</h3>
                    <p class="text-xs text-emerald-100 mt-0.5 truncate" id="modalNamaNasabah">-</p>
                </div>
            </div>
            <button type="button" onclick="closeMutasiNasabah()" aria-label="Tutup" class="relative w-9 h-9 rounded-xl bg-white/20 hover:bg-white/30 flex items-center justify-center transition-colors flex-shrink-0">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <!-- Filter bulan -->
        <div class="px-5 lg:px-6 pt-5">
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Periode Mutasi</p>
                        <h4 class="text-sm font-black text-slate-900">Saldo Harian &amp; Rata-rata Saldo</h4>
                        <p class="text-[10px] text-slate-500 mt-1">Setiap tanggal tetap ditampilkan meskipun tidak ada transaksi.</p>
                    </div>
                    <div class="w-full sm:w-52">
                        <label class="block text-[10px] font-bold text-slate-500 mb-1.5">Pilih Bulan</label>
                        <input type="month" id="periodeMutasi" value="{{ now()->format('Y-m') }}" class="field text-xs font-bold text-slate-700">
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading -->
        <div id="mutasiNasabahLoading" class="p-12 text-center">
            <div class="w-12 h-12 border-4 border-mintLight border-t-primary rounded-full animate-spin mx-auto mb-3"></div>
            <p class="text-sm text-slate-500 font-semibold">Memuat mutasi nasabah...</p>
        </div>

        <!-- Isi -->
        <div id="mutasiNasabahContent" class="hidden">
            <div class="p-5 lg:p-6 space-y-5">

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Saldo Awal Bulan</p>
                            <span class="w-8 h-8 bg-white rounded-xl flex items-center justify-center"><i class="fas fa-wallet text-slate-500 text-xs"></i></span>
                        </div>
                        <p id="saldoAwalBulan" class="text-lg font-black text-slate-900">Rp 0</p>
                    </div>

                    <div class="bg-mintLight border border-primary/20 rounded-2xl p-4">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-[10px] font-black text-primary uppercase tracking-wider">Saldo Akhir Bulan</p>
                            <span class="w-8 h-8 bg-white/70 rounded-xl flex items-center justify-center"><i class="fas fa-chart-line text-primary text-xs"></i></span>
                        </div>
                        <p id="saldoAkhirBulan" class="text-lg font-black text-primary">Rp 0</p>
                    </div>

                    <div class="gradient-vibrant rounded-2xl p-4 shadow-lg shadow-primary/10">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-[10px] font-black text-emerald-100 uppercase tracking-wider">Rata-rata Saldo</p>
                            <span class="w-8 h-8 bg-white/20 rounded-xl flex items-center justify-center"><i class="fas fa-calculator text-white text-xs"></i></span>
                        </div>
                        <p id="rataRataSaldo" class="text-lg font-black text-white">Rp 0</p>
                        <p class="text-[9px] text-emerald-100 mt-1">Dasar perhitungan bagi hasil</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200/70 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead class="bg-slate-50/80">
                                <tr>
                                    <th class="px-4 py-3 text-left font-black text-slate-500 uppercase text-[10px] tracking-wider">No. Rek</th>
                                    <th class="px-4 py-3 text-left font-black text-slate-500 uppercase text-[10px] tracking-wider">Nama</th>
                                    <th class="px-4 py-3 text-center font-black text-slate-500 uppercase text-[10px] tracking-wider">Tanggal</th>
                                    <th class="px-4 py-3 text-center font-black text-slate-500 uppercase text-[10px] tracking-wider">Jenis</th>
                                    <th class="px-4 py-3 text-right font-black text-slate-500 uppercase text-[10px] tracking-wider">Debet</th>
                                    <th class="px-4 py-3 text-right font-black text-slate-500 uppercase text-[10px] tracking-wider">Kredit</th>
                                    <th class="px-4 py-3 text-right font-black text-slate-500 uppercase text-[10px] tracking-wider">Saldo</th>
                                </tr>
                            </thead>
                            <tbody id="modalNasabahTableBody" class="divide-y divide-slate-100"></tbody>
                            <tfoot class="bg-mintLight border-t-2 border-primary">
                                <tr>
                                    <th colspan="4" class="px-4 py-3 text-left font-black text-primary uppercase text-[10px] tracking-wider">TOTAL</th>
                                    <th id="modalNasabahTotalDebet" class="px-4 py-3 text-right font-black text-primary text-[10px]">0</th>
                                    <th id="modalNasabahTotalKredit" class="px-4 py-3 text-right font-black text-primary text-[10px]">0</th>
                                    <th id="modalNasabahSaldoAkhir" class="px-4 py-3 text-right font-black text-primary text-[10px]">0</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div id="modalNasabahEmpty" class="hidden p-10 text-center">
                        <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-calendar-xmark text-lg"></i></div>
                        <p class="text-sm font-bold text-primary">Belum ada transaksi pada periode ini</p>
                        <p class="text-xs text-slate-400 mt-1">Saldo harian tetap akan dihitung dari saldo sebelumnya.</p>
                    </div>
                </div>

                <div class="bg-sky-50 border border-sky-100 rounded-2xl p-4 flex gap-3">
                    <span class="w-9 h-9 bg-sky-100 rounded-xl flex items-center justify-center flex-shrink-0 text-sky-600"><i class="fas fa-circle-info text-sm"></i></span>
                    <div>
                        <p class="text-xs font-black text-sky-800">Perhitungan Rata-rata Saldo</p>
                        <p class="text-[10px] text-sky-700 leading-relaxed mt-1">Rata-rata saldo dihitung dari seluruh saldo harian tanggal 1 sampai akhir bulan, termasuk tanggal yang tidak memiliki transaksi.</p>
                        <p class="text-[10px] font-bold text-sky-800 mt-1">Total saldo harian &divide; jumlah hari dalam bulan</p>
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


<script>
    const formatRupiah = (angka) => new Intl.NumberFormat('id-ID').format(Number(angka) || 0);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    let selectedNasabahId = null;

    function openMutasiNasabah(idNasabah, namaNasabah, noRek) {
        selectedNasabahId = idNasabah;

        const modal = document.getElementById('mutasiNasabahModal');
        const loading = document.getElementById('mutasiNasabahLoading');
        const content = document.getElementById('mutasiNasabahContent');
        const tableBody = document.getElementById('modalNasabahTableBody');
        const empty = document.getElementById('modalNasabahEmpty');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        loading.classList.remove('hidden');
        content.classList.add('hidden');
        empty.classList.add('hidden');
        tableBody.innerHTML = '';

        document.getElementById('modalNamaNasabah').textContent = namaNasabah + (noRek ? ' - ' + noRek : '');

        loadMutasiNasabah();
    }

    function loadMutasiNasabah() {
        if (!selectedNasabahId) return;

        const periode = document.getElementById('periodeMutasi').value;
        const loading = document.getElementById('mutasiNasabahLoading');
        const content = document.getElementById('mutasiNasabahContent');
        const tableBody = document.getElementById('modalNasabahTableBody');
        const empty = document.getElementById('modalNasabahEmpty');

        loading.classList.remove('hidden');
        content.classList.add('hidden');
        empty.classList.add('hidden');
        tableBody.innerHTML = '';

        const url = `/admin/nasabah/mutasi/${selectedNasabahId}?periode=${periode}`;

        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(response => {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.json();
            })
            .then(data => {
                loading.classList.add('hidden');

                if (!data.success) {
                    content.classList.remove('hidden');
                    tableBody.innerHTML = `<tr><td colspan="7" class="px-4 py-8 text-center text-sm text-red-600">${esc(data.message || 'Data tidak ditemukan')}</td></tr>`;
                    return;
                }

                // RINGKASAN
                document.getElementById('saldoAwalBulan').textContent = 'Rp ' + formatRupiah(data.saldo_awal_bulan);
                document.getElementById('saldoAkhirBulan').textContent = 'Rp ' + formatRupiah(data.saldo_akhir_bulan);
                document.getElementById('rataRataSaldo').textContent = 'Rp ' + formatRupiah(data.rata_rata_saldo);

                document.getElementById('modalNasabahTotalDebet').textContent = formatRupiah(data.total_debet).replace(/\./g, ' ');
                document.getElementById('modalNasabahTotalKredit').textContent = formatRupiah(data.total_kredit).replace(/\./g, ' ');
                document.getElementById('modalNasabahSaldoAkhir').textContent = formatRupiah(data.saldo_akhir_bulan).replace(/\./g, ' ');

                // TABEL
                if (!data.mutasi || data.mutasi.length === 0) {
                    empty.classList.remove('hidden');
                } else {
                    data.mutasi.forEach(t => {
                        const row = document.createElement('tr');
                        row.className = 'hover:bg-mintLight/20 transition-colors';

                        let badgeJenis = '';
                        if (t.jenis === 'setoran') {
                            badgeJenis = '<span class="inline-block px-2.5 py-1 bg-mintLight text-primary rounded-full text-[9px] font-black border border-primary/20">SETORAN</span>';
                        } else if (t.jenis === 'penarikan') {
                            badgeJenis = '<span class="inline-block px-2.5 py-1 bg-rose-50 text-rose-700 rounded-full text-[9px] font-black border border-rose-200">PENARIKAN</span>';
                        } else {
                            badgeJenis = '<span class="inline-block px-2.5 py-1 bg-slate-50 text-slate-500 rounded-full text-[9px] font-black border border-slate-200">-</span>';
                        }

                        row.innerHTML = `
                            <td class="px-4 py-3 text-[10px] font-mono text-slate-600">${esc(t.no_rek || '-')}</td>
                            <td class="px-4 py-3 text-[10px] font-semibold text-slate-900">${esc(t.nama || '-')}</td>
                            <td class="px-4 py-3 text-[10px] text-center text-slate-600 whitespace-nowrap">${esc(t.tanggal || '-')}</td>
                            <td class="px-4 py-3 text-center">${badgeJenis}</td>
                            <td class="px-4 py-3 text-[10px] font-semibold text-right ${Number(t.debit) > 0 ? 'text-rose-600' : 'text-slate-400'}">
                                ${Number(t.debit) > 0 ? formatRupiah(t.debit).replace(/\./g, ' ') : '0'}
                            </td>
                            <td class="px-4 py-3 text-[10px] font-semibold text-right ${Number(t.kredit) > 0 ? 'text-primary' : 'text-slate-400'}">
                                ${Number(t.kredit) > 0 ? formatRupiah(t.kredit).replace(/\./g, ' ') : '0'}
                            </td>
                            <td class="px-4 py-3 text-[10px] font-black text-right text-slate-900 bg-slate-50">
                                ${formatRupiah(t.saldo).replace(/\./g, ' ')}
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                }

                content.classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error mengambil mutasi nasabah:', error);
                loading.classList.add('hidden');
                content.classList.remove('hidden');
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center">
                            <div class="text-red-600 text-sm font-bold">Gagal memuat data mutasi.</div>
                            <p class="text-xs text-slate-400 mt-1">${esc(error.message)}</p>
                        </td>
                    </tr>
                `;
            });
    }

    function closeMutasiNasabah() {
        const modal = document.getElementById('mutasiNasabahModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        selectedNasabahId = null;
    }

    document.getElementById('periodeMutasi').addEventListener('change', function () {
        if (selectedNasabahId) loadMutasiNasabah();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeMutasiNasabah();
    });

    /* PENCARIAN + FILTER STATUS */
    (function () {
        const searchInput = document.getElementById('searchNasabah');
        const statusSelect = document.getElementById('statusNasabah');
        const items = document.querySelectorAll('.nasabah-row, .nasabah-card');
        const noResult = document.getElementById('noResult');

        function filter() {
            const keyword = searchInput.value.toLowerCase().trim();
            const status = statusSelect.value;
            let tampil = 0;
            items.forEach(el => {
                const show = el.textContent.toLowerCase().includes(keyword) && (!status || el.dataset.status === status);
                el.style.display = show ? '' : 'none';
                if (show && el.classList.contains('nasabah-row')) tampil++;
            });
            noResult.classList.toggle('hidden', items.length === 0 || tampil > 0);
        }

        searchInput.addEventListener('input', filter);
        statusSelect.addEventListener('change', filter);
    })();

    /* ===================================================== */
    /* POP-UP KONFIRMASI (SWEETALERT)                        */
    /* ===================================================== */

    function confirmPindahSaldo(form) {
        Swal.fire({
            title: 'Pindahkan Saldo?',
            text: "Sisa saldo mengendap akan dipindahkan ke Pendapatan Usaha.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#15803d',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-check mr-1"></i> Ya, Pindahkan!',
            cancelButtonText: 'Batal',
            customClass: {
                    popup: 'rounded-3xl',
                    title: 'text-lg font-black text-slate-900',
                    htmlContainer: 'text-sm font-semibold text-slate-600',
                    confirmButton: 'rounded-full px-5 py-2.5 font-bold text-sm',
                    cancelButton: 'rounded-full px-5 py-2.5 font-bold text-sm'
                }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    function confirmHapusNasabah(form) {
        const nama = form.getAttribute('data-nama');
        const rek = form.getAttribute('data-rek');

        Swal.fire({
            title: 'Tutup Rekening?',
            html: `Apakah Anda yakin ingin menghapus nasabah <b>${esc(nama)}</b> (${esc(rek)})?<br><br><span class="text-red-500 font-bold text-xs">Data yang dihapus tidak dapat dikembalikan!</span>`,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-trash mr-1"></i> Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                    popup: 'rounded-3xl',
                    title: 'text-lg font-black text-slate-900',
                    htmlContainer: 'text-sm font-semibold text-slate-600',
                    confirmButton: 'rounded-full px-5 py-2.5 font-bold text-sm',
                    cancelButton: 'rounded-full px-5 py-2.5 font-bold text-sm'
                }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>

<!-- POPUP NOTIFIKASI DARI LARAVEL (SWEETALERT) -->
@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: @json(session('error')),
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Tutup',
            customClass: { popup: 'rounded-3xl', title: 'text-lg font-black text-slate-900', htmlContainer: 'text-sm font-semibold text-slate-600', confirmButton: 'rounded-full px-5 py-2.5 font-bold text-sm' }
        });
    </script>
@endif

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#15803d',
            confirmButtonText: 'Tutup',
            customClass: { popup: 'rounded-3xl', title: 'text-lg font-black text-slate-900', htmlContainer: 'text-sm font-semibold text-slate-600', confirmButton: 'rounded-full px-5 py-2.5 font-bold text-sm' }
        });
    </script>
@endif

</body>
</html>