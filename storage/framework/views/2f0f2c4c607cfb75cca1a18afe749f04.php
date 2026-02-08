<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Smart School</title>
    
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F1F5F9; }
        
        /* Glassmorphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        /* Animasi Fade In */
        .fade-in { animation: fadeIn 0.6s ease-out forwards; opacity: 0; transform: translateY(10px); }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
        
        /* Delay Animasi */
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Scrollbar Halus */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
    </style>
</head>
<body class="text-slate-600 antialiased" x-data="{ sidebarOpen: false }">

    
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-[20%] -right-[10%] w-[800px] h-[800px] bg-indigo-200 rounded-full blur-[120px] opacity-30"></div>
        <div class="absolute -bottom-[20%] -left-[10%] w-[600px] h-[600px] bg-blue-200 rounded-full blur-[100px] opacity-30"></div>
    </div>

    <div class="flex h-screen overflow-hidden">

        
        <?php echo $__env->make('layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        
        <main class="flex-1 overflow-x-hidden overflow-y-auto relative">
            
            
            <div class="lg:hidden bg-white/80 backdrop-blur-md border-b border-slate-200 p-4 flex justify-between items-center sticky top-0 z-30 shadow-sm">
                <span class="font-black text-lg text-slate-800 tracking-tight">SMART ADMIN</span>
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg hover:bg-slate-100 active:bg-slate-200 transition">
                    <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>

            <div class="p-6 md:p-8 lg:p-10 max-w-[1600px] mx-auto space-y-8">
                
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 fade-in">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-full uppercase tracking-wider">Dashboard v2.0</span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            Selamat Datang, Admin! 👋
                        </h1>
                        <p class="text-slate-500 font-medium mt-2">Berikut adalah ringkasan aktivitas akademik hari ini.</p>
                    </div>
                    
                    <div class="glass-card px-5 py-3 rounded-2xl shadow-sm flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Hari Ini</p>
                            <p class="text-sm font-bold text-slate-700"><?php echo e(\Carbon\Carbon::now()->translatedFormat('l, d F Y')); ?></p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">📅</div>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 fade-in delay-100">
                    
                    
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition duration-300 relative overflow-hidden group">
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition duration-500"></div>
                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Guru</p>
                                <h3 class="text-3xl font-black text-slate-800 mt-2"><?php echo e($totalGuru); ?></h3>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center text-2xl shadow-sm">👨‍🏫</div>
                        </div>
                        <div class="mt-4 flex items-center gap-2 text-xs font-medium text-slate-400">
                            <span class="text-emerald-500 bg-emerald-50 px-1.5 py-0.5 rounded flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> Aktif
                            </span>
                            <span>Pengajar</span>
                        </div>
                    </div>

                    
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition duration-300 relative overflow-hidden group">
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-violet-50 rounded-full group-hover:scale-150 transition duration-500"></div>
                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Siswa</p>
                                <h3 class="text-3xl font-black text-slate-800 mt-2"><?php echo e($totalSiswa); ?></h3>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-violet-100 text-violet-600 flex items-center justify-center text-2xl shadow-sm">🎓</div>
                        </div>
                        <div class="mt-4 flex items-center gap-2 text-xs font-medium text-slate-400">
                            <span class="text-emerald-500 bg-emerald-50 px-1.5 py-0.5 rounded flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> Terdaftar
                            </span>
                            <span>Aktif</span>
                        </div>
                    </div>

                    
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] hover:shadow-lg hover:-translate-y-1 transition duration-300 relative overflow-hidden group">
                        <div class="absolute -right-6 -top-6 w-24 h-24 bg-orange-50 rounded-full group-hover:scale-150 transition duration-500"></div>
                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Kelas</p>
                                <h3 class="text-3xl font-black text-slate-800 mt-2"><?php echo e($totalKelas); ?></h3>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center text-2xl shadow-sm">🏫</div>
                        </div>
                        <div class="mt-4 flex items-center gap-2 text-xs font-medium text-slate-400">
                            <span class="text-orange-500 bg-orange-50 px-1.5 py-0.5 rounded">Rombel</span>
                            <span>Tersedia</span>
                        </div>
                    </div>

                    
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 p-6 rounded-3xl shadow-lg text-white relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-10 -mt-10 blur-xl"></div>
                        <div class="relative z-10">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Jurnal Masuk</p>
                                    <h3 class="text-3xl font-black mt-2"><?php echo e($jurnalMasuk); ?> / <?php echo e($targetJadwalHariIni); ?></h3>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-2xl backdrop-blur-sm">📝</div>
                            </div>
                            
                            
                            <div class="mt-5">
                                <div class="flex justify-between text-xs font-bold mb-1">
                                    <span class="text-emerald-400"><?php echo e($persen); ?>%</span>
                                    <span class="text-slate-400">Selesai</span>
                                </div>
                                <div class="w-full bg-white/10 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-emerald-400 to-teal-400 h-2 rounded-full transition-all duration-1000" style="width: <?php echo e($persen); ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 fade-in delay-200">
                    
                    
                    <div class="lg:col-span-2 space-y-8">
                        
                        
                        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="font-bold text-lg text-slate-800">📊 Statistik Kehadiran Hari Ini</h3>
                                <div class="text-xs font-medium text-slate-400 bg-slate-50 px-3 py-1 rounded-full">Real-time Data</div>
                            </div>
                            <div class="h-64 w-full">
                                <canvas id="attendanceChart"></canvas>
                            </div>
                        </div>

                        
                        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                            <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                                <div>
                                    <h3 class="font-bold text-lg text-slate-800">Aktivitas Jurnal Terbaru</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Pantau guru yang sedang mengajar saat ini.</p>
                                </div>
                                <a href="<?php echo e(route('admin.monitoring')); ?>" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-xl transition">Lihat Semua →</a>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead class="bg-slate-50 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                                        <tr>
                                            <th class="px-6 py-4">Waktu</th>
                                            <th class="px-6 py-4">Guru</th>
                                            <th class="px-6 py-4">Kelas & Mapel</th>
                                            <th class="px-6 py-4 text-right">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        <?php $__empty_1 = true; $__currentLoopData = $jurnalTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr class="hover:bg-indigo-50/30 transition group">
                                            <td class="px-6 py-4">
                                                <span class="font-mono text-xs font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded-md group-hover:bg-white group-hover:shadow-sm transition">
                                                    <?php echo e(\Carbon\Carbon::parse($j->created_at)->format('H:i')); ?>

                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold shadow-md shadow-indigo-200">
                                                        <?php echo e(substr($j->jadwal->dataGuru->nama, 0, 1)); ?>

                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-bold text-slate-700 group-hover:text-indigo-600 transition"><?php echo e($j->jadwal->dataGuru->nama); ?></p>
                                                        <p class="text-[10px] text-slate-400">NIP. <?php echo e($j->jadwal->dataGuru->nip ?? '-'); ?></p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex flex-col">
                                                    <span class="text-sm font-bold text-slate-800"><?php echo e($j->jadwal->dataKelas->nama_kelas); ?></span>
                                                    <span class="text-xs text-slate-500 truncate max-w-[150px]"><?php echo e($j->jadwal->mapel); ?></span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Masuk
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="4" class="px-6 py-12 text-center">
                                                <div class="flex flex-col items-center opacity-50">
                                                    <svg class="w-12 h-12 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                                    <p class="text-sm font-medium text-slate-500">Belum ada aktivitas jurnal hari ini.</p>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    
                    <div class="space-y-6">
                        
                        
                        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-full -mr-16 -mt-16"></div>
                            
                            <h3 class="font-bold text-lg text-slate-800 mb-6 relative z-10">Rekap Absensi</h3>
                            
                            <div class="grid grid-cols-2 gap-4">
                                
                                <div class="bg-emerald-50 p-4 rounded-2xl border border-emerald-100 text-center">
                                    <p class="text-xs font-bold text-emerald-600 uppercase mb-1">Hadir</p>
                                    <h4 class="text-2xl font-black text-emerald-700"><?php echo e($rekapAbsensi->hadir ?? 0); ?></h4>
                                </div>
                                
                                <div class="bg-blue-50 p-4 rounded-2xl border border-blue-100 text-center">
                                    <p class="text-xs font-bold text-blue-600 uppercase mb-1">Sakit</p>
                                    <h4 class="text-2xl font-black text-blue-700"><?php echo e($rekapAbsensi->sakit ?? 0); ?></h4>
                                </div>
                                
                                <div class="bg-amber-50 p-4 rounded-2xl border border-amber-100 text-center">
                                    <p class="text-xs font-bold text-amber-600 uppercase mb-1">Izin</p>
                                    <h4 class="text-2xl font-black text-amber-700"><?php echo e($rekapAbsensi->izin ?? 0); ?></h4>
                                </div>
                                
                                <div class="bg-rose-50 p-4 rounded-2xl border border-rose-100 text-center">
                                    <p class="text-xs font-bold text-rose-600 uppercase mb-1">Alfa</p>
                                    <h4 class="text-2xl font-black text-rose-700"><?php echo e($rekapAbsensi->alfa ?? 0); ?></h4>
                                </div>
                            </div>

                            <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                                <p class="text-xs text-slate-400">Data berdasarkan input jurnal guru hari ini.</p>
                            </div>
                        </div>

                        
                        <div class="bg-gradient-to-r from-indigo-600 to-blue-600 p-6 rounded-3xl shadow-lg text-white">
                            <h3 class="font-bold text-lg mb-2">Kelola Data</h3>
                            <p class="text-indigo-100 text-sm mb-6">Akses cepat ke menu manajemen utama.</p>
                            
                            <div class="space-y-3">
                                <a href="<?php echo e(route('admin.data-guru')); ?>" class="flex items-center justify-between p-3 bg-white/10 rounded-xl hover:bg-white/20 transition cursor-pointer backdrop-blur-sm">
                                    <div class="flex items-center gap-3">
                                        <span class="text-xl">👨‍🏫</span>
                                        <span class="text-sm font-bold">Data Guru</span>
                                    </div>
                                    <svg class="w-4 h-4 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                                <a href="<?php echo e(route('admin.data-siswa')); ?>" class="flex items-center justify-between p-3 bg-white/10 rounded-xl hover:bg-white/20 transition cursor-pointer backdrop-blur-sm">
                                    <div class="flex items-center gap-3">
                                        <span class="text-xl">🎓</span>
                                        <span class="text-sm font-bold">Data Siswa</span>
                                    </div>
                                    <svg class="w-4 h-4 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                                <a href="<?php echo e(route('admin.jadwal')); ?>" class="flex items-center justify-between p-3 bg-white/10 rounded-xl hover:bg-white/20 transition cursor-pointer backdrop-blur-sm">
                                    <div class="flex items-center gap-3">
                                        <span class="text-xl">📅</span>
                                        <span class="text-sm font-bold">Jadwal Pelajaran</span>
                                    </div>
                                    <svg class="w-4 h-4 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>

    
    <script>
        const ctx = document.getElementById('attendanceChart').getContext('2d');
        const attendanceChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Hadir', 'Sakit', 'Izin', 'Alfa'],
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: [
                        <?php echo e($rekapAbsensi->hadir ?? 0); ?>, 
                        <?php echo e($rekapAbsensi->sakit ?? 0); ?>, 
                        <?php echo e($rekapAbsensi->izin ?? 0); ?>, 
                        <?php echo e($rekapAbsensi->alfa ?? 0); ?>

                    ],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.2)', // Emerald
                        'rgba(59, 130, 246, 0.2)', // Blue
                        'rgba(245, 158, 11, 0.2)', // Amber
                        'rgba(244, 63, 94, 0.2)'   // Rose
                    ],
                    borderColor: [
                        'rgb(16, 185, 129)',
                        'rgb(59, 130, 246)',
                        'rgb(245, 158, 11)',
                        'rgb(244, 63, 94)'
                    ],
                    borderWidth: 2,
                    borderRadius: 8,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false } // Sembunyikan legenda biar bersih
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { display: true, color: '#f1f5f9' },
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif" } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", weight: 'bold' } }
                    }
                }
            }
        });
    </script>

</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>