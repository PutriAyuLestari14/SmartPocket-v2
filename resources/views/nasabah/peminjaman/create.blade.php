@php
    $user      = auth()->user();
    $nasabah   = $user->nasabah;
    $isGuru    = ($nasabah->kategori ?? null) == 'guru';
    $kategori  = $nasabah->kategori ?? 'Siswa';
    $namaDepan = explode(' ', trim($user->name))[0];
    $inisial   = strtoupper(substr($user->name, 0, 1));

    $photoPath = $nasabah->photo ?? null;
    $photoUrl  = null;
    if ($photoPath && file_exists(storage_path('app/public/' . $photoPath))) {
        $photoUrl = asset('storage/' . $photoPath);
    }

    $saldoSidebar = $nasabah->rekening->saldo ?? 0;
    $pendingNotif = \App\Models\DetailTabungan::where('status', 'pending')->count();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Peminjaman - Smart Pocket BMT SMKN 11 Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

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
        @media (min-width: 1024px) { html { zoom: 0.9; } }
        body { background-color: #FAFAFA; font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #FAFAFA; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }

        .gradient-primary {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            box-shadow: 0 12px 28px -6px rgba(21, 128, 61, 0.25);
        }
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

        .input-premium { transition: all 0.2s ease-in-out; }
        .input-premium:focus-within { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(21, 128, 61, 0.1); }
        .modal-backdrop { transition: opacity 0.3s ease-out; }
        .modal-box { transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }

        @media (max-height: 760px) { .sb-greeting { display: none; } }
    </style>
</head>
<body class="bg-bgMain text-slate-800 antialiased selection:bg-mintLight selection:text-primary">

    <div id="sidebarBackdrop"
         onclick="toggleSidebar()"
         class="fixed inset-0 bg-primaryDark/50 backdrop-blur-sm z-30 hidden lg:hidden transition-opacity"></div>

    <!-- ===================== SIDEBAR ===================== -->
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 w-72 p-3 lg:p-4 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="h-full bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-200/60 flex flex-col overflow-hidden">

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

            <div class="sb-greeting px-5 pt-6">
                <p class="text-2xl font-black text-slate-900 leading-tight tracking-tight">Halo, {{ $namaDepan }}!</p>
                <p class="text-xs text-slate-500 font-medium mt-1">Senang melihat Anda kembali.</p>
            </div>

            <nav class="px-3 pt-5 pb-2 flex-1 overflow-y-auto space-y-1">
                <p class="px-3 pb-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Menu Utama</p>

                <a href="{{ route('nasabah.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
                    <i class="fas fa-home w-4 text-center text-xs"></i> Dashboard
                </a>

                <a href="{{ route('nasabah.penarikan.create') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
                    <i class="fas fa-money-bill-wave w-4 text-center text-xs"></i> Penarikan
                </a>

                @if($isGuru)
                    <a href="{{ route('nasabah.peminjaman.create') }}"
                       class="flex items-center gap-3 px-4 py-2.5 bg-primaryDark text-white rounded-full text-sm font-bold shadow-md shadow-primary/25">
                        <i class="fas fa-hand-holding-usd w-4 text-center text-xs"></i> Peminjaman
                    </a>
                @endif

                <a href="{{ route('nasabah.riwayat') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
                    <i class="fas fa-history w-4 text-center text-xs"></i> Riwayat Transaksi
                </a>

                <p class="px-3 pt-5 pb-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Sistem</p>

                <a href="{{ route('nasabah.profile.edit') }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
                    <i class="fas fa-cog w-4 text-center text-xs"></i> Pengaturan Profile
                </a>
            </nav>

            <div class="px-5 pt-3 pb-3">
                <p class="text-[11px] font-semibold text-slate-400">Saldo Rekening Saat Ini</p>
                <div class="flex items-center justify-between gap-2 mt-0.5">
                    <p class="text-xl font-black text-primary tracking-tight truncate">Rp {{ number_format($saldoSidebar, 0, ',', '.') }}</p>
                    <span class="w-7 h-7 rounded-full bg-mintLight text-primary flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-wallet text-[11px]"></i>
                    </span>
                </div>
            </div>

            <div class="m-3 mt-0 p-2.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full overflow-hidden gradient-vibrant text-white font-black text-sm flex items-center justify-center border-2 border-white shadow-md shadow-primary/20 flex-shrink-0">
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="Profile" class="w-full h-full object-cover">
                    @else
                        {{ $inisial }}
                    @endif
                </div>
                <div class="min-w-0 flex-1 leading-tight">
                    <p class="text-xs font-black text-slate-800 truncate">{{ $user->name }}</p>
                    <p class="text-[10px] font-semibold text-slate-400 truncate capitalize">{{ $kategori }}</p>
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
                    <p class="text-[9px] font-bold text-primaryDark tracking-wider mt-0.5">BMT SMKN 11</p>
                </div>
            </div>
        </div>

        <a href="{{ route('nasabah.notifikasi.index') }}" aria-label="Notifikasi"
           class="w-8 h-8 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-center text-slate-600 relative flex-shrink-0">
            <i class="far fa-bell text-xs"></i>
            @if($pendingNotif > 0)
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white animate-pulse"></span>
            @endif
        </a>
    </div>

    <!-- ===================== KONTEN ===================== -->
    <main class="lg:ml-72 p-4 sm:p-6 lg:p-8 lg:pl-4 min-w-0">

        <header class="flex items-center justify-between gap-4 mb-6">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Ajukan Peminjaman</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        {{ $kategori }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Fasilitas peminjaman dana khusus anggota dengan proses cepat.</p>
            </div>

            <div class="hidden lg:flex items-center gap-2.5 flex-shrink-0">
                <div class="h-10 px-4 bg-white border border-slate-200 rounded-xl flex items-center gap-2 text-xs font-bold text-slate-600 shadow-sm">
                    <i class="far fa-calendar text-primary"></i>
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
                <a href="{{ route('nasabah.notifikasi.index') }}" aria-label="Notifikasi"
                   class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-600 hover:text-primary hover:border-primary transition-all relative shadow-sm">
                    <i class="far fa-bell text-base"></i>
                    @if($pendingNotif > 0)
                        <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-red-500 rounded-full ring-2 ring-white animate-pulse"></span>
                    @endif
                </a>
            </div>
        </header>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

            <!-- ============ KOLOM KIRI (info) ============ -->
            <div class="xl:col-span-4 space-y-5 min-w-0">

                <div class="gradient-primary rounded-3xl p-5 sm:p-6 text-white relative overflow-hidden hover-lift group">
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="absolute -bottom-16 -left-10 w-48 h-48 bg-white/5 rounded-full"></div>

                    <div class="relative z-10">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/10 border border-white/20 text-[10px] font-bold text-accent tracking-wide uppercase mb-4">
                            <span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse"></span> Maksimal Fasilitas
                        </span>
                        <p class="text-xs text-emerald-100 font-medium">Status Pinjaman</p>
                        <h3 class="text-2xl sm:text-3xl font-black text-white tracking-tight mt-1">Dapat Mengajukan</h3>
                    </div>

                    <div class="relative z-10 mt-6 pt-4 border-t border-white/15 flex items-center justify-between text-xs text-emerald-100">
                        <span class="flex items-center gap-1.5"><i class="fas fa-check-circle text-accent"></i> Akun Verifikasi</span>
                        <span class="font-semibold text-white">Guru / Staf</span>
                    </div>
                </div>

                <!-- Ringkasan simulasi -->
                <div class="panel p-5">
                    <h3 class="text-sm font-black text-slate-900 flex items-center gap-2 mb-4">
                        <span class="w-7 h-7 rounded-lg bg-mintLight text-primary flex items-center justify-center"><i class="fas fa-calculator text-[11px]"></i></span>
                        Ringkasan Simulasi
                    </h3>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between items-center gap-3 text-slate-600">
                            <span>Estimasi Cicilan/Bulan</span>
                            <span id="simulasiCicilan" class="font-black text-slate-900 text-sm">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center gap-3 text-slate-600">
                            <span>Total Jatuh Tempo</span>
                            <span id="simulasiBulan" class="font-semibold text-slate-800">-</span>
                        </div>
                    </div>

                    <div class="h-px bg-slate-100 my-4"></div>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between items-center gap-3 text-slate-600">
                            <span>Nominal Pinjaman</span>
                            <span id="rincianNominal" class="font-semibold text-slate-900">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center gap-3 text-rose-600">
                            <span>Potongan Provisi (1%)</span>
                            <span id="rincianProvisi" class="font-semibold">- Rp 0</span>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-between items-center gap-3 px-4 py-3 rounded-2xl bg-mintLight/70 border border-green-200/70">
                        <span class="text-xs font-bold text-primary">Dana Diterima</span>
                        <span id="rincianDiterima" class="font-black text-base text-primary">Rp 0</span>
                    </div>
                </div>

                <!-- Syarat dan ketentuan -->
                <div class="panel p-5">
                    <h3 class="text-sm font-black text-slate-900 flex items-center gap-2 mb-4">
                        <span class="w-7 h-7 rounded-lg bg-mintLight text-primary flex items-center justify-center"><i class="fas fa-info text-[11px]"></i></span>
                        Syarat & Ketentuan
                    </h3>
                    <ul class="space-y-3 text-xs text-slate-600">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-primary mt-0.5 flex-shrink-0"></i>
                            <span>Nominal pinjaman ditentukan berdasarkan hasil verifikasi BMT.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-primary mt-0.5 flex-shrink-0"></i>
                            <span>Memiliki rekening tabungan aktif.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-primary mt-0.5 flex-shrink-0"></i>
                            <span>Riwayat angsuran lancar.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-primary mt-0.5 flex-shrink-0"></i>
                            <span>Dana diambil tunai di kantor BMT setelah disetujui.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- ============ KOLOM KANAN (form) ============ -->
            <div class="xl:col-span-8 min-w-0">
                <div class="panel p-5 sm:p-6 lg:p-8">

                    @if ($errors->any())
                        <div class="mb-5 p-3.5 bg-red-50 border border-red-200 rounded-2xl flex items-start gap-3">
                            <i class="fas fa-exclamation-triangle text-red-500 text-sm mt-0.5"></i>
                            <div>
                                <h4 class="text-xs font-bold text-red-800">Periksa Kembali Data Anda</h4>
                                <ul class="mt-1 list-disc list-inside text-[11px] text-red-700 space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="mb-5 p-3.5 bg-mintLight border border-primary/30 rounded-2xl flex items-start gap-3">
                            <i class="fas fa-check-circle text-primary text-sm mt-0.5"></i>
                            <div>
                                <h4 class="text-xs font-bold text-primaryDark">Pengajuan Berhasil!</h4>
                                <p class="text-[11px] text-primaryDark mt-0.5">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    <form id="formPeminjaman" action="{{ route('nasabah.peminjaman.store') }}" method="POST" class="space-y-5 sm:space-y-6">
                        @csrf

                        <div>
                            <label for="jumlah" class="block text-xs font-black text-primary uppercase tracking-wider mb-2">
                                Nominal Pinjaman <span class="text-rose-500">*</span>
                            </label>
                            <div class="input-premium relative rounded-2xl bg-slate-50 border border-slate-200 focus-within:border-primary focus-within:bg-white transition-all">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-primary font-black text-sm">Rp</span>
                                </div>
                                <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah') }}" min="50000" step="10000" placeholder="0" class="w-full pl-12 pr-4 py-3.5 sm:py-4 bg-transparent text-base sm:text-lg font-black text-slate-900 placeholder-slate-300 focus:outline-none" required oninput="updateSimulasi()">
                            </div>
                            <div class="flex items-center justify-between gap-3 mt-2 text-[10px] sm:text-[11px] text-slate-400">
                                <span>Nominal pinjaman ditentukan berdasarkan hasil verifikasi BMT</span>
                                <span class="flex-shrink-0">Kelipatan Rp 10.000</span>
                            </div>
                        </div>

                        <div>
                            <label for="tenor" class="block text-xs font-black text-primary uppercase tracking-wider mb-2">
                                Tenor / Jangka Waktu <span class="text-rose-500">*</span>
                            </label>
                            <div class="input-premium relative rounded-2xl bg-slate-50 border border-slate-200 focus-within:border-primary focus-within:bg-white transition-all">
                                <input type="number" name="tenor" id="tenor" value="{{ old('tenor', 12) }}" min="1" max="24" placeholder="12" class="w-full pl-4 pr-16 py-3.5 bg-transparent text-sm font-bold text-slate-900 focus:outline-none" required oninput="updateSimulasi()">
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                    <span class="text-slate-400 font-bold text-xs uppercase tracking-wider">Bulan</span>
                                </div>
                            </div>

                            <!-- Pilihan tenor cepat -->
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <span class="text-[11px] font-semibold text-slate-400 mr-1">Pilih cepat:</span>
                                <button type="button" onclick="setTenor(6)" class="px-3.5 py-1.5 rounded-full border border-slate-200 bg-white text-[11px] font-bold text-slate-600 hover:border-primary hover:text-primary hover:bg-mintLight/60 transition-all">6 bln</button>
                                <button type="button" onclick="setTenor(12)" class="px-3.5 py-1.5 rounded-full border border-slate-200 bg-white text-[11px] font-bold text-slate-600 hover:border-primary hover:text-primary hover:bg-mintLight/60 transition-all">12 bln</button>
                                <button type="button" onclick="setTenor(18)" class="px-3.5 py-1.5 rounded-full border border-slate-200 bg-white text-[11px] font-bold text-slate-600 hover:border-primary hover:text-primary hover:bg-mintLight/60 transition-all">18 bln</button>
                                <button type="button" onclick="setTenor(24)" class="px-3.5 py-1.5 rounded-full border border-slate-200 bg-white text-[11px] font-bold text-slate-600 hover:border-primary hover:text-primary hover:bg-mintLight/60 transition-all">24 bln</button>
                            </div>
                            <p class="text-[10px] sm:text-[11px] text-slate-400 mt-2">Masukan durasi pengembalian (maksimal 24 bulan)</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                            <div>
                                <label for="tanggal_pinjam" class="block text-xs font-black text-primary uppercase tracking-wider mb-2">
                                    Tanggal Pinjam <span class="text-rose-500">*</span>
                                </label>
                                <div class="input-premium rounded-2xl bg-slate-50 border border-slate-200 focus-within:border-primary focus-within:bg-white transition-all">
                                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" class="w-full px-4 py-3.5 bg-transparent text-xs font-bold text-slate-800 focus:outline-none" required>
                                </div>
                            </div>
                            <div>
                                <label for="tanggal_jatuh_tempo" class="block text-xs font-black text-primary uppercase tracking-wider mb-2">
                                    Tanggal Jatuh Tempo <span class="text-rose-500">*</span>
                                </label>
                                <div class="input-premium rounded-2xl bg-slate-50 border border-slate-200 focus-within:border-primary focus-within:bg-white transition-all">
                                    <input type="date" name="tanggal_jatuh_tempo" id="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo') }}" min="{{ date('Y-m-d', strtotime('+1 month')) }}" class="w-full px-4 py-3.5 bg-transparent text-xs font-bold text-slate-800 focus:outline-none" required onchange="updateSimulasi()">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="keterangan" class="block text-xs font-black text-primary uppercase tracking-wider mb-2">
                                Keperluan / Catatan <span class="text-slate-400 font-bold lowercase">(opsional)</span>
                            </label>
                            <div class="input-premium rounded-2xl bg-slate-50 border border-slate-200 focus-within:border-primary focus-within:bg-white transition-all">
                                <textarea name="keterangan" id="keterangan" rows="3" placeholder="Tuliskan alasan peminjaman..." class="w-full p-4 bg-transparent text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none resize-none">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>

                        <div class="pt-4 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 border-t border-slate-100">
                            <a href="{{ route('nasabah.dashboard') }}" class="w-full sm:w-auto px-6 py-3 border border-slate-200 text-slate-600 rounded-full font-bold hover:bg-slate-50 transition-all text-xs text-center">
                                Batal
                            </a>
                            <button type="button" onclick="bukaModalKonfirmasi()" class="w-full sm:w-auto px-8 py-3 bg-primary hover:bg-primaryDark text-white rounded-full font-black shadow-md shadow-primary/30 transition-all flex items-center justify-center gap-2 text-xs">
                                <i class="fas fa-paper-plane text-xs"></i> Lanjutkan Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- ===================== MODAL KONFIRMASI ===================== -->
    <div id="modalKonfirmasi" class="fixed inset-0 z-50 flex items-center justify-center hidden p-4">
        <div id="modalBackdrop" class="modal-backdrop fixed inset-0 bg-primaryDark/60 backdrop-blur-sm opacity-0" onclick="tutupModal()"></div>
        <div id="modalContent" class="modal-box bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-xs sm:max-w-sm w-full p-5 sm:p-6 relative z-10 opacity-0 scale-95 transform">
            <div class="text-center">
                <div class="w-12 h-12 bg-mintLight text-primary rounded-2xl border border-primary/20 flex items-center justify-center mx-auto mb-3 text-lg">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <h3 class="text-sm sm:text-base font-black text-slate-900">Konfirmasi Pinjaman</h3>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Periksa rincian sebelum dikirim ke sistem.</p>
            </div>
            <div class="my-4 p-4 bg-slate-50 rounded-2xl border border-slate-100 space-y-2.5 text-xs" id="modalDetails">
                <div class="flex justify-between items-center">
                    <span class="text-slate-400 font-medium">Nominal Pinjaman</span>
                    <span id="previewNominal" class="font-black text-slate-900">Rp 0</span>
                </div>
                <div class="flex justify-between items-center text-rose-600">
                    <span class="font-medium">Potongan Provisi (1%)</span>
                    <span id="previewProvisi" class="font-bold">- Rp 0</span>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-slate-200">
                    <span class="text-primary font-bold">Dana Diterima</span>
                    <span id="previewDiterima" class="font-black text-primary">Rp 0</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-400 font-medium">Tenor</span>
                    <span id="previewTenor" class="font-bold text-slate-800">0 Bulan</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-400 font-medium">Jatuh Tempo</span>
                    <span id="previewJatuhTempo" class="font-bold text-primary">-</span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <button type="button" onclick="tutupModal()" class="py-2.5 px-3 border border-slate-200 text-slate-600 rounded-full font-bold hover:bg-slate-50 transition-all text-xs">Cek Lagi</button>
                <button type="button" onclick="kirimFormulir()" class="py-2.5 px-3 bg-primary hover:bg-primaryDark text-white rounded-full font-black shadow-md shadow-primary/30 transition-all text-xs flex items-center justify-center gap-1.5">
                    <i class="fas fa-check"></i> Ya, Kirim
                </button>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalKonfirmasi');
        const backdrop = document.getElementById('modalBackdrop');
        const content = document.getElementById('modalContent');
        const form = document.getElementById('formPeminjaman');

        function setTenor(n) {
            document.getElementById('tenor').value = n;
            updateSimulasi();
        }

        function updateSimulasi() {
            const jumlah = parseFloat(document.getElementById('jumlah').value) || 0;
            const tenor = parseInt(document.getElementById('tenor').value) || 0;
            const jatuhTempo = document.getElementById('tanggal_jatuh_tempo').value;

            // HITUNG PROVISI 1%
            const provisi = Math.round(jumlah * 0.01);
            const diterima = jumlah - provisi;

            // Update simulasi cicilan
            if (jumlah > 0 && tenor > 0) {
                const cicilan = Math.round(jumlah / tenor);
                document.getElementById('simulasiCicilan').textContent = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(cicilan);
            } else {
                document.getElementById('simulasiCicilan').textContent = 'Rp 0';
            }

            // Update tanggal jatuh tempo
            if(jatuhTempo) {
                const dateObj = new Date(jatuhTempo);
                document.getElementById('simulasiBulan').textContent = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            } else {
                document.getElementById('simulasiBulan').textContent = '-';
            }

            // UPDATE RINCIAN PENCAIRAN DI RINGKASAN SIMULASI
            const fmt = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
            document.getElementById('rincianNominal').textContent = fmt.format(jumlah);
            document.getElementById('rincianProvisi').textContent = '- ' + fmt.format(provisi);
            document.getElementById('rincianDiterima').textContent = fmt.format(diterima);
        }

        function bukaModalKonfirmasi() {
            if (!form.checkValidity()) { form.reportValidity(); return; }

            const jumlah = parseFloat(document.getElementById('jumlah').value) || 0;
            const tenor = document.getElementById('tenor').value;
            const jatuhTempo = document.getElementById('tanggal_jatuh_tempo').value;

            const provisi = Math.round(jumlah * 0.01);
            const diterima = jumlah - provisi;
            const fmt = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

            let tglFormatted = '-';
            if(jatuhTempo) {
                const dateObj = new Date(jatuhTempo);
                tglFormatted = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            }

            document.getElementById('previewNominal').textContent = fmt.format(jumlah);
            document.getElementById('previewProvisi').textContent = '- ' + fmt.format(provisi);
            document.getElementById('previewDiterima').textContent = fmt.format(diterima);
            document.getElementById('previewTenor').textContent = tenor + " Bulan";
            document.getElementById('previewJatuhTempo').textContent = tglFormatted;

            modal.classList.remove('hidden');
            setTimeout(() => { backdrop.classList.remove('opacity-0'); content.classList.remove('opacity-0', 'scale-95'); content.classList.add('opacity-100', 'scale-100'); }, 10);
        }

        function tutupModal() {
            backdrop.classList.add('opacity-0');
            content.classList.remove('opacity-100', 'scale-100');
            content.classList.add('opacity-0', 'scale-95');
            setTimeout(() => { modal.classList.add('hidden'); }, 300);
        }

        function kirimFormulir() { form.submit(); }

        // Jalankan sekali saat load
        updateSimulasi();
    </script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (!sidebar || !backdrop) return;

            const isClosed = sidebar.classList.contains('-translate-x-full');

            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
</body>
</html>