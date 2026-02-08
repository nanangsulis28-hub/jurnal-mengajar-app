<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas | Admin Panel</title>
    
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="text-slate-600 antialiased" x-data="{ sidebarOpen: false, editModal: false, addModal: false, editData: {id: null, nama_kelas: ''} }">

    
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-50 rounded-full blur-3xl opacity-50 -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-50 rounded-full blur-3xl opacity-50 -ml-20 -mb-20"></div>
    </div>

    <div class="flex h-screen overflow-hidden">

        
        <?php echo $__env->make('layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        
        <main class="flex-1 overflow-x-hidden overflow-y-auto relative bg-slate-50">
            
            
            <div class="lg:hidden bg-white/80 backdrop-blur-md border-b border-slate-200 p-4 flex justify-between items-center sticky top-0 z-30">
                <span class="font-black text-lg text-slate-800">DATA KELAS</span>
                <button @click="sidebarOpen = !sidebarOpen"><svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
            </div>

            <div class="p-6 md:p-10 max-w-[1600px] mx-auto">
                <?php if(session('success')): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3 animate-pulse shadow-sm">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-bold"><?php echo e(session('success')); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if(session('error')): ?>
                <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl flex items-center gap-3 shadow-sm">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-bold"><?php echo e(session('error')); ?></span>
                </div>
                <?php endif; ?>

                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-6">
                    <div>
                        <div class="flex items-center gap-2 mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <a href="#" class="hover:text-blue-600 transition">Database</a>
                            <span>/</span>
                            <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg">Kelas</span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-black font-heading text-slate-900 tracking-tight">Data Kelas</h1>
                        <p class="text-slate-500 mt-2 text-sm md:text-base font-medium">Manajemen kelas dan pemantauan statistik siswa.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                        <form action="<?php echo e(route('admin.data-kelas')); ?>" method="GET" class="relative group w-full md:w-64">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><svg class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg></div>
                            <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="block w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-blue-500 shadow-sm font-bold text-slate-600 transition" placeholder="Cari kelas...">
                        </form>
                        
                        
                        <button @click="addModal = true" class="flex-1 sm:flex-none bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-5 py-3 rounded-xl font-bold text-sm shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2 cursor-pointer relative z-40">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Buat Kelas
                        </button>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <?php $__empty_1 = true; $__currentLoopData = $kelases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    
                    
                    <div class="group relative bg-white rounded-[28px] p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-2xl hover:shadow-blue-500/10 border border-slate-100 hover:border-blue-200 transition-all duration-300 hover:-translate-y-1 h-full flex flex-col justify-between z-0">
                        
                        
                        <div class="absolute inset-0 rounded-[28px] overflow-hidden pointer-events-none -z-10">
                            <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full opacity-20 blur-2xl transition duration-500 group-hover:scale-125
                                <?php if($k->color == 'blue'): ?> bg-blue-500
                                <?php elseif($k->color == 'violet'): ?> bg-violet-500
                                <?php else: ?> bg-orange-500 <?php endif; ?>">
                            </div>
                        </div>

                        
                        <div class="relative z-20 flex justify-between items-start mb-6">
                            <div>
                                <h3 class="text-2xl font-black text-slate-800 leading-tight group-hover:text-blue-600 transition"><?php echo e($k->nama_kelas); ?></h3>
                                <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-wider">
                                    <?php echo e($k->siswa_count); ?> Siswa Aktif
                                </p>
                            </div>
                            
                            
                            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                                <button @click="open = !open" class="w-8 h-8 rounded-full bg-slate-50 hover:bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center transition border border-transparent hover:border-slate-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                                </button>
                                
                                
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-xl ring-1 ring-black ring-opacity-5 z-50 overflow-hidden" 
                                     style="display: none;">
                                    
                                    <div class="py-1">
                                        <button @click="editModal = true; editData = {id: '<?php echo e($k->id); ?>', nama_kelas: '<?php echo e($k->nama_kelas); ?>'}; open = false" 
                                                class="flex items-center gap-2 w-full text-left px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            Edit Data
                                        </button>
                                        
                                        <form action="<?php echo e(route('admin.data-kelas.delete', $k->id)); ?>" method="POST" onsubmit="return confirm('Hapus kelas ini? Siswa di dalamnya harus kosong dulu.');">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="flex items-center gap-2 w-full text-left px-4 py-2.5 text-xs font-bold text-rose-500 hover:bg-rose-50 transition border-t border-slate-50">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Hapus Kelas
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="relative z-10 grid grid-cols-2 gap-4 mb-6">
                            <div class="relative w-16 h-16">
                                <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="#F1F5F9" stroke-width="10" />
                                    <circle cx="50" cy="50" r="40" fill="none" stroke="currentColor" stroke-width="10" stroke-linecap="round"
                                        class="text-<?php echo e($k->color); ?>-500 transition-all duration-1000 ease-out"
                                        stroke-dasharray="251.2" 
                                        stroke-dashoffset="<?php echo e(251.2 - (251.2 * $k->persentase) / 100); ?>" />
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center flex-col">
                                    <span class="text-[10px] font-black text-slate-800"><?php echo e($k->persentase); ?>%</span>
                                </div>
                            </div>
                            <div class="flex flex-col justify-center">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Kehadiran</span>
                                <span class="text-sm font-bold text-slate-700 leading-tight">Rata-rata kehadiran minggu ini.</span>
                            </div>
                        </div>

                        
                        <a href="<?php echo e(route('admin.data-siswa', ['kelas_id' => $k->id])); ?>" class="block w-full py-3 rounded-xl bg-slate-50 text-slate-600 font-bold text-sm text-center border border-slate-100 hover:bg-<?php echo e($k->color); ?>-50 hover:text-<?php echo e($k->color); ?>-600 hover:border-<?php echo e($k->color); ?>-100 transition duration-300 relative z-10">
                            Lihat Daftar Siswa →
                        </a>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full py-20 text-center">
                        <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center text-4xl mb-4 mx-auto">🏫</div>
                        <h3 class="text-xl font-bold text-slate-800">Belum ada kelas</h3>
                        <p class="text-slate-500 text-sm mt-1">Silakan buat kelas baru untuk memulai.</p>
                    </div>
                    <?php endif; ?>
                </div>

                
                <div class="mt-8">
                    <?php echo e($kelases->links()); ?>

                </div>

            </div>
        </main>

        
        <div x-show="addModal" class="fixed inset-0 z-[60] flex items-center justify-center px-4" role="dialog" style="display: none;">
            
            <div x-show="addModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="addModal = false"></div>
            
            
            <div x-show="addModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90" class="bg-white w-full max-w-md rounded-[24px] shadow-2xl overflow-hidden relative z-10">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 flex justify-between items-center">
                    <h3 class="font-bold text-white text-lg">➕ Buat Kelas Baru</h3>
                    <button @click="addModal = false" class="w-8 h-8 rounded-full bg-white/20 text-white hover:bg-white/30 transition flex items-center justify-center">✕</button>
                </div>
                <form action="<?php echo e(route('admin.data-kelas.store')); ?>" method="POST" class="p-6 space-y-5">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Kelas</label>
                        <input type="text" name="nama_kelas" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-700 focus:outline-none focus:border-blue-500 transition" placeholder="Contoh: XII IPA 1">
                    </div>
                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="addModal = false" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition">Batal</button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/30 transition">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-show="editModal" class="fixed inset-0 z-[60] flex items-center justify-center px-4" role="dialog" style="display: none;">
            
            <div x-show="editModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="editModal = false"></div>
            
            
            <div x-show="editModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90" class="bg-white w-full max-w-md rounded-[24px] shadow-2xl overflow-hidden relative z-10">
                <div class="bg-white px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800 text-lg">✏️ Edit Kelas</h3>
                    <button @click="editModal = false" class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition flex items-center justify-center">✕</button>
                </div>
                <form action="<?php echo e(route('admin.data-kelas.update')); ?>" method="POST" class="p-6 space-y-5">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" :value="editData.id">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Nama Kelas</label>
                        <input type="text" name="nama_kelas" x-model="editData.nama_kelas" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-700 focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="editModal = false" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition">Batal</button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/30 transition">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/admin/data_kelas.blade.php ENDPATH**/ ?>