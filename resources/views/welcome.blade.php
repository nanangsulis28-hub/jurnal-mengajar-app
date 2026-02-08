<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Mengajar Pro - SMK Muhammadiyah 04</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- PERBAIKAN: Plugin Intersect WAJIB ditaruh sebelum Alpine Core --}}
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3 { font-family: 'Outfit', sans-serif; }
        
        /* Animasi Background */
        .hero-bg {
            transition: background-image 1.5s ease-in-out;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Text Gradient Animation */
        .text-gradient {
            background: linear-gradient(to right, #FCD34D, #F59E0B, #FCD34D);
            background-size: 200% auto;
            color: transparent;
            background-clip: text;
            -webkit-background-clip: text;
            animation: shine 3s linear infinite;
        }
        @keyframes shine {
            to { background-position: 200% center; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen" 
      x-data="{ scrolled: false }" 
      @scroll.window="scrolled = (window.pageYOffset > 50)">

    {{-- NAVBAR ADAPTIF --}}
    <nav class="fixed w-full z-50 top-0 transition-all duration-500" 
         :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-lg py-3' : 'bg-transparent py-6'">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center">
                
                {{-- LOGO AREA --}}
                <div class="flex items-center gap-4">
                    <div class="bg-white p-1.5 rounded-xl shadow-md">
                        {{-- Pastikan file logo ada di public/images/logo.png --}}
                        <img src="{{ asset('images/logo.png') }}" onerror="this.style.display='none'" alt="Logo" class="h-10 w-auto">
                        {{-- Fallback jika logo tidak ada --}}
                        <span class="text-xl font-bold text-blue-900" style="display: none;" onerror="this.style.display='block'">SMK</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-lg leading-none tracking-tight" 
                              :class="scrolled ? 'text-slate-900' : 'text-white'">SMK MUHAMMADIYAH 04</span>
                        <span class="font-bold text-xs tracking-[0.2em]" 
                              :class="scrolled ? 'text-yellow-500' : 'text-yellow-300'">BOYOLALI</span>
                    </div>
                </div>

                {{-- MENU AREA --}}
                <div>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 rounded-full font-bold transition-all shadow-lg hover:scale-105 flex items-center gap-2"
                               :class="scrolled ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-white text-blue-900 hover:bg-blue-50'">
                                <span>Dashboard</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-full font-bold transition-all shadow-lg hover:scale-105 flex items-center gap-2"
                               :class="scrolled ? 'bg-blue-900 text-white hover:bg-blue-800' : 'bg-white text-blue-900 hover:bg-blue-50'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                <span>Login Guru</span>
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <header id="hero-section" class="hero-bg relative h-screen flex items-center justify-center overflow-hidden">
        {{-- Overlay Gradient Premium --}}
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/90 via-blue-900/70 to-slate-50 z-10"></div>
        
        {{-- Dekorasi Partikel --}}
        <div class="absolute inset-0 z-10 opacity-20 bg-[url('https://grainy-gradients.vercel.app/noise.svg')]"></div>

        <div class="relative z-20 text-center px-6 max-w-5xl mx-auto mt-16">
            
            {{-- Badge New --}}
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-5 py-2 rounded-full text-white text-xs font-bold tracking-wide mb-8 animate-bounce shadow-lg">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse shadow-[0_0_10px_#4ade80]"></span>
                SYSTEM ONLINE V.2.0
            </div>

            {{-- Main Title --}}
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-6 leading-tight drop-shadow-2xl tracking-tight">
                Digitalisasi <br>
                <span class="text-gradient">Jurnal Mengajar</span>
            </h1>

            <p class="text-lg md:text-2xl text-blue-100 font-light mb-12 max-w-3xl mx-auto leading-relaxed drop-shadow-md">
                Platform monitoring KBM <span class="font-bold text-white bg-white/10 px-2 py-0.5 rounded">Real-time</span> untuk SMK Muhammadiyah 04 Boyolali. 
                Administrasi lebih cepat, fokus mengajar lebih maksimal.
            </p>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row justify-center gap-5">
                <a href="{{ url('/login') }}" class="group relative px-8 py-4 bg-yellow-500 hover:bg-yellow-400 text-blue-900 font-bold text-lg rounded-2xl shadow-[0_10px_40px_-10px_rgba(234,179,8,0.5)] transform hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3 overflow-hidden">
                    <span class="absolute inset-0 w-full h-full bg-white/20 group-hover:translate-x-full transition-transform duration-500 ease-out -skew-x-12 -translate-x-full"></span>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    <span>Mulai Mengisi Jurnal</span>
                </a>
                <a href="#fitur" class="px-8 py-4 glass text-white font-bold text-lg rounded-2xl hover:bg-white/20 transition-all flex items-center justify-center gap-3 shadow-lg hover:shadow-white/10">
                    <span>Pelajari Fitur</span>
                    <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                </a>
            </div>
        </div>
    </header>

    {{-- SECTION FITUR --}}
    <section id="fitur" class="py-32 bg-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-50 rounded-full blur-3xl opacity-50 -z-10 translate-x-1/2 -translate-y-1/2"></div>
        
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-20">
                <span class="text-blue-600 font-bold tracking-widest uppercase text-sm bg-blue-50 px-4 py-2 rounded-full mb-4 inline-block">Keunggulan Utama</span>
                <h2 class="text-slate-900 font-black text-4xl md:text-5xl mb-6">Kenapa Harus Digital?</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-yellow-400 to-yellow-600 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                {{-- Card 1 --}}
                <div class="group p-10 rounded-[2.5rem] bg-white border border-slate-100 hover:border-blue-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-[100px] -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700"></div>
                    <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center text-4xl mb-8 shadow-lg shadow-blue-500/30 text-white relative z-10">📱</div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-4">Presensi Mobile</h3>
                    <p class="text-slate-500 leading-relaxed">Input kehadiran siswa (Hadir, Izin, Sakit, Alfa) langsung dari HP saat di kelas. Data realtime & akurat.</p>
                </div>

                {{-- Card 2 --}}
                <div class="group p-10 rounded-[2.5rem] bg-slate-900 text-white shadow-2xl shadow-slate-900/20 transform md:-translate-y-4 hover:-translate-y-6 transition-all duration-500 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-slate-800 to-black opacity-50"></div>
                    <div class="w-16 h-16 bg-yellow-500 rounded-2xl flex items-center justify-center text-4xl mb-8 shadow-lg shadow-yellow-500/30 text-white relative z-10">🚀</div>
                    <h3 class="text-2xl font-bold mb-4 relative z-10">Jadwal Otomatis</h3>
                    <p class="text-slate-400 leading-relaxed relative z-10">Sistem pintar mendeteksi jadwal mengajar Anda hari ini. Dashboard langsung menampilkan kelas yang harus diajar.</p>
                </div>

                {{-- Card 3 --}}
                <div class="group p-10 rounded-[2.5rem] bg-white border border-slate-100 hover:border-green-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-green-50 rounded-bl-[100px] -mr-10 -mt-10 transition-transform group-hover:scale-150 duration-700"></div>
                    <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center text-4xl mb-8 shadow-lg shadow-green-500/30 text-white relative z-10">📊</div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-4">Laporan Kilat</h3>
                    <p class="text-slate-500 leading-relaxed">Rekap jurnal bulanan dan persentase kehadiran siswa tergenerate otomatis. Siap cetak kapan saja.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- STATISTIK SECTION (ANIMATED FIX) --}}
    {{-- Kita set x-data agar saat discroll, variabel shown menjadi true --}}
    <section class="py-32 bg-slate-900 relative overflow-hidden" 
             x-data="{ shown: false }" 
             x-intersect.once="shown = true">
        
        {{-- Background Effects --}}
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
        <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-blue-600/20 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute -bottom-40 -right-40 w-[600px] h-[600px] bg-purple-600/20 rounded-full blur-[120px] animate-pulse animation-delay-2000"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-20">
            <div class="text-center mb-20">
                <h2 class="text-white font-black text-4xl md:text-5xl">Statistik Akademik</h2>
                <p class="text-slate-400 mt-4 text-lg">Data terkini SMK Muhammadiyah 04 Boyolali</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                {{-- Stat 1 --}}
                <div class="text-center group">
                    <div class="w-24 h-24 mx-auto bg-slate-800 rounded-full flex items-center justify-center text-5xl mb-6 shadow-[0_0_30px_rgba(59,130,246,0.3)] group-hover:scale-110 transition-transform duration-500 border border-slate-700">👨‍🏫</div>
                    
                    {{-- Animasi Count Up --}}
                    <h3 class="text-6xl font-black text-white mb-2" x-show="shown" x-transition.duration.1000ms>
                        <span x-data="{ count: 0, target: {{ $guruCount ?? 58 }} }" 
                              x-init="$watch('shown', value => { 
                                  if (value) {
                                      let interval = setInterval(() => { 
                                          if (count < target) count++; else clearInterval(interval); 
                                      }, 30);
                                  }
                              })">
                            <span x-text="count">0</span>
                        </span>
                    </h3>
                    <p class="text-blue-400 font-bold tracking-[0.2em] text-sm uppercase">Guru Produktif</p>
                </div>

                {{-- Stat 2 --}}
                <div class="text-center group">
                    <div class="w-24 h-24 mx-auto bg-slate-800 rounded-full flex items-center justify-center text-5xl mb-6 shadow-[0_0_30px_rgba(234,179,8,0.3)] group-hover:scale-110 transition-transform duration-500 border border-slate-700">🎓</div>
                    
                    <h3 class="text-6xl font-black text-white mb-2" x-show="shown" x-transition.duration.1000ms>
                        <span x-data="{ count: 0, target: {{ $siswaCount ?? 1200 }} }" 
                              x-init="$watch('shown', value => { 
                                  if (value) {
                                      let interval = setInterval(() => { 
                                          if (count < target) count+=10; else { count = target; clearInterval(interval); }
                                      }, 20);
                                  }
                              })">
                            <span x-text="count">0</span>+
                        </span>
                    </h3>
                    <p class="text-yellow-400 font-bold tracking-[0.2em] text-sm uppercase">Siswa Terdaftar</p>
                </div>

                {{-- Stat 3 --}}
                <div class="text-center group">
                    <div class="w-24 h-24 mx-auto bg-slate-800 rounded-full flex items-center justify-center text-5xl mb-6 shadow-[0_0_30px_rgba(34,197,94,0.3)] group-hover:scale-110 transition-transform duration-500 border border-slate-700">🏫</div>
                    
                    <h3 class="text-6xl font-black text-white mb-2" x-show="shown" x-transition.duration.1000ms>
                        <span x-data="{ count: 0, target: {{ $kelasCount ?? 39 }} }" 
                              x-init="$watch('shown', value => { 
                                  if (value) {
                                      let interval = setInterval(() => { 
                                          if (count < target) count++; else clearInterval(interval); 
                                      }, 50);
                                  }
                              })">
                            <span x-text="count">0</span>
                        </span>
                    </h3>
                    <p class="text-green-400 font-bold tracking-[0.2em] text-sm uppercase">Total Rombel</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-950 text-white py-12 border-t border-slate-900">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-center md:text-left">
                <span class="font-black text-2xl text-yellow-500 tracking-tight">SMK MUH 04</span>
                <p class="text-slate-500 text-sm mt-2 font-medium">Jl. Raya Boyolali - Semarang KM 05 | (0276) 123456</p>
            </div>
            <div class="text-slate-600 text-sm font-bold">
                &copy; {{ date('Y') }} Tim IT Sekolah. All rights reserved.
            </div>
        </div>
    </footer>

    {{-- SCRIPT GAMBAR SLIDER --}}
    <script>
        const images = [
            "{{ asset('images/bg1.jpeg') }}",
            "{{ asset('images/bg2.jpeg') }}",
            "{{ asset('images/bg3.jpeg') }}"
        ];

        let currentIndex = 0;
        const heroSection = document.getElementById('hero-section');

        // Preload Images agar tidak kedip
        images.forEach(url => {
            const img = new Image();
            img.src = url;
        });

        // Set Awal
        heroSection.style.backgroundImage = `url('${images[0]}')`;

        // Ganti Gambar Tiap 5 Detik
        setInterval(() => {
            currentIndex = (currentIndex + 1) % images.length;
            heroSection.style.backgroundImage = `url('${images[currentIndex]}')`;
        }, 5000);
    </script>

</body>
</html>