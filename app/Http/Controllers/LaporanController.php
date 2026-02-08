<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Presensi;
use App\Models\DetailPresensi;
use Carbon\Carbon;
use PDF;

class LaporanController extends Controller
{
    public function cetakRekapAbsensi(Request $request)
    {
        // 1. Ambil Input Filter
        $kelas_id = $request->kelas_id;
        $bulan    = $request->bulan;
        $tahun    = $request->tahun;

        $kelas = Kelas::find($kelas_id);
        $siswas = Siswa::where('kelas_id', $kelas_id)->orderBy('nama', 'asc')->get();

        // 2. Tentukan Tanggal dalam Bulan Tersebut
        $jumlahHari = Carbon::createFromDate($tahun, $bulan)->daysInMonth;
        $dates = [];
        for ($i = 1; $i <= $jumlahHari; $i++) {
            $dates[] = sprintf('%04d-%02d-%02d', $tahun, $bulan, $i);
        }

        // 3. AMBIL DATA PRESENSI
        $dataAbsensi = [];

        foreach ($dates as $tanggal) {
            
            // === PERBAIKAN LOGIKA RELASI (PRESENSI -> KEGIATAN -> JADWAL) ===
            $presensiHarian = Presensi::with(['kegiatan.jadwal', 'detail'])
                                // Cari presensi yang (Kegiatannya -> Jadwalnya -> Punya Kelas ID ini)
                                ->whereHas('kegiatan.jadwal', function($q) use ($kelas_id) {
                                    $q->where('kelas_id', $kelas_id);
                                })
                                ->whereDate('tanggal', $tanggal)
                                ->get();

            if ($presensiHarian->isEmpty()) {
                $dataAbsensi[$tanggal] = ['pagi' => null, 'siang' => null];
                continue;
            }

            // A. Absen Pagi (Jam Paling Kecil)
            // Akses jam_mulai lewat jembatan kegiatan: 'kegiatan.jadwal.jam_mulai'
            $absenPagi = $presensiHarian->sortBy('kegiatan.jadwal.jam_mulai')->first();

            // B. Absen Siang (Jam Paling Besar)
            $absenSiang = $presensiHarian->sortByDesc('kegiatan.jadwal.jam_mulai')->first();

            // Simpan Data
            $dataAbsensi[$tanggal]['pagi']  = $absenPagi ? $absenPagi->detail->pluck('status', 'siswa_id') : [];
            $dataAbsensi[$tanggal]['siang'] = $absenSiang ? $absenSiang->detail->pluck('status', 'siswa_id') : [];
        }

        // 4. Generate PDF
        $pdf = PDF::loadView('admin.laporan.pdf_rekap_absensi', compact(
            'kelas', 'siswas', 'dates', 'dataAbsensi', 'bulan', 'tahun'
        ));

        
        // ... kodingan atas tetap sama ...

        // Generate PDF
        $pdf = PDF::loadView('admin.laporan.pdf_rekap_absensi', compact(
            'kelas', 'siswas', 'dates', 'dataAbsensi', 'bulan', 'tahun'
        ));

        // --- SOLUSI AMPUH: KERTAS CUSTOM "WIDE PORTRAIT" ---
        // Lebar 950 (Biar kolom masuk semua)
        // Tinggi 1400 (Biar panjang ke bawah muat banyak siswa)
        $customPaper = array(0, 0, 2000, 1000); 
        
        // Kita set 'portrait' karena kita sudah tentukan Lebar & Tingginya manual di atas
        return $pdf->setPaper($customPaper, 'portrait')->stream('Rekap_Absensi_'.$kelas->nama_kelas.'.pdf');
    }


}