<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\KegiatanMengajar;
use Carbon\Carbon;

class AdminJurnalController extends Controller
{
    // 1. HALAMAN UTAMA MONITORING (GRID KELAS)
    public function index()
    {
        // Setup Waktu WIB
        Carbon::setLocale('id');
        $sekarang = Carbon::now('Asia/Jakarta');
        
        // Mapping Hari sesuai Database (Jumat tanpa tanda petik)
        $mapHari = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu'
        ];
        
        $hariInggris = $sekarang->format('l');
        $hariIni = $mapHari[$hariInggris];
        $tanggal = $sekarang->toDateString();

        // Ambil Semua Kelas & Hitung Statistiknya per Kelas
        $kelases = Kelas::orderBy('nama_kelas', 'asc')->get()->map(function($k) use ($hariIni, $tanggal) {
            
            // A. Target: Berapa mapel di kelas ini HARI INI?
            $target = Jadwal::where('kelas_id', $k->id)
                            ->where('hari', $hariIni)
                            ->count();

            // B. Realisasi: Berapa yang sudah ada di jurnal HARI INI?
            $realisasi = DB::table('kegiatan_mengajar')
                           ->join('jadwal_pelajaran', 'kegiatan_mengajar.jadwal_id', '=', 'jadwal_pelajaran.id')
                           ->where('jadwal_pelajaran.kelas_id', $k->id)
                           ->where('kegiatan_mengajar.tanggal', $tanggal)
                           ->count();

            // C. Hitung Persen Progress
            if ($target > 0) {
                $persen = round(($realisasi / $target) * 100);
            } else {
                $persen = 0;
            }
            
            if($persen > 100) $persen = 100;

            // Simpan data ke objek kelas untuk dipakai di View
            $k->target_hari_ini = $target;
            $k->sudah_isi = $realisasi;
            $k->persen = $persen;
            
            return $k;
        });

        return view('admin.monitoring', compact('kelases', 'hariIni', 'tanggal'));
    }

    // 2. FUNGSI API (POP-UP): Dipanggil saat Admin klik kartu kelas
    public function getJadwalKelas($id)
    {
        Carbon::setLocale('id');
        $sekarang = Carbon::now('Asia/Jakarta');
        
        $mapHari = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu'
        ];
        
        $hariInggris = $sekarang->format('l');
        $hariIni = $mapHari[$hariInggris];
        $tanggal = $sekarang->toDateString();

        // Ambil Jadwal Kelas Tersebut Hari Ini
        $jadwals = Jadwal::with(['dataGuru'])
                    ->where('kelas_id', $id)
                    ->where('hari', $hariIni)
                    ->orderBy('jam_ke', 'asc')
                    ->get()
                    ->map(function($j) use ($tanggal) {
                        
                        // Cek apakah guru ini sudah isi jurnal untuk jadwal ini?
                        $jurnal = KegiatanMengajar::where('jadwal_id', $j->id)
                                                  ->where('tanggal', $tanggal)
                                                  ->first();

                        return [
                            'jam_ke' => $j->jam_ke,
                            'mapel' => $j->mapel ?? $j->dataGuru->mapel, // Prioritas Mapel di Jadwal
                            'guru' => $j->dataGuru->nama,
                            'avatar' => 'https://ui-avatars.com/api/?name='.urlencode($j->dataGuru->nama).'&background=random',
                            'status' => $jurnal ? 'SUDAH' : 'BELUM',
                            'materi' => $jurnal ? $jurnal->materi : '-',
                            'waktu_input' => $jurnal ? Carbon::parse($jurnal->created_at)->format('H:i') : '-'
                        ];
                    });

        $kelas = Kelas::find($id);

        return response()->json([
            'nama_kelas' => $kelas->nama_kelas,
            'data' => $jadwals
        ]);
    }

    // ==========================================
    // TAMBAHAN: FITUR LOG AKTIVITAS (CCTV)
    // ==========================================
    public function logAktivitas(Request $request)
    {
        // 1. Panggil Data Log dari Database
        $query = \App\Models\ActivityLog::with(['user.guru'])->latest();

        // 2. Logika Pencarian Nama
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('guru', function($q2) use ($search) {
                      $q2->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        // 3. Logika Filter Tipe (Login/Logout/Password)
        if ($request->filled('type')) {
            if ($request->type == 'login') {
                $query->where('activity', 'like', '%Login%');
            } elseif ($request->type == 'logout') {
                $query->where('activity', 'like', '%Logout%');
            } elseif ($request->type == 'security') {
                $query->where('activity', 'like', '%Password%');
            }
        }

        // 4. Ambil Data (15 per halaman)
        $logs = $query->paginate(15)->withQueryString();

        // 5. Hitung Statistik Ringkas untuk Kartu Atas
        $today = Carbon::today();
        $stats = [
            'total_today' => \App\Models\ActivityLog::whereDate('created_at', $today)->count(),
            'login_today' => \App\Models\ActivityLog::whereDate('created_at', $today)->where('activity', 'like', '%Login%')->count(),
            'security_alert' => \App\Models\ActivityLog::where('activity', 'like', '%Password%')->count(),
        ];

        // 6. Tampilkan ke View
        return view('admin.monitoring_aktivitas', compact('logs', 'stats'));
    }
}