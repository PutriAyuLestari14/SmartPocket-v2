<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile & Pengaturan - Smart Pocket BMT SMKN 11 Bandung</title>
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

        .chip {
            background: linear-gradient(135deg, #FCD34D 0%, #FBBF24 50%, #D97706 100%);
            border-radius: 4px;
            position: relative;
        }
        .chip::before {
            content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px;
            background: rgba(0,0,0,0.15);
        }
        .chip::after {
            content: ''; position: absolute; left: 33%; right: 33%; top: 0; bottom: 0;
            border-left: 1px solid rgba(0,0,0,0.15); border-right: 1px solid rgba(0,0,0,0.15);
        }

        .hover-lift { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 12px 20px -5px rgba(21, 128, 61, 0.12); }

        .panel {
            background: #fff;
            border: 1px solid rgba(226, 232, 240, .8);
            border-radius: 1.5rem;
            box-shadow: 0 8px 24px -8px rgba(15, 23, 42, .07);
        }

        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes backdropIn { from { opacity: 0; } to { opacity: 1; } }
        .modal-in { animation: modalIn 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .backdrop-in { animation: backdropIn 0.2s ease-out; }

        @media (max-height: 760px) { .sb-greeting { display: none; } }
    </style>
</head>
<body class="bg-bgMain text-slate-800 antialiased selection:bg-mintLight selection:text-primary">

    @php
        $user      = auth()->user();
        $nasabah   = $user->nasabah;
        $isGuru    = ($nasabah->kategori ?? null) == 'guru';
        $kategori  = $nasabah->kategori ?? 'Siswa';
        $namaDepan = explode(' ', trim($user->name))[0];
        $inisial   = strtoupper(substr($user->name, 0, 1));

        // CEK APAKAH FILE GAMBAR BENERAN ADA DI FOLDER STORAGE
        $photoPath = $nasabah->photo ?? null;
        $photoUrl = null;
        if ($photoPath) {
            if (file_exists(storage_path('app/public/' . $photoPath))) {
                $photoUrl = asset('storage/' . $photoPath);
            }
        }

        $saldoRekening = $nasabah && $nasabah->rekening ? $nasabah->rekening->saldo : 0;
        $pendingNotif  = \App\Models\DetailTabungan::where('status', 'pending')->count();
    @endphp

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
                   class="flex items-center gap-3 px-4 py-2.5 bg-primaryDark text-white rounded-full text-sm font-bold shadow-md shadow-primary/25">
                    <i class="fas fa-cog w-4 text-center text-xs"></i> Pengaturan Profile
                </a>
            </nav>

            <div class="px-5 pt-3 pb-3">
                <p class="text-[11px] font-semibold text-slate-400">Saldo Rekening Saat Ini</p>
                <div class="flex items-center justify-between gap-2 mt-0.5">
                    <p class="text-xl font-black text-primary tracking-tight truncate">Rp {{ number_format($saldoRekening, 0, ',', '.') }}</p>
                    <span class="w-7 h-7 rounded-full bg-mintLight text-primary flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-wallet text-[11px]"></i>
                    </span>
                </div>
            </div>

            <div class="m-3 mt-0 p-2.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full overflow-hidden gradient-vibrant text-white font-black text-sm flex items-center justify-center border-2 border-white shadow-md shadow-primary/20 flex-shrink-0 relative">
                    <span id="navAvatarInitial" class="@if($photoUrl) hidden @endif">{{ $inisial }}</span>
                    <img id="navAvatarPreview" src="{{ $photoUrl ?? '' }}" alt="Profile" class="w-full h-full object-cover absolute inset-0 @if(!$photoUrl) hidden @endif">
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
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Profile & Pengaturan</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        {{ $kategori }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Kelola data diri, keamanan akun, dan informasi tabungan Anda.</p>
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

        <!-- Notifikasi hasil simpan / error -->
        @if (session('success'))
            <div class="mb-5 p-3.5 bg-mintLight border border-primary/30 rounded-2xl flex items-start gap-3">
                <i class="fas fa-check-circle text-primary text-sm mt-0.5"></i>
                <p class="text-xs font-bold text-primaryDark">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 p-3.5 bg-red-50 border border-red-200 rounded-2xl flex items-start gap-3">
                <i class="fas fa-exclamation-circle text-red-500 text-sm mt-0.5"></i>
                <p class="text-xs font-bold text-red-700">{{ session('error') }}</p>
            </div>
        @endif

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

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

            <!-- ============ KOLOM KIRI ============ -->
            <div class="xl:col-span-8 min-w-0">
                <div class="panel p-5 sm:p-6 lg:p-8">
                    <div class="flex items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="min-w-0">
                            <h3 class="text-base font-black text-slate-900">Identitas & Data Pribadi</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Pastikan data yang dimasukkan sesuai dokumen resmi.</p>
                        </div>
                        <span class="px-3 py-1 bg-mintLight border border-primary/20 text-primary rounded-full text-[11px] font-bold flex items-center gap-1.5 flex-shrink-0">
                            <span class="w-1.5 h-1.5 bg-primary rounded-full animate-pulse"></span> Nasabah Aktif
                        </span>
                    </div>

                    <form id="formProfile" action="{{ route('nasabah.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <!-- Foto profil -->
                        <div class="flex flex-col sm:flex-row items-center gap-6 mb-8 p-5 sm:p-6 bg-mintLight/40 rounded-3xl border border-green-200/60">
                            <div class="relative shrink-0">
                                <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-full overflow-hidden border-4 border-white shadow-xl shadow-primary/10 bg-slate-100 flex items-center justify-center text-slate-400 relative">
                                    <i class="fas fa-user text-4xl @if($photoUrl) hidden @endif" id="avatarPlaceholder"></i>
                                    <img id="avatarPreview" src="{{ $photoUrl ?? '' }}" alt="Foto Profile" class="w-full h-full object-cover absolute inset-0 @if(!$photoUrl) hidden @endif">
                                </div>
                            </div>

                            <div class="flex-1 text-center sm:text-left w-full min-w-0">
                                <label class="block text-sm font-black text-slate-900 mb-2">Foto Profil</label>

                                <div class="mt-1 flex flex-col sm:flex-row justify-center sm:justify-start items-center gap-3">
                                    <label for="inputPhoto" class="cursor-pointer bg-primary hover:bg-primaryDark text-white px-5 py-2.5 rounded-full text-xs font-bold transition-all shadow-md shadow-primary/20 inline-flex items-center gap-2">
                                        <i class="fas fa-camera"></i> Pilih Foto
                                    </label>

                                    <input type="file" name="photo" id="inputPhoto" class="hidden" accept="image/jpeg,image/png,image/jpg">

                                    <span class="text-xs text-slate-500 font-medium truncate max-w-[200px] sm:max-w-xs" id="fileName">Belum ada file dipilih</span>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-2">Format: JPG, PNG, JPEG. Maksimal ukuran 2MB.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                            <div>
                                <label class="block text-xs font-black text-slate-700 mb-2">Username / NIS</label>
                                <div class="relative">
                                    <input type="text" value="{{ auth()->user()->username }}" readonly class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-2xl text-xs font-medium text-slate-500 cursor-not-allowed pl-10">
                                    <i class="fas fa-lock absolute left-3.5 top-3.5 text-slate-400 text-xs"></i>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-700 mb-2">Nama Lengkap</label>
                                <div class="relative">
                                    <input type="text" value="{{ auth()->user()->nasabah->nama ?? '' }}" readonly class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-2xl text-xs font-semibold text-slate-500 cursor-not-allowed pl-10">
                                    <i class="fas fa-lock absolute left-3.5 top-3.5 text-slate-400 text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-xs font-black text-slate-700 mb-2">Alamat Lengkap</label>
                            <textarea name="alamat" id="inputAlamat" rows="3" required class="w-full px-4 py-3 bg-white border border-slate-200 rounded-2xl text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">{{ old('alamat', auth()->user()->nasabah->alamat ?? '') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
                            <div>
                                <label class="block text-xs font-black text-slate-700 mb-2">Tanggal Terdaftar</label>
                                <div class="relative">
                                    <input type="text" value="{{ auth()->user()->nasabah ? \Carbon\Carbon::parse(auth()->user()->nasabah->tanggal_daftar)->format('d M Y') : '-' }}" readonly class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-2xl text-xs font-medium text-slate-500 cursor-not-allowed pl-10">
                                    <i class="fas fa-calendar-alt absolute left-3.5 top-3.5 text-slate-400 text-xs"></i>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-700 mb-2">Status Akun</label>
                                <div class="px-4 py-3 bg-mintLight border border-primary/20 rounded-2xl text-xs font-bold text-primary flex items-center justify-between">
                                    <span class="flex items-center gap-2">
                                        <i class="fas fa-shield-alt text-primary"></i> Terverifikasi Total
                                    </span>
                                    <i class="fas fa-check-circle text-primary"></i>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-slate-100">
                            <button type="button" onclick="openProfileModal()" class="w-full sm:w-auto px-7 py-3 bg-primary hover:bg-primaryDark text-white text-xs font-black rounded-full shadow-md shadow-primary/30 transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-save text-xs"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ============ KOLOM KANAN ============ -->
            <div class="xl:col-span-4 space-y-5 min-w-0">

                <!-- Kartu rekening -->
                <div class="gradient-primary rounded-3xl p-5 sm:p-6 text-white relative overflow-hidden flex flex-col justify-between min-h-[210px] hover-lift group">
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="absolute -bottom-16 -left-10 w-48 h-48 bg-white/5 rounded-full"></div>

                    <div class="flex justify-between items-start relative z-10 gap-3">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="chip w-10 h-7 shadow-inner"></div>
                            <i class="fas fa-wifi text-white/40 text-sm rotate-90"></i>
                        </div>
                        <span class="px-3 py-1 bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-[10px] font-bold uppercase tracking-wider text-emerald-200 flex items-center gap-1.5 whitespace-nowrap">
                            <i class="fas fa-piggy-bank text-accent"></i> Tabungan
                        </span>
                    </div>

                    <div class="my-4 relative z-10">
                        <p class="text-[10px] text-emerald-100 uppercase tracking-widest font-bold mb-1">Saldo Aktif</p>
                        <h3 class="text-2xl sm:text-3xl font-black tracking-tight text-white break-all">
                            Rp {{ auth()->user()->nasabah->rekening ? number_format(auth()->user()->nasabah->rekening->saldo, 0, ',', '.') : '0' }}
                        </h3>
                    </div>

                    <div class="pt-3 border-t border-white/15 flex justify-between items-end gap-3 relative z-10 text-xs">
                        <div class="min-w-0">
                            <p class="text-[9px] text-emerald-200/80 uppercase tracking-widest font-semibold">Nomor Rekening</p>
                            <p class="font-mono tracking-widest font-semibold text-white text-[11px] sm:text-sm truncate">{{ auth()->user()->nasabah->rekening->no_rek ?? 'BELUM ADA' }}</p>
                        </div>
                        <div class="text-right min-w-0">
                            <p class="text-[9px] text-emerald-200/80 uppercase tracking-widest font-semibold">Pemilik</p>
                            <p class="font-bold uppercase text-[11px] text-white truncate max-w-[130px]">{{ auth()->user()->name }}</p>
                        </div>
                    </div>
                </div>

                <!-- Keamanan akun -->
                <div class="panel p-5 sm:p-6">
                    <div class="mb-5 pb-3 border-b border-slate-100">
                        <h3 class="text-base font-black text-slate-900">Keamanan Akun</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Perbarui kata sandi secara berkala.</p>
                    </div>

                    <form id="formPassword" action="{{ route('nasabah.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-black text-slate-700 mb-1.5">Sandi Saat Ini</label>
                                <div class="relative">
                                    <input type="password" name="current_password" id="inputCurrentPass" required class="w-full px-4 py-2.5 pr-10 bg-white border border-slate-200 rounded-2xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                    <button type="button" onclick="togglePass('inputCurrentPass', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-primary transition-colors" aria-label="Tampilkan sandi">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-700 mb-1.5">Sandi Baru</label>
                                <div class="relative">
                                    <input type="password" name="password" id="inputNewPass" required class="w-full px-4 py-2.5 pr-10 bg-white border border-slate-200 rounded-2xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                    <button type="button" onclick="togglePass('inputNewPass', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-primary transition-colors" aria-label="Tampilkan sandi">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1.5">Minimal 6 karakter.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-700 mb-1.5">Konfirmasi Sandi Baru</label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" id="inputConfirmPass" required class="w-full px-4 py-2.5 pr-10 bg-white border border-slate-200 rounded-2xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                    <button type="button" onclick="togglePass('inputConfirmPass', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-primary transition-colors" aria-label="Tampilkan sandi">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="button" onclick="openPasswordModal()" class="w-full mt-6 py-3 bg-primary hover:bg-primaryDark text-white text-xs font-black rounded-full shadow-md shadow-primary/30 transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-key text-xs text-white/80"></i> Perbarui Kata Sandi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- ═══ MODAL KONFIRMASI PROFILE ═══ -->
    <div id="profileModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-primaryDark/60 backdrop-blur-sm backdrop-in" onclick="closeProfileModal()"></div>

        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden modal-in">
            <div class="gradient-vibrant px-6 py-6 text-white relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                <div class="relative z-10 flex items-center gap-4">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-edit text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold">Konfirmasi Update Profile</h3>
                        <p class="text-xs text-emerald-100 mt-0.5">Pastikan data sudah benar sebelum disimpan</p>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-3">
                <div class="flex justify-between items-start py-2.5 border-b border-slate-100 gap-3">
                    <span class="text-xs text-slate-500 font-semibold flex-shrink-0">Alamat Baru</span>
                    <span id="modalAlamat" class="text-xs font-semibold text-slate-700 text-right max-w-[200px] line-clamp-2">-</span>
                </div>

                <div class="flex justify-between items-center py-2.5 border-b border-slate-100 gap-3">
                    <span class="text-xs text-slate-500 font-semibold flex-shrink-0">Foto Profile</span>
                    <span id="modalPhoto" class="text-xs font-bold text-primary truncate max-w-[200px]">-</span>
                </div>

                <div class="bg-mintLight border border-primary/20 rounded-2xl px-4 py-3 flex gap-2">
                    <i class="fas fa-info-circle text-primary text-xs mt-0.5"></i>
                    <p class="text-[11px] text-primary leading-relaxed font-semibold">
                        Username dan nama lengkap tidak dapat diubah. Hubungi admin jika ada kesalahan.
                    </p>
                </div>
            </div>

            <div class="p-6 pt-0 flex gap-3">
                <button type="button" onclick="closeProfileModal()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full font-bold text-sm transition-colors">
                    Batal
                </button>
                <button type="button" onclick="submitProfile()" class="flex-1 py-3 bg-primary hover:bg-primaryDark text-white rounded-full font-extrabold text-sm transition-colors flex items-center justify-center gap-2 shadow-md shadow-primary/20">
                    <i class="fas fa-check text-xs"></i> Ya, Simpan
                </button>
            </div>
        </div>
    </div>

    <!-- ═══ MODAL KONFIRMASI PASSWORD ═══ -->
    <div id="passwordModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-primaryDark/60 backdrop-blur-sm backdrop-in" onclick="closePasswordModal()"></div>

        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden modal-in">
            <div class="gradient-primary px-6 py-6 text-white relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                <div class="relative z-10 flex items-center gap-4">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-key text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold">Konfirmasi Ubah Sandi</h3>
                        <p class="text-xs text-emerald-100 mt-0.5">Pastikan sandi baru sudah benar</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="bg-amber-50 border border-amber-200 rounded-2xl px-4 py-3 flex gap-2 mb-2">
                    <i class="fas fa-exclamation-triangle text-amber-600 text-xs mt-0.5"></i>
                    <p class="text-[11px] text-amber-800 leading-relaxed font-semibold">
                        Sandi Anda akan langsung diubah secara permanen. Demi keamanan, silakan login ulang setelahnya.
                    </p>
                </div>
            </div>

            <div class="p-6 pt-0 flex gap-3">
                <button type="button" onclick="closePasswordModal()" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full font-bold text-sm transition-colors">
                    Batal
                </button>
                <button type="button" onclick="submitPassword()" class="flex-1 py-3 bg-primary hover:bg-primaryDark text-white rounded-full font-extrabold text-sm transition-colors flex items-center justify-center gap-2 shadow-md shadow-primary/20">
                    <i class="fas fa-check text-xs"></i> Ya, Ubah
                </button>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        /* LIVE PREVIEW FOTO PROFIL */
        document.getElementById('inputPhoto').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const fileNameDisplay = document.getElementById('fileName');

            if (file) {
                fileNameDisplay.textContent = file.name;

                const reader = new FileReader();
                reader.onload = function(e) {
                    // 1. Update foto besar di form
                    const avatarPreview = document.getElementById('avatarPreview');
                    const avatarPlaceholder = document.getElementById('avatarPlaceholder');

                    avatarPreview.src = e.target.result;
                    avatarPreview.classList.remove('hidden');
                    avatarPlaceholder.classList.add('hidden');

                    // 2. Update foto kecil di sidebar
                    const navAvatarPreview = document.getElementById('navAvatarPreview');
                    const navAvatarInitial = document.getElementById('navAvatarInitial');

                    if (navAvatarPreview && navAvatarInitial) {
                        navAvatarPreview.src = e.target.result;
                        navAvatarPreview.classList.remove('hidden');
                        navAvatarInitial.classList.add('hidden');
                    }
                }
                reader.readAsDataURL(file);
            } else {
                fileNameDisplay.textContent = 'Belum ada file dipilih';
            }
        });

        /* TOGGLE PASSWORD VISIBILITY */
        function togglePass(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        /* PROFILE MODAL */
        function openProfileModal() {
            const alamat = document.getElementById('inputAlamat').value.trim();
            const photoInput = document.getElementById('inputPhoto');

            if (!alamat) {
                alert('Alamat wajib diisi!');
                return;
            }

            document.getElementById('modalAlamat').textContent = alamat;
            document.getElementById('modalPhoto').textContent = photoInput.files.length > 0
                ? photoInput.files[0].name
                : 'Tidak diubah';

            const modal = document.getElementById('profileModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeProfileModal() {
            const modal = document.getElementById('profileModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitProfile() {
            document.getElementById('formProfile').submit();
        }

        /* PASSWORD MODAL */
        function openPasswordModal() {
            const current = document.getElementById('inputCurrentPass').value;
            const newPass = document.getElementById('inputNewPass').value;
            const confirm = document.getElementById('inputConfirmPass').value;

            if (!current || !newPass || !confirm) {
                alert('Semua kolom sandi wajib diisi!');
                return;
            }

            if (newPass !== confirm) {
                alert('Konfirmasi sandi baru tidak sama!');
                return;
            }

            if (newPass.length < 6) {
                alert('Sandi baru minimal 6 karakter!');
                return;
            }

            const modal = document.getElementById('passwordModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closePasswordModal() {
            const modal = document.getElementById('passwordModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitPassword() {
            document.getElementById('formPassword').submit();
        }
    </script>
</body>
</html>