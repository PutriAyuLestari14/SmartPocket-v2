<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Nasabah;
use App\Models\Angsuran; 
use App\Models\RekeningTabungan; 
use App\Models\DetailTabungan; // TAMBAHAN: Untuk menghitung saldo kas
use App\Http\Controllers\NotifikasiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OperatorPeminjamanController extends Controller
{
    // tampilkan daftar peminjaman (aktif + lunas) + hitung statistiknya
    public function index()
    {
        // ambil SEMUA peminjaman yang disetujui (tidak dibatasi sisa_pinjaman > 0)
        $peminjamans = Peminjaman::with(['nasabah', 'angsurans'])
            ->whereIn('status_verifikasi', ['disetujui', 'lunas'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // transform = ubah tiap item di collection sebelum dikirim ke view
        $peminjamans->getCollection()->transform(function ($peminjaman) {
            // hitung cicilan yang udah dibayar (yang ada pokoknya)
            $jumlahSudahDibayar = $peminjaman->angsurans
                ->where('jumlah_pokok', '>', 0)
                ->unique('cicilan_ke')
                ->count();
            
            // sisa cicilan = tenor - yang udah dibayar (minimal 0)
            $peminjaman->sisa_cicilan = max(0, $peminjaman->tenor - $jumlahSudahDibayar);
            $peminjaman->jumlah_sudah_dibayar = $jumlahSudahDibayar;
            
            // TAMBAHAN: Flag untuk menandai apakah sudah lunas
            $peminjaman->is_lunas = $peminjaman->sisa_pinjaman <= 0;
            
            return $peminjaman;
        });

        // --- STATISTIK (Hanya menghitung yang BELUM LUNAS agar angka tetap akurat) ---
        
        // total pinjaman aktif (sisa pokok semua)
        $totalAktif = Peminjaman::where('status_verifikasi', 'disetujui')
            ->where('sisa_pinjaman', '>', 0)
            ->sum('sisa_pinjaman');

        // total peminjam unik (nasabah yang beda)
        $totalPeminjam = Peminjaman::where('status_verifikasi', 'disetujui')
            ->where('sisa_pinjaman', '>', 0)
            ->distinct('id_nasabah')
            ->count('id_nasabah');

        // id semua pinjaman aktif
        $idPinjamanAktif = Peminjaman::where('status_verifikasi', 'disetujui')
            ->where('sisa_pinjaman', '>', 0)
            ->pluck('id_pinjaman');

        // total jasa yang udah dibayar dari pinjaman aktif
        $jasaAktif = Angsuran::whereIn('id_pinjaman', $idPinjamanAktif)
            ->sum('jumlah_jasa');

        // total provisi = 1% dari tiap pinjaman aktif
        $provisiAktif = Peminjaman::where('status_verifikasi', 'disetujui')
            ->where('sisa_pinjaman', '>', 0)
            ->get()
            ->sum(function ($peminjaman) {
                return $peminjaman->jumlah_pinjaman * 0.01;
            });

        // kirim ke view
        return view('operator.peminjaman.index', compact(
            'peminjamans',
            'totalAktif',
            'totalPeminjam',
            'jasaAktif',
            'provisiAktif'
        ));
    }

    // simpan peminjaman baru 
    public function store(Request $request)
    {
        $request->validate([
            'id_nasabah' => 'required|exists:nasabah,id_nasabah',
            'jumlah_pinjaman' => 'required|numeric|min:50000',
            'tenor' => 'required|integer|min:1|max:24',
            'tanggal_ajuan' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after:tanggal_ajuan',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'id_nasabah.required' => 'Nasabah harus dipilih terlebih dahulu.',
            'id_nasabah.exists' => 'Nasabah tidak ditemukan.',
            'jumlah_pinjaman.min' => 'Minimal pinjaman adalah Rp 50.000.',
            'tanggal_jatuh_tempo.after' => 'Tanggal jatuh tempo harus setelah tanggal pinjam.',
        ]);

        // ==========================================
        // VALIDASI SALDO KAS BMT
        // ==========================================
        $saldoKas = $this->hitungSaldoKasBMT();
        
        if ($request->jumlah_pinjaman > $saldoKas) {
            return back()->withInput()->with('error', 
                'Gagal menyimpan peminjaman! Jumlah pinjaman (Rp ' . number_format($request->jumlah_pinjaman, 0, ',', '.') . 
                ') melebihi saldo kas BMT yang tersedia (Rp ' . number_format($saldoKas, 0, ',', '.') . '). ' .
                'Kekurangan: Rp ' . number_format($request->jumlah_pinjaman - $saldoKas, 0, ',', '.')
            );
        }

        DB::beginTransaction();

        try {
            $nasabah = Nasabah::findOrFail($request->id_nasabah);
            $petugas = auth()->user()->petugas;

            if (!$petugas) {
                throw new \Exception('Data petugas untuk akun ini tidak ditemukan.');
            }

            $jumlahPinjaman = $request->jumlah_pinjaman;
            $tenor = $request->tenor;
            
            $jasaPerBulan = $jumlahPinjaman * 0.01;
            $totalJasa = $jasaPerBulan * $tenor;

            Peminjaman::create([
                'id_nasabah' => $nasabah->id_nasabah,
                'id_petugas' => $petugas->id_petugas,
                'tanggal_ajuan' => $request->tanggal_ajuan,
                'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
                'jumlah_pinjaman' => $jumlahPinjaman,
                'tenor' => $tenor,
                'sisa_pinjaman' => $jumlahPinjaman,
                'total_jasa' => $totalJasa,
                'jasa_per_bulan' => $jasaPerBulan,
                'sisa_jasa' => $totalJasa,
                'keterangan' => $request->keterangan,
                'status_verifikasi' => 'disetujui',
            ]);

            DB::commit();

            return redirect()
                ->route('operator.peminjaman.index')
                ->with('success', 'Peminjaman a.n ' . $nasabah->nama . ' berhasil disimpan dan disetujui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan peminjaman: ' . $e->getMessage());
        }
    }

    // setujui pengajuan peminjaman
    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $nasabah = Nasabah::findOrFail($peminjaman->id_nasabah);

        DB::beginTransaction();

        try {
            $petugas = auth()->user()->petugas;

            if (!$petugas) {
                throw new \Exception('Data petugas untuk akun ini tidak ditemukan.');
            }

            $provisi = $peminjaman->jumlah_pinjaman * 0.01;
            $danaDiterima = $peminjaman->jumlah_pinjaman - $provisi;

            $peminjaman->status_verifikasi = 'disetujui';
            $peminjaman->id_petugas = $petugas->id_petugas;
            $peminjaman->save();

            NotifikasiController::kirim(
                $nasabah->id_nasabah,
                'Pinjaman Disetujui',
                'Pinjaman Rp ' . number_format($peminjaman->jumlah_pinjaman, 0, ',', '.') . ' disetujui. Nasabah dapat menerima dana Rp ' . number_format($danaDiterima, 0, ',', '.') . ' (setelah potong provisi 1%) di loket BMT.',
                'peminjaman'
            );

            DB::commit();
            return back()->with('success', 'Pinjaman disetujui! Nasabah dapat mengambil dana di BMT.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui: ' . $e->getMessage());
        }
    }

    // tolak pengajuan peminjaman
    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $nasabah = Nasabah::findOrFail($peminjaman->id_nasabah);

        DB::beginTransaction();

        try {
            $petugas = auth()->user()->petugas;

            if (!$petugas) {
                throw new \Exception('Data petugas untuk akun ini tidak ditemukan.');
            }

            $peminjaman->status_verifikasi = 'ditolak';
            $peminjaman->id_petugas = $petugas->id_petugas;
            $peminjaman->save();

            NotifikasiController::kirim(
                $nasabah->id_nasabah,
                'Pinjaman Ditolak',
                'Pinjaman Rp ' . number_format($peminjaman->jumlah_pinjaman, 0, ',', '.') . ' ditolak oleh operator.',
                'peminjaman'
            );

            DB::commit();
            return back()->with('success', 'Pinjaman ditolak.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // tampilkan halaman verifikasi peminjaman (yang pending)
    public function indexVerifikasi()
    {
        $peminjamans = Peminjaman::with('nasabah.user')
            ->where('status_verifikasi', 'pending')
            ->orderBy('tanggal_ajuan', 'desc')
            ->paginate(10);

        $pendingCount = Peminjaman::where('status_verifikasi', 'pending')->count();
        $approvedToday = Peminjaman::where('status_verifikasi', 'disetujui')->whereDate('created_at', today())->count();
        $rejectedToday = Peminjaman::where('status_verifikasi', 'ditolak')->whereDate('created_at', today())->count();

        return view('operator.verifikasi.peminjaman', compact(
            'peminjamans',
            'pendingCount',
            'approvedToday',
            'rejectedToday'
        ));
    }

    // ambil mutasi untuk satu pinjaman (buat modal mutasi)
    public function getMutasiPerPinjaman($id_pinjaman)
    {
        try {
            Log::info('getMutasiPerPinjaman called with ID: ' . $id_pinjaman);

            $pinjaman = Peminjaman::with(['nasabah', 'petugas'])->findOrFail($id_pinjaman);
            
            if (!$pinjaman) {
                throw new \Exception('Pinjaman tidak ditemukan');
            }

            $nasabah = $pinjaman->nasabah;
            
            if (!$nasabah) {
                throw new \Exception('Data nasabah tidak ditemukan');
            }

            Log::info('Pinjaman found: ' . json_encode($pinjaman->toArray()));

            $angsurans = Angsuran::with('petugas')
                ->where('id_pinjaman', $id_pinjaman)
                ->where('jumlah_pokok', '>', 0)
                ->orderBy('tanggal_pembayaran', 'asc')
                ->get();

            Log::info('Found ' . $angsurans->count() . ' angsuran records with pokok payment');

            $transaksi = [];
            $totalDebet = 0;
            $totalKredit = 0;
            $saldoBerjalan = 0;

            $jumlahPinjaman = (int)$pinjaman->jumlah_pinjaman;
            $transaksi[] = [
                'tanggal' => \Carbon\Carbon::parse($pinjaman->tanggal_ajuan)->format('d/m/Y'),
                'keterangan' => 'Pencairan Pinjaman' . ($pinjaman->keterangan ? ' - ' . $pinjaman->keterangan : ''),
                'debit' => $jumlahPinjaman,
                'kredit' => 0,
                'jenis' => 'pencairan',
                'jenis_display' => 'PENCAIRAN',
                'petugas' => $pinjaman->petugas->nama_lengkap ?? '-',
                'saldo' => $jumlahPinjaman,
            ];
            $totalDebet += $jumlahPinjaman;
            $saldoBerjalan = $jumlahPinjaman;

            foreach ($angsurans as $angsuran) {
                $jumlahPokok = (int)($angsuran->jumlah_pokok ?? 0);
                
                if ($jumlahPokok <= 0) {
                    continue;
                }
                
                $saldoBerjalan -= $jumlahPokok;
                
                $transaksi[] = [
                    'tanggal' => \Carbon\Carbon::parse($angsuran->tanggal_pembayaran)->format('d/m/Y'),
                    'keterangan' => 'Pembayaran Cicilan',
                    'debit' => 0,
                    'kredit' => $jumlahPokok,
                    'pokok' => $jumlahPokok,
                    'jasa' => (int)($angsuran->jumlah_jasa ?? 0),
                    'jenis' => 'pembayaran',
                    'jenis_display' => 'PEMBAYARAN',
                    'petugas' => $angsuran->petugas->nama_lengkap ?? '-',
                    'saldo' => $saldoBerjalan,
                ];
                $totalKredit += $jumlahPokok;
            }

            $responseData = [
                'success' => true,
                'pinjaman' => [
                    'id_pinjaman' => $pinjaman->id_pinjaman,
                    'tanggal_ajuan' => \Carbon\Carbon::parse($pinjaman->tanggal_ajuan)->format('d/m/Y'),
                    'jumlah_pinjaman' => $jumlahPinjaman,
                    'tenor' => $pinjaman->tenor,
                    'sisa_pinjaman' => (int)$pinjaman->sisa_pinjaman,
                    'status' => $pinjaman->status_verifikasi,
                ],
                'nasabah' => [
                    'no_rek' => $nasabah->no_rek ?? '-',
                    'nama' => $nasabah->nama,
                ],
                'transaksi' => $transaksi,
                'total_debet' => $totalDebet,
                'total_kredit' => $totalKredit,
                'saldo_akhir' => $saldoBerjalan,
            ];

            Log::info('Returning response: ' . json_encode($responseData));
            
            return response()->json($responseData);

        } catch (\Exception $e) {
            Log::error('Error in getMutasiPerPinjaman: ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data: ' . $e->getMessage()
            ], 500);
        }
    }

    // ambil mutasi semua pinjaman milik 1 nasabah
    public function getRekeningData($id_nasabah)
    {
        try {
            $nasabah = Nasabah::findOrFail($id_nasabah);
            
            $peminjamans = Peminjaman::where('id_nasabah', $id_nasabah)
                ->orderBy('tanggal_ajuan', 'asc')
                ->get();

            if ($peminjamans->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nasabah ini belum memiliki riwayat peminjaman.'
                ]);
            }

            $peminjamanList = [];
            $grandTotalDebet = 0;
            $grandTotalKredit = 0;

            foreach ($peminjamans as $pinjaman) {
                $angsurans = Angsuran::where('id_pinjaman', $pinjaman->id_pinjaman)
                    ->orderBy('tanggal_pembayaran', 'asc')
                    ->get();

                $transaksi = [];
                $totalDebet = 0;
                $totalKredit = 0;
                $saldoBerjalan = 0;

                $transaksi[] = [
                    'tanggal' => \Carbon\Carbon::parse($pinjaman->tanggal_ajuan)->format('d/m/Y'),
                    'keterangan' => 'Pencairan Pinjaman' . ($pinjaman->keterangan ? ' - ' . $pinjaman->keterangan : ''),
                    'debit' => $pinjaman->jumlah_pinjaman,
                    'kredit' => 0,
                    'jenis' => 'pencairan',
                    'saldo' => $pinjaman->jumlah_pinjaman,
                ];
                $totalDebet += $pinjaman->jumlah_pinjaman;
                $saldoBerjalan = $pinjaman->jumlah_pinjaman;

                foreach ($angsurans as $angsuran) {
                    $saldoBerjalan -= $angsuran->jumlah_pokok;
                    $transaksi[] = [
                        'tanggal' => \Carbon\Carbon::parse($angsuran->tanggal_pembayaran)->format('d/m/Y'),
                        'keterangan' => 'Pembayaran Cicilan',
                        'debit' => 0,
                        'kredit' => $angsuran->jumlah_pokok,
                        'pokok' => $angsuran->jumlah_pokok,
                        'jasa' => $angsuran->jumlah_jasa,
                        'jenis' => $angsuran->jenis_pembayaran ?? 'pokok',
                        'saldo' => $saldoBerjalan,
                    ];
                    $totalKredit += $angsuran->jumlah_pokok;
                }

                $peminjamanList[] = [
                    'id_pinjaman' => $pinjaman->id_pinjaman,
                    'tanggal_ajuan' => \Carbon\Carbon::parse($pinjaman->tanggal_ajuan)->format('d/m/Y'),
                    'jumlah_pinjaman' => $pinjaman->jumlah_pinjaman,
                    'tenor' => $pinjaman->tenor,
                    'sisa_pinjaman' => $pinjaman->sisa_pinjaman,
                    'status' => $pinjaman->status_verifikasi,
                    'transaksi' => $transaksi,
                    'total_debet' => $totalDebet,
                    'total_kredit' => $totalKredit,
                    'saldo_akhir' => $saldoBerjalan,
                ];

                $grandTotalDebet += $totalDebet;
                $grandTotalKredit += $totalKredit;
            }

            $grandTotalSaldo = $peminjamans->sum('sisa_pinjaman');

            return response()->json([
                'success' => true,
                'nasabah' => [
                    'no_rek' => $nasabah->no_rek ?? '-',
                    'nama' => $nasabah->nama,
                ],
                'peminjaman_list' => $peminjamanList,
                'grand_total_debet' => $grandTotalDebet,
                'grand_total_kredit' => $grandTotalKredit,
                'grand_total_saldo' => $grandTotalSaldo,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data: ' . $e->getMessage()
            ], 500);
        }
    }

    // tampilkan form input peminjaman baru
    public function create()
    {
        // Hitung saldo kas BMT (sama seperti di AdminLaporanController)
        $saldoKas = $this->hitungSaldoKasBMT();
        
        $nasabahs = Nasabah::with(['user', 'rekening'])
            ->where('kategori', 'guru')
            ->where('status', 'aktif')
            ->orderBy('nama', 'asc')
            ->get();

        return view('operator.peminjaman.create', compact('nasabahs', 'saldoKas'));
    }

    // ==========================================
    // HELPER: Hitung Saldo Kas BMT
    // ==========================================
    private function hitungSaldoKasBMT()
    {
        // 1. Total Setoran (Kas Masuk)
        $setoran = DetailTabungan::where('id_jenis_transaksi', 1)
            ->where('status', '!=', 'pending')
            ->sum('jumlah');
        
        // 2. Total Penarikan (Kas Keluar)
        $penarikan = DetailTabungan::where('id_jenis_transaksi', 2)
            ->where('status', '!=', 'pending')
            ->sum('jumlah');
        
        // 3. Total Biaya Buku (Kas Masuk)
        $biayaBuku = DetailTabungan::where('keterangan', 'like', '%biaya buku%')
            ->where('status', 'berhasil')
            ->sum('jumlah');
        
        // 4. Total Angsuran Masuk (Pokok + Jasa)
        $angsuran = Angsuran::sum(DB::raw('jumlah_pokok + jumlah_jasa'));
        
        // 5. Total Pinjaman yang Sudah Cair (Kas Keluar = Jumlah - Provisi)
        $pinjamanCair = Peminjaman::where('status_verifikasi', 'disetujui')
            ->sum(DB::raw('jumlah_pinjaman - (jumlah_pinjaman * 0.01)'));
        
        // Rumus: (Setoran + Angsuran + Biaya Buku) - (Penarikan + Pinjaman Cair)
        $saldoKas = ($setoran + $angsuran + $biayaBuku) - ($penarikan + $pinjamanCair);
        
        return max(0, $saldoKas);
    }
}