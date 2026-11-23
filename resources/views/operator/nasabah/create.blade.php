<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tambah Nasabah Baru - Smart Pocket BMT SMKN 11 Bandung</title>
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

        .book-option { transition: all .25s cubic-bezier(.4, 0, .2, 1); }
        .book-option.selected {
            border-color: #15803d;
            background: linear-gradient(135deg, #dcfce7 0%, #ffffff 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -10px rgba(21, 128, 61, .35);
        }
        .book-option.selected .book-radio { border-color: #15803d; background: #15803d; }
        .book-option.selected .book-radio::after {
            content: ''; display: block; width: 7px; height: 7px;
            background: white; border-radius: 50%; margin: 3px auto;
        }
        .book-option.selected .book-icon { background: #15803d; color: white; transform: scale(1.1); }

    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Tambah Nasabah Baru</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Operator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Masukkan data detail untuk mendaftarkan nasabah baru ke dalam sistem Mini Bank SMKN 11.</p>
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



<div class="space-y-5">

    <a href="{{ route('operator.nasabah.index') }}" class="inline-flex items-center gap-2 text-xs font-black text-primary hover:text-primaryDark transition-colors">
        <i class="fas fa-arrow-left text-[10px]"></i> Kembali ke Data Nasabah
    </a>

    <!-- Pesan kesalahan validasi -->
    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-2xl">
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

    <form id="formNasabah" action="{{ route('operator.nasabah.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

            <!-- ============ KOLOM KIRI: ISIAN FORM ============ -->
            <div class="xl:col-span-8 space-y-5 min-w-0">

                <!-- Informasi Dasar -->
                <div class="panel overflow-hidden">
                    <div class="px-5 lg:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-user text-white"></i></span>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Informasi Dasar</h3>
                            <p class="text-[11px] text-slate-500">Data identitas nasabah</p>
                        </div>
                    </div>

                    <div class="p-5 lg:p-6 grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">

                        {{-- ============ NISN / NIP ============ --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">NISN / NIP <span class="text-red-500">*</span></label>
                            <input type="text" name="username" id="inputUsername" value="{{ old('username') }}"
                                   placeholder="Masukkan Nomor Induk"
                                   class="field {{ $errors->has('username') ? '!border-red-400 !bg-red-50' : '' }}"
                                   required>
                            @error('username')
                                    <p class="text-[11px] text-red-600 font-bold mt-1.5 flex items-start gap-1"><i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i><span>{{ $message }}</span></p>
                                @enderror
                            @if(!$errors->has('username'))
                                <p class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1"><i class="fas fa-info-circle text-primary"></i> Digunakan sebagai username login</p>
                            @endif
                        </div>

                        {{-- ============ NAMA LENGKAP ============ --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" id="inputNama" value="{{ old('nama') }}"
                                   placeholder="Nama sesuai KTP/Kartu Pelajar"
                                   class="field {{ $errors->has('nama') ? '!border-red-400 !bg-red-50' : '' }}"
                                   required>
                            @error('nama')
                                    <p class="text-[11px] text-red-600 font-bold mt-1.5 flex items-start gap-1"><i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i><span>{{ $message }}</span></p>
                                @enderror
                        </div>

                        {{-- ============ PREFIX NO REKENING ============ --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">No. Rekening <span class="text-red-500">*</span></label>
                            <input type="text" name="prefix" id="inputPrefix" value="{{ old('prefix') }}"
                                   placeholder="Sesuai angkatan siswa"
                                   maxlength="4"
                                   class="field font-mono {{ $errors->has('prefix') ? '!border-red-400 !bg-red-50' : '' }}"
                                   required>
                            @error('prefix')
                                    <p class="text-[11px] text-red-600 font-bold mt-1.5 flex items-start gap-1"><i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i><span>{{ $message }}</span></p>
                                @enderror
                            @if(!$errors->has('prefix'))
                                <p class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1"><i class="fas fa-info-circle text-primary"></i> Siswa: 2 digit angkatan. Guru: GT.</p>
                            @endif
                        </div>

                        {{-- ============ JENIS NASABAH ============ --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Jenis Nasabah <span class="text-red-500">*</span></label>
                            <select name="kategori" id="inputKategori"
                                    class="field font-semibold cursor-pointer {{ $errors->has('kategori') ? '!border-red-400 !bg-red-50' : '' }}"
                                    required>
                                <option value="">Pilih Jenis Nasabah</option>
                                <option value="siswa" {{ old('kategori') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                                <option value="guru" {{ old('kategori') == 'guru' ? 'selected' : '' }}>Guru</option>
                            </select>
                            @error('kategori')
                                    <p class="text-[11px] text-red-600 font-bold mt-1.5 flex items-start gap-1"><i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i><span>{{ $message }}</span></p>
                                @enderror
                        </div>
                    </div>
                </div>

                <!-- Kontak & Rekening -->
                <div class="panel overflow-hidden">
                    <div class="px-5 lg:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-address-book text-white"></i></span>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Kontak &amp; Rekening</h3>
                            <p class="text-[11px] text-slate-500">Alamat dan detail akun</p>
                        </div>
                    </div>

                    <div class="p-5 lg:p-6 grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">

                        {{-- ============ ALAMAT ============ --}}
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Alamat <span class="text-red-500">*</span></label>
                            <textarea name="alamat" id="inputAlamat" rows="3" placeholder="Masukkan alamat lengkap"
                                      class="field resize-none {{ $errors->has('alamat') ? '!border-red-400 !bg-red-50' : '' }}"
                                      required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                    <p class="text-[11px] text-red-600 font-bold mt-1.5 flex items-start gap-1"><i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i><span>{{ $message }}</span></p>
                                @enderror
                        </div>

                        {{-- ============ SALDO AWAL ============ --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Saldo Awal (Rp)</label>
                            <input type="number" name="saldo" id="inputSaldo" value="{{ old('saldo', 0) }}"
                                   placeholder="Rp 0" min="0" oninput="updatePembayaran()"
                                   class="field text-right text-base font-black text-primary {{ $errors->has('saldo') ? '!border-red-400' : '!border-primary/30 !bg-mintLight/50' }}">
                            @error('saldo')
                                    <p class="text-[11px] text-red-600 font-bold mt-1.5 flex items-start gap-1"><i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i><span>{{ $message }}</span></p>
                                @enderror
                            @if(!$errors->has('saldo'))
                                <p class="text-[10px] text-slate-400 mt-1.5 flex items-center gap-1"><i class="fas fa-info-circle text-primary"></i> Masukan setoran awal</p>
                            @endif
                        </div>

                        {{-- ============ TANGGAL DAFTAR ============ --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tanggal Daftar <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_daftar" id="inputTanggal" value="{{ old('tanggal_daftar', date('Y-m-d')) }}"
                                   class="field font-semibold {{ $errors->has('tanggal_daftar') ? '!border-red-400 !bg-red-50' : '' }}"
                                   required>
                            @error('tanggal_daftar')
                                    <p class="text-[11px] text-red-600 font-bold mt-1.5 flex items-start gap-1"><i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i><span>{{ $message }}</span></p>
                                @enderror
                        </div>

                        {{-- ============ STATUS ============ --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Status <span class="text-red-500">*</span></label>
                            <select name="status" id="inputStatus"
                                    class="field font-semibold cursor-pointer {{ $errors->has('status') ? '!border-red-400 !bg-red-50' : '' }}"
                                    required>
                                <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                    <p class="text-[11px] text-red-600 font-bold mt-1.5 flex items-start gap-1"><i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i><span>{{ $message }}</span></p>
                                @enderror
                        </div>
                    </div>
                </div>

                <!-- Buku Tabungan -->
                <div class="panel overflow-hidden">
                    <div class="px-5 lg:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <span class="w-10 h-10 gradient-soft rounded-xl flex items-center justify-center shadow-md shadow-primary/25"><i class="fas fa-book-open text-white"></i></span>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Buku Tabungan</h3>
                            <p class="text-[11px] text-slate-500">Pilih cara pembayaran buku tabungan</p>
                        </div>
                    </div>

                    <div class="p-5 lg:p-6">
                        <input type="hidden" name="buku_tabungan" id="inputBuku" value="terpisah">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <button type="button" onclick="selectBuku('terpisah', this)"
                                    class="book-option selected text-left border-2 border-mint rounded-2xl p-4"
                                    data-value="terpisah">
                                <div class="flex items-center gap-3">
                                    <div class="book-radio w-4 h-4 rounded-full border-2 border-mint bg-mint flex-shrink-0"></div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-black text-slate-800">Terpisah</p>
                                        <p class="text-[10px] text-slate-500 mt-0.5 leading-snug">+Rp5.000 di luar saldo.</p>
                                    </div>
                                </div>
                            </button>

                            <button type="button" onclick="selectBuku('potong', this)"
                                    class="book-option text-left border-2 border-slate-200 rounded-2xl p-4 bg-white"
                                    data-value="potong">
                                <div class="flex items-center gap-3">
                                    <div class="book-radio w-4 h-4 rounded-full border-2 border-slate-300 bg-white flex-shrink-0"></div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-black text-slate-800">Potong Saldo</p>
                                        <p class="text-[10px] text-slate-500 mt-0.5 leading-snug">-Rp5.000 dari saldo.</p>
                                    </div>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ KOLOM KANAN: RINGKASAN + AKSI ============ -->
            <div class="xl:col-span-4 space-y-5 min-w-0 xl:sticky xl:top-6">

                <!-- Ringkasan pembayaran -->
                <div class="panel overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-mintLight flex items-center justify-center text-primary"><i class="fas fa-receipt text-sm"></i></span>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Ringkasan Pembayaran</h3>
                            <p class="text-[10px] text-slate-400">Perhitungan sementara</p>
                        </div>
                    </div>

                    <div class="p-5 space-y-3">
                        <div class="flex justify-between items-center gap-3">
                            <span class="text-xs text-slate-500 font-semibold">Saldo awal</span>
                            <span id="summarySaldo" class="text-sm font-bold text-slate-800">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center gap-3">
                            <span class="text-xs text-slate-500 font-semibold">Buku tabungan</span>
                            <span id="summaryBuku" class="text-xs font-bold text-slate-800 text-right">Terpisah</span>
                        </div>

                        <div class="border-t border-dashed border-slate-200 pt-3 flex justify-between items-center gap-3">
                            <div>
                                <p class="text-xs font-black text-slate-800">Total dibayar nasabah</p>
                                <p id="summaryKeterangan" class="text-[10px] text-slate-400 mt-0.5">Buku dibayar di luar saldo awal</p>
                            </div>
                            <span id="summaryTotal" class="text-xl font-black text-primary">Rp 0</span>
                        </div>

                        <div class="rounded-2xl bg-mintLight/70 border border-primary/20 px-3.5 py-3 flex justify-between items-center gap-3">
                            <span class="text-[11px] font-black text-primaryDark">Saldo masuk rekening</span>
                            <span id="summaryMasuk" class="text-sm font-black text-primaryDark">Rp 0</span>
                        </div>
                    </div>
                </div>

                <!-- Password default -->
                <div class="panel p-5">
                    <p class="{{ '' }}block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Password Akun</p>
                    <div class="rounded-2xl bg-mintLight/60 border border-primary/15 p-4">
                        <p class="text-xs text-primaryDark font-bold flex items-center gap-2 flex-wrap">
                            <i class="fas fa-key"></i>
                            Password default:
                            <span class="font-mono bg-white px-2 py-0.5 rounded-lg border border-primary/25">nasabah123</span>
                        </p>
                        <p class="text-[10px] text-primaryDark/70 mt-1.5">Nasabah dapat mengubah password setelah login pertama.</p>
                    </div>
                </div>

                <!-- Tombol aksi -->
                <div class="flex flex-col sm:flex-row xl:flex-col gap-3">
                    <button type="button" onclick="openModal()"
                            class="flex-1 px-6 py-3 bg-primary hover:bg-primaryDark text-white rounded-full font-black flex items-center justify-center gap-2 transition-colors shadow-lg shadow-primary/30 text-sm">
                        <i class="fas fa-save text-xs"></i> Simpan Data Nasabah
                    </button>
                    <a href="{{ route('operator.nasabah.index') }}"
                       class="flex-1 px-6 py-3 bg-white border border-slate-200 text-slate-700 rounded-full font-bold hover:bg-slate-50 transition-colors text-sm text-center">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- MODAL KONFIRMASI -->
<div id="confirmModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-primaryDark/60 backdrop-blur-sm backdrop-in" onclick="closeModal()"></div>

    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden modal-in">
        <div class="gradient-mint px-6 py-6 text-white relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0"><i class="fas fa-user-plus text-lg"></i></div>
                <div>
                    <h3 class="text-base font-black">Konfirmasi Data Nasabah</h3>
                    <p class="text-xs text-emerald-100 mt-0.5">Pastikan data dan pembayaran sudah benar</p>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-3 max-h-[65vh] overflow-y-auto">
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold">NISN / NIP</span>
                <span id="modalUsername" class="text-sm font-black text-slate-900 font-mono text-right truncate">-</span>
            </div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold">Nama Lengkap</span>
                <span id="modalNama" class="text-sm font-black text-slate-900 text-right truncate">-</span>
            </div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold">No. Rekening</span>
                <span id="modalPrefix" class="text-sm font-black text-primary font-mono text-right">-</span>
            </div>
            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold">Jenis Nasabah</span>
                <span id="modalKategori" class="text-[10px] font-black text-primary px-2.5 py-1 bg-mintLight rounded-full uppercase">-</span>
            </div>
            <div class="flex justify-between items-start py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold">Alamat</span>
                <span id="modalAlamat" class="text-xs font-semibold text-slate-700 text-right max-w-[200px] line-clamp-2">-</span>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 mt-2">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-8 h-8 rounded-xl bg-mintLight flex items-center justify-center text-primary"><i class="fas fa-wallet text-xs"></i></span>
                    <div>
                        <p class="text-xs font-black text-slate-800">Pembayaran Awal</p>
                        <p class="text-[10px] text-slate-400">Ringkasan saat pendaftaran</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center"><span class="text-[11px] text-slate-500">Saldo Awal</span><span id="modalSaldo" class="text-xs font-bold text-slate-800">Rp 0</span></div>
                    <div class="flex justify-between items-center"><span class="text-[11px] text-slate-500">Buku Tabungan</span><span id="modalBuku" class="text-xs font-bold text-slate-800">Terpisah</span></div>
                    <div class="border-t border-slate-200 pt-2 mt-2 flex justify-between items-center"><span class="text-xs font-black text-slate-800">Total Dibayar</span><span id="modalTotal" class="text-base font-black text-primary">Rp 0</span></div>
                    <div class="rounded-xl bg-mintLight/70 border border-primary/20 px-3 py-2 flex justify-between items-center"><span class="text-[10px] font-semibold text-primaryDark">Masuk ke saldo rekening</span><span id="modalMasuk" class="text-xs font-black text-primaryDark">Rp 0</span></div>
                </div>
            </div>

            <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3">
                <span class="text-xs text-slate-500 font-semibold">Tanggal Daftar</span>
                <span id="modalTanggal" class="text-sm font-black text-slate-900 text-right">-</span>
            </div>

            <div class="flex justify-between items-center bg-mintLight rounded-2xl px-4 py-3 border border-primary/20">
                <span class="text-xs text-primaryDark font-black">Status Akun</span>
                <span id="modalStatus" class="text-[10px] font-black px-2.5 py-1 rounded-full uppercase bg-white text-primaryDark border border-primary/30">-</span>
            </div>
        </div>

        <div class="p-6 pt-0 flex gap-3">
            <button type="button" onclick="closeModal()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full font-bold text-sm transition-colors">Batal</button>
            <button type="button" onclick="submitForm()" class="flex-1 py-3 bg-primary hover:bg-primaryDark text-white rounded-full font-black text-sm transition-colors flex items-center justify-center gap-2 shadow-lg shadow-primary/30">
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
    const BIAYA_BUKU = 5000;

    function selectBuku(value, element) {
        document.getElementById('inputBuku').value = value;

        document.querySelectorAll('.book-option').forEach(option => {
            option.classList.remove('selected');
            option.classList.remove('border-mint');
            option.classList.add('border-slate-200');
            option.classList.remove('bg-mintLight');
            option.classList.add('bg-slate-50');

            const radio = option.querySelector('.book-radio');
            radio.classList.remove('border-mint');
            radio.classList.remove('bg-mint');
            radio.classList.add('border-slate-300');
            radio.classList.add('bg-white');
            radio.innerHTML = '';
        });

        element.classList.add('selected');

        const radio = element.querySelector('.book-radio');
        radio.classList.remove('border-slate-300');
        radio.classList.remove('bg-white');
        radio.classList.add('border-mint');
        radio.classList.add('bg-mint');

        updatePembayaran();
    }

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function updatePembayaran() {
        const saldo = Math.max(0, parseInt(document.getElementById('inputSaldo').value) || 0);
        const buku = document.getElementById('inputBuku').value;

        let totalBayar = saldo;
        let saldoMasuk = saldo;
        let bukuText = 'Terpisah';
        let keterangan = 'Buku dibayar di luar saldo awal';

        if (buku === 'terpisah') {
            totalBayar = saldo + BIAYA_BUKU;
            saldoMasuk = saldo;
            bukuText = 'Bayar terpisah (+Rp5.000)';
            keterangan = 'Buku dibayar di luar saldo awal';
        }

        if (buku === 'potong') {
            totalBayar = saldo;
            saldoMasuk = Math.max(0, saldo - BIAYA_BUKU);
            bukuText = 'Potong dari saldo (-Rp5.000)';
            keterangan = 'Buku dipotong dari saldo awal';
        }

        document.getElementById('summarySaldo').textContent = formatRupiah(saldo);
        document.getElementById('summaryBuku').textContent = bukuText;
        document.getElementById('summaryTotal').textContent = formatRupiah(totalBayar);
        document.getElementById('summaryMasuk').textContent = formatRupiah(saldoMasuk);
        document.getElementById('summaryKeterangan').textContent = keterangan;
    }

    function openModal() {
        const username = document.getElementById('inputUsername').value.trim();
        const nama = document.getElementById('inputNama').value.trim();
        const prefix = document.getElementById('inputPrefix').value.trim();
        const kategori = document.getElementById('inputKategori').value;
        const alamat = document.getElementById('inputAlamat').value.trim();
        const saldo = parseInt(document.getElementById('inputSaldo').value) || 0;
        const tanggal = document.getElementById('inputTanggal').value;
        const status = document.getElementById('inputStatus').value;
        const buku = document.getElementById('inputBuku').value;

        if (!username) { alert('NISN / NIP wajib diisi!'); return; }
        if (!nama) { alert('Nama lengkap wajib diisi!'); return; }
        if (!prefix) { alert('No. Rekening wajib diisi!'); return; }
        if (!kategori) { alert('Jenis nasabah wajib dipilih!'); return; }
        if (!alamat) { alert('Alamat wajib diisi!'); return; }
        if (!tanggal) { alert('Tanggal daftar wajib diisi!'); return; }

        document.getElementById('modalUsername').textContent = username;
        document.getElementById('modalNama').textContent = nama;
        document.getElementById('modalPrefix').textContent = prefix;
        document.getElementById('modalKategori').textContent = kategori;
        document.getElementById('modalAlamat').textContent = alamat;

        let totalBayar = saldo;
        let saldoMasuk = saldo;
        let bukuText = 'Terpisah';

        if (buku === 'terpisah') {
            totalBayar = saldo + BIAYA_BUKU;
            saldoMasuk = saldo;
            bukuText = 'Bayar terpisah (+Rp5.000)';
        }

        if (buku === 'potong') {
            totalBayar = saldo;
            saldoMasuk = Math.max(0, saldo - BIAYA_BUKU);
            bukuText = 'Potong dari saldo (-Rp5.000)';
        }

        document.getElementById('modalSaldo').textContent = formatRupiah(saldo);
        document.getElementById('modalBuku').textContent = bukuText;
        document.getElementById('modalTotal').textContent = formatRupiah(totalBayar);
        document.getElementById('modalMasuk').textContent = formatRupiah(saldoMasuk);

        document.getElementById('modalTanggal').textContent =
            new Date(tanggal).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });

        document.getElementById('modalStatus').textContent = status;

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
        document.getElementById('formNasabah').submit();
    }

    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

    updatePembayaran();

    /* === POP-UP SWEETALERT UNTUK SUCCESS & ERROR === */
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil! 🎉',
            text: {!! json_encode(session('success')) !!},
            confirmButtonColor: '#15803d',
            confirmButtonText: 'Tutup',
            customClass: {
                popup: 'rounded-2xl p-4 sm:p-6',
                confirmButton: 'rounded-xl px-5 py-2.5 font-bold text-xs'
            }
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: {!! json_encode(session('error')) !!},
            confirmButtonColor: '#e11d48',
            confirmButtonText: 'Coba Lagi',
            customClass: {
                popup: 'rounded-2xl p-4 sm:p-6',
                confirmButton: 'rounded-xl px-5 py-2.5 font-bold text-xs'
            }
        });
    @endif
</script>

</body>
</html>