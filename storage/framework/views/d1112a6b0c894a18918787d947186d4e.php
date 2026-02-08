<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas (CCTV) | Admin Panel</title>
    
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
    </style>
</head>
<body class="text-slate-600 antialiased" x-data="{ sidebarOpen: false }">

    
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-50 rounded-full blur-3xl opacity-60 -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-50 rounded-full blur-3xl opacity-60 -ml-20 -mb-20"></div>
    </div>

    <div class="flex h-screen overflow-hidden">

        
        <?php echo $__env->make('layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        
        <main class="flex-1 overflow-x-hidden overflow-y-auto relative bg-slate-50/50">
            
            
            <div class="lg:hidden bg-white/80 backdrop-blur-md border-b border-slate-200 p-4 flex justify-between items-center sticky top-0 z-20">
                <span class="font-black text-lg text-slate-800">ADMIN PANEL</span>
                <button @click="sidebarOpen = !sidebarOpen"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
            </div>

            <div class="p-6 md:p-10 max-w-[1600px] mx-auto">
                
                <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
                    <div>
                        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Log Aktivitas (CCTV)</h1>
                        <p class="text-slate-500 mt-1">Memantau login, logout, dan keamanan akun secara Real-Time.</p>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-[20px] border border-slate-100 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Aktivitas Hari Ini</p>
                            <h3 class="text-3xl font-black text-slate-800"><?php echo e($stats['total_today']); ?> <span class="text-sm font-normal text-slate-400">Log</span></h3>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-xl">📊</div>
                    </div>
                    <div class="bg-white p-6 rounded-[20px] border border-slate-100 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Login Masuk</p>
                            <h3 class="text-3xl font-black text-slate-800"><?php echo e($stats['login_today']); ?> <span class="text-sm font-normal text-slate-400">User</span></h3>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">🔓</div>
                    </div>
                    <div class="bg-white p-6 rounded-[20px] border border-slate-100 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Isu Keamanan</p>
                            <h3 class="text-3xl font-black text-slate-800"><?php echo e($stats['security_alert']); ?> <span class="text-sm font-normal text-slate-400">Alert</span></h3>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center text-xl">🛡️</div>
                    </div>
                </div>

                
                <div class="bg-white p-6 rounded-[24px] border border-slate-100 shadow-sm mb-6">
                    <form method="GET" action="<?php echo e(route('admin.log_aktivitas')); ?>" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Cari User</label>
                            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Ketik Nama Guru atau Email..." class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="w-full md:w-64">
                            <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Filter Aktivitas</label>
                            <select name="type" class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500" onchange="this.form.submit()">
                                <option value="">Semua Data</option>
                                <option value="login" <?php echo e(request('type') == 'login' ? 'selected' : ''); ?>>Hanya Login</option>
                                <option value="logout" <?php echo e(request('type') == 'logout' ? 'selected' : ''); ?>>Hanya Logout</option>
                                <option value="security" <?php echo e(request('type') == 'security' ? 'selected' : ''); ?>>Keamanan (Password)</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="px-6 py-2.5 bg-slate-800 text-white font-bold rounded-xl hover:bg-slate-700 transition w-full md:w-auto">
                                Cari Data
                            </button>
                        </div>
                    </form>
                </div>

                
                <div class="bg-white rounded-[24px] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                    <th class="px-6 py-4">User / Guru</th>
                                    <th class="px-6 py-4">Jenis Aktivitas</th>
                                    <th class="px-6 py-4">Perangkat & IP</th>
                                    <th class="px-6 py-4 text-right">Waktu Kejadian</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-slate-50/80 transition duration-150">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-lg">
                                                <?php echo e(substr($log->user->guru->nama ?? $log->user->name ?? '?', 0, 1)); ?>

                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800"><?php echo e($log->user->guru->nama ?? $log->user->name ?? 'User Terhapus'); ?></div>
                                                <div class="text-xs text-slate-500"><?php echo e($log->user->email ?? '-'); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if(stripos($log->activity, 'Login') !== false): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold border border-emerald-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Masuk
                                            </span>
                                        <?php elseif(stripos($log->activity, 'Logout') !== false): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold border border-slate-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span> Keluar
                                            </span>
                                        <?php elseif(stripos($log->activity, 'Password') !== false): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-rose-600 text-xs font-bold border border-rose-100">
                                                🔒 Ganti Password
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-xs font-bold border border-blue-100">
                                                📝 <?php echo e($log->activity); ?>

                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-mono text-xs text-slate-600 bg-slate-100 px-2 py-1 rounded inline-block mb-1">
                                            <?php echo e($log->ip_address); ?>

                                        </div>
                                        <div class="text-xs text-slate-400 truncate w-48" title="<?php echo e($log->user_agent); ?>">
                                            <?php echo e(Str::limit($log->user_agent, 30)); ?>

                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="font-bold text-slate-700"><?php echo e($log->created_at->format('H:i')); ?> WIB</div>
                                        <div class="text-xs text-slate-400"><?php echo e($log->created_at->isoFormat('D MMMM Y')); ?></div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                        <div class="flex flex-col items-center gap-2 opacity-60">
                                            <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            <span class="text-sm font-medium">Belum ada aktivitas tercatat.</span>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    
                    <div class="p-4 border-t border-slate-50">
                        <?php echo e($logs->links()); ?>

                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/admin/monitoring_aktivitas.blade.php ENDPATH**/ ?>