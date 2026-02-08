<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Jadwal | Admin Panel</title>
    
    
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
        .glass-effect { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="text-slate-600 antialiased" x-data="{ sidebarOpen: false, addModal: false, editModal: false, editData: {} }">

    <div class="flex h-screen overflow-hidden">

        
        <?php echo $__env->make('layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        
        <main class="flex-1 overflow-x-hidden overflow-y-auto relative transition-all duration-300">
            
            
            <div class="lg:hidden bg-white/80 backdrop-blur-md border-b border-slate-200 p-4 flex justify-between items-center sticky top-0 z-30">
                <span class="font-black text-lg text-slate-800">JADWAL PELAJARAN</span>
                <button @click="sidebarOpen = !sidebarOpen"><svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
            </div>

            <div class="p-6 md:p-10 max-w-[1600px] mx-auto">
                
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-6">
                    <div>
                        <div class="flex items-center gap-2 mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <span class="text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg">Akademik</span>
                            <span>/</span>
                            <span>Jadwal KBM</span>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">Jadwal Pelajaran</h1>
                        <p class="text-slate-500 mt-2 text-sm md:text-base font-medium">Kelola jadwal mengajar guru (Waktu Otomatis).</p>
                    </div>

                    <button @click="addModal = true" class="group relative px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition overflow-hidden">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            <span>Buat Jadwal Baru</span>
                        </div>
                    </button>
                </div>

                
                <?php if(session('success')): ?>
                <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3 shadow-sm" x-data="{show: true}" x-show="show" x-init="setTimeout(() => show = false, 3000)">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-bold"><?php echo e(session('success')); ?></span>
                </div>
                <?php endif; ?>

                
                <div x-data="{ activeTab: 'Senin' }">
                    
                    
                    <div class="flex gap-2 mb-8 overflow-x-auto pb-2 scrollbar-hide">
                        <?php $__currentLoopData = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button @click="activeTab = '<?php echo e($hari); ?>'" 
                                :class="activeTab === '<?php echo e($hari); ?>' ? 'bg-slate-800 text-white shadow-xl shadow-slate-500/20 scale-105' : 'bg-white text-slate-500 hover:bg-slate-50 border border-slate-200'"
                                class="px-6 py-3 rounded-2xl font-bold transition-all duration-300 whitespace-nowrap text-sm flex items-center gap-2">
                            <?php if($hari == 'Jumat'): ?> 🕌 <?php else: ?> 📅 <?php endif; ?> <?php echo e($hari); ?>

                        </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    
                    <?php $__currentLoopData = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div x-show="activeTab === '<?php echo e($hari); ?>'" 
                         x-transition:enter="transition ease-out duration-300" 
                         x-transition:enter-start="opacity-0 translate-y-4" 
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        
                        <?php if(isset($jadwals[$hari]) && count($jadwals[$hari]) > 0): ?>
                            <?php $__currentLoopData = $jadwals[$hari]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                // Parsing jam dari Controller (yang sudah otomatis dihitung)
                                $start = \Carbon\Carbon::parse($j->jam_mulai);
                                $end = \Carbon\Carbon::parse($j->jam_selesai);
                                
                                // Hitung durasi (Estimasi JP)
                                $diffMinutes = $end->diffInMinutes($start);
                                $jp = round($diffMinutes / 45); 
                                if($jp < 1) $jp = 1;
                            ?>

                            <div class="group bg-white rounded-[24px] p-6 border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-2xl hover:shadow-blue-500/10 hover:border-blue-200 transition-all duration-300 relative overflow-hidden">
                                
                                <div class="absolute top-0 left-0 w-1.5 h-full bg-gradient-to-b from-blue-500 to-indigo-600"></div>

                                <div class="flex justify-between items-start mb-4 pl-3">
                                    <div class="flex flex-col">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 text-slate-700 text-xs font-bold font-mono border border-slate-200">
                                            <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <?php echo e($start->format('H:i')); ?> - <?php echo e($end->format('H:i')); ?>

                                        </span>
                                        <span class="text-[10px] font-bold text-slate-400 mt-1 ml-1 uppercase tracking-wide">
                                            Estimasi: <?php echo e($jp); ?> JP
                                        </span>
                                    </div>
                                    
                                    <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                        
                                        <button @click="editModal = true; 
                                                        editData = <?php echo e(json_encode($j)); ?>; 
                                                        editData.target_ids = '<?php echo e($j->ids_to_delete ?? $j->id); ?>';" 
                                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-yellow-50 text-yellow-600 hover:bg-yellow-100 transition" title="Edit Jadwal">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </button>
                                        
                                        
                                        <form action="<?php echo e(route('admin.jadwal.delete', $j->ids_to_delete ?? $j->id)); ?>" method="POST" onsubmit="return confirm('Hapus seluruh blok jadwal jam ini?');">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition" title="Hapus Blok">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="pl-3 mb-5">
                                    <h3 class="text-lg font-black text-slate-800 leading-tight mb-1 group-hover:text-blue-600 transition line-clamp-2">
                                        <?php echo e($j->mapel); ?>

                                    </h3>
                                    <span class="bg-indigo-50 text-indigo-700 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider border border-indigo-100">
                                        <?php echo e($j->kelas->nama_kelas ?? 'Tanpa Kelas'); ?>

                                    </span>
                                </div>

                                <div class="pl-3 pt-4 border-t border-slate-100 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-500 p-0.5 shadow-md flex-shrink-0">
                                        <?php if($j->guru && $j->guru->user && $j->guru->user->avatar): ?>
                                            <img src="<?php echo e(asset('storage/'.$j->guru->user->avatar)); ?>" class="w-full h-full rounded-full object-cover border-2 border-white">
                                        <?php else: ?>
                                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center text-xs font-bold text-blue-600">
                                                <?php echo e(substr($j->guru->nama ?? '?', 0, 1)); ?>

                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="text-xs font-bold text-slate-700 truncate block w-full"><?php echo e($j->guru->nama ?? 'Guru Dihapus'); ?></span>
                                        <span class="text-[10px] text-slate-400 font-bold truncate">NIP: <?php echo e($j->guru->nip ?? '-'); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <div class="col-span-full py-16 text-center">
                                <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl grayscale opacity-50">
                                    😴
                                </div>
                                <h3 class="text-lg font-black text-slate-400">Belum Ada Jadwal</h3>
                                <p class="text-slate-400 text-sm mt-1">Silakan tambah jadwal untuk hari <?php echo e($hari); ?>.</p>
                            </div>
                        <?php endif; ?>

                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

            </div>
        </main>

        
        <div x-show="addModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center px-4">
            <div x-show="addModal" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="addModal = false"></div>
            
            <div x-show="addModal" x-transition.scale.origin.bottom class="bg-white w-full max-w-2xl rounded-[24px] shadow-2xl overflow-hidden relative z-10 max-h-[90vh] overflow-y-auto">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6 flex justify-between items-center sticky top-0 z-20">
                    <div>
                        <h3 class="font-bold text-white text-xl">➕ Tambah Jadwal</h3>
                        <p class="text-blue-100 text-xs mt-1">Urutan & Waktu akan diatur otomatis.</p>
                    </div>
                    <button @click="addModal = false" class="text-white/80 hover:text-white transition">✕</button>
                </div>
                
                <form action="<?php echo e(route('admin.jadwal.store')); ?>" method="POST" class="p-8 space-y-6">
                    <?php echo csrf_field(); ?>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="label-input">Hari</label>
                            <select name="hari" class="input-field">
                                <?php $__currentLoopData = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <option value="<?php echo e($h); ?>"><?php echo e($h); ?></option> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="label-input">Kelas</label>
                            <select name="kelas_id" class="input-field">
                                <?php $__currentLoopData = $kelases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kelas); ?></option> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="label-input">Guru Pengajar</label>
                        <select name="guru_id" class="input-field"
                                x-on:change="document.getElementById('mapelAdd').value = $event.target.options[$event.target.selectedIndex].dataset.mapel">
                            <option value="">-- Pilih Guru --</option>
                            <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <option value="<?php echo e($g->id); ?>" data-mapel="<?php echo e($g->mapel); ?>"><?php echo e($g->nama); ?></option> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label class="label-input">Mata Pelajaran</label>
                        <input type="text" name="mapel" id="mapelAdd" class="input-field bg-blue-50 border-blue-200 text-blue-800" placeholder="Terisi otomatis..." readonly>
                    </div>

                    
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>
                            <h4 class="font-bold text-blue-800 text-sm">Waktu Otomatis</h4>
                            <p class="text-xs text-blue-600 mt-1">
                                Sistem akan otomatis menghitung jam (45 menit/JP) berdasarkan urutan.
                            </p>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" @click="addModal = false" class="btn-secondary">Batal</button>
                        <button type="submit" class="btn-primary">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>

        
        <div x-show="editModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center px-4">
            <div x-show="editModal" x-transition.opacity class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="editModal = false"></div>
            
            <div x-show="editModal" x-transition.scale class="bg-white w-full max-w-2xl rounded-[24px] shadow-2xl overflow-hidden relative z-10">
                <div class="bg-white px-8 py-6 border-b border-slate-100 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-slate-800 text-xl">✏️ Edit Jadwal</h3>
                        <p class="text-xs text-slate-400 mt-1">Mengedit data Guru/Mapel/Kelas.</p>
                    </div>
                    <button @click="editModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>
                
                <form action="<?php echo e(route('admin.jadwal.update')); ?>" method="POST" class="p-8 space-y-6">
                    <?php echo csrf_field(); ?>
                    
                    <input type="hidden" name="ids" x-model="editData.target_ids">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="label-input">Hari</label>
                            <select name="hari" x-model="editData.hari" class="input-field">
                                <?php $__currentLoopData = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <option value="<?php echo e($h); ?>"><?php echo e($h); ?></option> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="label-input">Kelas</label>
                            <select name="kelas_id" x-model="editData.kelas_id" class="input-field">
                                <?php $__currentLoopData = $kelases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kelas); ?></option> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="label-input">Guru Pengajar</label>
                        <select name="guru_id" x-model="editData.guru_id" class="input-field"
                                x-on:change="editData.mapel = $event.target.options[$event.target.selectedIndex].dataset.mapel">
                            <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <option value="<?php echo e($g->id); ?>" data-mapel="<?php echo e($g->mapel); ?>"><?php echo e($g->nama); ?></option> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label class="label-input">Mata Pelajaran</label>
                        <input type="text" name="mapel" x-model="editData.mapel" class="input-field">
                    </div>

                    
                    <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-4 flex items-start gap-3">
                        <svg class="w-5 h-5 text-yellow-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <div>
                            <h4 class="font-bold text-yellow-800 text-sm">Perhatian</h4>
                            <p class="text-xs text-yellow-600 mt-1">
                                Perubahan data akan diterapkan pada seluruh blok jam ini. Waktu dihitung ulang otomatis.
                            </p>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" @click="editModal = false" class="btn-secondary">Batal</button>
                        <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    
    <style>
        .label-input { display: block; font-size: 0.75rem; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem; }
        .input-field { width: 100%; padding: 0.75rem 1rem; background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 0.75rem; font-weight: 700; color: #334155; transition: all 0.2s; outline: none; appearance: none; }
        .input-field:focus { border-color: #3B82F6; background-color: #ffffff; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .btn-primary { padding: 0.75rem 2rem; background-color: #2563EB; color: white; font-weight: 700; border-radius: 0.75rem; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2); }
        .btn-primary:hover { background-color: #1D4ED8; transform: translateY(-1px); }
        .btn-secondary { padding: 0.75rem 1.5rem; background-color: white; border: 1px solid #E2E8F0; color: #475569; font-weight: 700; border-radius: 0.75rem; transition: all 0.2s; }
        .btn-secondary:hover { background-color: #F8FAFC; }
    </style>
</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/admin/jadwal.blade.php ENDPATH**/ ?>