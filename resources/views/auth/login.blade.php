<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Guru Pro | E-Jurnal</title>
    
    {{-- TEKNOLOGI --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F0F4F8; }
        h1, h2, h3 { font-family: 'Outfit', sans-serif; }
        [x-cloak] { display: none !important; }

        /* === FLOATING LABEL FIX === */
        /* Label akan naik jika: 
           1. Input sedang diklik (:focus)
           2. Input ADA ISINYA (tidak menampilkan placeholder)
           3. Input terisi otomatis oleh browser (-webkit-autofill)
        */
        .floating-input:focus ~ label,
        .floating-input:not(:placeholder-shown) ~ label,
        .floating-input:-webkit-autofill ~ label {
            top: -0.65rem;
            left: 0.8rem;
            font-size: 0.75rem;
            background-color: white;
            padding: 0 0.4rem;
            color: #2563EB; /* Warna Biru */
            font-weight: 700;
            z-index: 10;
        }

        /* Posisi Label Default (Diam di tengah jika kosong) */
        .floating-label {
            top: 0.85rem;
            left: 1rem;
            font-size: 1rem;
            color: #94a3b8; /* Warna Abu */
            pointer-events: none;
            transition: all 0.2s ease-in-out;
            position: absolute;
            background-color: transparent;
        }
        
        /* Animasi Background */
        @keyframes blob { 0% { transform: translate(0,0) scale(1); } 33% { transform: translate(30px,-50px) scale(1.1); } 66% { transform: translate(-20px,20px) scale(0.9); } 100% { transform: translate(0,0) scale(1); } }
        .animate-blob { animation: blob 10s infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .animate-float { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen relative overflow-hidden text-slate-800"
      x-data="{ isLoading: false }">

    {{-- BACKGROUND DEKORASI --}}
    <div class="fixed inset-0 -z-10 bg-slate-50">
        <div class="absolute top-0 left-0 w-full h-full bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-40"></div>
        <div class="absolute top-[-10%] left-[-10%] w-[300px] md:w-[500px] h-[300px] md:h-[500px] bg-blue-300 rounded-full mix-blend-multiply filter blur-[60px] md:blur-[80px] opacity-40 animate-blob"></div>
        <div class="absolute top-[-10%] right-[-10%] w-[300px] md:w-[500px] h-[300px] md:h-[500px] bg-purple-300 rounded-full mix-blend-multiply filter blur-[60px] md:blur-[80px] opacity-40 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-20 w-[300px] md:w-[600px] h-[300px] md:h-[600px] bg-indigo-300 rounded-full mix-blend-multiply filter blur-[60px] md:blur-[80px] opacity-40 animate-blob animation-delay-4000"></div>
    </div>

    {{-- KARTU UTAMA --}}
    <div class="w-full max-w-6xl p-4 md:p-8 relative z-10">
        <div class="bg-white/80 md:bg-white/70 backdrop-blur-2xl rounded-3xl md:rounded-[2.5rem] shadow-2xl border border-white/50 overflow-hidden flex flex-col md:flex-row min-h-[auto] md:min-h-[600px]">
            
            {{-- KIRI: GAMBAR & LOGO (Hanya Desktop) --}}
            <div class="hidden md:flex w-1/2 bg-slate-900 relative p-12 flex-col justify-between text-white">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-indigo-900 to-slate-950 opacity-90"></div>
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
                <div class="absolute top-20 right-10 w-24 h-24 bg-blue-500/30 rounded-2xl backdrop-blur-md border border-white/10 animate-float"></div>
                <div class="absolute bottom-40 left-10 w-32 h-32 bg-purple-500/30 rounded-full backdrop-blur-md border border-white/10 animate-float" style="animation-delay: 1.5s"></div>

                <div class="relative z-10">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-white/10 rounded-xl backdrop-blur-sm border border-white/20">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <span class="font-bold tracking-widest text-sm uppercase opacity-80">SMK Muhammadiyah 04</span>
                    </div>
                </div>

                <div class="relative z-10 mb-10">
                    <h1 class="text-5xl font-black leading-tight mb-6">
                        Akses Jurnal <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-purple-200">Digital</span> Anda.
                    </h1>
                    <p class="text-blue-100/80 text-lg font-light leading-relaxed max-w-sm">
                        Kelola jadwal, presensi siswa, dan laporan mengajar dalam satu dashboard terintegrasi.
                    </p>
                </div>

                <div class="relative z-10 flex items-center gap-4 text-xs font-bold text-slate-400 uppercase tracking-widest">
                    <span>Secure</span> • <span>Fast</span> • <span>Reliable</span>
                </div>
            </div>

            {{-- KANAN: FORMULIR LOGIN --}}
            <div class="w-full md:w-1/2 p-6 md:p-16 flex flex-col justify-center bg-white/60">
                
                {{-- HEADER KHUSUS HP (Mobile Only) --}}
                <div class="md:hidden flex flex-col items-center mb-8">
                    <div class="p-3 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl shadow-lg mb-4 animate-float">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h1 class="text-xl font-black text-slate-800 tracking-tight">SMK MUHAMMADIYAH 04</h1>
                    <p class="text-xs text-slate-500 font-bold tracking-widest uppercase">E-Jurnal Guru</p>
                </div>

                <div class="mb-8 text-center md:text-left">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 mb-2">Selamat Datang 👋</h2>
                    <p class="text-slate-500 text-sm md:text-base">Silakan masukkan akun guru Anda.</p>
                </div>

                {{-- NOTIFIKASI ERROR --}}
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm font-bold flex items-center gap-3 animate-pulse">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6" @submit="isLoading = true">
                    @csrf

                    {{-- INPUT EMAIL --}}
                    <div class="relative">
                        {{-- KUNCI 1: placeholder=" " (SPASI KOSONG WAJIB ADA) --}}
                        <input type="email" name="email" id="email" required autofocus 
                               class="peer floating-input w-full pl-4 pr-4 py-3.5 bg-white border-2 border-slate-200 rounded-xl text-slate-800 font-bold focus:outline-none focus:border-blue-500 focus:ring-0 placeholder-transparent transition-all shadow-sm"
                               placeholder=" ">
                        <label for="email" class="floating-label">Alamat Email</label>
                        <div class="absolute right-4 top-3.5 text-slate-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                        </div>
                    </div>

                    {{-- INPUT PASSWORD --}}
                    <div class="relative" x-data="{ show: false }">
                        {{-- KUNCI 2: placeholder=" " (SPASI KOSONG WAJIB ADA) --}}
                        <input :type="show ? 'text' : 'password'" name="password" id="password" required 
                               class="peer floating-input w-full pl-4 pr-12 py-3.5 bg-white border-2 border-slate-200 rounded-xl text-slate-800 font-bold focus:outline-none focus:border-blue-500 focus:ring-0 placeholder-transparent transition-all shadow-sm"
                               placeholder=" ">
                        <label for="password" class="floating-label">Kata Sandi</label>
                        
                        {{-- Tombol Mata --}}
                        <button type="button" @click="show = !show" class="absolute right-4 top-3.5 text-slate-400 hover:text-blue-600 transition focus:outline-none">
                            <svg x-show="!show" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg x-show="show" style="display: none;" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 011.574-2.59M5.7 5.7a26.113 26.113 0 015.01-1.353C11.196 4.316 11.597 4.3 12 4.3c4.478 0 8.268 2.943 9.542 7a10.056 10.056 0 01-1.127 2.396M9.96 9.96a3 3 0 114.08 4.08m-5.49-2.61l6.81 6.81"></path></svg>
                        </button>
                    </div>

                    {{-- PILIHAN (Remember Me) --}}
                    <div class="flex items-center">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <div class="relative flex items-center">
                                <input type="checkbox" name="remember" class="peer h-5 w-5 cursor-pointer appearance-none rounded-md border-2 border-slate-300 transition-all checked:border-blue-500 checked:bg-blue-500 hover:border-blue-400">
                                <svg class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-3.5 h-3.5 text-white opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="text-sm font-bold text-slate-500 group-hover:text-blue-600 transition">Ingat Saya</span>
                        </label>
                    </div>

                    {{-- TOMBOL SUBMIT --}}
                    <button type="submit" 
                            :disabled="isLoading"
                            class="w-full py-4 rounded-xl font-bold text-lg text-white shadow-xl transition-all transform hover:-translate-y-1 disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-3 overflow-hidden relative"
                            :class="isLoading ? 'bg-slate-800' : 'bg-slate-900 hover:bg-blue-700 hover:shadow-blue-500/30'">
                        
                        <span x-show="!isLoading">Masuk Sekarang</span>
                        <svg x-show="!isLoading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>

                        <div x-show="isLoading" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Memproses...</span>
                        </div>
                    </button>
                </form>

                <div class="mt-8 text-center pb-4 md:pb-0">
                    <p class="text-slate-400 text-sm font-medium">
                        Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline decoration-2 underline-offset-4">Daftar Guru Baru</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>