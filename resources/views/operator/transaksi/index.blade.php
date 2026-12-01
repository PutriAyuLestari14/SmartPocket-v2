
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transaksi - Smart Pocket BMT SMKN 11 Bandung</title>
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

        @media (max-height: 760px) { .sb-greeting { display: none; } }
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

    <!-- SIDEBAR -->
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
                <p class="text-xs text-slate-500 font-medium mt-1">Siap melayani nasabah hari ini.</p>
            </div>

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

    <!-- TOP BAR MOBILE -->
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

    <!-- KONTEN -->
    <main class="lg:ml-72 p-4 sm:p-6 lg:p-8 lg:pl-4 min-w-0">

        <header class="flex items-center justify-between gap-4 mb-6">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Manajemen Transaksi</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-mintLight text-primary border border-primary/20">
                        Operator
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Riwayat seluruh aktivitas setoran, penarikan, dan pendapatan lainnya.</p>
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
    // Olah satu transaksi menjadi data siap tampil.
    $olah = function ($item) {
        $lain   = (bool) ($item->is_pendapatan_lain_lain ?? false);
        $ket    = strtolower(trim((string) ($item->keterangan ?? '')));
        $bagi   = !$lain && str_contains($ket, 'bagi hasil');
        $setor  = !$lain && (int) $item->id_jenis_transaksi === 1;
        $tarik  = !$lain && (int) $item->id_jenis_transaksi === 2;

        if ($bagi)       { $jenis = ['Bagi Hasil', 'coins', 'bg-amber-50 text-amber-700 border-amber-200']; }
        elseif ($lain)   { $jenis = ['Pendapatan Lain-lain', 'wallet', 'bg-sky-50 text-sky-700 border-sky-200']; }
        elseif ($setor)  { $jenis = ['Setoran', 'arrow-down', 'bg-mintLight text-primary border-primary/20']; }
        elseif ($tarik)  { $jenis = ['Penarikan', 'arrow-up', 'bg-rose-50 text-rose-700 border-rose-200']; }
        else             { $jenis = ['Lainnya', 'exchange-alt', 'bg-slate-50 text-slate-700 border-slate-200']; }

        $status = $item->status;
        $sCls   = 'bg-slate-100 text-slate-700 border-slate-200';
        $sIcon  = null;

        if ($status == 'berhasil') {
            $sCls = 'bg-mintLight text-primary border-primary/20';
            $sIcon = 'check-circle';
        } elseif ($status == 'pending') {
            $sCls = 'bg-amber-50 text-amber-700 border-amber-200';
            $sIcon = 'clock';
        } elseif (in_array($status, ['ditolak', 'gagal'])) {
            $sCls = 'bg-rose-50 text-rose-700 border-rose-200';
            $sIcon = 'times-circle';
        }

        $tgl = \Carbon\Carbon::parse($item->tanggal_transaksi);

        return (object) [
            'bagi' => $bagi,
            'lain' => $lain,
            'setor' => $setor,
            'tarik' => $tarik,
            'jenisLabel' => $jenis[0],
            'jenisIcon' => $jenis[1],
            'jenisClass' => $jenis[2],
            'statusText' => ucfirst($status),
            'statusClass' => $sCls,
            'statusIcon' => $sIcon,
            'nominal' => 'Rp ' . number_format($item->jumlah, 0, ',', '.'),
            'nama' => $item->rekening->nasabah->nama ?? 'Data Tidak Ditemukan',
            'noRek' => $item->rekening->no_rek ?? '-',
            'inisial' => strtoupper(substr($item->rekening->nasabah->nama ?? 'N', 0, 1)),

            // Nama teller yang tercatat pada transaksi.
            'petugas' => $item->petugas->nama_lengkap ?? 'Tidak diketahui',

            'jam' => $tgl->copy()->timezone('Asia/Jakarta')->format('H:i') . ' WIB',
            'tanggal' => $tgl->format('d M Y'),
            'bulan' => $tgl->copy()->locale('id')->translatedFormat('F Y'),
        ];
    };

    $adaFilter = request()->filled('jenis') || request()->filled('tanggal');
