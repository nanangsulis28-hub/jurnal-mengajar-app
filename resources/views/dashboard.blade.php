<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru Pro | Jurnal Mengajar</title>
    
    {{-- TEKNOLOGI: TAILWIND + ALPINE + GOOGLE FONTS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">

    {{-- CUSTOM CSS UNTUK ANIMASI & SCROLLBAR --}}
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F0F4F8; }
        h1, h2, h3, h4, .font-heading { font-family: 'Outfit', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        
        [x-cloak] { display: none !important; }
        
        /* Sembunyikan Scrollbar tapi tetap bisa scroll */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Glass Effect */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .glass-dark {
            background: rgba(15, 23, 42, 0.95); /* Lebih gelap dikit biar teks jelas di HP */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Animasi Klik Tombol (Bounce Press) */
        .active-press:active {
            transform: scale(0.95);
        }
    </style>
</head>
<body class="text-slate-800 relative overflow-hidden" x-data="{ sidebarOpen: false, profileOpen: false, time: new Date() }" x-init="setInterval(() => time = new Date(), 1000)">

    <div class="flex h-screen overflow-hidden">

        {{-- [FIX MOBILE 1] OVERLAY GELAP (Agar menu bisa ditutup dengan klik luar) --}}
        <div x-show="sidebarOpen" 
             @click="sidebarOpen = false"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden glass-overlay">
        </div>

        {{-- SIDEBAR GLASSMORPHISM --}}
        <aside class="fixed inset-y-0 left-0 z-50 w-72 glass-dark text-white transition-transform duration-300 transform lg:translate-x-0 lg:static lg:inset-0 flex flex-col shadow-2xl"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            
            {{-- [FIX MOBILE 2] TOMBOL CLOSE (X) DI MENU --}}
            <button @click="sidebarOpen = false" class="absolute top-4 right-4 p-2 bg-white/10 rounded-full text-white lg:hidden active-press hover:bg-white/20 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            {{-- Logo Area (SUDAH DIPERBAIKI JADI IKON BUKU CLEAN) --}}
            <div class="h-28 flex items-center gap-4 px-8 border-b border-white/10">
                <div class="relative bg-blue-600 p-2.5 rounded-xl shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <div>
                    <h1 class="font-heading font-bold text-2xl tracking-tight text-white">E-JURNAL</h1>
                    <p class="text-[10px] text-blue-300 font-bold tracking-[0.2em] uppercase">Teacher Pro</p>
                </div>
            </div>

            {{-- Menu Items --}}
            <div class="flex-1 overflow-y-auto py-8 px-5 space-y-2 no-scrollbar">
                <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Main Menu</p>
                
                {{-- LINK MENU UTAMA (Tetap di Dashboard) --}}
                <a href="{{ route('dashboard') }}" class="group flex items-center px-5 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-2xl shadow-lg shadow-blue-900/50 relative overflow-hidden transition-all duration-300 transform hover:scale-[1.02] active-press">
                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <svg class="w-6 h-6 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="font-semibold text-sm">Dashboard</span>
                    <div class="absolute right-4 w-2 h-2 bg-green-400 rounded-full shadow-[0_0_10px_rgba(74,222,128,0.8)]"></div>
                </a>

                <div class="pt-6 pb-2">
                    <p class="px-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Aplikasi</p>
                </div>

                <a href="{{ route('jadwal.index') }}" class="group flex items-center px-5 py-3.5 rounded-2xl text-slate-300 hover:bg-white/5 hover:text-white hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-200 active-press">
                    <svg class="w-5 h-5 mr-4 group-hover:text-purple-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="font-medium text-sm">Jadwal Mengajar</span>
                </a>
                <a href="{{ route('jurnal.create') }}" class="group flex items-center px-5 py-3.5 rounded-2xl text-slate-300 hover:bg-white/5 hover:text-white hover:shadow-lg hover:shadow-green-500/10 transition-all duration-200 active-press">
                    <svg class="w-5 h-5 mr-4 group-hover:text-green-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    <span class="font-medium text-sm">Isi Jurnal Baru</span>
                </a>
                <a href="{{ route('jurnal.index') }}" class="group flex items-center px-5 py-3.5 rounded-2xl text-slate-300 hover:bg-white/5 hover:text-white hover:shadow-lg hover:shadow-orange-500/10 transition-all duration-200 active-press">
                    <svg class="w-5 h-5 mr-4 group-hover:text-orange-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="font-medium text-sm">Rekap Laporan</span>
                </a>

            </div>

            {{-- Mini Profile Bottom --}}
            <div class="p-6 border-t border-white/10">
                <div class="flex items-center gap-3 bg-white/5 p-3 rounded-2xl backdrop-blur-sm border border-white/5">
                    <div class="relative">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="h-10 w-10 rounded-full object-cover border border-white/20">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff&bold=true" class="h-10 w-10 rounded-full object-cover border border-white/20">
                        @endif
                        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-slate-900 rounded-full"></span>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-bold text-white truncate w-32">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-slate-400 uppercase">Guru Mapel</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
            
            {{-- HEADER STICKY (GLASS) --}}
            <header class="h-20 glass sticky top-0 z-40 flex items-center justify-between px-6 md:px-10 transition-all shadow-sm">
                <div class="flex items-center gap-4">
                    {{-- Tombol Buka Menu --}}
                    <button @click="sidebarOpen = true" class="text-slate-500 lg:hidden hover:text-blue-600 transition p-2 -ml-2 rounded-xl active-press">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    
                    {{-- Breadcrumb Modern (Desktop) - HOME MENGARAH KE LANDING PAGE --}}
                    <div class="hidden md:flex items-center gap-2 text-sm">
                        <a href="{{ url('/') }}" class="text-slate-400 font-medium hover:text-blue-600 transition-colors">Home</a>
                        <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-blue-600 font-bold bg-blue-50 px-3 py-1 rounded-lg border border-blue-100">Dashboard</span>
                    </div>

                    {{-- Judul Halaman (Mobile) - BERANDA MENGARAH KE LANDING PAGE (DIPERBAIKI) --}}
                    <a href="{{ url('/') }}" class="md:hidden text-lg font-bold text-slate-800 active-press transition-transform hover:text-blue-600">
                        Beranda
                    </a>
                </div>

                <div class="flex items-center gap-3 md:gap-6">
                    
                    {{-- [FIX MOBILE 3] CLOCK WIDGET (Muncul di HP tapi kecil, di Laptop Besar) --}}
                    <div class="flex items-center gap-2 md:gap-3 bg-white/60 backdrop-blur-md px-3 md:px-5 py-1.5 md:py-2 rounded-xl md:rounded-2xl border border-white shadow-sm group hover:shadow-md hover:scale-105 transition-all duration-300 cursor-default">
                        {{-- Indikator Kedip --}}
                        <div class="relative flex h-2 w-2 md:h-3 md:w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 md:h-3 md:w-3 bg-red-500"></span>
                        </div>
                        {{-- Teks Jam --}}
                        <div class="flex flex-col items-start leading-none">
                            {{-- Hari: Sembunyi di HP biar gak penuh --}}
                            <span class="hidden md:block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5" x-text="time.toLocaleDateString('id-ID', {weekday: 'long'})"></span>
                            {{-- Jam: Tampil Kecil di HP, Besar di Laptop --}}
                            <span class="font-mono text-sm md:text-xl font-black text-slate-800 tracking-wider group-hover:text-blue-600 transition-colors" x-text="time.toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'})"></span>
                        </div>
                    </div>

                    {{-- DROPDOWN PROFIL (ANIMASI BOUNCY) --}}
                    <div class="relative">
                        <button @click="profileOpen = !profileOpen" 
                                class="flex items-center gap-3 focus:outline-none group active-press transition-transform duration-100">
                            
                            <div class="text-right hidden md:block">
                                <p class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition">{{ explode(' ', Auth::user()->name)[0] }}</p>
                                <p class="text-[10px] text-slate-500 font-bold">Guru</p>
                            </div>
                            
                            {{-- Foto dengan Efek Ring saat Aktif (Ukuran Responsive) --}}
                            <div class="relative transition-all duration-300" 
                                 :class="{'scale-105': profileOpen, 'ring-4 ring-blue-100 rounded-full': profileOpen}">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="h-9 w-9 md:h-11 md:w-11 rounded-full object-cover border-2 md:border-4 border-white shadow-lg group-hover:shadow-blue-200 transition-shadow">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff&bold=true" class="h-9 w-9 md:h-11 md:w-11 rounded-full object-cover border-2 md:border-4 border-white shadow-lg group-hover:shadow-blue-200 transition-shadow">
                                @endif
                            </div>
                        </button>
                        
                        {{-- Dropdown Menu (Animasi Kenyal) --}}
                        <div x-show="profileOpen" 
                             @click.away="profileOpen = false"
                             x-transition:enter="transition cubic-bezier(0.68, -0.55, 0.265, 1.55) duration-300"
                             x-transition:enter-start="opacity-0 translate-y-6 scale-90"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                             class="absolute right-0 mt-5 w-64 bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/50 py-2 z-50 overflow-hidden ring-1 ring-black/5" 
                             style="display: none;">
                             
                             <div class="px-6 py-4 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
                                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Signed in as</p>
                                <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->email }}</p>
                             </div>
                             
                             <div class="p-2 space-y-1">
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-sm font-medium text-slate-600 rounded-2xl hover:bg-blue-50 hover:text-blue-600 transition group">
                                    <span class="bg-blue-100 text-blue-600 p-1.5 rounded-lg mr-3 group-hover:bg-blue-200 transition shadow-sm">⚙️</span>
                                    Edit Profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center px-4 py-3 text-sm font-medium text-red-600 rounded-2xl hover:bg-red-50 transition group">
                                        <span class="bg-red-100 text-red-600 p-1.5 rounded-lg mr-3 group-hover:bg-red-200 transition shadow-sm">🚪</span>
                                        Log Out
                                    </button>
                                </form>
                             </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- CONTENT AREA --}}
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 md:p-10">
                
                {{-- HERO SECTION MODERN --}}
                <div class="relative rounded-[2.5rem] overflow-hidden bg-slate-900 shadow-2xl mb-12 group">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-indigo-700 to-purple-800 opacity-90"></div>
                    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-pink-500 rounded-full blur-[100px] opacity-30 group-hover:opacity-40 transition duration-700"></div>
                    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-400 rounded-full blur-[80px] opacity-30 group-hover:opacity-40 transition duration-700"></div>
                    <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 brightness-100"></div>

                    <div class="relative z-10 p-8 md:p-14 flex flex-col md:flex-row items-center justify-between gap-10">
                        <div class="text-white max-w-2xl w-full">
                            <div class="flex items-center gap-3 mb-4">
                                <span class="px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-[10px] font-bold tracking-widest uppercase border border-white/20 shadow-lg">
                                    {{ $statusHari }}
                                </span>
                                <span class="px-3 py-1 bg-green-500/20 backdrop-blur-md rounded-full text-[10px] font-bold tracking-widest uppercase border border-green-400/30 text-green-300">
                                    Active System
                                </span>
                            </div>
                            <h1 class="font-heading text-3xl md:text-5xl font-extrabold mb-4 leading-tight tracking-tight">
                                Selamat Datang,<br>
                                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-purple-200">{{ Auth::user()->name }}</span> 👋
                            </h1>
                            <p class="text-blue-100 text-sm md:text-lg font-light mb-8 max-w-lg leading-relaxed">
                                Siap untuk mencerdaskan bangsa hari ini? Kelola jurnal dan jadwal mengajar Anda dengan lebih mudah dan cepat.
                            </p>
                            
                            <div class="flex flex-wrap gap-4">
                                <a href="{{ route('jurnal.create') }}" class="px-8 py-3.5 bg-white text-blue-700 font-bold rounded-2xl shadow-[0_0_20px_rgba(255,255,255,0.3)] hover:shadow-[0_0_30px_rgba(255,255,255,0.5)] hover:scale-105 active-press transition-all duration-300 flex items-center gap-2">
                                    <span>✍️</span> Mulai Mengajar
                                </a>
                                <div class="px-6 py-3.5 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl text-white font-medium flex items-center gap-3">
                                    <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                    {{ $guru->mapel ?? 'Mapel Belum Set' }}
                                </div>
                            </div>
                        </div>

                        {{-- CALENDAR WIDGET (Hidden di HP biar ga penuh) --}}
                        <div class="hidden lg:block relative group-hover:scale-105 transition-transform duration-500">
                            <div class="glass p-6 rounded-[2rem] text-center w-48 shadow-2xl relative overflow-hidden">
                                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-500 to-purple-500"></div>
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-1">{{ $tanggalTampil->translatedFormat('F') }}</p>
                                <p class="font-heading text-6xl font-black text-slate-800 mb-1">{{ $tanggalTampil->format('d') }}</p>
                                <p class="text-sm font-bold text-blue-600 bg-blue-50 py-1 px-3 rounded-lg inline-block">{{ $tanggalTampil->translatedFormat('l') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BENTO GRID MENU (MODEL IPHONE) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                    
                    {{-- Card 1: Isi Jurnal --}}
                    <a href="{{ route('jurnal.create') }}" class="glass p-6 rounded-[2rem] hover:border-blue-400 hover:shadow-xl hover:-translate-y-2 active-press transition-all duration-300 group relative overflow-hidden flex items-center gap-4 md:block">
                        <div class="absolute -right-6 -top-6 w-32 h-32 bg-blue-100 rounded-full opacity-50 hidden md:block group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10 flex md:flex-col h-full justify-between items-center md:items-start gap-4 w-full">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-blue-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl shadow-lg shadow-blue-500/30 text-white md:mb-4 group-hover:rotate-12 transition-transform">
                                📝
                            </div>
                            <div>
                                <h3 class="text-lg md:text-xl font-bold text-slate-800 group-hover:text-blue-600 transition">Isi Jurnal</h3>
                                <p class="text-xs md:text-sm text-slate-500 mt-1">Catat aktivitas kelas</p>
                            </div>
                        </div>
                    </a>

                    {{-- Card 2: Lihat Jadwal --}}
                    <a href="{{ route('jadwal.index') }}" class="glass p-6 rounded-[2rem] hover:border-purple-400 hover:shadow-xl hover:-translate-y-2 active-press transition-all duration-300 group relative overflow-hidden flex items-center gap-4 md:block">
                        <div class="absolute -right-6 -top-6 w-32 h-32 bg-purple-100 rounded-full opacity-50 hidden md:block group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10 flex md:flex-col h-full justify-between items-center md:items-start gap-4 w-full">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-purple-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl shadow-lg shadow-purple-500/30 text-white md:mb-4 group-hover:rotate-12 transition-transform">
                                📅
                            </div>
                            <div>
                                <h3 class="text-lg md:text-xl font-bold text-slate-800 group-hover:text-purple-600 transition">Jadwal Mengajar</h3>
                                <p class="text-xs md:text-sm text-slate-500 mt-1">Cek agenda mingguan</p>
                            </div>
                        </div>
                    </a>

                    {{-- Card 3: Rekap --}}
                    <a href="{{ route('jurnal.index') }}" class="glass p-6 rounded-[2rem] hover:border-emerald-400 hover:shadow-xl hover:-translate-y-2 active-press transition-all duration-300 group relative overflow-hidden flex items-center gap-4 md:block">
                        <div class="absolute -right-6 -top-6 w-32 h-32 bg-emerald-100 rounded-full opacity-50 hidden md:block group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="relative z-10 flex md:flex-col h-full justify-between items-center md:items-start gap-4 w-full">
                            <div class="w-12 h-12 md:w-14 md:h-14 bg-emerald-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl shadow-lg shadow-emerald-500/30 text-white md:mb-4 group-hover:rotate-12 transition-transform">
                                📊
                            </div>
                            <div>
                                <h3 class="text-lg md:text-xl font-bold text-slate-800 group-hover:text-emerald-600 transition">Rekap Absensi</h3>
                                <p class="text-xs md:text-sm text-slate-500 mt-1">Laporan kehadiran siswa</p>
                            </div>
                        </div>
                    </a>

                </div>

                {{-- SECTION JADWAL HARI INI (Sticky Header) --}}
                <div class="sticky top-0 z-30 bg-[#F0F4F8]/90 backdrop-blur-md py-4 mb-6 -mx-6 px-6 md:-mx-10 md:px-10 flex items-center justify-between transition-all border-b border-white/40 shadow-sm">
                    <div>
                        <h3 class="font-heading text-2xl font-bold text-slate-800 flex items-center gap-3">
                            <span class="flex h-3 w-3 relative">
                                {{-- SUDAH DIKEMBALIKAN: ANIMASI PING BERKEDIP LAGI + STICKY --}}
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                            </span>
                            Agenda Hari Ini
                        </h3>
                        <p class="text-slate-500 text-sm mt-1 ml-6">Fokus mengajar untuk hari {{ $statusHari }}</p>
                    </div>
                    
                    @if(isset($jadwals) && $jadwals->isNotEmpty())
                        <span class="bg-blue-100 text-blue-700 px-4 py-1.5 rounded-full text-xs font-bold border border-blue-200">
                            {{ $jadwals->count() }} Kelas Aktif
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-6">
                    @if(isset($jadwals) && $jadwals->isEmpty())
                        <div class="glass rounded-[2.5rem] p-16 text-center border-2 border-dashed border-slate-300 hover:border-blue-400 transition-colors group">
                            <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                                <span class="text-5xl grayscale group-hover:grayscale-0 transition duration-300">🏖️</span>
                            </div>
                            <h4 class="font-heading text-2xl font-bold text-slate-800">Hari ini Bebas Tugas!</h4>
                            <p class="text-slate-500 mt-2 max-w-md mx-auto">Tidak ada jadwal mengajar. Gunakan waktu ini untuk istirahat atau mempersiapkan materi esok hari.</p>
                        </div>
                    @else
                        {{-- PHP LOGIC UNTUK GROUPING --}}
                        @php
                            // 1. URUTKAN DATA DULU (Wajib agar grouping rapi)
                            // Kita urutkan berdasarkan Kelas -> Mapel -> Jam Ke
                            $sortedJadwals = $jadwals->sortBy(function($query){
                                // Pastikan properti ini sesuai dengan database (misal: kelas_id atau nama_kelas)
                                return $query->kelas . $query->mapel . sprintf('%02d', $query->jam_ke);
                            });

                            $groupedJadwals = [];
                            $currentGroup = null;

                            foreach ($sortedJadwals as $j) {
                                // Cek apakah Mapel & Kelas sama dengan sebelumnya
                                if ($currentGroup && 
                                    $currentGroup['kelas'] == $j->kelas && 
                                    $currentGroup['mapel'] == $j->mapel) {

                                    // SKENARIO 1: Jam Berurutan (Contoh: Jam 1 ketemu Jam 2) -> GABUNGKAN
                                    if ($j->jam_ke == $currentGroup['end_jam'] + 1) {
                                        $currentGroup['end_jam'] = $j->jam_ke;
                                    }
                                    // SKENARIO 2: Jam Sama/Duplikat (Contoh: Jam 1 ketemu Jam 1 lagi) -> ABAIKAN
                                    elseif ($j->jam_ke == $currentGroup['end_jam']) {
                                        continue; 
                                    }
                                    // SKENARIO 3: Jam Loncat (Contoh: Jam 1, lalu Jam 4) -> BUAT BARU
                                    else {
                                        $groupedJadwals[] = $currentGroup;
                                        $currentGroup = [
                                            'mapel' => $j->mapel,
                                            'kelas' => $j->kelas,
                                            'hari' => $j->hari,
                                            'start_jam' => $j->jam_ke,
                                            'end_jam' => $j->jam_ke
                                        ];
                                    }
                                } 
                                // SKENARIO 4: Mapel/Kelas Beda -> BUAT BARU
                                else {
                                    if ($currentGroup) $groupedJadwals[] = $currentGroup;
                                    $currentGroup = [
                                        'mapel' => $j->mapel,
                                        'kelas' => $j->kelas,
                                        'hari' => $j->hari,
                                        'start_jam' => $j->jam_ke,
                                        'end_jam' => $j->jam_ke
                                    ];
                                }
                            }
                            // Masukkan grup terakhir
                            if ($currentGroup) $groupedJadwals[] = $currentGroup;
                        @endphp

                        @foreach($groupedJadwals as $j)
                        {{-- CARD JADWAL PREMIUM --}}
                        <div class="glass rounded-[2rem] p-0 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 group overflow-hidden border-l-8 border-l-blue-600">
                            <div class="flex flex-col md:flex-row">
                                {{-- Kiri: Info Waktu --}}
                                <div class="bg-slate-50 p-6 md:p-8 flex flex-col justify-center items-center border-b md:border-b-0 md:border-r border-slate-200 w-full md:w-48 group-hover:bg-blue-50 transition-colors">
                                    <span class="text-3xl font-black text-slate-800 font-heading">{{ $j['start_jam'] }}</span>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest my-1">SAMPAI</span>
                                    <span class="text-3xl font-black text-slate-400 group-hover:text-blue-600 transition">{{ $j['end_jam'] }}</span>
                                    <span class="mt-2 px-3 py-1 bg-slate-200 text-slate-600 text-[10px] font-bold rounded-full uppercase">Jam Ke</span>
                                </div>

                                {{-- Tengah: Info Kelas --}}
                                <div class="p-6 md:p-8 flex-1 flex flex-col justify-center">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-heading text-xl md:text-2xl font-bold text-slate-800 mb-2 group-hover:text-blue-700 transition">{{ $j['mapel'] }}</h4>
                                            <div class="flex items-center gap-2">
                                                <span class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100 flex items-center gap-1">
                                                    <span>🏫</span> {{ $j['kelas'] }}
                                                </span>
                                                <span class="px-3 py-1 rounded-lg bg-orange-50 text-orange-700 text-xs font-bold border border-orange-100 flex items-center gap-1">
                                                    <span>🗓</span> {{ $j['hari'] }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Kanan: Action Button --}}
                                <div class="p-6 md:p-8 flex items-center justify-center bg-white/50 backdrop-blur-sm">
                                    <a href="{{ route('jurnal.create') }}" class="w-full md:w-auto px-8 py-4 bg-slate-900 text-white font-bold rounded-xl shadow-lg shadow-slate-900/20 hover:bg-blue-600 hover:shadow-blue-600/30 hover:scale-105 active-press transition-all duration-300 flex items-center justify-center gap-2">
                                        <span>🚀</span> Masuk
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>

                {{-- FOOTER SIMPLE --}}
                <div class="mt-20 text-center pb-8">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Designed for Professional Teachers</p>
                    <p class="text-[10px] text-slate-300 mt-2">© 2026 Jurnal Mengajar App</p>
                </div>

            </main>
        </div>
    </div>
</body>
</html>