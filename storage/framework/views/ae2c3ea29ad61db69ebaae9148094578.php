
<aside 
    class="bg-white border-r border-slate-200 fixed inset-y-0 left-0 z-50 w-64 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 shadow-xl lg:shadow-none"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    
    
    <div class="h-20 flex items-center justify-center border-b border-slate-100 relative">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-blue-500 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30 text-white font-bold text-xl">
                S
            </div>
            <div>
                <h1 class="font-black text-xl text-slate-800 tracking-tight">SMART<span class="text-indigo-600">SCH</span></h1>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Admin Panel</p>
            </div>
        </div>
        
        
        <button @click="sidebarOpen = false" class="lg:hidden absolute right-4 text-slate-400 hover:text-slate-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    
    <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-5rem)]">
        
        
        <div class="mb-4">
            <p class="px-4 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Utama</p>
            
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl transition duration-200 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-sm ring-1 ring-indigo-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'); ?>">
                <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.dashboard') ? 'text-indigo-600' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span>Dashboard</span>
            </a>

            <a href="<?php echo e(route('admin.monitoring')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl transition duration-200 <?php echo e(request()->routeIs('admin.monitoring') ? 'bg-indigo-50 text-indigo-700 font-bold shadow-sm ring-1 ring-indigo-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'); ?>">
                <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.monitoring') ? 'text-indigo-600' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span>Monitoring KBM</span>
            </a>
        </div>

        
        <div class="mb-4">
            <p class="px-4 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Data Master</p>
            
            <a href="<?php echo e(route('admin.data-guru')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl transition duration-200 <?php echo e(request()->routeIs('admin.data-guru') ? 'bg-blue-50 text-blue-700 font-bold shadow-sm ring-1 ring-blue-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'); ?>">
                <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.data-guru') ? 'text-blue-600' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span>Data Guru</span>
            </a>

            <a href="<?php echo e(route('admin.data-siswa')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl transition duration-200 <?php echo e(request()->routeIs('admin.data-siswa') ? 'bg-violet-50 text-violet-700 font-bold shadow-sm ring-1 ring-violet-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'); ?>">
                <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.data-siswa') ? 'text-violet-600' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Data Siswa</span>
            </a>

            <a href="<?php echo e(route('admin.data-kelas')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl transition duration-200 <?php echo e(request()->routeIs('admin.data-kelas') ? 'bg-orange-50 text-orange-700 font-bold shadow-sm ring-1 ring-orange-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'); ?>">
                <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.data-kelas') ? 'text-orange-600' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <span>Data Kelas</span>
            </a>

            <a href="<?php echo e(route('admin.jadwal')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl transition duration-200 <?php echo e(request()->routeIs('admin.jadwal') ? 'bg-emerald-50 text-emerald-700 font-bold shadow-sm ring-1 ring-emerald-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'); ?>">
                <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.jadwal') ? 'text-emerald-600' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span>Jadwal Pelajaran</span>
            </a>
        </div>

        
        <div class="mb-4">
            <p class="px-4 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Laporan & Keamanan</p>
            
            <a href="<?php echo e(route('admin.laporan')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl transition duration-200 <?php echo e(request()->routeIs('admin.laporan') ? 'bg-pink-50 text-pink-700 font-bold shadow-sm ring-1 ring-pink-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'); ?>">
                <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.laporan') ? 'text-pink-600' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Rekap Laporan</span>
            </a>

            <a href="<?php echo e(route('admin.log_aktivitas')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl transition duration-200 <?php echo e(request()->routeIs('admin.log_aktivitas') ? 'bg-red-50 text-red-700 font-bold shadow-sm ring-1 ring-red-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium'); ?>">
                <svg class="w-5 h-5 <?php echo e(request()->routeIs('admin.log_aktivitas') ? 'text-red-600' : 'text-slate-400'); ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                <span>CCTV / Log</span>
            </a>
        </div>

        
        <div class="mt-8 px-4">
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="flex items-center gap-3 px-4 py-3 w-full rounded-xl text-slate-500 hover:bg-red-50 hover:text-red-600 font-bold transition duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span>Keluar Aplikasi</span>
                </button>
            </form>
        </div>

        
        <div class="px-6 mt-6 pb-6">
            <div class="bg-slate-50 rounded-xl p-4 text-center border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">
                    &copy; <?php echo e(date('Y')); ?>

                </p>
                <p class="text-xs font-bold text-slate-600">
                    SMK Muhammadiyah 04<br>Boyolali
                </p>
            </div>
        </div>

    </nav>
</aside><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>