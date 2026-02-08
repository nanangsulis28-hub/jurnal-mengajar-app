<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;       
use App\Http\Controllers\AdminJurnalController; 
use App\Http\Middleware\CekAdmin;               
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN UTAMA (LANDING PAGE)
Route::get('/', function () {
    return view('welcome');
});

// 2. DASHBOARD (SATPAM / PENGATUR LALU LINTAS)
Route::get('/dashboard', function () {
    $user = Auth::user();

    // === CEK 1: JIKA ADMIN (Role 1), LEMPAR KE ADMIN DASHBOARD ===
    if ($user->role_id == 1) {
        return redirect()->route('admin.dashboard');
    }

    // === CEK 2: JIKA GURU (Role 2), TAMPILKAN DASHBOARD GURU ===
    $guru = DB::table('gurus')->where('user_id', $user->id)->first();

    // A. Logika Hari & Waktu (FIX WIB)
    Carbon::setLocale('id');
    $sekarang = Carbon::now('Asia/Jakarta'); // Wajib Asia/Jakarta
    
    if ($sekarang->isSunday()) {
        $hariJadwal = 'Senin'; 
        $tanggalTampil = $sekarang->copy()->addDay(); 
        $statusHari = "Jadwal Besok (Senin)";
        $tanggalCekDB = $tanggalTampil->toDateString();
    } else {
        $hariJadwal = $sekarang->translatedFormat('l'); 
        $tanggalTampil = $sekarang;
        $statusHari = "Jadwal Hari Ini";
        $tanggalCekDB = $sekarang->toDateString();
    }

    // B. Ambil Jadwal & Cek Status Pengisian
    $jadwals = collect([]);
    $sudahDiisi = []; // Penampung ID jadwal yang sudah diisi

    if ($guru) {
        // 1. Ambil Jadwal
        $jadwals = DB::table('jadwal_pelajaran')
            ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
            ->join('gurus', 'jadwal_pelajaran.guru_id', '=', 'gurus.id')
            ->select('jadwal_pelajaran.*', 'kelas.nama_kelas as kelas', 'gurus.mapel as mapel')
            ->where('jadwal_pelajaran.guru_id', $guru->id) 
            ->where('jadwal_pelajaran.hari', $hariJadwal)  
            ->orderBy('jadwal_pelajaran.jam_ke', 'asc')    
            ->get();

        // 2. CEK DATABASE: Jadwal mana yang sudah ada laporannya hari ini?
        $sudahDiisi = DB::table('kegiatan_mengajar')
            ->where('tanggal', $tanggalCekDB) // Cek tanggal sesuai WIB
            ->whereIn('jadwal_id', $jadwals->pluck('id')) // Cek hanya jadwal milik guru ini
            ->pluck('jadwal_id')
            ->toArray();
    }

    // Tampilkan View Dashboard Guru dengan data lengkap
    return view('dashboard', compact('jadwals', 'guru', 'tanggalTampil', 'statusHari', 'sudahDiisi'));

})->middleware(['auth', 'verified'])->name('dashboard');


// 3. ROUTE KHUSUS GURU (ROLE 2) & UMUM
Route::middleware('auth')->group(function () {
    
    // A. PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');

    // ... (Route Admin di atasnya) ...

    // === 5. ROUTE REGISTRASI GURU (CUSTOM) ===


    // Tampilkan Form Register
    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->middleware('guest')
        ->name('register');

    // Proses Simpan Data Register
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('guest');


    
    // B. JURNAL & ABSENSI
    Route::get('/jurnal', [JurnalController::class, 'index'])->name('jurnal.index');       
    Route::get('/jurnal/create', [JurnalController::class, 'create'])->name('jurnal.create'); 
    Route::post('/jurnal', [JurnalController::class, 'store'])->name('jurnal.store');      
    
    Route::get('/jurnal/{id}/edit', [JurnalController::class, 'edit'])->name('jurnal.edit');
    Route::put('/jurnal/{id}', [JurnalController::class, 'update'])->name('jurnal.update');
    
    Route::get('/jurnal/cetak-rekap', [JurnalController::class, 'cetak'])->name('jurnal.cetak'); 
    Route::get('/jurnal/cetak/{id}', [JurnalController::class, 'show'])->name('jurnal.show');     

    // C. SISWA (Untuk Absensi Guru)
    Route::post('/tambah-siswa', [SiswaController::class, 'store'])->name('siswa.store');

    // D. JADWAL LENGKAP (View Guru)
    Route::get('/jadwal', function () {
        $userId = Auth::id();
        $guru = DB::table('gurus')->where('user_id', $userId)->first();
        $jadwals = collect([]);

        if ($guru) {
            $jadwals = DB::table('jadwal_pelajaran')
                ->join('kelas', 'jadwal_pelajaran.kelas_id', '=', 'kelas.id')
                ->join('gurus', 'jadwal_pelajaran.guru_id', '=', 'gurus.id')
                ->select('jadwal_pelajaran.*', 'kelas.nama_kelas as kelas', 'gurus.mapel as mapel')
                ->where('jadwal_pelajaran.guru_id', $guru->id)
                ->orderBy('jam_ke', 'asc')
                ->get();
        }

        $daftarHari = [
            'Senin'  => ['label' => 'SENIN', 'grad_from' => 'from-blue-600', 'grad_to' => 'to-indigo-600', 'shadow' => 'shadow-blue-500/20', 'bg_light' => 'bg-blue-50', 'text_color' => 'text-blue-600'],
            'Selasa' => ['label' => 'SELASA', 'grad_from' => 'from-amber-500', 'grad_to' => 'to-orange-600', 'shadow' => 'shadow-orange-500/20', 'bg_light' => 'bg-orange-50', 'text_color' => 'text-orange-600'],
            'Rabu'   => ['label' => 'RABU', 'grad_from' => 'from-emerald-500', 'grad_to' => 'to-teal-600', 'shadow' => 'shadow-emerald-500/20', 'bg_light' => 'bg-emerald-50', 'text_color' => 'text-emerald-600'],
            'Kamis'  => ['label' => 'KAMIS', 'grad_from' => 'from-violet-600', 'grad_to' => 'to-purple-600', 'shadow' => 'shadow-purple-500/20', 'bg_light' => 'bg-purple-50', 'text_color' => 'text-purple-600'],
            'Jumat'  => ['label' => 'JUMAT', 'grad_from' => 'from-rose-500', 'grad_to' => 'to-pink-600', 'shadow' => 'shadow-pink-500/20', 'bg_light' => 'bg-pink-50', 'text_color' => 'text-pink-600'],
        ];

        return view('jadwal.index', compact('jadwals', 'daftarHari'));
    })->name('jadwal.index');
});


