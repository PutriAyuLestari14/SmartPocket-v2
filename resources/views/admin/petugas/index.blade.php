<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Teller - Smart Pocket BMT SMKN 11 Bandung</title>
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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Data Master Teller</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Administrator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Kelola akun dan data petugas teller Bank Mini.</p>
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
    $itemHal   = collect($petugas->items());
    $nAktifHal = $itemHal->where('status', 'aktif')->count();
    $nOffHal   = $itemHal->count() - $nAktifHal;
@endphp

<div class="space-y-5">

    <!-- Kesalahan validasi -->
    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-exclamation text-white text-xs"></i></div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-black text-red-700 mb-2">Periksa kembali data yang dimasukkan:</p>
                    <ul class="list-disc list-inside text-xs text-red-700 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Kartu ringkasan -->
    <div class="grid grid-cols-3 gap-3 sm:gap-4">
        <div class="rounded-3xl p-4 bg-mintLight/70 border border-green-200/70">
            <span class="w-9 h-9 rounded-xl bg-white text-primary flex items-center justify-center text-sm shadow-sm"><i class="fas fa-user-tie"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Total Teller</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ number_format($petugas->total(), 0, ',', '.') }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Seluruh akun teller</p>
        </div>
        <div class="rounded-3xl p-4 bg-lime-50 border border-lime-200/70">
            <span class="w-9 h-9 rounded-xl bg-white text-primaryLight flex items-center justify-center text-sm shadow-sm"><i class="fas fa-user-check"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Aktif</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ $nAktifHal }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Pada halaman ini</p>
        </div>
        <div class="rounded-3xl p-4 bg-rose-50 border border-rose-100">
            <span class="w-9 h-9 rounded-xl bg-white text-rose-500 flex items-center justify-center text-sm shadow-sm"><i class="fas fa-user-slash"></i></span>
            <p class="text-xs font-semibold text-slate-600 mt-3">Nonaktif</p>
            <p class="text-base sm:text-lg font-black text-slate-900 tracking-tight mt-0.5">{{ $nOffHal }}</p>
            <p class="text-[10px] text-slate-500 mt-0.5">Pada halaman ini</p>
        </div>
    </div>

    <!-- Form tambah teller -->
    <div class="panel overflow-hidden">
        <div class="px-5 lg:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
            <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-user-plus text-white"></i></span>
            <div>
                <h3 class="text-sm font-black text-slate-900">Tambah Akun Teller</h3>
                <p class="text-[11px] text-slate-500">Buat akun baru untuk petugas teller</p>
            </div>
        </div>

        <form action="{{ route('admin.petugas.store') }}" method="POST" class="p-5 lg:p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Masukkan nama lengkap" required class="field">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" placeholder="Contoh: XI RPL 1" required class="field">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="Buat username teller" required class="field">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="inputPassword" placeholder="Minimal 6 karakter" required class="field pr-11">
                        <button type="button" onclick="togglePassword('inputPassword', this)" aria-label="Tampilkan password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-7 h-7 rounded-lg text-slate-400 hover:text-primary hover:bg-mintLight flex items-center justify-center transition-colors">
                            <i class="fas fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-5">
                <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-primary hover:bg-primaryDark text-white rounded-full text-sm font-black transition-colors flex items-center justify-center gap-2 shadow-md shadow-primary/30">
                    <i class="fas fa-plus text-xs"></i> Tambah Teller
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar teller -->
    <div class="panel overflow-hidden">

        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <h3 class="text-sm font-black text-slate-900">Daftar Teller</h3>
                <p class="text-xs text-slate-500 mt-0.5">Edit data atau nonaktifkan akun teller</p>
            </div>
            <div class="relative sm:w-80">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="searchTeller" placeholder="Cari nama, kelas, atau username..." class="field pl-9" autocomplete="off">
            </div>
        </div>

        <!-- Tabel desktop -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">No</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Nama Lengkap</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Kelas</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Username</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Role</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Tanggal Dibuat</th>
                        <th class="px-5 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tellerTable" class="divide-y divide-slate-100">
                    @forelse($petugas as $p)
                        <tr class="hover:bg-mintLight/20 transition-colors teller-row">
                            <td class="px-5 py-4 text-xs font-bold text-slate-400">{{ $petugas->firstItem() + $loop->index }}</td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                        <span class="text-[10px] font-black text-primary">{{ strtoupper(substr($p->nama_lengkap, 0, 2)) }}</span>
                                    </div>
                                    <span class="text-sm font-bold text-slate-900">{{ $p->nama_lengkap }}</span>
                                </div>
                            </td>

                            <td class="px-5 py-4 text-xs font-bold text-slate-600">{{ $p->kelas ?? '-' }}</td>
                            <td class="px-5 py-4 text-xs font-bold text-slate-600 font-mono">{{ $p->username }}</td>

                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-3 py-1 bg-sky-50 text-sky-700 border border-sky-200 rounded-full text-[10px] font-black">Operator</span>
                            </td>

                            <td class="px-5 py-4">
                                @if($p->status === 'aktif')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-mintLight text-primary border border-primary/20 rounded-full text-[10px] font-black">
                                        <span class="w-1.5 h-1.5 bg-primary rounded-full"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded-full text-[10px] font-black">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span> Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">{{ $p->created_at ? $p->created_at->format('d M Y') : '-' }}</td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.petugas.edit', $p->id_petugas) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-mintLight hover:bg-primary hover:text-white text-primary rounded-full text-[11px] font-black transition-colors">
                                        <i class="fas fa-edit text-[10px]"></i> 
                                    </a>

                                    @if($p->status === 'aktif')
                                        <form action="{{ route('admin.petugas.destroy', $p->id_petugas) }}" method="POST" class="form-nonaktif" data-nama="{{ $p->nama_lengkap }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="konfirmNonaktif(this.closest('form'))"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-500 hover:text-white text-red-600 rounded-full text-[11px] font-black transition-colors">
                                                <i class="fas fa-user-slash text-[10px]"></i> 
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Akun nonaktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center">
                                <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-user-tie text-lg"></i></div>
                                <p class="text-sm font-bold text-primary">Belum ada data teller</p>
                                <p class="text-xs text-slate-400 mt-1">Tambahkan akun teller melalui formulir di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu mobile -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($petugas as $p)
                <div class="p-4 teller-card">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                <span class="text-sm font-black text-primary">{{ strtoupper(substr($p->nama_lengkap, 0, 2)) }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $p->nama_lengkap }}</p>
                                <p class="text-[10px] text-slate-500 font-medium truncate">{{ $p->username }} &middot; {{ $p->kelas ?? '-' }}</p>
                            </div>
                        </div>
                        @if($p->status === 'aktif')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-mintLight text-primary border border-primary/20 rounded-full text-[9px] font-black flex-shrink-0">Aktif</span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded-full text-[9px] font-black flex-shrink-0">Nonaktif</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-2 mb-3">
                        <div class="bg-sky-50 rounded-xl px-3 py-2">
                            <p class="text-[9px] font-bold text-sky-600 uppercase tracking-wider mb-0.5">Role</p>
                            <p class="text-xs font-black text-sky-700">Operator</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl px-3 py-2">
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Dibuat</p>
                            <p class="text-xs font-bold text-slate-700">{{ $p->created_at ? $p->created_at->format('d M Y') : '-' }}</p>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('admin.petugas.edit', $p->id_petugas) }}"
                           class="flex-1 py-2 bg-mintLight hover:bg-primary hover:text-white text-primary rounded-full flex items-center justify-center gap-1.5 text-xs font-black transition-colors">
                            <i class="fas fa-edit text-[10px]"></i> 
                        </a>
                        @if($p->status === 'aktif')
                            <form action="{{ route('admin.petugas.destroy', $p->id_petugas) }}" method="POST" class="form-nonaktif flex-1" data-nama="{{ $p->nama_lengkap }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="konfirmNonaktif(this.closest('form'))"
                                        class="w-full py-2 bg-red-50 hover:bg-red-500 hover:text-white text-red-600 rounded-full flex items-center justify-center gap-1.5 text-xs font-black transition-colors">
                                    <i class="fas fa-user-slash text-[10px]"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-14 text-center">
                    <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary"><i class="fas fa-user-tie text-lg"></i></div>
                    <p class="text-sm font-bold text-primary">Belum ada data teller</p>
                    <p class="text-xs text-slate-400 mt-1">Tambahkan akun teller melalui formulir di atas.</p>
                </div>
            @endforelse
        </div>

        <!-- Hasil pencarian kosong -->
        <div id="noResult" class="hidden px-4 py-12 text-center">
            <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3 text-slate-400"><i class="fas fa-search text-lg"></i></div>
            <p class="text-sm font-bold text-slate-700">Teller tidak ditemukan</p>
            <p class="text-xs text-slate-400 mt-1">Coba kata kunci yang berbeda.</p>
        </div>

        @if($petugas->hasPages())
            <div class="p-4 lg:p-5 border-t border-slate-100">{{ $petugas->links() }}</div>
        @endif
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
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    /* PENCARIAN */
    document.getElementById('searchTeller').addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        const items = document.querySelectorAll('.teller-row, .teller-card');
        let tampil = 0;

        items.forEach(function (el) {
            const show = el.innerText.toLowerCase().includes(keyword);
            el.style.display = show ? '' : 'none';
            if (show && el.classList.contains('teller-row')) tampil++;
        });

        document.getElementById('noResult').classList.toggle('hidden', items.length === 0 || tampil > 0);
    });

    /* TAMPIL / SEMBUNYIKAN PASSWORD */
    function togglePassword(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        icon.className = tampil ? 'fas fa-eye-slash text-xs' : 'fas fa-eye text-xs';
    }

    /* KONFIRMASI NONAKTIFKAN */
    function konfirmNonaktif(form) {
        const nama = form.getAttribute('data-nama');
        Swal.fire({
            title: 'Nonaktifkan Teller?',
            html: `Yakin ingin menonaktifkan teller <b>${esc(nama)}</b>?<br><span class="text-xs text-slate-500">Teller tidak akan bisa login sampai diaktifkan kembali.</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-user-slash mr-1"></i> Ya, Nonaktifkan',
            cancelButtonText: 'Batal',
            customClass: {
                    popup: 'rounded-3xl',
                    title: 'text-lg font-black text-slate-900',
                    htmlContainer: 'text-sm font-semibold text-slate-600',
                    confirmButton: 'rounded-full px-5 py-2.5 font-bold text-sm',
                    cancelButton: 'rounded-full px-5 py-2.5 font-bold text-sm'
                }
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    }
</script>

</body>
</html>