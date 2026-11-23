<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Smart Pocket BMT SMKN 11 Bandung</title>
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

    @php
        $jmlBelumDibaca = $belumDibaca ?? 0;
    @endphp

    <!-- ===================== HEADER ATAS ===================== -->
    <header class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 shadow-sm">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 gradient-vibrant rounded-xl flex items-center justify-center text-white shadow-lg shadow-primary/30 flex-shrink-0">
                    <i class="fas fa-bell text-lg"></i>
                </div>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-black text-primary leading-tight truncate">Pusat Notifikasi</h1>
                    <p class="text-[10px] sm:text-xs text-primaryDark font-bold tracking-wider truncate">SMARTPOCKET · BMT SMKN 11 BANDUNG</p>
                </div>
            </div>

            <a href="{{ route('nasabah.dashboard') }}"
               class="px-4 py-2 bg-mintLight hover:bg-primary hover:text-white text-primary border border-primary/20 rounded-full text-xs font-bold transition-all flex items-center gap-2 shadow-sm flex-shrink-0">
                <i class="fas fa-arrow-left text-xs"></i>
                <span>Dashboard</span>
            </a>
        </div>
    </header>

    <!-- ===================== KONTEN ===================== -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-8">

        <!-- Ringkasan + tombol baca semua -->
        <div class="panel p-4 sm:p-5 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-11 h-11 rounded-2xl {{ $jmlBelumDibaca > 0 ? 'bg-mintLight text-primary' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $jmlBelumDibaca > 0 ? 'fa-bell' : 'fa-bell-slash' }}"></i>
                </span>
                <div class="min-w-0">
                    <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Notifikasi Kamu</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $jmlBelumDibaca > 0 ? $jmlBelumDibaca . ' notifikasi belum dibaca' : 'Semua notifikasi sudah dibaca' }}
                    </p>
                </div>
            </div>

            @if(isset($belumDibaca) && $belumDibaca > 0)
                <form action="{{ route('nasabah.notifikasi.read-all') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-primary hover:bg-primaryDark text-white text-xs font-black rounded-full shadow-md shadow-primary/30 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-check-double text-xs"></i>
                        <span>Tandai Semua Sudah Dibaca</span>
                    </button>
                </form>
            @endif
        </div>

        <!-- Alert sukses -->
        @if(session('success'))
            <div class="mb-5 p-3.5 bg-mintLight border border-primary/30 rounded-2xl flex items-center gap-3 text-primaryDark text-xs sm:text-sm font-bold">
                <div class="w-6 h-6 rounded-lg bg-primary text-white flex items-center justify-center shrink-0">
                    <i class="fas fa-check text-xs"></i>
                </div>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <!-- Daftar notifikasi -->
        <div class="panel overflow-hidden">
            <div class="p-5 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-sm font-black text-slate-900">Daftar Pemberitahuan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Transaksi dan pembaruan sistem</p>
                </div>

                <!-- Filter cepat -->
                <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-full self-start sm:self-auto">
                    <button type="button" data-filter="semua" onclick="filterNotif('semua')" class="notif-tab px-4 py-1.5 rounded-full text-[11px] font-black transition-all bg-white text-primary shadow-sm">Semua</button>
                    <button type="button" data-filter="baru" onclick="filterNotif('baru')" class="notif-tab px-4 py-1.5 rounded-full text-[11px] font-black transition-all text-slate-500 hover:text-primary">Belum Dibaca</button>
                </div>
            </div>

            <div class="px-3 pb-3 flex flex-col gap-2">
                @forelse($notifikasis as $notif)
                    @php $baru = $notif->status == 'belum dibaca'; @endphp

                    <div class="notif-item relative overflow-hidden flex items-start justify-between gap-3 p-4 rounded-2xl border transition-colors {{ $baru ? 'bg-mintLight/40 border-primary/25' : 'bg-white border-slate-100 hover:bg-bgMain hover:border-slate-200' }}"
                         data-baru="{{ $baru ? '1' : '0' }}">

                        @if($baru)
                            <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary"></div>
                        @endif

                        <div class="flex items-start gap-3.5 flex-1 min-w-0">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $baru ? 'bg-primary text-white' : 'bg-slate-100 text-slate-400' }}">
                                <i class="fas {{ $baru ? 'fa-envelope' : 'fa-envelope-open' }} text-sm"></i>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <h3 class="text-sm leading-snug {{ $baru ? 'text-primaryDark font-black' : 'text-slate-800 font-bold' }}">
                                        {{ $notif->judul }}
                                    </h3>

                                    @if($baru)
                                        <span class="px-2 py-0.5 bg-primary text-white text-[10px] font-black uppercase tracking-wider rounded-full">Baru</span>
                                    @endif
                                </div>

                                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed mb-2.5 break-words">
                                    {{ $notif->pesan }}
                                </p>

                                <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-400">
                                    <i class="far fa-clock"></i>
                                    <span>{{ $notif->tanggal_kirim->format('d M Y, H:i') }} WIB</span>
                                </div>
                            </div>
                        </div>

                        @if($baru)
                            <form action="{{ route('nasabah.notifikasi.read', $notif->id_notifikasi) }}" method="POST" class="shrink-0">
                                @csrf
                                <button type="submit" class="w-9 h-9 flex items-center justify-center text-slate-400 hover:text-primary hover:bg-white border border-transparent hover:border-primary/20 rounded-xl transition-all" title="Tandai Sudah Dibaca" aria-label="Tandai Sudah Dibaca">
                                    <i class="fas fa-check-circle text-lg"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-12 px-4">
                        <div class="w-14 h-14 bg-mintLight text-primary rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-sm">
                            <i class="fas fa-bell-slash text-xl"></i>
                        </div>
                        <h4 class="text-sm font-black text-primary mb-1">Belum Ada Notifikasi</h4>
                        <p class="text-xs text-slate-400 max-w-sm mx-auto">
                            Notifikasi baru terkait riwayat penarikan, peminjaman, dan sistem akan muncul di sini.
                        </p>
                    </div>
                @endforelse

                <!-- Tampil jika filter tidak menemukan hasil -->
                <div id="notifEmpty" class="hidden text-center py-10 px-4">
                    <div class="w-12 h-12 bg-mintLight text-primary rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-check-double text-lg"></i>
                    </div>
                    <h4 class="text-sm font-black text-slate-700 mb-1">Semua Sudah Dibaca</h4>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto">Tidak ada notifikasi yang belum dibaca di halaman ini.</p>
                </div>
            </div>

            @if(method_exists($notifikasis, 'hasPages') && $notifikasis->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $notifikasis->links() }}
                </div>
            @endif
        </div>
    </main>

    <script>
        function filterNotif(mode) {
            const items = document.querySelectorAll('.notif-item');
            const empty = document.getElementById('notifEmpty');
            let tampil = 0;

            items.forEach(function (item) {
                const cocok = mode === 'semua' || item.dataset.baru === '1';
                item.style.display = cocok ? '' : 'none';
                if (cocok) tampil++;
            });

            if (empty) {
                empty.classList.toggle('hidden', !(items.length > 0 && tampil === 0));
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