<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Operator Smart Pocket BMT SMKN 11 Bandung</title>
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
        /* ===== SKALA TAMPILAN (ZOOM) =====
           Ubah angka 0.9 untuk mengatur ukuran tampilan di desktop.
           0.9 = 90% | 1 = 100% | 0.85 = 85%. Tidak berlaku di HP/tablet. */
        @media (min-width: 1024px) { html { zoom: 0.9; } }

        body { background-color: #FAFAFA; font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #FAFAFA; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }

        .gradient-vibrant { background: linear-gradient(135deg, #15803d 0%, #16a34a 50%, #22c55e 100%); }

        .panel {
            background: #fff;
            border: 1px solid rgba(226, 232, 240, .8);
            border-radius: 1.5rem;
            box-shadow: 0 8px 24px -8px rgba(15, 23, 42, .07);
        }
    </style>
</head>

<body class="bg-bgMain text-slate-800 antialiased min-h-screen selection:bg-mintLight selection:text-primary">

    <!-- ===================== HEADER ATAS ===================== -->
    <header class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 shadow-sm">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 gradient-vibrant rounded-xl flex items-center justify-center text-white shadow-lg shadow-primary/30 flex-shrink-0">
                    <i class="fas fa-bell text-lg"></i>
                </div>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-black text-primary leading-tight truncate">Pusat Notifikasi</h1>
                    <p class="text-[10px] sm:text-xs text-primaryDark font-bold tracking-wider truncate">SMARTPOCKET · OPERATOR BMT SMKN 11</p>
                </div>
            </div>

            <a href="{{ route('operator.dashboard') }}"
               class="px-4 py-2 bg-mintLight hover:bg-primary hover:text-white text-primary border border-primary/20 rounded-full text-xs font-bold transition-all flex items-center gap-2 shadow-sm flex-shrink-0">
                <i class="fas fa-arrow-left text-xs"></i>
                <span>Dashboard</span>
            </a>
        </div>
    </header>

    <!-- ===================== KONTEN ===================== -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-8">

        <!-- Ringkasan -->
        <div class="panel p-4 sm:p-5 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-11 h-11 rounded-2xl {{ $totalPending > 0 ? 'bg-mintLight text-primary' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $totalPending > 0 ? 'fa-bell' : 'fa-bell-slash' }}"></i>
                </span>
                <div class="min-w-0">
                    <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Notifikasi Kamu</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar pengajuan dari nasabah yang menunggu verifikasi Anda.</p>
                </div>
            </div>

            @if($totalPending > 0)
                <div class="shrink-0 flex items-center gap-2.5 px-4 py-2.5 bg-amber-50 border border-amber-200 rounded-2xl self-start sm:self-auto">
                    <span class="text-2xl font-black text-amber-600 leading-none">{{ $totalPending }}</span>
                    <span class="text-[11px] font-bold text-amber-700 leading-tight">menunggu<br>tindakan</span>
                </div>
            @endif
        </div>

        <!-- Daftar notifikasi -->
        <div class="panel overflow-hidden">
            <div class="p-5 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-sm font-black text-slate-900">Daftar Pengajuan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Penarikan dan peminjaman yang perlu diverifikasi</p>
                </div>

                @if($penarikanPending->count() > 0 || $peminjamanPending->count() > 0)
                    <!-- Filter cepat -->
                    <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-full self-start sm:self-auto">
                        <button type="button" data-filter="semua" onclick="filterNotif('semua')" class="notif-tab px-4 py-1.5 rounded-full text-[11px] font-black transition-all bg-white text-primary shadow-sm">Semua</button>
                        <button type="button" data-filter="penarikan" onclick="filterNotif('penarikan')" class="notif-tab px-4 py-1.5 rounded-full text-[11px] font-black transition-all text-slate-500 hover:text-primary">Penarikan</button>
                        <button type="button" data-filter="peminjaman" onclick="filterNotif('peminjaman')" class="notif-tab px-4 py-1.5 rounded-full text-[11px] font-black transition-all text-slate-500 hover:text-primary">Pinjaman</button>
                    </div>
                @endif
            </div>

            <div class="px-3 pb-3 flex flex-col gap-4">

                <!-- ============================= -->
                <!-- PENARIKAN -->
                <!-- ============================= -->
                @if($penarikanPending->count() > 0)
                    <div class="notif-section" data-jenis="penarikan">
                        <div class="flex items-center gap-2.5 px-2 mb-2.5">
                            <div class="w-8 h-8 bg-mintLight rounded-lg flex items-center justify-center">
                                <i class="fas fa-arrow-up text-primary text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-extrabold text-slate-900">Penarikan</h3>
                                <p class="text-[11px] text-slate-400">Menunggu verifikasi</p>
                            </div>
                            <span class="px-2.5 py-1 bg-mintLight text-primary border border-primary/20 rounded-full text-[10px] font-black">{{ $penarikanPending->count() }}</span>
                        </div>

                        <div class="flex flex-col gap-2">
                            @foreach($penarikanPending as $trx)
                                <div class="relative overflow-hidden flex items-start justify-between gap-3 p-4 rounded-2xl border bg-mintLight/40 border-primary/25 transition-colors">
                                    <!-- GARIS HIJAU DISAMPING -->
                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary"></div>

                                    <div class="flex items-start gap-3.5 flex-1 min-w-0">
                                        <!-- ICON -->
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-primary text-white">
                                            <i class="fas fa-arrow-up text-sm"></i>
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                                <h3 class="text-sm leading-snug text-primaryDark font-black">
                                                    {{ $trx->rekening->nasabah->nama }}
                                                </h3>
                                                <span class="px-2 py-0.5 bg-primary text-white text-[10px] font-black uppercase tracking-wider rounded-full">Baru</span>
                                            </div>

                                            <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed mb-2.5 break-words">
                                                Mengajukan penarikan saldo sebesar <strong class="text-slate-900">Rp {{ number_format($trx->jumlah, 0, ',', '.') }}</strong>
                                            </p>

                                            <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-400">
                                                <i class="far fa-clock"></i>
                                                <span>{{ $trx->tanggal_transaksi->timezone('Asia/Jakarta')->format('d M Y • H:i') }} WIB</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- TOMBOL AKSI -->
                                    <a href="{{ route('operator.verifikasi.index') }}"
                                       class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primaryDark text-white text-xs font-black rounded-full shadow-md shadow-primary/30 transition-all"
                                       title="Proses Verifikasi">
                                        <i class="fas fa-check text-xs"></i>
                                        <span class="hidden sm:inline">Proses</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- ============================= -->
                <!-- PEMINJAMAN -->
                <!-- ============================= -->
                @if($peminjamanPending->count() > 0)
                    <div class="notif-section" data-jenis="peminjaman">
                        <div class="flex items-center gap-2.5 px-2 mb-2.5">
                            <div class="w-8 h-8 bg-mintLight rounded-lg flex items-center justify-center">
                                <i class="fas fa-hand-holding-dollar text-primary text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-extrabold text-slate-900">Pengajuan Pinjaman</h3>
                                <p class="text-[11px] text-slate-400">Menunggu verifikasi</p>
                            </div>
                            <span class="px-2.5 py-1 bg-mintLight text-primary border border-primary/20 rounded-full text-[10px] font-black">{{ $peminjamanPending->count() }}</span>
                        </div>

                        <div class="flex flex-col gap-2">
                            @foreach($peminjamanPending as $pinjaman)
                                <div class="relative overflow-hidden flex items-start justify-between gap-3 p-4 rounded-2xl border bg-mintLight/40 border-primary/25 transition-colors">
                                    <!-- GARIS HIJAU DISAMPING -->
                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary"></div>

                                    <div class="flex items-start gap-3.5 flex-1 min-w-0">
                                        <!-- ICON -->
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-primary text-white">
                                            <i class="fas fa-hand-holding-dollar text-sm"></i>
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                                <h3 class="text-sm leading-snug text-primaryDark font-black">
                                                    {{ $pinjaman->nasabah->nama }}
                                                </h3>
                                                <span class="px-2 py-0.5 bg-primary text-white text-[10px] font-black uppercase tracking-wider rounded-full">Baru</span>
                                            </div>

                                            <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed mb-2 break-words">
                                                Mengajukan pinjaman baru sebesar <strong class="text-slate-900">Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}</strong>
                                            </p>

                                            <div class="flex flex-wrap gap-2 mb-2.5">
                                                <span class="px-2.5 py-1 bg-white border border-slate-200 text-slate-600 rounded-full text-[10px] font-bold">
                                                    Tenor {{ $pinjaman->tenor }} bulan
                                                </span>
                                                <span class="px-2.5 py-1 bg-amber-50 border border-amber-200 text-amber-700 rounded-full text-[10px] font-black">
                                                    Pending
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-400">
                                                <i class="far fa-clock"></i>
                                                <span>{{ \Carbon\Carbon::parse($pinjaman->tanggal_ajuan)->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- TOMBOL AKSI -->
                                    <a href="{{ route('operator.peminjaman.index') }}"
                                       class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 bg-primary hover:bg-primaryDark text-white text-xs font-black rounded-full shadow-md shadow-primary/30 transition-all"
                                       title="Proses Pengajuan">
                                        <i class="fas fa-check text-xs"></i>
                                        <span class="hidden sm:inline">Proses</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- ============================= -->
                <!-- EMPTY STATE -->
                <!-- ============================= -->
                @if($penarikanPending->count() === 0 && $peminjamanPending->count() === 0)
                    <div class="text-center py-12 px-4">
                        <div class="w-14 h-14 bg-mintLight text-primary rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-sm">
                            <i class="fas fa-bell-slash text-xl"></i>
                        </div>
                        <h4 class="text-sm font-black text-primary mb-1">Belum Ada Notifikasi</h4>
                        <p class="text-xs text-slate-400 max-w-sm mx-auto">
                            Notifikasi baru terkait pengajuan penarikan dan peminjaman dari nasabah akan muncul di sini.
                        </p>
                    </div>
                @endif

                <!-- Tampil jika filter tidak menemukan hasil -->
                <div id="notifEmpty" class="hidden text-center py-10 px-4">
                    <div class="w-12 h-12 bg-mintLight text-primary rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-check-double text-lg"></i>
                    </div>
                    <h4 class="text-sm font-black text-slate-700 mb-1">Tidak Ada Pengajuan</h4>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto">Tidak ada pengajuan menunggu untuk jenis yang dipilih.</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <p class="mt-10 text-center text-[10px] text-slate-400 font-bold">
            Smart Pocket • BMT SMKN 11 Bandung
        </p>

    </main>

    <script>
        function filterNotif(mode) {
            const sections = document.querySelectorAll('.notif-section');
            const empty = document.getElementById('notifEmpty');
            let tampil = 0;

            sections.forEach(function (sec) {
                const cocok = mode === 'semua' || sec.dataset.jenis === mode;
                sec.style.display = cocok ? '' : 'none';
                if (cocok) tampil++;
            });

            if (empty) {
                empty.classList.toggle('hidden', !(sections.length > 0 && tampil === 0));
            }

            document.querySelectorAll('.notif-tab').forEach(function (tab) {
                const aktif = tab.dataset.filter === mode;
                tab.classList.toggle('bg-white', aktif);
                tab.classList.toggle('text-primary', aktif);
                tab.classList.toggle('shadow-sm', aktif);
                tab.classList.toggle('text-slate-500', !aktif);
            });
        }
    </script>
</body>
</html>