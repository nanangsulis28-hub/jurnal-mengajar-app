<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa | Admin Panel</title>
    
    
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
<body class="text-slate-600 antialiased" x-data="{ sidebarOpen: false, editModal: false, addModal: false, editData: {id: null, nama: '', nisn: '', kelas_id: ''} }">

    
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-50 rounded-full blur-3xl opacity-50 -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-50 rounded-full blur-3xl opacity-50 -ml-20 -mb-20"></div>
    </div>

    <div class="flex h-screen overflow-hidden">

        
        <?php echo $__env->make('layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        
        <main class="flex-1 overflow-x-hidden overflow-y-auto relative">
            
            
            <div class="lg:hidden bg-white/80 backdrop-blur-md border-b border-slate-200 p-4 flex justify-between items-center sticky top-0 z-20">
                <span class="font-black text-lg text-slate-800">ADMIN PANEL</span>
                <button @click="sidebarOpen = !sidebarOpen"><svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
            </div>

            <div class="p-6 md:p-10 max-w-[1600px] mx-auto">
                <?php if(session('success')): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3 animate-pulse shadow-sm">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-bold"><?php echo e(session('success')); ?></span>
                </div>
                <?php endif; ?>

                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-6">
                    <div>
                        
                        <div class="flex items-center gap-2 mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <a href="<?php echo e(route('admin.data-siswa')); ?>" class="hover:text-blue-600 transition">Database</a>
                            <span>/</span>
                            <?php if($selectedKelas): ?>
                                <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg"><?php echo e($selectedKelas->nama_kelas); ?></span>
                            <?php else: ?>
                                <span class="text-slate-800">Direktori Kelas</span>
                            <?php endif; ?>
                        </div>
                        
                        <h1 class="text-3xl md:text-4xl font-black font-heading text-slate-900 tracking-tight">
                            <?php if($selectedKelas): ?>
                                <?php echo e($selectedKelas->nama_kelas); ?>

                            <?php else: ?>
                                Data Siswa
                            <?php endif; ?>
                        </h1>
                        <p class="text-slate-500 mt-2 text-sm md:text-base font-medium">
                            <?php if($selectedKelas): ?>
                                Daftar lengkap siswa di kelas <?php echo e($selectedKelas->nama_kelas); ?>.
                            <?php else: ?>
                                Pilih folder kelas atau tambah siswa baru.
                            <?php endif; ?>
                        </p>
                    </div>

                    
                    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                        <?php if($selectedKelas): ?>
                        <form action="<?php echo e(route('admin.data-siswa')); ?>" method="GET" class="relative group w-full md:w-64">
                            <input type="hidden" name="kelas_id" value="<?php echo e($selectedKelas->id); ?>">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><svg class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg></div>
                            <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="block w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-blue-500 shadow-sm font-bold text-slate-600 transition" placeholder="Cari siswa...">
                        </form>
                        <?php endif; ?>
                        
                        <div class="flex gap-2 w-full sm:w-auto">
                            <?php if($selectedKelas): ?>
                            <a href="<?php echo e(route('admin.data-siswa')); ?>" class="px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition flex items-center justify-center gap-2 shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            </a>
                            <?php endif; ?>
                            <button @click="addModal = true" class="flex-1 sm:flex-none bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-5 py-3 rounded-xl font-bold text-sm shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Siswa
                            </button>
                        </div>
                    </div>
                </div>

                
                
                
                <?php if(!$selectedKelas): ?>
                    <?php if($kelases->count() > 0): ?>
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                            <?php $__currentLoopData = $kelases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('admin.data-siswa', ['kelas_id' => $k->id])); ?>" class="group relative bg-white p-6 rounded-[24px] border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-2xl hover:shadow-blue-500/10 hover:border-blue-200 transition-all duration-300 hover:-translate-y-1">
                                
                                
                                <div class="mb-6 relative">
                                    <div class="w-16 h-14 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-xl shadow-lg shadow-blue-500/30 transform group-hover:scale-110 transition duration-300 relative z-10 flex items-center justify-center">
                                        <span class="text-white/20 font-black text-2xl">XII</span>
                                    </div>
                                    <div class="absolute top-0 left-0 w-16 h-14 bg-blue-200 rounded-xl -rotate-6 transform origin-bottom-left -z-0"></div>
                                </div>

                                <div class="relative z-10">
                                    <h3 class="text-lg font-black text-slate-800 group-hover:text-blue-600 transition mb-1"><?php echo e($k->nama_kelas); ?></h3>
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span class="text-xs font-bold text-slate-400 group-hover:text-slate-500 transition"><?php echo e($k->siswa_count); ?> Siswa</span>
                                    </div>
                                </div>
                            </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        
                        <div class="flex flex-col items-center justify-center py-20 text-center">
                            <div class="w-32 h-32 bg-slate-100 rounded-full flex items-center justify-center text-6xl mb-6 shadow-inner">
                                📂
                            </div>
                            <h3 class="text-2xl font-black text-slate-800 mb-2">Belum Ada Kelas</h3>
                            <p class="text-slate-500 max-w-md mx-auto mb-8">Anda harus menambahkan data Kelas terlebih dahulu sebelum bisa menambahkan Siswa.</p>
                            <a href="<?php echo e(route('admin.data-kelas')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-500/30 transition">
                                + Buat Kelas Baru
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                
                
                
                <?php if($selectedKelas): ?>
                <div class="bg-white rounded-[24px] border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden relative">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">
                                    <th class="p-6 pl-8 w-10">#</th>
                                    <th class="p-6">Nama Siswa</th>
                                    <th class="p-6">NISN</th>
                                    <th class="p-6 text-right pr-8">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php $__empty_1 = true; $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-blue-50/40 transition duration-200 group">
                                    <td class="p-6 pl-8 font-bold text-slate-300 text-sm"><?php echo e($loop->iteration + ($siswas->currentPage() - 1) * $siswas->perPage()); ?></td>
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            
                                            <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-500 text-white flex items-center justify-center font-bold text-xs shadow-md shadow-blue-500/20">
                                                <?php echo e(substr($s->nama, 0, 1)); ?>

                                            </div>
                                            <span class="font-bold text-slate-700 text-sm group-hover:text-blue-600 transition"><?php echo e($s->nama); ?></span>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        
                                        <span class="font-mono text-slate-600 font-bold text-sm tracking-wide"><?php echo e($s->nisn ?? '-'); ?></span>
                                    </td>
                                    <td class="p-6 pr-8 text-right">
                                        <div class="flex justify-end gap-2 opacity-60 group-hover:opacity-100 transition">
                                            <button @click="editModal = true; editData = {id: '<?php echo e($s->id); ?>', nama: '<?php echo e($s->nama); ?>', nisn: '<?php echo e($s->nisn); ?>', kelas_id: '<?php echo e($s->kelas_id); ?>'}" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-blue-50 text-slate-400 hover:text-blue-600 transition" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </button>
                                            <form action="<?php echo e(route('admin.data-siswa.delete', $s->id)); ?>" method="POST" onsubmit="return confirm('Hapus siswa ini permanen?');" class="inline-block">
                                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="p-12 text-center text-slate-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center text-3xl mb-3">📂</div>
                                            <p class="font-bold text-slate-600">Folder Kosong</p>
                                            <p class="text-sm">Belum ada data siswa di kelas ini.</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if($siswas && $siswas->hasPages()): ?> 
                        <div class="p-6 border-t border-slate-100 bg-slate-50/50">
                            <?php echo e($siswas->appends(['kelas_id' => $selectedKelas->id])->links()); ?>

                        </div> 
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>
        </main>

        
        <div x-show="editModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center px-4" role="dialog">
            <div x-show="editModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="editModal = false"></div>
            <div x-show="editModal" class="bg-white w-full max-w-md rounded-[24px] shadow-2xl overflow-hidden relative z-10">
                <div class="bg-white px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800 text-lg">✏️ Edit Data Siswa</h3>
                    <button @click="editModal = false" class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition flex items-center justify-center">✕</button>
                </div>
                <form action="<?php echo e(route('admin.data-siswa.update')); ?>" method="POST" class="p-6 space-y-5">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" x-model="editData.id">
                    <input type="hidden" name="jk" value="L">

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" x-model="editData.nama" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-700 focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">NISN</label>
                        <input type="text" name="nisn" x-model="editData.nisn" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-mono text-sm font-bold text-slate-700 focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kelas</label>
                        <select name="kelas_id" x-model="editData.kelas_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-700 focus:outline-none focus:border-blue-500 transition">
                            <?php $__currentLoopData = $kelases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kelas); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="editModal = false" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition">Batal</button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/30 transition">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-show="addModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center px-4" role="dialog">
            <div x-show="addModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="addModal = false"></div>
            <div x-show="addModal" class="bg-white w-full max-w-md rounded-[24px] shadow-2xl overflow-hidden relative z-10">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 flex justify-between items-center">
                    <h3 class="font-bold text-white text-lg">➕ Tambah Siswa Baru</h3>
                    <button @click="addModal = false" class="w-8 h-8 rounded-full bg-white/20 text-white hover:bg-white/30 transition flex items-center justify-center">✕</button>
                </div>
                <form action="<?php echo e(route('admin.data-siswa.store')); ?>" method="POST" class="p-6 space-y-5">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="jk" value="L">
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-700 focus:outline-none focus:border-blue-500 transition" placeholder="Contoh: Budi Santoso">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">NISN</label>
                        <input type="text" name="nisn" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-mono text-sm font-bold text-slate-700 focus:outline-none focus:border-blue-500 transition" placeholder="Nomor Induk...">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Pilih Kelas</label>
                        <select name="kelas_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-700 focus:outline-none focus:border-blue-500 transition">
                            <option value="" disabled <?php echo e(!isset($selectedKelas) ? 'selected' : ''); ?>>-- Pilih Kelas --</option>
                            <?php $__currentLoopData = $kelases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($k->id); ?>" <?php echo e((isset($selectedKelas) && $selectedKelas->id == $k->id) ? 'selected' : ''); ?>>
                                    <?php echo e($k->nama_kelas); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    

                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="addModal = false" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition">Batal</button>
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/30 transition">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/admin/data_siswa.blade.php ENDPATH**/ ?>