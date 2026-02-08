<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Jadwal;
use App\Models\KegiatanMengajar;
use App\Models\User;
use App\Models\ActivityLog; 
use Carbon\Carbon;

class AdminController extends Controller
{
    // ==========================================
    // 1. DASHBOARD ADMIN
    // ==========================================
    public function index() {
        Carbon::setLocale('id');
        $sekarang = Carbon::now('Asia/Jakarta'); 
        $hariInggris = $sekarang->format('l'); 
        $mapHari = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $hariIni = $mapHari[$hariInggris]; 
        $tanggal = $sekarang->toDateString(); 

        $totalGuru  = Guru::count();
        $totalSiswa = Siswa::count();
        $totalKelas = Kelas::count(); 

        $jurnalMasuk = KegiatanMengajar::whereDate('tanggal', $tanggal)->get()->unique('jadwal_id')->count();
        $targetJadwalHariIni = Jadwal::where('hari', $hariIni)->count();
        
        $persen = ($targetJadwalHariIni > 0) ? round(($jurnalMasuk / $targetJadwalHariIni) * 100) : 0;
        if($persen > 100) $persen = 100;

        $rekapAbsensi = DB::table('detail_presensis')
                        ->join('presensis', 'detail_presensis.presensi_id', '=', 'presensis.id')
                        ->whereDate('presensis.tanggal', $tanggal)
                        ->select(
                            DB::raw('count(DISTINCT case when status = "hadir" then siswa_id end) as hadir'),
                            DB::raw('count(DISTINCT case when status = "sakit" then siswa_id end) as sakit'),
                            DB::raw('count(DISTINCT case when status = "izin" then siswa_id end) as izin'),
                            DB::raw('count(DISTINCT case when status = "alfa" then siswa_id end) as alfa')
                        )->first();
        
        if (!$rekapAbsensi) $rekapAbsensi = (object)['hadir'=>0, 'sakit'=>0, 'izin'=>0, 'alfa'=>0];

        $jurnalTerbaru = KegiatanMengajar::with(['jadwal.dataGuru', 'jadwal.dataKelas'])
                            ->whereDate('tanggal', $tanggal)->orderBy('id', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('totalGuru', 'totalKelas', 'totalSiswa', 'targetJadwalHariIni', 'jurnalMasuk', 'persen', 'jurnalTerbaru', 'rekapAbsensi'));
    }

    // ==========================================
    // 2. REKAP LAPORAN
    // ==========================================
    public function laporan(Request $request) {
        $query = KegiatanMengajar::with(['jadwal.dataGuru', 'jadwal.dataKelas', 'presensi.detail'])->has('jadwal'); 
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
            $periode = Carbon::parse($request->start_date)->translatedFormat('d M Y') . ' - ' . Carbon::parse($request->end_date)->translatedFormat('d M Y');
        } else { $periode = 'Semua Data'; }

        if ($request->filled('kelas_id')) $query->whereHas('jadwal', function($q) use ($request) { $q->where('kelas_id', $request->kelas_id); });
        if ($request->filled('guru_id')) $query->whereHas('jadwal', function($q) use ($request) { $q->where('guru_id', $request->guru_id); });

        $dataMentah = $query->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
        $laporans = $dataMentah->unique(function ($item) {
            if (!$item->jadwal) return $item->id;
            return $item->tanggal . '-' . $item->jadwal->kelas_id . '-' . $item->jadwal->guru_id;
        });

