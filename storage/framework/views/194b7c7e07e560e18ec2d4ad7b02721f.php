<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Monitoring KBM - SMK Muh 04 Boyolali</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #F0F4F8; }
        .glass-nav { 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(12px); 
            border-bottom: 1px solid rgba(226, 232, 240, 0.8); 
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }
        .custom-scroll::-webkit-scrollbar { height: 6px; width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="text-slate-600 antialiased relative" x-data="{ sidebarOpen: false }">

    <div class="fixed top-0 left-0 w-full h-96 bg-gradient-to-b from-indigo-50/80 to-transparent -z-10"></div>

    <nav class="glass-nav fixed w-full z-50 top-0 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div>
                        <h1 class="font-bold text-slate-800 text-lg leading-none">SMK MUH 04</h1>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em] mt-1">Boyolali</p>
                    </div>
                </div>

                <div class="hidden md:flex bg-white p-1 rounded-full shadow-sm border border-slate-100">
                    <a href="<?php echo e(url('/dashboard')); ?>" class="px-5 py-1.5 text-sm font-semibold text-slate-500 hover:text-indigo-600 rounded-full transition">Dashboard</a>
                    <a href="#" class="px-5 py-1.5 text-sm font-bold text-white bg-indigo-600 shadow-md rounded-full">Rekap KBM</a>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-bold text-slate-800"><?php echo e(Auth::user()->name); ?></p>
                        <p class="text-[10px] text-indigo-500 font-bold bg-indigo-50 px-2 py-0.5 rounded-full inline-block">Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-white p-1 shadow-sm border border-slate-100">
                        <div class="w-full h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 flex items-center justify-center text-white font-bold text-sm">
                            <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                        </div>
                    </div>
                    <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded-xl bg-white border border-slate-200 text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="sidebarOpen" x-transition x-cloak class="md:hidden absolute top-20 left-0 w-full bg-white/95 backdrop-blur-xl border-b border-slate-200 shadow-xl z-40 p-4 space-y-2">
            <a href="<?php echo e(url('/dashboard')); ?>" class="block px-4 py-3 rounded-xl font-bold text-slate-600 hover:bg-slate-50">Dashboard Utama</a>
            <a href="#" class="block px-4 py-3 rounded-xl font-bold text-white bg-indigo-600">Rekap KBM (Aktif)</a>
        </div>
    </nav>

    <div class="pt-[140px] md:pt-28 pb-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
            <div>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800 tracking-tight">Rekapitulasi KBM</h2>
                <p class="text-slate-500 mt-2 font-medium text-sm md:text-base">Monitoring aktivitas pembelajaran & absensi.</p>
            </div>
            <div class="bg-white/90 backdrop-blur px-4 py-2 rounded-xl border border-white shadow-sm flex items-center gap-3">
                <div class="flex items-center gap-2">
                    <span class="animate-pulse w-2.5 h-2.5 rounded-full bg-green-500"></span>
                    <span class="text-xs text-slate-400 font-bold uppercase">Periode</span>
                </div>
                <span class="text-sm font-bold text-slate-700 bg-slate-100 px-3 py-1 rounded-lg"><?php echo e($periode); ?></span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="group bg-white hover:bg-indigo-600 hover:-translate-y-1 transition-all duration-300 p-5 rounded-2xl shadow-lg border border-slate-100 cursor-pointer">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 group-hover:text-indigo-200">Total Jurnal</p>
                        <h3 class="text-3xl font-extrabold text-slate-800 group-hover:text-white"><?php echo e($stats['total_jurnal']); ?></h3>
                    </div>
                    <div class="p-2.5 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-white/20 group-hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                </div>
            </div>
            <div class="group bg-white hover:bg-rose-500 hover:-translate-y-1 transition-all duration-300 p-5 rounded-2xl shadow-lg border border-slate-100 cursor-pointer">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 group-hover:text-rose-100">Siswa Alfa</p>
                        <h3 class="text-3xl font-extrabold text-slate-800 group-hover:text-white"><?php echo e($stats['total_alfa']); ?></h3>
                    </div>
                    <div class="p-2.5 rounded-xl bg-rose-50 text-rose-500 group-hover:bg-white/20 group-hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                </div>
            </div>
            <div class="group bg-white hover:bg-amber-400 hover:-translate-y-1 transition-all duration-300 p-5 rounded-2xl shadow-lg border border-slate-100 cursor-pointer">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 group-hover:text-amber-100">Siswa Sakit</p>
                        <h3 class="text-3xl font-extrabold text-slate-800 group-hover:text-white"><?php echo e($stats['total_sakit']); ?></h3>
                    </div>
                    <div class="p-2.5 rounded-xl bg-amber-50 text-amber-500 group-hover:bg-white/20 group-hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                </div>
            </div>
            <div class="group bg-white hover:bg-blue-500 hover:-translate-y-1 transition-all duration-300 p-5 rounded-2xl shadow-lg border border-slate-100 cursor-pointer">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 group-hover:text-blue-100">Tidak Lengkap</p>
                        <h3 class="text-3xl font-extrabold text-slate-800 group-hover:text-white"><?php echo e($stats['total_izin']); ?></h3>
                    </div>
                    <div class="p-2.5 rounded-xl bg-blue-50 text-blue-500 group-hover:bg-white/20 group-hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-3 space-y-6">
                <div class="bg-white rounded-3xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07)] border border-slate-100 p-6 lg:sticky lg:top-28">
                    <h3 class="font-bold text-slate-800 mb-6 flex items-center text-sm uppercase tracking-wide">
                        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        Filter Data
                    </h3>
                    
                    <form action="<?php echo e(route('admin.laporan')); ?>" method="GET" class="space-y-5">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-slate-400 uppercase">Periode</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>" class="w-full text-xs font-medium rounded-xl border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-0 transition py-2.5">
                                <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>" class="w-full text-xs font-medium rounded-xl border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-0 transition py-2.5">
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-slate-400 uppercase">Guru Pengajar</label>
                            <select name="guru_id" class="w-full text-xs font-medium rounded-xl border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-0 transition py-2.5">
                                <option value="">Semua Guru</option>
                                <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($g->id); ?>" <?php echo e(request('guru_id') == $g->id ? 'selected' : ''); ?>><?php echo e($g->nama); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-slate-400 uppercase">Kelas</label>
                            <select name="kelas_id" class="w-full text-xs font-medium rounded-xl border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-0 transition py-2.5">
                                <option value="">Semua Kelas</option>
                                <?php $__currentLoopData = $kelases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($k->id); ?>" <?php echo e(request('kelas_id') == $k->id ? 'selected' : ''); ?>><?php echo e($k->nama_kelas); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <button class="w-full bg-slate-900 text-white py-3 rounded-xl font-bold text-xs hover:bg-indigo-600 transition shadow-lg hover:shadow-indigo-200 transform hover:-translate-y-0.5">
                            Terapkan Filter
                        </button>
                    </form>

                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <form action="<?php echo e(route('laporan.cetak_rekap')); ?>" method="GET" target="_blank" class="space-y-3">
                            <input type="hidden" name="tahun" value="<?php echo e(date('Y')); ?>">
                            <div class="grid grid-cols-2 gap-2">
                                <select name="kelas_id" class="w-full text-[10px] font-bold rounded-lg border-slate-200 bg-slate-50 py-2" required>
                                    <option value="">Kelas...</option>
                                    <?php $__currentLoopData = $kelases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kelas); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <select name="bulan" class="w-full text-[10px] font-bold rounded-lg border-slate-200 bg-slate-50 py-2" required>
                                    <?php for($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?php echo e(sprintf('%02d', $i)); ?>" <?php echo e(date('m') == $i ? 'selected' : ''); ?>>
                                            <?php echo e(\Carbon\Carbon::create()->month($i)->translatedFormat('M')); ?>

                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <button class="w-full bg-rose-50 text-rose-600 border border-rose-100 py-2.5 rounded-xl font-bold text-xs hover:bg-rose-500 hover:text-white transition flex justify-center items-center gap-2 group">
                                <svg class="w-4 h-4 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Download PDF
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-9">
                <div class="bg-white rounded-3xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07)] border border-slate-100 overflow-hidden min-h-[500px] relative">
                    <div class="lg:hidden absolute top-0 right-0 bottom-0 w-8 bg-gradient-to-l from-white/80 to-transparent pointer-events-none z-10"></div>
                    <div class="overflow-x-auto custom-scroll">
                        <table class="w-full text-sm text-left whitespace-nowrap">
                            <thead class="bg-slate-50/50 border-b border-slate-100 text-slate-500">
                                <tr>
                                    <th class="px-6 py-5 font-bold text-xs uppercase tracking-wider">Info Waktu</th>
                                    <th class="px-6 py-5 font-bold text-xs uppercase tracking-wider">Guru & Mapel</th>
                                    <th class="px-6 py-5 font-bold text-xs uppercase tracking-wider">Materi Ajar</th>
                                    <th class="px-6 py-5 font-bold text-xs uppercase tracking-wider text-center">Status Absensi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php $__empty_1 = true; $__currentLoopData = $laporans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-indigo-50/30 transition group">
                                    <td class="px-6 py-5 align-top">
                                        <div class="font-bold text-slate-800 text-base"><?php echo e(\Carbon\Carbon::parse($laporan->tanggal)->translatedFormat('d F Y')); ?></div>
                                        <div class="mt-2 flex gap-2">
                                            <span class="text-[10px] font-bold bg-white text-indigo-600 px-3 py-1 rounded-full border border-indigo-100 shadow-sm">Jam <?php echo e($laporan->jadwal->jam_ke ?? '-'); ?></span>
                                            <span class="text-[10px] font-bold bg-slate-100 text-slate-600 px-3 py-1 rounded-full border border-slate-200"><?php echo e($laporan->jadwal->dataKelas->nama_kelas ?? '-'); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 align-top">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 flex-shrink-0 rounded-full bg-slate-100 flex items-center justify-center font-bold text-sm text-slate-500 border border-slate-200 group-hover:bg-indigo-600 group-hover:text-white transition shadow-sm">
                                                <?php echo e(substr($laporan->jadwal->dataGuru->nama ?? 'X', 0, 1)); ?>

                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900 text-sm line-clamp-1"><?php echo e($laporan->jadwal->dataGuru->nama ?? 'Guru Dihapus'); ?></div>
                                                <div class="text-xs font-medium text-slate-400 mt-0.5"><?php echo e($laporan->jadwal->dataGuru->mapel ?? '-'); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 align-top">
                                        <p class="text-slate-600 text-xs font-medium leading-relaxed bg-slate-50 p-3 rounded-xl border border-transparent group-hover:border-indigo-100 group-hover:bg-white transition whitespace-normal min-w-[200px]"><?php echo e($laporan->materi); ?></p>
                                    </td>
                                    <td class="px-6 py-5 align-top text-center w-40">
                                        <?php
                                            $s = $laporan->presensi->detail->where('status', 'sakit')->count() ?? 0;
                                            $i = $laporan->presensi->detail->where('status', 'izin')->count() ?? 0;
                                            $a = $laporan->presensi->detail->where('status', 'alfa')->count() ?? 0;
                                            $total_absen = $s + $i + $a;
                                        ?>

                                        <?php if(!$laporan->presensi): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 text-slate-400 text-[10px] font-bold border border-slate-200 shadow-sm">
                                                Belum Absen
                                            </span>
                                        <?php elseif($total_absen == 0): ?>
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-[10px] font-bold border border-emerald-100 shadow-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Hadir Semua
                                            </span>
                                        <?php else: ?>
                                            <div class="flex flex-wrap justify-center gap-1.5">
                                                <?php if($a > 0): ?> <span class="px-2 py-1 bg-white text-rose-600 text-[10px] font-bold rounded-lg border border-rose-100 shadow-sm">Alfa: <?php echo e($a); ?></span> <?php endif; ?>
                                                <?php if($s > 0): ?> <span class="px-2 py-1 bg-white text-amber-600 text-[10px] font-bold rounded-lg border border-amber-100 shadow-sm">Sakit: <?php echo e($s); ?></span> <?php endif; ?>
                                                
                                                <?php if($i > 0): ?> 
                                                <span class="px-2 py-1 bg-blue-100 text-blue-600 text-[10px] font-bold rounded-lg border border-blue-200 shadow-sm">
                                                    Tidak Lengkap
                                                </span> 
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="py-24 text-center">
                                        <div class="inline-block p-6 rounded-full bg-slate-50 mb-4 shadow-inner">
                                            <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                        </div>
                                        <p class="text-slate-500 font-bold">Tidak ada data ditemukan.</p>
                                        <p class="text-slate-400 text-xs mt-1">Coba sesuaikan filter tanggal di panel kiri.</p>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/admin/laporan.blade.php ENDPATH**/ ?>