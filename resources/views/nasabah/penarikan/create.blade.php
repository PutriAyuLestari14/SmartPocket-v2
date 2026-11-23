@php
    $saldoMengendap = 10000;
    $saldoTersedia = $rekening->saldo ?? 0;
    $maksimalPenarikan = max(0, $saldoTersedia - $saldoMengendap);

    $user      = auth()->user();
    $nasabah   = $user->nasabah;
    $isGuru    = ($nasabah->kategori ?? null) == 'guru';
    $kategori  = $nasabah->kategori ?? 'Siswa';
    $namaDepan = explode(' ', trim($user->name))[0];
    $inisial   = strtoupper(substr($user->name, 0, 1));

    $photoPath = $nasabah->photo ?? null;
    $photoUrl = null;
    if ($photoPath) {
        if (file_exists(storage_path('app/public/' . $photoPath))) {
            $photoUrl = asset('storage/' . $photoPath);
        }
    }

    $pendingNotif = \App\Models\DetailTabungan::where('status', 'pending')->count();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Penarikan - Smart Pocket BMT SMKN 11 Bandung</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        .input-premium { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .input-premium:focus { transform: translateY(-1px); }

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
                   class="flex items-center gap-3 px-4 py-2.5 bg-primaryDark text-white rounded-full text-sm font-bold shadow-md shadow-primary/25">
                    <i class="fas fa-money-bill-wave w-4 text-center text-xs"></i> Penarikan
                </a>

                @if($isGuru)
                    <a href="{{ route('nasabah.peminjaman.create') }}"
                       class="flex items-center gap-3 px-4 py-2.5 text-slate-500 hover:bg-mintLight/60 hover:text-primary rounded-full text-sm font-semibold transition-all">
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
                    <p class="text-xl font-black text-primary tracking-tight truncate">Rp {{ number_format($saldoTersedia, 0, ',', '.') }}</p>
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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Ajukan Penarikan</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        {{ $kategori }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Tarik saldo tabungan Anda dengan mudah melalui konfirmasi BMT.</p>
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

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

            <!-- ============ KOLOM KIRI (info) ============ -->
            <div class="xl:col-span-4 space-y-5 min-w-0">

                <div class="gradient-primary rounded-3xl p-5 sm:p-6 text-white relative overflow-hidden flex flex-col justify-between hover-lift group">
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="absolute -bottom-16 -left-10 w-48 h-48 bg-white/5 rounded-full"></div>

                    <div class="flex justify-between items-start relative z-10 gap-3">
                        <div class="min-w-0">
                            <p class="text-[10px] text-emerald-100 uppercase tracking-widest font-bold mb-1">Saldo Tersedia</p>
                            <h3 class="text-2xl sm:text-3xl font-black tracking-tight text-white break-all">
                                Rp {{ number_format($saldoTersedia, 0, ',', '.') }}
                            </h3>
                        </div>
                        <span class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-accent border border-white/20 flex-shrink-0">
                            <i class="fas fa-wallet text-lg"></i>
                        </span>
                    </div>

                    <div class="mt-4 pt-3 border-t border-white/15 flex items-center gap-2 text-xs text-emerald-100/90 relative z-10">
                        <i class="fas fa-shield-alt text-accent"></i>
                        <span class="font-medium">Saldo terverifikasi aman di BMT</span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 relative z-10">
                        <div class="bg-white/10 border border-white/10 rounded-2xl p-3">
                            <p class="text-[9px] font-bold text-emerald-200 uppercase tracking-wider">Saldo Mengendap</p>
                            <p class="text-sm font-black text-white mt-1 break-all">Rp {{ number_format($saldoMengendap, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-white/10 border border-white/10 rounded-2xl p-3">
                            <p class="text-[9px] font-bold text-emerald-200 uppercase tracking-wider">Maks. Penarikan</p>
                            <p class="text-sm font-black text-white mt-1 break-all">Rp {{ number_format($maksimalPenarikan, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <div class="panel p-5">
                    <h3 class="text-sm font-black text-slate-900 flex items-center gap-2 mb-4">
                        <span class="w-7 h-7 rounded-lg bg-mintLight text-primary flex items-center justify-center"><i class="fas fa-info text-[11px]"></i></span>
                        Ketentuan Penarikan
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3 text-xs text-slate-600">
                            <i class="fas fa-check-circle text-primary mt-0.5 flex-shrink-0"></i>
                            <span>Minimal penarikan sebesar <strong class="text-primary">Rp 10.000</strong>.</span>
                        </li>
                        <li class="flex items-start gap-3 text-xs text-slate-600">
                            <i class="fas fa-check-circle text-primary mt-0.5 flex-shrink-0"></i>
                            <span>Kelipatan nominal penarikan adalah <strong class="text-primary">Rp 1.000</strong>.</span>
                        </li>
                        <li class="flex items-start gap-3 text-xs text-slate-600">
                            <i class="fas fa-check-circle text-primary mt-0.5 flex-shrink-0"></i>
                            <span>Dana diproses sesuai antrean konfirmasi petugas BMT.</span>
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

                    <form action="{{ route('nasabah.penarikan.store') }}" method="POST" id="formPenarikan">
                        @csrf

                        <div class="mb-6">
                            <label for="jumlah" class="block text-xs font-black uppercase tracking-wider text-primary mb-2">
                                Jumlah Penarikan <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-primary font-black text-sm">Rp</span>
                                </div>
                                <input
                                    type="number"
                                    name="jumlah"
                                    id="jumlah"
                                    value="{{ old('jumlah') }}"
                                    min="10000"
                                    max="{{ $maksimalPenarikan }}"
                                    step="1000"
                                    placeholder="0"
                                    class="input-premium w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary text-base font-black text-slate-900 placeholder-slate-400"
                                    required
                                    oninput="validasiAngka(this)"
                                >
                            </div>

                            <!-- Pilihan nominal cepat -->
                            <div class="mt-3 flex flex-wrap gap-2" id="quickAmounts">
                                <button type="button" data-nominal="50000" onclick="setNominal(50000)" class="quick-chip px-3.5 py-1.5 rounded-full border border-slate-200 bg-white text-[11px] font-bold text-slate-600 hover:border-primary hover:text-primary hover:bg-mintLight/60 transition-all">Rp 50.000</button>
                                <button type="button" data-nominal="100000" onclick="setNominal(100000)" class="quick-chip px-3.5 py-1.5 rounded-full border border-slate-200 bg-white text-[11px] font-bold text-slate-600 hover:border-primary hover:text-primary hover:bg-mintLight/60 transition-all">Rp 100.000</button>
                                <button type="button" data-nominal="200000" onclick="setNominal(200000)" class="quick-chip px-3.5 py-1.5 rounded-full border border-slate-200 bg-white text-[11px] font-bold text-slate-600 hover:border-primary hover:text-primary hover:bg-mintLight/60 transition-all">Rp 200.000</button>
                                <button type="button" onclick="setNominal(maksimalPenarikan)" class="px-3.5 py-1.5 rounded-full border border-primary/30 bg-mintLight text-[11px] font-black text-primary hover:bg-primary hover:text-white transition-all">Tarik Maksimal</button>
                            </div>

                            <p class="text-xs text-slate-400 mt-3 flex items-center gap-1.5">
                                <i class="fas fa-lightbulb text-primary"></i>
                                Masukkan nominal tanpa titik/koma, contoh: 50000
                            </p>

                            <div class="mt-3 p-3 bg-amber-50 border border-amber-200 rounded-2xl">
                                <div class="flex items-start gap-2">
                                    <i class="fas fa-info-circle text-amber-500 mt-0.5"></i>
                                    <p class="text-xs text-amber-700 leading-relaxed font-medium">
                                        Saldo mengendap sebesar
                                        <strong>Rp {{ number_format($saldoMengendap, 0, ',', '.') }}</strong>
                                        harus tetap tersimpan.
                                        Maksimal penarikan Anda adalah
                                        <strong>Rp {{ number_format($maksimalPenarikan, 0, ',', '.') }}</strong>.
                                    </p>
                                </div>
                            </div>

                            <p id="pesanBatasPenarikan" class="hidden mt-2 text-xs text-rose-600 font-bold">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                Nominal penarikan melebihi batas maksimal.
                            </p>

                            <!-- Perkiraan sisa saldo -->
                            <div class="mt-3 flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-mintLight/60 border border-green-200/70">
                                <span class="text-xs font-semibold text-slate-600">Perkiraan sisa saldo</span>
                                <span id="sisaSaldo" class="text-sm font-black text-primary">Rp {{ number_format($saldoTersedia, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="tanggal_transaksi" class="block text-xs font-black uppercase tracking-wider text-primary mb-2">
                                Tanggal Penarikan <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar-alt text-primary"></i>
                                </div>
                                <input
                                    type="date"
                                    name="tanggal_transaksi"
                                    id="tanggal_transaksi"
                                    value="{{ old('tanggal_transaksi', date('Y-m-d')) }}"
                                    class="input-premium w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary text-sm font-bold text-slate-800"
                                    required
                                >
                            </div>
                            <p class="text-xs text-slate-400 mt-2 flex items-center gap-1.5">
                                <i class="fas fa-info-circle text-primary"></i>
                                Tentukan tanggal rencana pencairan saldo.
                            </p>
                        </div>

                        <div class="mb-8">
                            <label for="keterangan" class="block text-xs font-black uppercase tracking-wider text-primary mb-2">
                                Keterangan / Keperluan <span class="text-rose-500">*</span>
                            </label>
                            <textarea
                                name="keterangan"
                                id="keterangan"
                                rows="4"
                                placeholder="Contoh: Untuk keperluan pembelian peralatan sekolah / uang saku..."
                                class="input-premium w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary text-sm font-medium text-slate-800 placeholder-slate-400 resize-none"
                                required
                            >{{ old('keterangan') }}</textarea>
                            <div class="flex justify-between mt-2">
                                <p class="text-xs text-slate-400 font-medium">Berikan penjelasan singkat mengenai penarikan ini.</p>
                                <p class="text-xs text-slate-400 font-mono font-bold"><span id="charCount">0</span>/255</p>
                            </div>
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-6 border-t border-slate-100">
                            <a href="{{ route('nasabah.dashboard') }}" class="w-full sm:w-auto px-6 py-3 border border-slate-200 text-slate-600 rounded-full font-bold hover:bg-slate-50 transition-all text-xs text-center">
                                Batal
                            </a>
                            <button type="submit" id="btnSubmit" class="w-full sm:w-auto px-8 py-3 bg-primary hover:bg-primaryDark text-white rounded-full font-black flex items-center justify-center gap-2 transition-all shadow-md shadow-primary/30 text-xs">
                                <i class="fas fa-paper-plane text-xs" id="btnIcon"></i>
                                <span id="btnText">Ajukan Penarikan</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Pengajuan Berhasil! 🎉',
                text: '{{ session('success') }}',
                confirmButtonColor: '#15803d',
                confirmButtonText: 'Ke Riwayat Transaksi',
                customClass: {
                    popup: 'rounded-2xl p-4 sm:p-6',
                    confirmButton: 'rounded-xl px-5 py-2.5 font-bold text-xs'
                },
                timer: 4000,
                timerProgressBar: true
            }).then((result) => {
                if (result.isConfirmed || result.dismiss === Swal.DismissReason.timer) {
                    window.location.href = "{{ route('nasabah.riwayat') }}";
                }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal Mengajukan',
                text: '{{ session('error') }}',
                confirmButtonColor: '#e11d48',
                confirmButtonText: 'Coba Lagi',
                customClass: {
                    popup: 'rounded-2xl p-4 sm:p-6',
                    confirmButton: 'rounded-xl px-5 py-2.5 font-bold text-xs'
                }
            });
        @endif

        const form = document.getElementById('formPenarikan');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnText = document.getElementById('btnText');
        const btnIcon = document.getElementById('btnIcon');

        if (form && btnSubmit) {
            form.addEventListener('submit', function() {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
                btnText.textContent = 'Memproses Pengajuan...';
                btnIcon.className = 'fas fa-spinner fa-spin text-xs';
            });
        }

        const textarea = document.getElementById('keterangan');
        const charCount = document.getElementById('charCount');
        if (textarea && charCount) {
            charCount.textContent = textarea.value.length;

            textarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
                if(this.value.length > 255) {
                    this.value = this.value.substring(0, 255);
                    charCount.textContent = 255;
                }
            });
        }

        const saldoMengendap = {{ $saldoMengendap }};
        const saldoTersedia = {{ $saldoTersedia }};
        const maksimalPenarikan = {{ $maksimalPenarikan }};

        function formatRupiah(n) {
            return 'Rp ' + Number(n).toLocaleString('id-ID');
        }

        function validasiAngka(input) {
            const pesan = document.getElementById('pesanBatasPenarikan');
            const btnSubmit = document.getElementById('btnSubmit');

            if (input.value < 0) {
                input.value = 0;
            }

            const jumlah = Number(input.value);

            if (jumlah > maksimalPenarikan) {
                pesan.classList.remove('hidden');
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                pesan.classList.add('hidden');
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
            }

            // Perkiraan sisa saldo
            const sisa = document.getElementById('sisaSaldo');
            if (sisa) {
                sisa.textContent = formatRupiah(Math.max(0, saldoTersedia - jumlah));
                sisa.classList.toggle('text-rose-600', jumlah > maksimalPenarikan);
                sisa.classList.toggle('text-primary', jumlah <= maksimalPenarikan);
            }
        }

        // Pilihan nominal cepat
        function setNominal(n) {
            const input = document.getElementById('jumlah');
            input.value = Math.min(n, maksimalPenarikan);
            validasiAngka(input);
            input.focus();
        }

        document.querySelectorAll('.quick-chip').forEach(function (chip) {
            if (Number(chip.dataset.nominal) > maksimalPenarikan) {
                chip.disabled = true;
                chip.classList.add('opacity-40', 'cursor-not-allowed');
            }
        });

        // Sinkronkan tampilan jika ada nilai lama (old input)
        const inputJumlah = document.getElementById('jumlah');
        if (inputJumlah && inputJumlah.value) { validasiAngka(inputJumlah); }
    </script>
</body>
</html>