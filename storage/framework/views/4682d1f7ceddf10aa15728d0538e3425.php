<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Jurnal Mengajar | Guru Pro</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F0F4F8; }
        .font-heading { font-family: 'Outfit', sans-serif; }
        [x-cloak] { display: none !important; }
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
        .glass {
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
        }
        @keyframes blink { 50% { opacity: 0; } }
        .animate-blink { animation: blink 1s infinite; }
        
        .btn-absen:checked + label { transform: scale(1.05); font-weight: 800; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .hadir:checked + label { background-color: #22c55e; color: white; border-color: #22c55e; }
        .izin:checked + label { background-color: #3b82f6; color: white; border-color: #3b82f6; }
        .sakit:checked + label { background-color: #f59e0b; color: white; border-color: #f59e0b; }
        .alpa:checked + label { background-color: #ef4444; color: white; border-color: #ef4444; }
    </style>

    <script>
        window.studentsData = <?php echo json_encode($listSiswa); ?>;
    </script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen relative overflow-x-hidden" 
      x-data="{ 
          selectedJadwal: null, 
          namaKelas: '', 
          mapel: '',
          kelasId: null,
          time: new Date(),
          studentsDB: window.studentsData, 
          currentStudents: [],
          
          pilihJadwal(id, nama, mapel, kId) {
              this.selectedJadwal = id;
              this.namaKelas = nama;
              this.mapel = mapel;
              this.kelasId = kId;
              this.currentStudents = this.studentsDB[kId] || [];
          },

          init() { setInterval(() => this.time = new Date(), 1000); }
      }">

    <div class="max-w-6xl mx-auto px-4 py-6 md:py-8">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center gap-2 text-sm font-bold text-slate-400 hover:text-blue-600 transition mb-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Dashboard
                </a>
                <h1 class="text-2xl md:text-4xl font-black font-heading text-slate-800 tracking-tight">
                    Isi Jurnal <span class="text-blue-600">Mengajar</span>
                </h1>
            </div>
            
            <div class="glass px-5 py-2 rounded-2xl flex items-center gap-3 w-fit self-start shadow-sm border-l-4 border-blue-500">
                <div class="text-right">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest" x-text="time.toLocaleDateString('id-ID', {weekday: 'long', day: 'numeric', month: 'long'})"></p>
                    <p class="font-mono text-xl font-black text-slate-800 leading-none">
                        <span x-text="time.getHours().toString().padStart(2, '0')"></span><span class="animate-blink text-blue-500">:</span><span x-text="time.getMinutes().toString().padStart(2, '0')"></span>
                    </p>
                </div>
            </div>
        </div>

        <?php if($errors->any()): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-r mb-6 shadow-sm">
            <p class="font-bold">Gagal Menyimpan!</p>
            <ul class="list-disc ml-5 text-sm">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        
        <section class="mb-6" x-show="!selectedJadwal" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="flex items-center justify-between mb-4 px-1">
                <h2 class="font-heading text-lg font-bold text-slate-800 flex items-center gap-2">
                    <span class="w-6 h-6 bg-blue-600 text-white rounded-lg flex items-center justify-center text-xs font-black">1</span>
                    Pilih Jadwal Hari Ini
                </h2>
            </div>

            <?php if(isset($groupedJadwals) && count($groupedJadwals) > 0): ?>
                <div class="flex gap-4 overflow-x-auto pb-8 hide-scroll snap-x snap-mandatory -mx-4 px-4 md:mx-0 md:px-0">
                    <?php $__currentLoopData = $groupedJadwals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <?php
                        // Cek status pengisian
                        $kegiatanId = $sudahDiisi[$j['id']] ?? null;
                        $isFilled = !is_null($kegiatanId);
                    ?>

                    <div @click="pilihJadwal(<?php echo e($j['id']); ?>, '<?php echo e($j['kelas_nama']); ?>', '<?php echo e($j['mapel']); ?>', <?php echo e($j['kelas_id']); ?>)"
                         class="min-w-[85vw] md:min-w-[320px] p-6 rounded-[2rem] border-2 cursor-pointer shadow-xl shadow-slate-200/60 snap-center flex flex-col justify-between h-[190px] transition-all transform active:scale-95 relative overflow-hidden group
                         <?php echo e($isFilled 
                            ? 'bg-emerald-50/50 border-emerald-400 ring-4 ring-emerald-50' 
                            : 'bg-white border-white hover:border-blue-400'); ?>"
                         :class="selectedJadwal == <?php echo e($j['id']); ?> ? 'ring-4 ring-blue-200 border-blue-600' : ''">
                        
                        
                        <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full transition-colors duration-500
                            <?php echo e($isFilled ? 'bg-emerald-100/50' : 'bg-blue-50 group-hover:bg-blue-100'); ?>"></div>

                        <div class="relative z-10">
                            
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-xl border transition-colors
                                    <?php echo e($isFilled 
                                        ? 'bg-emerald-100 text-emerald-700 border-emerald-200' 
                                        : 'bg-blue-50 text-blue-600 border-blue-100'); ?>">
                                    JAM <?php echo e($j['jam_awal']); ?> - <?php echo e($j['jam_akhir']); ?>

                                </span>
                                <?php if($isFilled): ?>
                                    <span class="w-6 h-6 bg-emerald-500 rounded-full flex items-center justify-center text-white shadow-md shadow-emerald-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h3 class="text-3xl font-black font-heading leading-none mb-1.5 text-slate-800 group-hover:text-blue-700 transition-colors">
                                <?php echo e($j['kelas_nama']); ?>

                            </h3>
                            <p class="text-sm font-bold truncate w-11/12 <?php echo e($isFilled ? 'text-emerald-600' : 'text-slate-400'); ?>">
                                <?php echo e($j['mapel']); ?>

                            </p>
                        </div>

                        
                        <div class="relative z-10 flex items-center justify-between mt-auto pt-4 border-t 
                            <?php echo e($isFilled ? 'border-emerald-100' : 'border-slate-50'); ?>">
                            
                            <?php if($isFilled): ?>
                                
                                <div class="flex gap-2 w-full">
                                    <a href="<?php echo e(route('jurnal.show', $kegiatanId)); ?>" target="_blank" @click.stop 
                                       class="flex-1 flex items-center justify-center gap-2 bg-white border border-emerald-200 text-emerald-700 font-bold text-xs py-2 rounded-xl hover:bg-emerald-50 transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                        Cetak
                                    </a>
                                    <button type="button" class="flex-1 flex items-center justify-center gap-2 bg-emerald-600 text-white font-bold text-xs py-2 rounded-xl hover:bg-emerald-700 transition shadow-emerald-200 shadow-lg">
                                        Edit ✎
                                    </button>
                                </div>
                            <?php else: ?>
                                
                                <div class="flex items-center gap-1.5 text-slate-400 px-2">
                                    <div class="w-2 h-2 rounded-full bg-slate-300"></div>
                                    <span class="text-xs font-bold">Belum Diisi</span>
                                </div>
                                <div class="flex items-center gap-2 bg-slate-900 text-white font-bold text-xs px-4 py-2 rounded-lg shadow-lg shadow-slate-200 hover:bg-blue-600 hover:shadow-blue-200 transition-all">
                                    Isi Jurnal <span class="text-sm">→</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="glass p-8 rounded-[2rem] text-center border-2 border-dashed border-slate-300 mx-1">
                    <span class="text-4xl grayscale opacity-50">☕</span>
                    <h3 class="text-lg font-bold text-slate-800 mt-2">Jadwal Kosong</h3>
                    <p class="text-sm text-slate-500">Hari ini tidak ada jadwal mengajar.</p>
                </div>
            <?php endif; ?>
        </section>

        
        <section x-show="!selectedJadwal" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-10" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="glass p-6 rounded-[2rem] bg-gradient-to-br from-slate-800 to-slate-900 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full blur-2xl -mr-10 -mt-10"></div>
                    <h3 class="font-heading text-lg font-bold mb-1">Total Mengajar Hari Ini</h3>
                    <div class="flex items-end gap-2">
                        <?php if(isset($groupedJadwals)): ?>
                            <span class="text-5xl font-black font-mono"><?php echo e(count($groupedJadwals)); ?></span>
                            <span class="text-sm font-medium text-slate-400 mb-2">Kelas</span>
                        <?php else: ?>
                            <span class="text-5xl font-black font-mono">0</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-xs text-slate-400 mt-4 border-t border-white/10 pt-3">"Pendidikan adalah senjata paling mematikan."</p>
                </div>

                <div class="glass p-6 rounded-[2rem] flex flex-col justify-between border-l-4 border-green-500">
                    <div>
                        <h3 class="font-heading text-lg font-bold text-slate-800">Status Sistem</h3>
                        <p class="text-xs text-slate-500">Koneksi Database & Server</p>
                    </div>
                    <div class="flex items-center gap-3 mt-4">
                        <div class="relative flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                        </div>
                        <span class="text-sm font-bold text-green-600">Online & Stabil</span>
                    </div>
                </div>
            </div>
            <div class="mt-8 text-center">
                <p class="text-sm text-slate-400 animate-bounce">👆 Silakan pilih kelas di atas untuk mulai</p>
            </div>
        </section>

        
        <form action="<?php echo e(route('jurnal.store')); ?>" method="POST" 
              x-show="selectedJadwal" 
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 translate-y-10"
              x-transition:enter-end="opacity-100 translate-y-0"
              style="display: none;">
            
            <?php echo csrf_field(); ?>
            <input type="hidden" name="jadwal_id" :value="selectedJadwal">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="font-heading text-xl font-bold text-slate-800">Mengisi Jurnal</h2>
                    <p class="text-sm text-blue-600 font-bold" x-text="namaKelas"></p>
                </div>
                <button type="button" @click="selectedJadwal = null" class="text-xs font-bold text-red-500 bg-red-50 px-4 py-2.5 rounded-xl hover:bg-red-100 transition flex items-center gap-2">
                    <span class="text-lg">✕</span> Batal
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                
                <div class="lg:col-span-2 space-y-6">
                    <div class="glass p-6 md:p-8 rounded-[2rem] bg-white/80">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-8 rounded-lg bg-purple-600 text-white flex items-center justify-center font-bold text-sm">2</div>
                            <h3 class="font-heading text-lg font-bold text-slate-800">Detail Materi</h3>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2 ml-1">Materi Pokok</label>
                                <input type="text" name="materi" required placeholder="Contoh: Algoritma Dasar" class="w-full px-5 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:border-blue-500 focus:outline-none font-bold text-slate-800 transition-all placeholder-slate-300">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-2 ml-1">Aktivitas Siswa</label>
                                <textarea name="kegiatan" rows="3" required placeholder="Jelaskan kegiatan pembelajaran hari ini..." class="w-full px-5 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:border-blue-500 focus:outline-none text-slate-700 transition-all placeholder-slate-300"></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1 ml-1">Status</label>
                                    <select name="status" class="w-full px-4 py-3 bg-blue-50 border border-blue-100 rounded-xl font-bold text-blue-800 text-sm focus:outline-none cursor-pointer">
                                        <option value="Selesai">✅ Selesai</option>
                                        <option value="Berlanjut">🔄 Berlanjut</option>
                                        <option value="Ujian">📝 Ujian</option>
                                        <option value="Remedial">🛠️ Remedial</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1 ml-1">Kendala</label>
                                    <select name="kendala" class="w-full px-4 py-3 bg-red-50 border border-red-100 rounded-xl font-bold text-red-800 text-sm focus:outline-none cursor-pointer">
                                        <option value="Tidak Ada">✨ Aman</option>
                                        <option value="Siswa Ramai">📢 Siswa Ramai</option>
                                        <option value="Sarpras">🛠️ Sarpras</option>
                                        <option value="Lainnya">⚠️ Lainnya</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="lg:col-span-1">
                    <div class="glass p-6 rounded-[2rem] bg-white/80">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 rounded-lg bg-orange-500 text-white flex items-center justify-center font-bold text-sm">3</div>
                            <div>
                                <h3 class="font-heading text-lg font-bold text-slate-800">Absensi</h3>
                                <p class="text-xs text-slate-500">Total: <span class="font-bold text-slate-800" x-text="currentStudents.length"></span> Siswa</p>
                            </div>
                        </div>

                        <div class="max-h-[400px] overflow-y-auto pr-1 custom-scroll space-y-3">
                            <template x-for="(siswa, index) in currentStudents" :key="siswa.id">
                                <div class="p-3 bg-white border border-slate-100 rounded-xl shadow-sm">
                                    <div class="flex justify-between items-center mb-1">
                                        <p class="text-[10px] font-bold text-slate-400" x-text="'#' + (index + 1)"></p>
                                        <p class="text-[10px] font-bold bg-slate-100 px-2 rounded text-slate-500" x-text="siswa.nis"></p>
                                    </div>
                                    <p class="font-bold text-slate-800 text-sm mb-3 truncate" x-text="siswa.nama"></p>
                                    
                                    <div class="grid grid-cols-4 gap-1">
                                        <div>
                                            <input type="radio" :name="'absen[' + siswa.id + ']'" value="H" :id="'h' + siswa.id" class="hidden btn-absen hadir" checked>
                                            <label :for="'h' + siswa.id" class="block text-center text-[10px] font-bold py-2 rounded-lg bg-slate-50 text-slate-400 cursor-pointer border border-slate-100 transition-all">H</label>
                                        </div>
                                        <div>
                                            <input type="radio" :name="'absen[' + siswa.id + ']'" value="I" :id="'i' + siswa.id" class="hidden btn-absen izin">
                                            <label :for="'i' + siswa.id" class="block text-center text-[10px] font-bold py-2 rounded-lg bg-slate-50 text-slate-400 cursor-pointer border border-slate-100 transition-all">I</label>
                                        </div>
                                        <div>
                                            <input type="radio" :name="'absen[' + siswa.id + ']'" value="S" :id="'s' + siswa.id" class="hidden btn-absen sakit">
                                            <label :for="'s' + siswa.id" class="block text-center text-[10px] font-bold py-2 rounded-lg bg-slate-50 text-slate-400 cursor-pointer border border-slate-100 transition-all">S</label>
                                        </div>
                                        <div>
                                            <input type="radio" :name="'absen[' + siswa.id + ']'" value="A" :id="'a' + siswa.id" class="hidden btn-absen alpa">
                                            <label :for="'a' + siswa.id" class="block text-center text-[10px] font-bold py-2 rounded-lg bg-slate-50 text-slate-400 cursor-pointer border border-slate-100 transition-all">A</label>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <button type="submit" class="w-full mt-6 py-4 bg-slate-900 text-white font-bold rounded-2xl shadow-xl hover:bg-blue-700 hover:shadow-blue-500/30 hover:-translate-y-1 transition-all active:scale-95 flex items-center justify-center gap-2">
                            <span>Simpan Laporan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/jurnal/create.blade.php ENDPATH**/ ?>