// 4. ROUTE KHUSUS ADMIN (ROLE 1)
Route::prefix('admin')->middleware(['auth', CekAdmin::class])->group(function () {

    // === DASHBOARD ADMIN ===
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // === MONITORING & CCTV ===
    Route::get('/monitoring', [AdminJurnalController::class, 'index'])->name('admin.monitoring');
    Route::get('/monitoring/data/{id}', [AdminJurnalController::class, 'getJadwalKelas'])->name('admin.monitoring.data');
    Route::get('/monitoring/{id}', [AdminJurnalController::class, 'showGuru'])->name('admin.monitoring.guru');
    Route::get('/log-aktivitas', [AdminController::class, 'logAktivitas'])->name('admin.log_aktivitas');

    // === MANAJEMEN GURU ===
    Route::get('/data-guru', [AdminController::class, 'dataGuru'])->name('admin.data-guru');
    Route::post('/data-guru/store', [AdminController::class, 'storeGuru'])->name('admin.data-guru.store');
    Route::post('/data-guru/update', [AdminController::class, 'updateGuru'])->name('admin.data-guru.update');
    Route::delete('/data-guru/delete/{id}', [AdminController::class, 'deleteGuru'])->name('admin.data-guru.delete');
    Route::post('/data-guru/reset-password', [AdminController::class, 'resetPasswordGuru'])->name('admin.data-guru.reset');

    Route::get('/admin/jadwal/fix-all', [App\Http\Controllers\AdminController::class, 'fixAllJadwal'])->name('admin.jadwal.fix');

    // === MANAJEMEN SISWA ===
    Route::get('/data-siswa', [AdminController::class, 'dataSiswa'])->name('admin.data-siswa');
    Route::post('/data-siswa/store', [AdminController::class, 'storeSiswa'])->name('admin.data-siswa.store');
    Route::post('/data-siswa/update', [AdminController::class, 'updateSiswa'])->name('admin.data-siswa.update');
    Route::delete('/data-siswa/delete/{id}', [AdminController::class, 'deleteSiswa'])->name('admin.data-siswa.delete');
    
    // === MANAJEMEN KELAS ===
    Route::get('/data-kelas', [AdminController::class, 'dataKelas'])->name('admin.data-kelas');
    Route::post('/data-kelas/store', [AdminController::class, 'storeKelas'])->name('admin.data-kelas.store');
    Route::post('/data-kelas/update', [AdminController::class, 'updateKelas'])->name('admin.data-kelas.update');
    Route::delete('/data-kelas/delete/{id}', [AdminController::class, 'deleteKelas'])->name('admin.data-kelas.delete'); // FIXED

    // === LAPORAN ===
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/laporan/cetak-rekap', [LaporanController::class, 'cetakRekapAbsensi'])->name('laporan.cetak_rekap');

    // === AKADEMIK (JADWAL PELAJARAN CRUD LENGKAP) ===
    Route::get('/jadwal', [AdminController::class, 'jadwalPelajaran'])->name('admin.jadwal');
    Route::post('/jadwal/store', [AdminController::class, 'storeJadwal'])->name('admin.jadwal.store');
    Route::post('/jadwal/update', [AdminController::class, 'updateJadwal'])->name('admin.jadwal.update');
    Route::delete('/jadwal/delete/{id}', [AdminController::class, 'deleteJadwal'])->name('admin.jadwal.delete');
});

require __DIR__.'/auth.php';
