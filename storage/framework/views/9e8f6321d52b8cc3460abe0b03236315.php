<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Mengajar Pro Plus</title>
    
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #F8FAFC; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        [x-cloak] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        
        /* Glassmorphism Header Navbar */
        .glass-nav { 
            background: rgba(255, 255, 255, 0.7); 
            backdrop-filter: blur(20px); 
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
        }

        /* Glassmorphism Card Header (CLEAR GLASS) */
        .glass-card-header {
            background: rgba(255, 255, 255, 0.5); /* Lebih transparan */
            backdrop-filter: blur(16px); /* Efek blur kuat */
            border-bottom: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.6);
        }

        /* Animasi Card Muncul */
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-card { animation: slideUpFade 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; opacity: 0; }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Timeline Connector */
        .timeline-line::before {
            content: '';
            position: absolute;
            top: 28px;
            bottom: -10px;
            left: 15px;
            width: 2px;
            background: linear-gradient(to bottom, #CBD5E1 0%, rgba(203, 213, 225, 0.1) 100%);
            z-index: 0;
        }
        .last-item .timeline-line::before { display: none; }
    </style>
</head>

<body class="text-slate-600 antialiased bg-slate-100 relative overflow-x-hidden" 
      x-data="{ 
          activeTab: 'Semua', 
          searchQuery: '',
          scrolled: false 
      }" 
      @scroll.window="scrolled = (window.pageYOffset > 20)">

    
    <div class="fixed inset-0 -z-20 overflow-hidden">
        <div class="absolute top-0 left-1/4 w-[800px] h-[800px] bg-blue-200 rounded-full mix-blend-multiply filter blur-[120px] opacity-30 animate-pulse"></div>
        <div class="absolute bottom-0 right-1/4 w-[600px] h-[600px] bg-purple-200 rounded-full mix-blend-multiply filter blur-[100px] opacity-30 animate-pulse animation-delay-2000"></div>
    </div>

    
    <nav class="fixed top-0 w-full z-50 transition-all duration-300" :class="scrolled ? 'glass-nav shadow-sm py-3' : 'bg-transparent py-5'">
        <div class="max-w-7xl mx-auto px-4 md:px-8 flex justify-between items-center">
            <div class="flex items-center gap-4">
                
                
                <a href="<?php echo e(route('dashboard')); ?>" class="p-3 rounded-2xl bg-white/70 border border-white/50 hover:bg-white hover:shadow-md transition-all group backdrop-blur-sm">
                    <svg class="w-5 h-5 text-slate-700 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                
                <div>
                    <h1 class="font-heading font-black text-2xl text-slate-900 leading-none tracking-tight">Jadwal<span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-500">Pro</span></h1>
                </div>
            </div>
            
            
            <div class="hidden md:block relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-400 to-purple-400 rounded-full opacity-20 group-hover:opacity-50 transition duration-500 blur-md"></div>
                <div class="relative flex items-center bg-white/80 backdrop-blur-md rounded-full px-5 py-2.5 border border-white/50">
                    <svg class="w-4 h-4 text-slate-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input x-model="searchQuery" type="text" placeholder="Cari Kelas / Mapel..." class="bg-transparent border-none text-sm focus:outline-none w-56 text-slate-700 placeholder-slate-400 font-medium">
                </div>
            </div>
        </div>
    </nav>

    
    <div class="pt-36 pb-24 px-4 md:px-8 max-w-7xl mx-auto relative z-10">
        
        
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-12">
            <div class="animate-card delay-100">
                <h2 class="font-heading text-5xl md:text-6xl font-extrabold text-slate-900 mb-4 tracking-tight leading-tight">
                    Agenda <span class="underline decoration-blue-400/30 underline-offset-8">Mengajar</span>
                </h2>
                <p class="text-slate-500 text-lg max-w-xl leading-relaxed">Semua jadwal Anda dalam satu tampilan modern yang jernih.</p>
            </div>

            
            <div class="animate-card delay-200 w-full lg:w-auto overflow-x-auto no-scrollbar pb-4 lg:pb-0">
                <div class="flex p-2 bg-white/40 backdrop-blur-lg border border-white/60 rounded-[2rem] shadow-sm min-w-max">
                    <button @click="activeTab = 'Semua'" 
                            :class="activeTab === 'Semua' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-600 hover:bg-white/50'"
                            class="px-6 py-3 rounded-[1.5rem] text-sm font-bold transition-all duration-300 relative">
                        Semua
                    </button>
                    <?php $__currentLoopData = $daftarHari; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $namaHari => $style): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button @click="activeTab = '<?php echo e($namaHari); ?>'" 
                                :class="activeTab === '<?php echo e($namaHari); ?>' ? 'bg-white text-blue-600 shadow-[0_4px_20px_-2px_rgba(59,130,246,0.2)]' : 'text-slate-600 hover:bg-white/50'"
                                class="px-6 py-3 rounded-[1.5rem] text-sm font-bold transition-all duration-300 flex items-center gap-2 relative">
                            <?php echo e(substr($namaHari, 0, 3)); ?>

                            <?php if($namaHari == \Carbon\Carbon::now()->translatedFormat('l')): ?>
                                <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-blue-500 animate-ping opacity-75"></span>
                                <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-blue-500"></span>
                            <?php endif; ?>
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        
        <div class="md:hidden mb-10 animate-card delay-300">
            <div class="relative">
                <input x-model="searchQuery" type="text" placeholder="Cari Kelas atau Mapel..." class="w-full pl-12 pr-4 py-4 bg-white/60 backdrop-blur-md border border-white/60 rounded-2xl text-sm font-bold focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
                <svg class="w-5 h-5 text-slate-400 absolute left-4 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 xl:gap-10">
            <?php $delayCounter = 300; ?>
            
            <?php $__currentLoopData = $daftarHari; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $namaHari => $style): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php 
                    $jadwalHariIni = $jadwals->where('hari', $namaHari);
                    $jumlahKelas = $jadwalHariIni->count();
                    $isToday = ($namaHari == \Carbon\Carbon::now()->translatedFormat('l'));
                    $delayCounter += 100;
                    $accentColor = explode('-', $style['text_color'])[1] ?? 'slate';
                ?>

                <div x-show="(activeTab === 'Semua' || activeTab === '<?php echo e($namaHari); ?>') && (searchQuery === '' || $el.innerText.toLowerCase().includes(searchQuery.toLowerCase()))"
                     class="flex flex-col h-full animate-card" style="animation-delay: <?php echo e($delayCounter); ?>ms">
                    
                    
                    <div class="bg-white/40 backdrop-blur-md rounded-[2.5rem] border border-white/60 shadow-xl shadow-slate-200/40 overflow-hidden relative h-full flex flex-col group hover:-translate-y-3 hover:shadow-2xl hover:shadow-<?php echo e($accentColor); ?>/20 transition-all duration-500 <?php echo e($isToday ? 'ring-4 ring-blue-400/30' : ''); ?>">
                        
                        
                        <div class="relative p-8 flex flex-col justify-between glass-card-header">
                            <div class="relative z-10 flex justify-between items-start">
                                <div>
                                    <h3 class="text-slate-800 font-heading font-black text-4xl tracking-tight"><?php echo e($namaHari); ?></h3>
                                    <?php if($isToday): ?>
                                        <span class="inline-block mt-2 px-3 py-1 bg-blue-100/80 text-blue-700 backdrop-blur-sm rounded-full text-[11px] font-extrabold uppercase tracking-widest border border-blue-200">Hari Ini</span>
                                    <?php endif; ?>
                                </div>
                                <div class="bg-white/50 backdrop-blur-md border border-white/60 text-slate-700 w-12 h-12 rounded-2xl flex items-center justify-center font-black text-xl shadow-sm group-hover:scale-110 transition-transform">
                                    <?php echo e($jumlahKelas); ?>

                                </div>
                            </div>
                        </div>

                        
                        <div class="p-8 flex-1 relative">
                            <?php if($jumlahKelas > 0): ?>
                                <div class="space-y-1">
                                    <?php $__currentLoopData = $jadwalHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="relative pl-12 pb-10 <?php echo e($loop->last ? 'last-item pb-0' : ''); ?> group/item timeline-line">
                                            
                                            <div class="absolute left-0 top-1 w-9 h-9 rounded-full bg-white border-[3px] border-slate-200 flex items-center justify-center z-10 group-hover/item:border-<?php echo e($accentColor); ?>-500 group-hover/item:shadow-[0_0_15px_rgba(var(--<?php echo e($accentColor); ?>-500-rgb),0.4)] transition-all duration-300">
                                                <span class="text-xs font-black text-slate-400 group-hover/item:text-<?php echo e($accentColor); ?>-600"><?php echo e($loop->iteration); ?></span>
                                            </div>
                                            
                                            
                                            <div class="flex flex-col gap-2 transition-all duration-300 group-hover/item:translate-x-2">
                                                <div class="flex flex-wrap justify-between items-center gap-2">
                                                    <span class="font-mono text-[11px] font-bold text-slate-500 bg-slate-100/80 border border-slate-200 px-2.5 py-1 rounded-lg">
                                                        JAM KE-<?php echo e($j->jam_ke); ?>

                                                    </span>
                                                    <span class="bg-<?php echo e($accentColor); ?>-50 text-<?php echo e($accentColor); ?>-700 border border-<?php echo e($accentColor); ?>-100 text-[11px] px-3 py-1 rounded-lg font-bold uppercase tracking-wide">
                                                        <?php echo e($j->kelas); ?>

                                                    </span>
                                                </div>
                                                <h4 class="font-bold text-slate-800 text-lg leading-snug group-hover/item:text-<?php echo e($accentColor); ?>-600 transition-colors cursor-default">
                                                    <?php echo e($j->mapel); ?>

                                                </h4>
                                                
                                                
                                                <div class="h-0 overflow-hidden opacity-0 translate-y-4 group-hover/item:h-auto group-hover/item:opacity-100 group-hover/item:translate-y-0 group-hover/item:mt-3 transition-all duration-500 ease-[cubic-bezier(0.23,1,0.32,1)]">
                                                    <a href="<?php echo e(route('jurnal.create')); ?>" class="inline-flex items-center gap-2 text-xs font-bold text-white bg-slate-900 px-4 py-2.5 rounded-xl hover:bg-blue-600 transition-colors shadow-lg shadow-slate-900/10">
                                                        <span>Isi Jurnal Sekarang</span>
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                
                                <div class="h-full min-h-[250px] flex flex-col items-center justify-center text-center opacity-50 hover:opacity-80 transition-opacity">
                                    <div class="w-24 h-24 bg-slate-100/50 rounded-full flex items-center justify-center mb-4 backdrop-blur-sm">
                                        <span class="text-5xl grayscale">🏝️</span>
                                    </div>
                                    <h4 class="font-black text-slate-700 text-xl mb-1">Free Day!</h4>
                                    <p class="text-sm text-slate-500 font-medium">Tidak ada jadwal mengajar.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        
                        <div class="h-1.5 w-full bg-gradient-to-r <?php echo e($style['grad_from']); ?> <?php echo e($style['grad_to']); ?> opacity-30 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div x-show="document.querySelectorAll('[x-show=\'true\']').length === 0" class="text-center py-20 hidden animate-card">
            <div class="inline-block p-6 bg-white/50 backdrop-blur-md rounded-full shadow-sm mb-6 border border-white/60">
                <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <p class="text-slate-500 font-bold text-lg">Jadwal tidak ditemukan.</p>
            <p class="text-slate-400 text-sm mt-1">Coba kata kunci lain.</p>
        </div>

        <div class="text-center border-t border-slate-200/60 pt-12 mt-8">
             <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.2em]">© 2026 E-Jurnal Pro System</p>
        </div>
    </div>

    
    <button x-show="scrolled" 
            @click="window.scrollTo({top: 0, behavior: 'smooth'})"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-10 scale-90"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-10 scale-95"
            class="fixed bottom-8 right-8 bg-white/80 backdrop-blur-md text-slate-800 border border-white/60 p-4 rounded-full shadow-2xl hover:bg-slate-900 hover:text-white hover:border-slate-900 transition-all z-50 group">
        <svg class="w-6 h-6 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
    </button>

</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/jadwal/index.blade.php ENDPATH**/ ?>