@endphp

<div class="panel overflow-hidden">

    <!-- JUDUL + FILTER -->
    <div class="p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="min-w-0">
            <h3 class="text-sm font-black text-slate-900">Riwayat Transaksi</h3>
            <p class="text-xs text-slate-500 mt-0.5">Filter berdasarkan jenis atau tanggal transaksi</p>
        </div>

        <form method="GET" action="{{ route('operator.transaksi.index') }}" class="flex flex-col sm:flex-row gap-2 sm:items-center">
            <select name="jenis" onchange="this.form.submit()" class="field font-semibold cursor-pointer sm:w-auto sm:min-w-[190px]">
                <option value="">Semua Jenis</option>
                <option value="setoran" {{ request('jenis') == 'setoran' ? 'selected' : '' }}>Setoran</option>
                <option value="penarikan" {{ request('jenis') == 'penarikan' ? 'selected' : '' }}>Penarikan</option>
                <option value="pendapatan_lain_lain" {{ request('jenis') == 'pendapatan_lain_lain' ? 'selected' : '' }}>Pendapatan Lain-lain</option>
            </select>

            <input type="date" name="tanggal" value="{{ request('tanggal') }}" onchange="this.form.submit()"
                   class="field font-semibold text-slate-700 cursor-pointer sm:w-auto">

            @if($adaFilter)
                <a href="{{ route('operator.transaksi.index') }}"
                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-slate-100 hover:bg-red-50 hover:text-red-600 text-slate-600 text-xs font-black transition-colors whitespace-nowrap">
                    <i class="fas fa-rotate-left text-[10px]"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <!-- TABEL DESKTOP -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50/80">
                <tr>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider" style="min-width: 140px;">Waktu</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Nasabah</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Petugas</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-wider">Jenis</th>
                    <th class="px-6 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-wider" style="min-width: 130px;">Tarik</th>
                    <th class="px-6 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-wider" style="min-width: 130px;">Setor</th>
                    <th class="px-6 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-wider" style="min-width: 130px;">Pendapatan</th>
                    <th class="px-6 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse($transaksi as $item)
                    @php $r = $olah($item); @endphp
                    <tr class="hover:bg-mintLight/20 transition-colors">
                        <td class="px-6 py-4 align-middle">
                            @if($r->bagi)
                                <p class="text-sm font-black text-slate-900">Bagi Hasil</p>
                                <p class="text-[10px] text-slate-400 mt-0.5 font-medium">{{ $r->bulan }}</p>
                            @else
                                <p class="text-sm font-black text-slate-900">{{ $r->jam }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5 font-medium">{{ $r->tanggal }}</p>
                            @endif
                        </td>

                        <td class="px-6 py-4 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                                    <span class="text-[10px] font-black text-primary">{{ $r->inisial }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate max-w-[180px]">{{ $r->nama }}</p>
                                    <p class="text-[10px] text-slate-500 font-mono font-medium">{{ $r->noRek }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- NAMA PETUGAS -->
                        <td class="px-6 py-4 align-middle">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-lg bg-mintLight flex items-center justify-center text-primary flex-shrink-0">
                                    <i class="fas fa-user text-[10px]"></i>
                                </div>
                                <p class="text-xs font-bold text-slate-700 whitespace-nowrap">
                                    {{ $r->petugas }}
                                </p>
                            </div>
                        </td>

                        <td class="px-6 py-4 align-middle">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black border {{ $r->jenisClass }}">
                                <i class="fas fa-{{ $r->jenisIcon }} text-[8px]"></i> {{ $r->jenisLabel }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right align-middle">
                            @if($r->tarik)
                                <span class="text-sm font-black text-rose-600">{{ $r->nominal }}</span>
                            @else
                                <span class="text-slate-300 text-sm font-medium">&mdash;</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right align-middle">
                            @if($r->setor)
                                <span class="text-sm font-black text-primary">{{ $r->nominal }}</span>
                            @else
                                <span class="text-slate-300 text-sm font-medium">&mdash;</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right align-middle">
                            @if($r->lain)
                                <span class="text-sm font-black text-sky-600">{{ $r->nominal }}</span>
                            @else
                                <span class="text-slate-300 text-sm font-medium">&mdash;</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-center align-middle">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black border {{ $r->statusClass }}">
                                @if($r->statusIcon)
                                    <i class="fas fa-{{ $r->statusIcon }} text-[8px]"></i>
                                @endif
                                {{ $r->statusText }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-14 text-center">
                            <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary">
                                <i class="fas fa-receipt text-lg"></i>
                            </div>
                            <p class="text-sm font-bold text-primary">{{ $adaFilter ? 'Tidak ada transaksi yang cocok' : 'Belum ada data transaksi' }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ $adaFilter ? 'Coba ubah atau reset filter.' : 'Data akan muncul setelah ada aktivitas setoran, penarikan, atau pendapatan lainnya.' }}</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- KARTU MOBILE -->
    <div class="md:hidden divide-y divide-slate-100">
        @forelse($transaksi as $item)
            @php $r = $olah($item); @endphp

            <div class="p-4">
                <div class="flex justify-between items-start gap-3 mb-3">
                    <div class="flex items-center gap-2.5 min-w-0 flex-1">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-mintLight to-emerald-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-xs font-black text-primary">{{ $r->inisial }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ $r->nama }}</p>
                            <p class="text-[10px] text-slate-500 font-mono truncate font-medium">{{ $r->noRek }}</p>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black border flex-shrink-0 {{ $r->statusClass }}">
                        @if($r->statusIcon)
                            <i class="fas fa-{{ $r->statusIcon }} text-[7px]"></i>
                        @endif
                        {{ $r->statusText }}
                    </span>
                </div>

                <!-- NAMA PETUGAS MOBILE -->
                <div class="flex items-center gap-2 mb-3 text-[11px] text-slate-500">
                    <i class="fas fa-user text-primary"></i>
                    <span>Dilayani oleh:</span>
                    <span class="font-bold text-slate-700">{{ $r->petugas }}</span>
                </div>

                <div class="flex justify-between items-end gap-3">
                    <div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black border {{ $r->jenisClass }}">
                            <i class="fas fa-{{ $r->jenisIcon }} text-[8px]"></i> {{ $r->jenisLabel }}
                        </span>
                        <p class="text-[10px] text-slate-400 mt-1.5 font-bold">
                            @if($r->bagi)
                                {{ $r->bulan }}
                            @else
                                {{ $r->jam }} &middot; {{ $r->tanggal }}
                            @endif
                        </p>
                    </div>

                    <p class="text-sm font-black whitespace-nowrap {{ $r->tarik ? 'text-rose-600' : ($r->lain ? 'text-sky-600' : 'text-primary') }}">
                        {{ $r->tarik ? '-' : '+' }} {{ $r->nominal }}
                    </p>
                </div>
            </div>
        @empty
            <div class="px-4 py-14 text-center">
                <div class="w-12 h-12 bg-mintLight rounded-2xl flex items-center justify-center mx-auto mb-3 text-primary">
                    <i class="fas fa-receipt text-lg"></i>
                </div>
                <p class="text-sm font-bold text-primary">{{ $adaFilter ? 'Tidak ada transaksi yang cocok' : 'Belum ada data transaksi' }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $adaFilter ? 'Coba ubah atau reset filter.' : 'Data akan muncul setelah ada aktivitas.' }}</p>
            </div>
        @endforelse
    </div>

    <!-- PAGINATION -->
    @if(isset($transaksi) && $transaksi->hasPages())
        <div class="p-4 lg:p-5 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-3">
            <p class="text-[11px] text-slate-500 font-semibold">
                Menampilkan {{ $transaksi->firstItem() }}&ndash;{{ $transaksi->lastItem() }} dari {{ $transaksi->total() }} transaksi
            </p>
            <div class="flex gap-1">{{ $transaksi->appends(request()->query())->links() }}</div>
        </div>
    @endif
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

</body>
</html>
