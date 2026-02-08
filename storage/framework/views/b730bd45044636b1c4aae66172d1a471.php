<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Monitoring | Admin Panel</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Timeline Line */
        .timeline-line::before {
            content: '';
            position: absolute;
            top: 30px;
            bottom: -30px;
            left: 23px;
            width: 2px;
            background: #e2e8f0;
            z-index: 0;
        }
        .timeline-item:last-child .timeline-line::before { display: none; }
    </style>
</head>
<body class="text-slate-600 antialiased" x-data="monitoringApp()">

    
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-50 rounded-full blur-3xl opacity-60 -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-50 rounded-full blur-3xl opacity-60 -ml-20 -mb-20"></div>
    </div>

    <div class="flex h-screen overflow-hidden">

        
        <?php echo $__env->make('layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        
        <main class="flex-1 overflow-x-hidden overflow-y-auto relative bg-[#F8FAFC]">
            
            
            <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-30 px-6 py-4 flex justify-between items-center lg:hidden">
                <span class="font-black text-lg text-slate-800">MONITORING</span>
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
            </header>

            <div class="p-6 md:p-10 max-w-[1600px] mx-auto">
                
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-[10px] font-bold tracking-wider uppercase">Real-time Update</span>
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-black font-heading text-slate-800 tracking-tight">Monitoring Kelas</h1>
                        <p class="text-slate-500 font-medium mt-1">Pantauan KBM Hari Ini, <span class="text-slate-800 font-bold border-b-2 border-blue-400"><?php echo e(\Carbon\Carbon::now()->translatedFormat('l, d F Y')); ?></span></p>
                    </div>
                    
                    
                    <div class="flex items-center gap-2 bg-white p-1.5 rounded-xl border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-green-50 text-green-700 text-xs font-bold">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span> Selesai
                        </div>
                        <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-50 text-slate-500 text-xs font-bold">
                            <span class="w-2 h-2 bg-slate-300 rounded-full"></span> Belum
                        </div>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <?php $__currentLoopData = $kelases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div @click="openModal(<?php echo e($k->id); ?>)" 
                         class="group relative bg-white rounded-[24px] p-6 shadow-sm hover:shadow-xl border border-slate-100 hover:border-blue-300 transition-all duration-300 cursor-pointer overflow-hidden hover:-translate-y-1">
                        
                        
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-full opacity-0 group-hover:opacity-100 group-hover:scale-150 transition-all duration-700 ease-out z-0"></div>

                        
                        <div class="relative z-10 flex justify-between items-start mb-6">
                            <div class="pr-2">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="w-1.5 h-1.5 rounded-full <?php echo e($k->persen == 100 ? 'bg-green-500' : 'bg-blue-500'); ?>"></span>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">KELAS 12</p>
                                </div>
                                <h3 class="text-xl font-black text-slate-800 group-hover:text-blue-600 transition truncate w-32" title="<?php echo e($k->nama_kelas); ?>">
                                    <?php echo e($k->nama_kelas); ?>

                                </h3>
                            </div>
                            
                            
                            <div class="relative w-12 h-12 flex-shrink-0">
                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#F1F5F9" stroke-width="8" />
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round"
                                            class="<?php echo e($k->persen == 100 ? 'text-green-500' : 'text-blue-500'); ?> transition-all duration-1000 ease-out"
                                            stroke-dasharray="251.2" 
                                            stroke-dashoffset="<?php echo e(251.2 - (251.2 * $k->persen) / 100); ?>" />
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="text-[10px] font-black text-slate-700"><?php echo e($k->persen); ?>%</span>
                                </div>
                            </div>
                        </div>

                        
                        <div class="relative z-10 grid grid-cols-2 gap-3 mb-4">
                            <div class="bg-slate-50 rounded-xl p-3 border border-slate-100 group-hover:bg-white/80 transition">
                                <p class="text-[10px] text-slate-400 font-bold uppercase mb-0.5">Target</p>
                                <p class="text-lg font-black text-slate-800"><?php echo e($k->target_hari_ini); ?> <span class="text-[10px] font-medium text-slate-400">Mapel</span></p>
                            </div>
                            <div class="bg-blue-50 rounded-xl p-3 border border-blue-100 group-hover:bg-white/80 transition">
                                <p class="text-[10px] text-blue-400 font-bold uppercase mb-0.5">Masuk</p>
                                <p class="text-lg font-black text-blue-600"><?php echo e($k->sudah_isi); ?> <span class="text-[10px] font-medium text-blue-400">Jurnal</span></p>
                            </div>
                        </div>

                        
                        <div class="relative z-10 flex items-center justify-between pt-3 border-t border-slate-50">
                            <?php if($k->persen == 100): ?>
                                <span class="flex items-center gap-1 text-[10px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded-md">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Selesai
                                </span>
                            <?php else: ?>
                                <span class="flex items-center gap-1 text-[10px] font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-md">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Proses
                                </span>
                            <?php endif; ?>
                            <span class="text-[10px] font-bold text-blue-600 group-hover:underline cursor-pointer">Lihat Detail →</span>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

            </div>

            
            <div x-show="isOpen" x-cloak 
                 class="fixed inset-0 z-[60] flex items-center justify-center px-4"
                 role="dialog" aria-modal="true">
                
                
                <div x-show="isOpen" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
                     @click="closeModal()"></div>

                
                <div x-show="isOpen"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-10 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-10 scale-95"
                     class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg relative z-10 overflow-hidden flex flex-col max-h-[85vh] h-auto">
                    
                    
                    <div class="bg-white px-8 py-6 border-b border-slate-100 flex justify-between items-center sticky top-0 z-20">
                        <div>
                            <h3 class="text-2xl font-black text-slate-800 font-heading" x-text="kelasName"></h3>
                            <p class="text-sm text-slate-500 font-medium">Timeline KBM Hari Ini</p>
                        </div>
                        <button @click="closeModal()" class="w-9 h-9 bg-slate-50 rounded-full flex items-center justify-center text-slate-400 hover:bg-red-50 hover:text-red-500 transition">✕</button>
                    </div>

                    
                    <div class="p-8 overflow-y-auto custom-scrollbar flex-1 bg-white">
                        
                        <div x-show="isLoading" class="py-16 text-center">
                            <div class="inline-block w-10 h-10 border-4 border-blue-600 border-t-transparent rounded-full animate-spin mb-3"></div>
                            <p class="text-sm font-bold text-slate-400">Sedang memuat data...</p>
                        </div>

                        
                        <div x-show="!isLoading">
                            <div x-show="jadwalList.length === 0" class="text-center py-10">
                                <span class="text-4xl">😴</span>
                                <p class="font-bold text-slate-800 mt-2">Tidak ada jadwal</p>
                                <p class="text-xs text-slate-400">Kelas ini libur hari ini.</p>
                            </div>

                            
                            <div class="space-y-0">
                                <template x-for="(j, index) in jadwalList" :key="index">
                                    <div class="relative pl-10 pb-8 timeline-item">
                                        <div class="timeline-line"></div>
                                        <div class="absolute left-3 top-1 w-6 h-6 rounded-full border-4 border-white shadow-sm z-10 flex items-center justify-center"
                                             :class="j.status === 'SUDAH' ? 'bg-green-500' : 'bg-slate-200'">
                                            <template x-if="j.status === 'SUDAH'">
                                                <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                            </template>
                                        </div>
                                        <div class="bg-white border border-slate-100 rounded-2xl p-4 shadow-[0_2px_8px_-2px_rgba(0,0,0,0.05)] hover:border-blue-200 transition-colors">
                                            <div class="flex justify-between items-start mb-3">
                                                <div class="flex items-center gap-3">
                                                    <img :src="j.avatar" class="w-10 h-10 rounded-full border border-slate-100">
                                                    <div>
                                                        <p class="text-xs font-bold text-slate-400 uppercase" x-text="j.mapel"></p>
                                                        <p class="font-bold text-slate-800 text-sm" x-text="j.guru"></p>
                                                    </div>
                                                </div>
                                                <div class="text-center bg-slate-50 px-2 py-1 rounded-lg border border-slate-100">
                                                    <span class="block text-[8px] font-bold text-slate-400 uppercase">JAM KE</span>
                                                    <span class="block text-sm font-black text-slate-700" x-text="j.jam_ke"></span>
                                                </div>
                                            </div>
                                            <template x-if="j.status === 'SUDAH'">
                                                <div class="bg-green-50 rounded-xl p-3 border border-green-100 mt-2">
                                                    <div class="flex justify-between items-center mb-1">
                                                        <span class="text-[10px] font-bold text-green-600 bg-white px-2 py-0.5 rounded shadow-sm">Laporan Masuk</span>
                                                        <span class="text-[10px] font-bold text-green-700" x-text="j.waktu_input"></span>
                                                    </div>
                                                    <p class="text-xs text-slate-600 italic line-clamp-2">"<span x-text="j.materi"></span>"</p>
                                                </div>
                                            </template>
                                            <template x-if="j.status === 'BELUM'">
                                                <div class="flex items-center justify-between bg-red-50 p-3 rounded-xl border border-red-100 mt-2">
                                                    <span class="text-xs font-bold text-red-500 flex items-center gap-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        Belum Mengisi
                                                    </span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    
    <script>
        function monitoringApp() {
            return {
                sidebarOpen: false,
                isOpen: false,
                isLoading: false,
                kelasName: '',
                jadwalList: [],

                openModal(kelasId) {
                    this.isOpen = true;
                    this.isLoading = true;
                    this.kelasName = 'Memuat...';
                    this.jadwalList = [];

                    // Anti-cache param added
                    fetch(`/admin/monitoring/data/${kelasId}?t=${new Date().getTime()}`)
                        .then(response => response.json())
                        .then(data => {
                            this.kelasName = data.nama_kelas;
                            this.jadwalList = data.data;
                            this.isLoading = false;
                        })
                        .catch(err => {
                            console.error(err);
                            this.kelasName = 'Gagal Memuat';
                            this.isLoading = false;
                        });
                },

                closeModal() {
                    this.isOpen = false;
                }
            }
        }
    </script>

</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/admin/monitoring.blade.php ENDPATH**/ ?>