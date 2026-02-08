<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\KegiatanMengajar;
use App\Models\Presensi;
use App\Models\DetailPresensi;
use App\Models\Guru; 
use App\Models\Siswa; 
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JurnalController extends Controller
{
    // ==========================================
    // 1. INDEX (HALAMAN REKAP)
    // ==========================================
    public function index(Request $request) {
        $guru = Guru::where('user_id', Auth::id())->first();
        if (!$guru) return redirect()->back();

        $query = KegiatanMengajar::with(['jadwal.dataKelas', 'jadwal.dataGuru', 'presensi.detail'])
                    ->whereHas('jadwal', function($q) use ($guru) {
                        $q->where('guru_id', $guru->id);
                    });

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $allJurnal = $query->orderBy('tanggal', 'desc')->orderBy('updated_at', 'desc')->get();

        $allJurnal = $allJurnal->unique(function ($item) {
            return $item->tanggal . '-' . $item->jadwal->kelas_id . '-' . $item->jadwal->mapel;
        });

        $laporanPerKelas = $allJurnal->groupBy(function($item) {
            return $item->jadwal->dataKelas->nama_kelas ?? 'Tanpa Kelas';
        })->sortKeys();

        $daftarKelas = Jadwal::with('dataKelas')->where('guru_id', $guru->id)->get()->pluck('dataKelas')->unique('id')->sortBy('nama_kelas');

        return view('jurnal.index', compact('laporanPerKelas', 'daftarKelas'));
    }

    // ==========================================
    // 2. CREATE (ISI JURNAL)
    // ==========================================
    public function create(Request $request) {
        Carbon::setLocale('id');
        $hariIni = Carbon::now('Asia/Jakarta')->translatedFormat('l');
        $tanggalHariIni = Carbon::now('Asia/Jakarta')->toDateString();

        $guru = Guru::where('user_id', Auth::id())->first();
        $daftarKelas = Jadwal::with('dataKelas')->where('guru_id', $guru->id)->get()->pluck('dataKelas')->unique('id')->sortBy('nama_kelas');

        $queryJadwal = Jadwal::with(['dataKelas'])->where('hari', $hariIni)->where('guru_id', $guru->id);
        if ($request->filled('kelas_id')) $queryJadwal->where('kelas_id', $request->kelas_id);
        
        $rawJadwals = $queryJadwal->orderBy('jam_ke', 'asc')->get();
        $groupedJadwals = [];
        $kelasIds = [];

        foreach ($rawJadwals as $jadwal) {
            $last = count($groupedJadwals) - 1;
            if ($last >= 0 && $groupedJadwals[$last]['kelas_id'] == $jadwal->kelas_id && $groupedJadwals[$last]['mapel'] == $jadwal->mapel && $groupedJadwals[$last]['jam_akhir'] + 1 == $jadwal->jam_ke) {
                $groupedJadwals[$last]['jam_akhir'] = $jadwal->jam_ke;
            } else {
                $groupedJadwals[] = [
                    'id' => $jadwal->id, 'kelas_id' => $jadwal->kelas_id, 'kelas_nama' => $jadwal->dataKelas->nama_kelas ?? '-',
                    'mapel' => $jadwal->mapel, 'jam_awal' => $jadwal->jam_ke, 'jam_akhir' => $jadwal->jam_ke
                ];
                if (!in_array($jadwal->kelas_id, $kelasIds)) $kelasIds[] = $jadwal->kelas_id;
            }
        }

        $listSiswa = Siswa::whereIn('kelas_id', $kelasIds)->orderBy('nama', 'asc')->get()->groupBy('kelas_id');
        $sudahDiisi = KegiatanMengajar::whereDate('tanggal', $tanggalHariIni)->whereHas('jadwal', function($q) use ($guru) { $q->where('guru_id', $guru->id); })->pluck('id', 'jadwal_id')->toArray();

        return view('jurnal.create', compact('groupedJadwals', 'listSiswa', 'sudahDiisi', 'daftarKelas'));
    }

    // ==========================================
    // 3. STORE (SIMPAN DATA)
    // ==========================================
    public function store(Request $request) {
        $request->validate(['jadwal_id' => 'required', 'materi' => 'required', 'kegiatan' => 'required', 'absen' => 'required|array']);
        
        DB::beginTransaction();
        try {
            $tanggalHariIni = Carbon::now('Asia/Jakarta')->toDateString();
            $catatan = "Status: " . $request->status . " | Kendala: " . $request->kendala . " | " . $request->kegiatan;
            $jadwalUtama = Jadwal::find($request->jadwal_id);
            $jadwalSemuaJam = Jadwal::where('guru_id', $jadwalUtama->guru_id)->where('kelas_id', $jadwalUtama->kelas_id)->where('hari', $jadwalUtama->hari)->get();

            foreach ($jadwalSemuaJam as $jadwal) {
                $kegiatan = KegiatanMengajar::updateOrCreate(
                    ['jadwal_id' => $jadwal->id, 'tanggal' => $tanggalHariIni],
                    ['materi' => $request->materi, 'catatan' => $catatan]
                );
                $presensi = Presensi::firstOrCreate(['kegiatan_id' => $kegiatan->id], ['tanggal' => $tanggalHariIni]);
                foreach ($request->absen as $siswaId => $sts) {
                    $statusFull = match($sts) { 'H'=>'hadir', 'I'=>'izin', 'S'=>'sakit', 'A'=>'alfa', default=>'hadir' };
                    DetailPresensi::updateOrCreate(['presensi_id' => $presensi->id, 'siswa_id' => $siswaId], ['status' => $statusFull]);
                }
            }
            DB::commit();
            return redirect()->route('jurnal.index')->with('success', 'Tersimpan!');
        } catch (\Exception $e) { DB::rollback(); return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage()); }
    }

    // ==========================================
    // 4. EDIT & UPDATE
    // ==========================================
    public function edit($id) {
        $kegiatan = KegiatanMengajar::with(['jadwal.dataKelas', 'presensi.detail.siswa'])->findOrFail($id);
        $parts = explode('|', $kegiatan->catatan);
        $status = isset($parts[0]) ? trim(str_replace('Status:', '', $parts[0])) : 'Selesai';
        $kendala = isset($parts[1]) ? trim(str_replace('Kendala:', '', $parts[1])) : 'Tidak Ada';
        $deskripsi = isset($parts[2]) ? trim($parts[2]) : $kegiatan->catatan;
        $currentAbsensi = [];
        foreach($kegiatan->presensi->detail as $detail) {
            $kode = match($detail->status) { 'hadir'=>'H', 'izin'=>'I', 'sakit'=>'S', 'alfa'=>'A', default=>'H' };
            $currentAbsensi[$detail->siswa_id] = $kode;
        }
        return view('jurnal.edit', compact('kegiatan', 'status', 'kendala', 'deskripsi', 'currentAbsensi'));
    }

    public function update(Request $request, $id) {
        $kegiatanLama = KegiatanMengajar::findOrFail($id);
        $request->merge(['jadwal_id' => $kegiatanLama->jadwal_id]);
        return $this->store($request);
    }

    // ==========================================
    // 5. CETAK HTML (BROWSER PRINT) - FIXED SEMUA TANGGAL
    // ==========================================
    public function cetak(Request $request) {
        $user = Auth::user();
        $guru = Guru::where('user_id', $user->id)->first();
        
        // Pastikan memanggil relasi 'presensi.detail' agar data absen hari lalu tidak hilang
        $query = KegiatanMengajar::with(['jadwal.dataKelas', 'presensi.detail'])
            ->whereHas('jadwal', function($q) use ($guru) { 
                $q->where('guru_id', $guru->id); 
            });

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
            $periode = Carbon::parse($request->start_date)->translatedFormat('d F Y') . ' - ' . Carbon::parse($request->end_date)->translatedFormat('d F Y');
        } else {
            // Jika tidak filter tanggal, ambil semua riwayat agar tidak hilang
            $periode = "Semua Riwayat Pertemuan";
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('jadwal', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
            $namaKelas = Kelas::find($request->kelas_id)->nama_kelas ?? '';
            $periode .= " (Kelas $namaKelas)";
        }

        // AMBIL DATA & URUTKAN TANGGAL LAMA KE BARU (ASC)
        // updated_at DESC tetap dipakai di awal untuk filter unique agar ambil hasil edit terakhir
        $dataRaw = $query->orderBy('tanggal', 'asc')->orderBy('updated_at', 'desc')->get();

        // Filter Unik: Jika Tanggal + Kelas + Mapel sama, ambil yang terbaru (edit terakhir)
        $riwayat = $dataRaw->unique(function ($item) {
            return $item->tanggal . '-' . $item->jadwal->kelas_id . '-' . $item->jadwal->mapel;
        });

        return view('jurnal.print_rekap', compact('riwayat', 'periode', 'guru'));
    }

    public function show($id) {
        $kegiatan = KegiatanMengajar::with(['jadwal.dataKelas', 'jadwal.dataGuru', 'presensi.detail.siswa'])->findOrFail($id);
        return view('jurnal.print', compact('kegiatan'));
    }
}