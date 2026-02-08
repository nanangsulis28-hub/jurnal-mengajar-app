<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Guru Baru | E-Jurnal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F0F4F8; }
        h1, h2, h3 { font-family: 'Outfit', sans-serif; }
        [x-cloak] { display: none !important; }
        
        .floating-input:focus ~ label,
        .floating-input:not(:placeholder-shown) ~ label {
            top: -0.65rem; left: 0.8rem; font-size: 0.75rem; background-color: white; padding: 0 0.4rem; color: #2563EB; font-weight: 700; z-index: 10;
        }
        .floating-label {
            top: 0.85rem; left: 1rem; font-size: 1rem; color: #94a3b8; pointer-events: none; transition: all 0.2s ease-in-out; position: absolute;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen relative overflow-hidden text-slate-800" x-data="{ isLoading: false }">

    
    <div class="fixed inset-0 -z-10 bg-slate-50">
        <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-blue-300 rounded-full mix-blend-multiply filter blur-[80px] opacity-40 animate-pulse"></div>
        <div class="absolute -bottom-32 left-20 w-[600px] h-[600px] bg-purple-300 rounded-full mix-blend-multiply filter blur-[80px] opacity-40 animate-pulse"></div>
    </div>

    <div class="w-full max-w-2xl p-4 md:p-8 relative z-10">
        <div class="bg-white/80 backdrop-blur-2xl rounded-[2.5rem] shadow-2xl border border-white/50 overflow-hidden p-8 md:p-12">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl font-black text-slate-900 mb-2">Buat Akun Baru 🚀</h1>
                <p class="text-slate-500">Bergabunglah bersama kami untuk manajemen kelas yang lebih baik.</p>
            </div>

            
            <?php if($errors->any()): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm font-bold flex flex-col gap-1 animate-pulse">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span><?php echo e($error); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-6" @submit="isLoading = true">
                <?php echo csrf_field(); ?>

                
                <div class="relative">
                    <input type="text" name="name" id="name" required class="peer floating-input w-full px-4 py-3.5 bg-white border-2 border-slate-200 rounded-xl font-bold focus:outline-none focus:border-blue-500 placeholder-transparent" placeholder=" ">
                    <label for="name" class="floating-label">Nama Lengkap (Gelar)</label>
                </div>

                
                <div class="relative">
                    <input type="email" name="email" id="email" required class="peer floating-input w-full px-4 py-3.5 bg-white border-2 border-slate-200 rounded-xl font-bold focus:outline-none focus:border-blue-500 placeholder-transparent" placeholder=" ">
                    <label for="email" class="floating-label">Alamat Email</label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="relative">
                        <input type="password" name="password" id="password" required class="peer floating-input w-full px-4 py-3.5 bg-white border-2 border-slate-200 rounded-xl font-bold focus:outline-none focus:border-blue-500 placeholder-transparent" placeholder=" ">
                        <label for="password" class="floating-label">Kata Sandi</label>
                    </div>

                    
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation" required class="peer floating-input w-full px-4 py-3.5 bg-white border-2 border-slate-200 rounded-xl font-bold focus:outline-none focus:border-blue-500 placeholder-transparent" placeholder=" ">
                        <label for="password_confirmation" class="floating-label">Ulangi Kata Sandi</label>
                    </div>
                </div>

                
                <div class="relative bg-orange-50/50 p-1 rounded-xl border border-orange-100 mt-4">
                    <input type="text" name="token_sekolah" id="token_sekolah" required 
                           class="peer floating-input w-full px-4 py-3.5 bg-white border-2 border-orange-200 rounded-lg font-bold text-orange-800 focus:outline-none focus:border-orange-500 focus:ring-0 placeholder-transparent" 
                           placeholder=" ">
                    <label for="token_sekolah" class="floating-label text-orange-400 font-bold">Kode Token Sekolah (Wajib)</label>
                    
                    
                    <div class="absolute right-4 top-3.5 text-orange-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                </div>
                
                <p class="text-xs text-slate-400 text-center -mt-4 mb-4">
                    *Minta kode token kepada Admin/Kurikulum untuk mendaftar.
                </p>

                <button type="submit" :disabled="isLoading" class="w-full py-4 rounded-xl font-bold text-lg text-white shadow-xl transition-all transform hover:-translate-y-1 bg-slate-900 hover:bg-blue-700 flex justify-center items-center gap-2">
                    <span x-show="!isLoading">Daftar Sekarang</span>
                    <span x-show="isLoading">Memproses...</span>
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-slate-400 text-sm font-medium">
                    Sudah punya akun? <a href="<?php echo e(route('login')); ?>" class="text-blue-600 font-bold hover:underline">Masuk disini</a>
                </p>
            </div>

        </div>
    </div>

</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/auth/register.blade.php ENDPATH**/ ?>