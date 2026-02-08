<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru Premium | Admin Panel</title>
    
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
        
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="text-slate-600 antialiased" x-data="{ sidebarOpen: false, editModal: false, addModal: false, resetModal: false, editData: {id: null, nama: '', nip: '', mapel: ''}, resetData: {id: null, nama: ''} }">

    <div class="flex h-screen overflow-hidden">

        
        <?php echo $__env->make('layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        
        <main class="flex-1 overflow-x-hidden overflow-y-auto relative bg-slate-50">
            <div class="lg:hidden bg-white border-b border-slate-200 p-4 flex justify-between items-center sticky top-0 z-20">
                <span class="font-black text-lg">ADMIN</span>
                <button @click="sidebarOpen = !sidebarOpen"><svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
            </div>

            <div class="p-6 md:p-10 max-w-[1600px] mx-auto">
                
                <?php if(session('success')): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3 animate-pulse">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-bold"><?php echo e(session('success')); ?></span>
                </div>
                <?php endif; ?>

                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-6">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="w-8 h-1 bg-blue-600 rounded-full"></span>
                            <span class="text-blue-600 font-bold text-xs uppercase tracking-wider">Master Data</span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-black font-heading text-slate-800">Data Guru</h1>
                        <p class="text-slate-500 mt-2 text-sm md:text-base">Total <span class="font-bold text-slate-800"><?php echo e($gurus->total()); ?> Guru</span> aktif di sistem.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                        <form action="<?php echo e(route('admin.data-guru')); ?>" method="GET" class="relative group w-full md:w-72">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><svg class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg></div>
                            <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="block w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-blue-500 shadow-sm font-medium" placeholder="Cari Guru, NIP...">
                        </form>
                        <button @click="addModal = true" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg> Guru Baru
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-xl">👨‍🏫</div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase">Total Guru</p>
                            <p class="text-2xl font-black text-slate-800"><?php echo e($gurus->total()); ?></p>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">✅</div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase">Akun Aktif</p>
                            <p class="text-2xl font-black text-slate-800"><?php echo e(\App\Models\Guru::whereNotNull('user_id')->count()); ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[1.5rem] border border-slate-200 shadow-sm overflow-hidden relative">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">
                                    <th class="p-6">Profil Pengajar</th>
                                    <th class="p-6">Informasi Mapel</th>
                                    <th class="p-6">Status Akun</th>
                                    <th class="p-6 text-right">Kontrol</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-blue-50/30 transition duration-200 group">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <div class="relative">
                                                <?php if($g->foto): ?> <img src="<?php echo e(asset('storage/'.$g->foto)); ?>" class="w-12 h-12 rounded-2xl object-cover shadow-sm border border-slate-200">
                                                <?php else: ?> <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-lg shadow-md"><?php echo e(substr($g->nama, 0, 1)); ?></div> <?php endif; ?>
                                                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-white rounded-full flex items-center justify-center"><div class="w-2.5 h-2.5 rounded-full <?php echo e($g->user_id ? 'bg-emerald-500' : 'bg-slate-300'); ?>"></div></div>
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800 text-base group-hover:text-blue-600 transition"><?php echo e($g->nama); ?></div>
                                                <div class="text-xs text-slate-400 font-medium">NIP: <?php echo e($g->nip); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <div class="mb-1.5"><span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-indigo-50 text-indigo-600 text-xs font-bold border border-indigo-100">📚 <?php echo e($g->mapel ?? 'Umum'); ?></span></div>
                                        <div class="text-xs text-slate-500 font-medium">Beban: <span class="text-slate-800 font-bold"><?php echo e($g->jadwal_count); ?> Kelas</span></div>
                                    </td>
                                    <td class="p-6">
                                        <?php if($g->user_id): ?> <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-bold"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Aktif</span>
                                        <?php else: ?> <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-slate-500 text-xs font-bold"><span class="h-2 w-2 rounded-full bg-slate-400"></span> Offline</span> <?php endif; ?>
                                    </td>
                                    <td class="p-6 text-right">
                                        <div class="flex justify-end gap-2 opacity-80 group-hover:opacity-100 transition">
                                            
                                            
                                            <button @click="editModal = true; editData = {id: '<?php echo e($g->id); ?>', nama: '<?php echo e($g->nama); ?>', nip: '<?php echo e($g->nip); ?>', mapel: '<?php echo e($g->mapel); ?>'}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50 transition shadow-sm" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></button>
                                            
                                            
                                            <button @click="resetModal = true; resetData = {id: '<?php echo e($g->id); ?>', nama: '<?php echo e($g->nama); ?>'}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-amber-500 hover:border-amber-200 hover:bg-amber-50 transition shadow-sm" title="Reset Password">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                                            </button>

                                            
                                            <form action="<?php echo e(route('admin.data-guru.delete', $g->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus guru ini beserta akunnya? Data tidak bisa dikembalikan.');" class="inline-block">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-rose-600 hover:border-rose-200 hover:bg-rose-50 transition shadow-sm" title="Hapus Guru">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="p-12 text-center text-slate-400">Data tidak ditemukan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if($gurus->hasPages()): ?> <div class="p-6 border-t border-slate-100 bg-slate-50/50"><?php echo e($gurus->links()); ?></div> <?php endif; ?>
                </div>
            </div>
        </main>

        
        <div x-show="editModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/50 backdrop-blur-sm" x-transition.opacity>
            <div @click.away="editModal = false" class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden transform transition-all" x-transition.scale>
                <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800 text-lg">✏️ Edit Data Guru</h3>
                    <button @click="editModal = false" class="text-slate-400 hover:text-slate-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                <form action="<?php echo e(route('admin.data-guru.update')); ?>" method="POST" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" x-model="editData.id">
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama</label><input type="text" name="nama" x-model="editData.nama" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-700 focus:outline-none focus:border-blue-500"></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">NIP</label><input type="text" name="nip" x-model="editData.nip" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-medium text-slate-700 focus:outline-none focus:border-blue-500"></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Mapel</label><input type="text" name="mapel" x-model="editData.mapel" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-medium text-slate-700 focus:outline-none focus:border-blue-500"></div>
                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="editModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 font-bold rounded-xl">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg transition">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-show="addModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/50 backdrop-blur-sm" x-transition.opacity>
            <div @click.away="addModal = false" class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden transform transition-all" x-transition.scale>
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 flex justify-between items-center">
                    <h3 class="font-bold text-white text-lg">➕ Tambah Guru Baru</h3>
                    <button @click="addModal = false" class="text-white/70 hover:text-white"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                <form action="<?php echo e(route('admin.data-guru.store')); ?>" method="POST" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Lengkap</label><input type="text" name="nama" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500"></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">NIP (Username)</label><input type="text" name="nip" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500"></div>
                    <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Mata Pelajaran</label><input type="text" name="mapel" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500"></div>
                    <div class="p-4 bg-blue-50 rounded-xl border border-blue-100 text-xs text-blue-700">ℹ️ Password default untuk guru baru adalah <b>guru123</b></div>
                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="addModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 font-bold rounded-xl">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg transition">Tambah Guru</button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-show="resetModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/50 backdrop-blur-sm" x-transition.opacity>
            <div @click.away="resetModal = false" class="bg-white w-full max-w-sm rounded-2xl shadow-2xl overflow-hidden transform transition-all" x-transition.scale>
                <div class="bg-amber-50 px-6 py-4 border-b border-amber-100 flex justify-between items-center">
                    <h3 class="font-bold text-amber-800 text-lg">🔑 Reset Password</h3>
                    <button @click="resetModal = false" class="text-amber-400 hover:text-amber-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                
                <form action="<?php echo e(route('admin.data-guru.reset')); ?>" method="POST" class="p-6 space-y-4">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" x-model="resetData.id">
                    
                    <div class="text-center">
                        <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center text-3xl mx-auto mb-3">🔐</div>
                        <p class="text-sm text-slate-500">Masukkan password baru untuk guru:</p>
                        <p class="font-bold text-slate-800 text-lg" x-text="resetData.nama"></p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Password Baru</label>
                        <input type="text" name="password" required placeholder="Minimal 6 karakter..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-700 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 text-center">
                    </div>

                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="resetModal = false" class="px-4 py-2 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition">Batal</button>
                        <button type="submit" class="px-6 py-2 bg-amber-500 text-white font-bold rounded-xl hover:bg-amber-600 shadow-lg shadow-amber-500/30 transition">Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/admin/data_guru.blade.php ENDPATH**/ ?>