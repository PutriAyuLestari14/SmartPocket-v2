<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Data Nasabah - Smart Pocket BMT SMKN 11 Bandung</title>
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
        .gradient-mint { background: linear-gradient(135deg, #22c55e 0%, #16a34a 50%, #15803d 100%); }
        .gradient-mint-soft { background: linear-gradient(135deg, #dcfce7 0%, #ffffff 100%); }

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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Edit Data Nasabah</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Operator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Perbarui informasi detail untuk nasabah terdaftar.</p>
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

    <a href="{{ route('operator.nasabah.index') }}" class="inline-flex items-center gap-2 text-xs font-black text-primary hover:text-primaryDark transition-colors">
        <i class="fas fa-arrow-left text-[10px]"></i> Kembali ke Data Nasabah
    </a>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

        <!-- ============ KOLOM KIRI ============ -->
        <div class="xl:col-span-4 space-y-5 min-w-0">

            <!-- Kartu saldo -->
            <div class="gradient-primary rounded-3xl p-5 sm:p-6 text-white relative overflow-hidden hover-lift group">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                <div class="absolute -bottom-16 -left-10 w-48 h-48 bg-white/5 rounded-full"></div>

                <div class="relative z-10 flex items-center justify-between gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center"><i class="fas fa-wallet"></i></span>
                    <span class="px-3 py-1 bg-white/10 border border-white/20 rounded-full text-[10px] font-bold uppercase tracking-wider text-emerald-200 capitalize">{{ $nasabah->kategori }}</span>
                </div>

                <div class="relative z-10 mt-5">
                    <p class="text-[10px] text-emerald-100 uppercase tracking-widest font-bold mb-1">Saldo Saat Ini</p>
                    <p class="text-2xl lg:text-3xl font-black tracking-tight text-white break-all">Rp {{ number_format($nasabah->rekening->saldo ?? 0, 0, ',', '.') }}</p>
                </div>

                <div class="relative z-10 mt-5 pt-3 border-t border-white/15 flex items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <p class="text-[9px] text-emerald-200/80 uppercase tracking-widest font-semibold">Nama</p>
                        <p class="font-bold text-white truncate max-w-[160px]">{{ $nasabah->nama }}</p>
                    </div>
                    <span class="font-black px-2.5 py-1 rounded-full flex-shrink-0 {{ $nasabah->status == 'aktif' ? 'bg-accent text-primaryDark' : 'bg-red-500 text-white' }}">
                        {{ ucfirst($nasabah->status) }}
                    </span>
                </div>
            </div>

            <!-- Info -->
            <div class="panel p-4 flex items-start gap-3">
                <span class="w-8 h-8 bg-mintLight rounded-xl flex items-center justify-center flex-shrink-0 text-primary"><i class="fas fa-info-circle text-xs"></i></span>
                <p class="text-[11px] text-slate-500 leading-relaxed">
                    NISN dan No. Rekening tidak dapat diubah. Hubungi admin jika ada kesalahan input data identitas.
                </p>
            </div>
        </div>

        <!-- ============ KOLOM KANAN: FORM EDIT ============ -->
        <div class="xl:col-span-8 min-w-0">
            <div class="panel p-5 lg:p-6">
                <form id="formEditNasabah" action="{{ route('operator.nasabah.update', $nasabah->id_nasabah) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-2xl">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-exclamation text-white text-xs"></i></div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-black text-red-700 mb-2">Terjadi Kesalahan:</p>
                                    <ul class="list-disc list-inside text-xs text-red-700 space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Informasi Identitas -->
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-id-card text-white"></i></span>
                            <div>
                                <h3 class="text-sm font-black text-slate-900">Informasi Identitas</h3>
                                <p class="text-[11px] text-slate-500">Data diri nasabah</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- NIS/NIP (readonly) -->
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">NISN / NIP</label>
                                <div class="relative">
                                    <input type="text" value="{{ $nasabah->user->username ?? '' }}" readonly class="field !bg-slate-100 !text-slate-500 cursor-not-allowed font-mono pr-10">
                                    <i class="fas fa-lock absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1"><i class="fas fa-info-circle text-primary"></i> NISN tidak dapat diubah</p>
                            </div>

                            <!-- No. Rekening (readonly) -->
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">No. Rekening</label>
                                <div class="relative">
                                    <input type="text" value="{{ $nasabah->rekening->no_rek ?? '-' }}" readonly class="field !bg-slate-100 !text-slate-500 cursor-not-allowed font-mono pr-10">
                                    <i class="fas fa-lock absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1"><i class="fas fa-info-circle text-primary"></i> No. Rekening tidak dapat diubah</p>
                            </div>

                            <!-- Nama Lengkap -->
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                                <input type="text" name="nama" id="inputNama" value="{{ old('nama', $nasabah->nama) }}" required class="field text-slate-800">
                            </div>

                            <input type="hidden" name="username" value="{{ $nasabah->user->username ?? '' }}">
                            <input type="hidden" name="tanggal_daftar" value="{{ $nasabah->tanggal_daftar ?? date('Y-m-d') }}">

                            <!-- Alamat -->
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Alamat</label>
                                <textarea name="alamat" id="inputAlamat" rows="3" required class="field text-slate-800 resize-y">{{ old('alamat', $nasabah->alamat) }}</textarea>
                            </div>

                            <input type="hidden" name="kategori" value="{{ $nasabah->kategori }}">
                        </div>
                    </div>

                    <!-- Pengaturan Akun -->
                    <div class="mb-6">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-shield-alt text-white"></i></span>
                            <div>
                                <h3 class="text-sm font-black text-slate-900">Pengaturan Akun</h3>
                                <p class="text-[11px] text-slate-500">Keamanan dan status akun</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <!-- Reset Password -->
                            <label for="resetPass" class="flex items-start gap-3 p-4 bg-amber-50 border border-amber-200 rounded-2xl cursor-pointer hover:bg-amber-100/50 transition-colors">
                                <input type="checkbox" name="reset_password" value="1" id="resetPass"
                                       class="mt-0.5 w-4 h-4 rounded border-amber-300 text-amber-600 focus:ring-amber-500 cursor-pointer">
                                <div class="flex-1">
                                    <p class="text-sm font-black text-slate-900">Reset Password ke Default</p>
                                    <p class="text-xs text-slate-600 mt-0.5">Password akan diubah menjadi <span class="font-mono bg-white px-1.5 py-0.5 rounded-lg border border-amber-200 text-amber-900 font-bold">nasabah123</span></p>
                                </div>
                            </label>

                            <!-- Status -->
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Status Akun</label>
                                <select name="status" id="inputStatus" required class="field font-semibold text-slate-800 cursor-pointer">
                                    <option value="aktif" {{ $nasabah->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ $nasabah->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol aksi -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-5 border-t border-slate-100">
                        <a href="{{ route('operator.nasabah.index') }}" class="px-6 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-full text-sm font-bold hover:bg-slate-50 transition-colors text-center">Batal</a>
                        <button type="button" onclick="openModal()" class="px-6 py-2.5 bg-primary hover:bg-primaryDark text-white rounded-full text-sm font-black shadow-md shadow-primary/25 transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-save text-xs"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ═══ MODAL KONFIRMASI EDIT ═══ -->
<div id="confirmModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-primaryDark/60 backdrop-blur-sm backdrop-in" onclick="closeModal()"></div>

    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden modal-in">
        <div class="gradient-primary px-6 py-6 text-white relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0"><i class="fas fa-user-edit text-lg"></i></div>
                <div>
                    <h3 class="text-base font-black">Konfirmasi Perubahan</h3>
                    <p class="text-xs text-emerald-100 mt-0.5">Pastikan data sudah benar sebelum disimpan</p>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-3 max-h-[60vh] overflow-y-auto">
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold flex-shrink-0">NISN / NIP</span>
                <span class="text-sm font-black text-slate-900 font-mono text-right truncate">{{ $nasabah->user->username ?? '-' }}</span>
            </div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold flex-shrink-0">No. Rekening</span>
                <span class="text-sm font-black text-primary font-mono text-right truncate">{{ $nasabah->rekening->no_rek ?? '-' }}</span>
            </div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold flex-shrink-0">Nama Lengkap</span>
                <span id="modalNama" class="text-sm font-black text-slate-900 text-right truncate">-</span>
            </div>
            <div class="flex justify-between items-start py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold flex-shrink-0">Alamat</span>
                <span id="modalAlamat" class="text-xs font-semibold text-slate-700 text-right max-w-[200px] line-clamp-2">-</span>
            </div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold flex-shrink-0">Status Akun</span>
                <span id="modalStatus" class="text-[10px] font-black px-2.5 py-1 rounded-full uppercase bg-mintLight text-primary border border-primary/30">-</span>
            </div>
            <div class="flex justify-between items-center bg-amber-50 rounded-2xl px-4 py-3 border border-amber-200">
                <span class="text-xs text-amber-800 font-black flex items-center gap-1.5"><i class="fas fa-key text-[10px]"></i> Reset Password</span>
                <span id="modalReset" class="text-[10px] font-black px-2.5 py-1 rounded-full uppercase bg-white text-amber-700 border border-amber-300">-</span>
            </div>
        </div>

        <div class="p-6 pt-0 flex gap-3">
            <button type="button" onclick="closeModal()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full font-bold text-sm transition-colors">Batal</button>
            <button type="button" onclick="submitForm()" class="flex-1 py-3 bg-primary hover:bg-primaryDark text-white rounded-full font-black text-sm transition-colors flex items-center justify-center gap-2 shadow-md shadow-primary/25">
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
    function openModal() {
        const nama = document.getElementById('inputNama').value.trim();
        const alamat = document.getElementById('inputAlamat').value.trim();
        const status = document.getElementById('inputStatus').value;
        const resetPass = document.getElementById('resetPass').checked;

        if (!nama) { alert('Nama lengkap wajib diisi!'); return; }
        if (!alamat) { alert('Alamat wajib diisi!'); return; }

        document.getElementById('modalNama').textContent = nama;
        document.getElementById('modalAlamat').textContent = alamat;
        document.getElementById('modalStatus').textContent = status;
        document.getElementById('modalReset').textContent = resetPass ? 'Ya' : 'Tidak';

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
        document.getElementById('formEditNasabah').submit();
    }

    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
</script>

</body>
</html>