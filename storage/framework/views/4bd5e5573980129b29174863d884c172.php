<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi & Jurnal | SMK Muhammadiyah 04</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #F0F4F8; }
        [x-cloak] { display: none !important; }
        .glass { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.6); box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 p-6 md:p-10" x-data="{ showModal: false }">

    <div class="max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
            <div>
                <a href="<?php echo e(route('dashboard')); ?>" class="text-slate-400 text-sm font-bold hover:text-blue-600 mb-2 inline-block">← Kembali Dashboard</a>
                <h1 class="text-3xl font-black text-slate-800">SMK Muhammadiyah 04 Boyolali</h1>
                <p class="text-slate-500">Rekap Jurnal Mengajar & Absensi Siswa</p>
            </div>
            <a href="<?php echo e(route('jurnal.create')); ?>" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center gap-2 transform hover:scale-105 active:scale-95">
                <span>+</span> Isi Jurnal Baru
            </a>
        </div>

        
        <?php if(session('success')): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r-xl mb-6 flex items-center gap-3 shadow-sm animate-bounce">
            <span class="text-xl">✅</span> 
            <span class="font-bold"><?php echo e(session('success')); ?></span>
        </div>
        <?php endif; ?>

        
        <div class="bg-white p-6 rounded-[2rem] shadow-lg border border-slate-100 mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full -mr-16 -mt-16 blur-xl"></div>
            <h3 class="font-bold text-lg text-slate-700 mb-4 flex items-center gap-2 relative z-10">
                <span class="bg-slate-100 p-2 rounded-lg">🔍</span> Pencarian & Laporan
            </h3>

            <form action="<?php echo e(route('jurnal.index')); ?>" method="GET" class="relative z-10">
                <div class="flex flex-col lg:flex-row gap-4 items-end">
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-2 ml-1">Dari Tanggal</label>
                        <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>" class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-4 py-3 font-bold text-slate-700 focus:border-blue-500 focus:bg-white outline-none transition cursor-pointer">
                    </div>
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-2 ml-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>" class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-4 py-3 font-bold text-slate-700 focus:border-blue-500 focus:bg-white outline-none transition cursor-pointer">
                    </div>
                    <div class="flex gap-2 w-full lg:w-auto">
                        <button type="submit" class="bg-slate-800 text-white px-6 py-3 rounded-xl font-bold hover:bg-slate-900 transition flex items-center justify-center gap-2 flex-1 lg:flex-none shadow-lg shadow-slate-200">
                            Cari Data
                        </button>
                        <a href="<?php echo e(route('jurnal.index')); ?>" class="bg-slate-200 text-slate-600 px-4 py-3 rounded-xl font-bold hover:bg-slate-300 transition flex items-center justify-center gap-2" title="Reset">
                            ↺
                        </a>
                        
                        
                        <button type="button" @click="showModal = true" class="bg-red-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-red-700 transition flex items-center justify-center gap-2 flex-1 lg:flex-none shadow-lg shadow-red-200">
                            🖨️ Cetak Rekap
                        </button>
                    </div>
                </div>
            </form>
        </div>

        
        <div class="space-y-6">
            <?php $__empty_1 = true; $__currentLoopData = $laporanPerKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $namaKelas => $jurnals): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            
            <div x-data="{ open: false }" class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden transition-all hover:shadow-md">
                
                <div @click="open = !open" class="p-6 cursor-pointer bg-white hover:bg-slate-50 transition flex items-center justify-between group border-l-8 border-blue-500">
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-black text-xl group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                            <?php echo e(substr($namaKelas, 0, 2)); ?>

                        </div>
                        <div>
                            <h3 class="text-2xl font-black text-slate-800 tracking-tight"><?php echo e($namaKelas); ?></h3>
                            <p class="text-sm font-bold text-slate-400">Total <?php echo e(count($jurnals)); ?> Pertemuan</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="hidden md:inline-block text-xs font-bold text-blue-600 bg-blue-50 px-4 py-2 rounded-full group-hover:bg-blue-100 transition">Lihat Riwayat</span>
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-blue-500 group-hover:text-white transition-all">
                            <svg class="w-6 h-6 transform transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                
                <div x-show="open" x-collapse x-cloak class="border-t border-slate-100 bg-slate-50/30">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                                    <th class="p-5 font-extrabold w-1/6">Tanggal</th>
                                    <th class="p-5 font-extrabold w-1/6">Mapel</th>
                                    <th class="p-5 font-extrabold w-2/6">Materi</th>
                                    <th class="p-5 font-extrabold w-1/6 text-center">Kehadiran</th>
                                    <th class="p-5 font-extrabold w-1/6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm bg-white">
                                <?php $__currentLoopData = $jurnals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-blue-50/50 transition group">
                                    <td class="p-5 align-top">
                                        <div class="font-bold text-slate-800 text-base"><?php echo e(\Carbon\Carbon::parse($k->tanggal)->translatedFormat('d F Y')); ?></div>
                                        <div class="text-xs font-bold text-blue-500 uppercase mt-1"><?php echo e(\Carbon\Carbon::parse($k->tanggal)->translatedFormat('l')); ?></div>
                                        <div class="text-[10px] font-bold bg-slate-100 text-slate-500 px-2 py-1 rounded inline-block mt-2">Jam Ke-<?php echo e($k->jadwal->jam_ke); ?></div>
                                    </td>
                                    <td class="p-5 align-top">
                                        <div class="font-bold text-slate-700"><?php echo e($k->jadwal->mapel); ?></div>
                                        <span class="text-[10px] text-slate-400 italic mt-1 block">Guru: <?php echo e($k->jadwal->dataGuru->nama); ?></span>
                                    </td>
                                    <td class="p-5 align-top max-w-xs">
                                        <p class="font-bold text-slate-800 line-clamp-2"><?php echo e($k->materi); ?></p>
                                        <div class="flex items-start gap-1 mt-2 text-xs text-slate-500">
                                            <span>📝</span>
                                            <p class="line-clamp-2 italic">"<?php echo e(explode('|', $k->catatan)[2] ?? $k->catatan); ?>"</p>
                                        </div>
                                    </td>
                                    <td class="p-5 align-top">
                                        <?php
                                            $hadir = $k->presensi->detail->where('status', 'hadir')->count();
                                            $izin = $k->presensi->detail->where('status', 'izin')->count();
                                            $sakit = $k->presensi->detail->where('status', 'sakit')->count();
                                            $alpa = $k->presensi->detail->where('status', 'alpa')->count();
                                            $total = $k->presensi->detail->count();
                                            $persen = $total > 0 ? ($hadir / $total) * 100 : 0;
                                        ?>
                                        
                                        <div class="flex justify-center gap-1 mb-2 text-[10px] font-bold text-white">
                                            <?php if($sakit > 0): ?> <span title="Sakit: <?php echo e($sakit); ?>" class="bg-yellow-400 w-6 h-6 flex items-center justify-center rounded"><?php echo e($sakit); ?>S</span> <?php endif; ?>
                                            <?php if($izin > 0): ?> <span title="Izin: <?php echo e($izin); ?>" class="bg-blue-400 w-6 h-6 flex items-center justify-center rounded"><?php echo e($izin); ?>I</span> <?php endif; ?>
                                            <?php if($alpa > 0): ?> <span title="Alfa: <?php echo e($alpa); ?>" class="bg-red-500 w-6 h-6 flex items-center justify-center rounded"><?php echo e($alpa); ?>A</span> <?php endif; ?>
                                            <span title="Hadir: <?php echo e($hadir); ?>" class="bg-green-500 min-w-[24px] h-6 flex items-center justify-center rounded px-1"><?php echo e($hadir); ?>H</span>
                                        </div>
                                        
                                        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                            <div class="bg-green-500 h-1.5 rounded-full" style="width: <?php echo e($persen); ?>%"></div>
                                        </div>
                                        <p class="text-[10px] text-center text-slate-400 mt-1 font-bold"><?php echo e($hadir); ?>/<?php echo e($total); ?> Siswa</p>
                                    </td>
                                    <td class="p-5 align-top text-center">
                                        <div class="flex flex-col gap-2 opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                            <a href="<?php echo e(route('jurnal.show', $k->id)); ?>" target="_blank" class="bg-slate-800 text-white px-4 py-2 rounded-lg font-bold text-xs hover:bg-slate-900 transition shadow-md flex items-center justify-center gap-2">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg> Cetak
                                            </a>
                                            <a href="<?php echo e(route('jurnal.edit', $k->id)); ?>" class="bg-white text-slate-600 border border-slate-200 px-4 py-2 rounded-lg font-bold text-xs hover:bg-slate-50 transition shadow-sm flex items-center justify-center gap-2">
                                                <span>✏️</span> Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-16 bg-white rounded-[2rem] border-2 border-dashed border-slate-200">
                <div class="inline-block p-6 rounded-full bg-slate-50 mb-4 text-5xl">📂</div>
                <h3 class="text-xl font-bold text-slate-700">Belum ada data jurnal.</h3>
                <p class="text-slate-400 mt-2">Silakan isi jurnal mengajar terlebih dahulu atau ubah filter tanggal.</p>
            </div>
            <?php endif; ?>
        </div>

        
        <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" x-cloak>
            <div class="bg-white w-full max-w-md rounded-3xl p-8 shadow-2xl relative" @click.away="showModal = false">
                
                
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center text-3xl mx-auto mb-4">🖨️</div>
                    <h3 class="text-2xl font-black text-slate-800">Cetak Laporan</h3>
                    <p class="text-slate-500 text-sm">Pilih filter untuk mencetak rekap jurnal</p>
                </div>

                <form action="<?php echo e(route('jurnal.cetak')); ?>" method="GET" target="_blank">
                    
                    <input type="hidden" name="start_date" value="<?php echo e(request('start_date')); ?>">
                    <input type="hidden" name="end_date" value="<?php echo e(request('end_date')); ?>">

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Kelas</label>
                            <select name="kelas_id" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-xl font-bold text-slate-700 focus:outline-none focus:border-red-500">
                                <option value="">📂 Semua Kelas</option>
                                <?php if(isset($daftarKelas)): ?>
                                    <?php $__currentLoopData = $daftarKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kelas); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="p-4 bg-slate-50 rounded-xl text-xs text-slate-500 border border-slate-200">
                            ℹ️ Tanggal cetak akan mengikuti filter tanggal yang sedang aktif di halaman utama.
                        </div>
                    </div>

                    <div class="flex gap-3 mt-8">
                        <button type="button" @click="showModal = false" class="flex-1 py-3 font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Batal</button>
                        <button type="submit" @click="showModal = false" class="flex-1 py-3 font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl transition shadow-lg shadow-red-200">Cetak PDF</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/jurnal/index.blade.php ENDPATH**/ ?>