        $stats = ['total_jurnal' => $laporans->count(), 'total_alfa' => 0, 'total_izin' => 0, 'total_sakit' => 0];
        foreach($laporans as $lap) {
            if($lap->presensi && $lap->presensi->detail) {
                $stats['total_alfa']  += $lap->presensi->detail->where('status', 'alfa')->count();
                $stats['total_izin']  += $lap->presensi->detail->where('status', 'izin')->count();
                $stats['total_sakit'] += $lap->presensi->detail->where('status', 'sakit')->count();
            }
        }
        $gurus = Guru::orderBy('nama', 'asc')->get();
        $kelases = Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('admin.laporan', compact('laporans', 'gurus', 'kelases', 'periode', 'stats'));
    }

    // ==========================================
    // 3. DATA GURU, SISWA, KELAS
    // ==========================================
    public function dataGuru(Request $request) {
        $query = Guru::query();
        if ($request->has('search')) {
            $k = $request->search;
            $query->where(function($q) use ($k) { $q->where('nama', 'like', "%$k%")->orWhere('nip', 'like', "%$k%")->orWhere('mapel', 'like', "%$k%"); });
        }
        $gurus = $query->withCount('jadwal')->orderBy('nama', 'asc')->paginate(10);
        return view('admin.data_guru', compact('gurus'));
    }
    public function updateGuru(Request $request) { Guru::findOrFail($request->id)->update(['nama'=>$request->nama,'nip'=>$request->nip,'mapel'=>$request->mapel]); return back()->with('success','Updated!'); }
    public function storeGuru(Request $request) {
        $user = User::create(['name'=>$request->nama, 'email'=>$request->nip.'@sekolah.id', 'password'=>bcrypt('guru123'), 'role_id'=>2]);
        Guru::create(['user_id'=>$user->id, 'nama'=>$request->nama, 'nip'=>$request->nip, 'mapel'=>$request->mapel]);
        return back()->with('success','Guru Added!');
    }
    public function resetPasswordGuru(Request $request) {
        $g = Guru::findOrFail($request->id);
        if($g->user_id) User::where('id',$g->user_id)->update(['password'=>bcrypt($request->password)]);
        else { $u=User::create(['name'=>$g->nama,'email'=>$g->nip.'@sekolah.id','password'=>bcrypt($request->password),'role_id'=>2]); $g->update(['user_id'=>$u->id]); }
        return back()->with('success','Password Reset!');
    }
    public function deleteGuru($id) { $g=Guru::findOrFail($id); $uid=$g->user_id; $g->delete(); if($uid) User::where('id',$uid)->delete(); return back()->with('success','Deleted!'); }

    public function dataSiswa(Request $request) {
        $kelases = Kelas::withCount('siswa')->orderBy('nama_kelas','asc')->get(); $siswas=null; $selectedKelas=null;
        if($request->has('kelas_id')) {
            $selectedKelas = Kelas::findOrFail($request->kelas_id);
            $q = Siswa::where('kelas_id', $request->kelas_id);
            if($request->has('search')) $q->where('nama','like','%'.$request->search.'%');
            $siswas = $q->orderBy('nama','asc')->paginate(20);
        }
        return view('admin.data_siswa', compact('kelases','siswas','selectedKelas'));
    }
    public function storeSiswa(Request $r) { Siswa::create(['kelas_id'=>$r->kelas_id,'nama'=>$r->nama,'nisn'=>$r->nisn,'jk'=>$r->jk??'L']); return back()->with('success','Siswa Added!'); }
    public function updateSiswa(Request $r) { Siswa::findOrFail($r->id)->update(['nama'=>$r->nama,'nisn'=>$r->nisn,'kelas_id'=>$r->kelas_id,'jk'=>$r->jk]); return back()->with('success','Updated!'); }
    public function deleteSiswa($id) { Siswa::findOrFail($id)->delete(); return back()->with('success','Deleted!'); }

    public function dataKelas(Request $request) {
        $q = Kelas::withCount('siswa');
        if($request->has('search')) $q->where('nama_kelas','like','%'.$request->search.'%');
        $kelases = $q->orderBy('nama_kelas','asc')->paginate(12);
        foreach($kelases as $k) {
            $k->persentase = ($k->siswa_count>0) ? round(($k->siswa_count/36)*100) : 0; if($k->persentase>100)$k->persentase=100;
            $k->color = str_contains($k->nama_kelas,'10')?'blue':(str_contains($k->nama_kelas,'11')?'violet':'orange');
        }
        return view('admin.data_kelas', compact('kelases'));
    }
    public function storeKelas(Request $r) { Kelas::create(['nama_kelas'=>$r->nama_kelas]); return back()->with('success','Kelas Added!'); }
    public function updateKelas(Request $r) { Kelas::findOrFail($r->id)->update(['nama_kelas'=>$r->nama_kelas]); return back()->with('success','Updated!'); }
    public function deleteKelas($id) { $k=Kelas::findOrFail($id); if($k->siswa()->count()>0)return back()->with('error','Ada Siswa!'); $k->delete(); return back()->with('success','Deleted!'); }

    // ==========================================
    // 6. JADWAL PELAJARAN (OTOMATIS & RAPI - SEEDER STYLE)
    // ==========================================

    // HELPER: RUMUS JAM (Sama dengan Seeder)
    private function hitungWaktuOtomatis($jamKe) {
        $jamMulai = Carbon::createFromTime(7, 0, 0); 
        $durasi = 45; // 45 Menit per JP

        // Tambah durasi jam sebelumnya
        $jamMulai->addMinutes(($jamKe - 1) * $durasi);

        // LOGIKA ISTIRAHAT
        if ($jamKe > 4) $jamMulai->addMinutes(15);
        if ($jamKe > 8) $jamMulai->addMinutes(20);

        $jamSelesai = $jamMulai->copy()->addMinutes($durasi);

        return [
            'mulai' => $jamMulai->format('H:i:s'),
            'selesai' => $jamSelesai->format('H:i:s')
        ];
    }

    public function jadwalPelajaran() {
        // Ambil Data
        $rawJadwals = Jadwal::with(['guru', 'kelas'])
                            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                            ->orderBy('kelas_id', 'asc')
                            ->orderBy('jam_ke', 'asc') 
                            ->get();

        // 🔥 PERBAIKAN UTAMA: PAKSA HITUNG ULANG JAM UNTUK TAMPILAN 🔥
        // Walaupun data di database '07:00', kita timpa dengan hasil hitungan rumus
        foreach($rawJadwals as $j) {
            $waktu = $this->hitungWaktuOtomatis($j->jam_ke);
            $j->jam_mulai = $waktu['mulai'];
            $j->jam_selesai = $waktu['selesai'];
        }

        $grouped = $rawJadwals->groupBy('hari');
        $finalJadwals = [];

        foreach ($grouped as $hari => $items) {
            $stack = [];
            foreach ($items as $item) {
                if (empty($stack)) {
                    $item->ids_to_delete = (string)$item->id;
                    $stack[] = $item;
                    continue;
                }
                $lastIndex = count($stack) - 1;
                $last = $stack[$lastIndex];

                // GABUNGKAN JIKA URUTAN JAMNYA BERURUTAN (misal 1 dan 2)
                $isSequential = ($last->jam_ke + 1 == $item->jam_ke); 

                if ($last->kelas_id == $item->kelas_id && 
                    $last->guru_id == $item->guru_id && 
                    trim(strtolower($last->mapel)) == trim(strtolower($item->mapel)) && 
                    $isSequential) {
                    
                    // Update Jam Selesai kartu sebelumnya
                    $stack[$lastIndex]->jam_selesai = $item->jam_selesai;
                    // Gabung ID
                    $stack[$lastIndex]->ids_to_delete .= ',' . $item->id;
                } else {
                    $item->ids_to_delete = (string)$item->id;
                    $stack[] = $item;
                }
            }
            $finalJadwals[$hari] = $stack;
        }

        $gurus = Guru::orderBy('nama', 'asc')->get();
        $kelases = Kelas::orderBy('nama_kelas', 'asc')->get();

        return view('admin.jadwal', ['jadwals' => $finalJadwals, 'gurus' => $gurus, 'kelases' => $kelases]);
    }

    public function storeJadwal(Request $request) {
        $request->validate([
            'hari' => 'required', 'kelas_id' => 'required', 'guru_id' => 'required', 'mapel' => 'required'
        ]);

        // 1. Cari Urutan Jam Otomatis
        $lastJadwal = Jadwal::where('hari', $request->hari)
                            ->where('kelas_id', $request->kelas_id)
                            ->orderBy('jam_ke', 'desc')
                            ->first();
        $jamKe = ($lastJadwal) ? $lastJadwal->jam_ke + 1 : 1;

        // 2. HITUNG WAKTU OTOMATIS
        $waktu = $this->hitungWaktuOtomatis($jamKe);

        Jadwal::create([
            'hari' => $request->hari,
            'kelas_id' => $request->kelas_id,
            'guru_id' => $request->guru_id,
            'mapel' => $request->mapel,
            'jam_ke' => $jamKe,
            'jam_mulai' => $waktu['mulai'],
            'jam_selesai' => $waktu['selesai']
        ]);

        return redirect()->back()->with('success', 'Jadwal ditambahkan (Waktu Otomatis)');
    }

    public function updateJadwal(Request $request) {
        $idArray = explode(',', $request->ids);
        $jadwals = Jadwal::whereIn('id', $idArray)->orderBy('jam_ke', 'asc')->get();

        // Ambil jam_ke awal
        $firstJadwal = $jadwals->first();
        $baseJamKe = $firstJadwal ? $firstJadwal->jam_ke : 1;

        foreach ($jadwals as $index => $jadwal) {
            $currentJamKe = $baseJamKe + $index;
            // Hitung Waktu Ulang
            $waktu = $this->hitungWaktuOtomatis($currentJamKe);

            $jadwal->update([
                'hari' => $request->hari,
                'kelas_id' => $request->kelas_id,
                'guru_id' => $request->guru_id,
                'mapel' => $request->mapel,
                'jam_ke' => $currentJamKe,
                'jam_mulai' => $waktu['mulai'],
                'jam_selesai' => $waktu['selesai']
            ]);
        }
        return redirect()->back()->with('success', 'Jadwal diperbarui & waktu dirapikan otomatis!');
    }

    public function deleteJadwal($ids) {
        Jadwal::whereIn('id', explode(',', $ids))->delete();
        return redirect()->back()->with('success', 'Jadwal dihapus!');
    }

    public function logAktivitas(Request $request) {
        $query = ActivityLog::with('user')->orderBy('id', 'desc');
        if ($request->filled('search')) $query->whereHas('user', function($q) use ($request) { $q->where('name', 'like', '%'.$request->search.'%'); });
        $logs = $query->paginate(20)->withQueryString();
        $stats = [
            'total_today' => ActivityLog::whereDate('created_at', Carbon::today())->count(),
            'login_today' => ActivityLog::whereDate('created_at', Carbon::today())->where('activity', 'like', '%Login%')->count(),
            'security_alert' => ActivityLog::where('activity', 'like', '%Password%')->count(),
        ];
        return view('admin.monitoring_aktivitas', compact('logs', 'stats'));
    }
}