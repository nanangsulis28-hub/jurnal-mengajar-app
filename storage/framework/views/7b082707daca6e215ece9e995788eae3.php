<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Guru | Jurnal Mengajar</title>
    
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #F8FAFC; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased text-slate-800 bg-slate-50">

    <div class="min-h-screen flex items-center justify-center p-4 md:p-6 relative overflow-hidden">
        
        
        <div class="absolute top-0 left-0 w-full h-96 bg-gradient-to-r from-blue-600 to-indigo-700 skew-y-3 origin-top-left -z-10"></div>
        <div class="absolute bottom-10 right-10 w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-50 -z-10"></div>
        <div class="absolute top-20 left-20 w-32 h-32 bg-white/10 rounded-full blur-2xl -z-10"></div>

        
        <div class="w-full max-w-5xl bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/50 overflow-hidden flex flex-col md:flex-row">
            
            
            <div class="md:w-1/3 bg-slate-50/80 p-8 flex flex-col items-center border-b md:border-b-0 md:border-r border-slate-200 relative">
                
                
                <a href="<?php echo e(route('dashboard')); ?>" class="absolute top-6 left-6 text-slate-400 hover:text-blue-600 transition flex items-center gap-2 text-sm font-bold group">
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>

                <div class="mt-12 text-center">
                    <h2 class="text-xl font-bold text-slate-800">Foto Profil</h2>
                    <p class="text-slate-500 text-xs mt-1">Klik foto untuk mengganti</p>
                </div>

                
                <form method="post" action="<?php echo e(route('profile.update')); ?>" enctype="multipart/form-data" class="w-full mt-6 flex flex-col items-center">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('patch'); ?>

                    
                    <input type="hidden" name="name" value="<?php echo e($user->name); ?>">
                    <input type="hidden" name="email" value="<?php echo e($user->email); ?>">

                    <div x-data="{ photoName: null, photoPreview: null }" class="flex flex-col items-center">
                        
                        <input type="file" name="avatar" class="hidden" x-ref="photo"
                               x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => { photoPreview = e.target.result; };
                                    reader.readAsDataURL($refs.photo.files[0]);
                               ">

                        <div class="relative group cursor-pointer" x-on:click.prevent="$refs.photo.click()">
                            
                            <div class="w-48 h-48 rounded-full object-cover border-4 border-white shadow-xl overflow-hidden bg-slate-200" x-show="!photoPreview">
                                <?php if($user->avatar): ?>
                                    <img src="<?php echo e(asset('storage/' . $user->avatar)); ?>" class="w-full h-full object-cover" alt="<?php echo e($user->name); ?>">
                                <?php else: ?>
                                    <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($user->name)); ?>&background=E2E8F0&color=64748B&size=200&bold=true" class="w-full h-full object-cover">
                                <?php endif; ?>
                            </div>

                            
                            <div class="w-48 h-48 rounded-full object-cover border-4 border-blue-500 shadow-xl overflow-hidden bg-slate-200" x-show="photoPreview" style="display: none;">
                                <span class="block w-full h-full bg-cover bg-no-repeat bg-center"
                                      x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                                </span>
                            </div>

                            
                            <div class="absolute inset-0 bg-black/40 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                        </div>

                        
                        <div x-show="photoPreview" style="display: none;" class="mt-4 animate-bounce">
                            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-full shadow-md transition">
                                Upload Foto Baru
                            </button>
                        </div>

                        <div x-show="!photoPreview" class="flex flex-col gap-2 mt-6">
                            <button type="button" class="px-5 py-2 bg-white border border-slate-300 rounded-full text-sm font-bold text-slate-600 shadow-sm hover:bg-slate-50 transition" x-on:click.prevent="$refs.photo.click()">
                                Pilih Foto
                            </button>
                        </div>
                    </div>
                </form>

                
                <?php if($user->avatar): ?>
                <form method="POST" action="<?php echo e(route('profile.avatar.destroy')); ?>" class="mt-3">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" 
                            class="text-xs text-red-500 hover:text-red-700 hover:bg-red-50 px-3 py-1 rounded-full transition font-medium flex items-center gap-1"
                            onclick="return confirm('Yakin ingin menghapus foto profil dan kembali ke inisial?')">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Hapus Foto Saat Ini
                    </button>
                </form>
                <?php endif; ?>
                

                <div class="mt-auto pt-8 text-center w-full">
                    <div class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold tracking-wide uppercase">
                        <?php echo e(Auth::user()->role ?? 'Guru'); ?>

                    </div>
                    <?php if(Auth::user()->kode_guru): ?>
                    <div class="mt-2 text-xs text-slate-400 font-mono">
                        Kode Guru: <span class="text-slate-600 font-bold"><?php echo e(Auth::user()->kode_guru); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="md:w-2/3 p-8 md:p-12 overflow-y-auto max-h-[90vh]">
                
                
                <div class="mb-12">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h1 class="text-2xl font-extrabold text-slate-800">Informasi Akun</h1>
                            <p class="text-slate-500 text-sm">Perbarui nama dan alamat email Anda.</p>
                        </div>
                        
                        
                        <?php if(session('status') === 'profile-updated'): ?>
                            <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="px-4 py-2 bg-green-100 text-green-700 text-sm font-bold rounded-lg flex items-center gap-2 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Berhasil Disimpan!
                            </div>
                        <?php elseif(session('status') === 'avatar-deleted'): ?>
                            <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="px-4 py-2 bg-red-100 text-red-700 text-sm font-bold rounded-lg flex items-center gap-2 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Foto Dihapus!
                            </div>
                        <?php endif; ?>
                    </div>

                    <form method="post" action="<?php echo e(route('profile.update')); ?>" class="space-y-6">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('patch'); ?>

                        
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-blue-500 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </span>
                                <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition font-medium text-slate-700" required>
                            </div>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Email</label>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-blue-500 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </span>
                                <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition font-medium text-slate-700" required>
                            </div>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transform hover:-translate-y-0.5 transition duration-200 flex items-center gap-2">
                                <span>💾</span> Simpan Biodata
                            </button>
                        </div>
                    </form>
                </div>

                <hr class="border-slate-200 mb-12">

                
                <div class="mb-12">
                    <h2 class="text-xl font-extrabold text-slate-800 mb-1 flex items-center gap-2">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Ganti Password
                    </h2>
                    <p class="text-slate-500 text-sm mb-6">Pastikan akun Anda aman dengan password yang kuat.</p>

                    <form method="post" action="<?php echo e(route('password.update')); ?>" class="space-y-6">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('put'); ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-slate-700 mb-2">Password Saat Ini</label>
                                <input type="password" name="current_password" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition" autocomplete="current-password">
                                <?php $__errorArgs = ['current_password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Password Baru</label>
                                <input type="password" name="password" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition" autocomplete="new-password">
                                <?php $__errorArgs = ['password', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition" autocomplete="new-password">
                                <?php $__errorArgs = ['password_confirmation', 'updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 pt-2">
                            <button type="submit" class="px-6 py-3 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-xl shadow-lg transition duration-200">
                                Update Password
                            </button>
                            
                            <?php if(session('status') === 'password-updated'): ?>
                                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 font-bold">
                                    Password Berhasil Diganti.
                                </p>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <hr class="border-slate-200 mb-12">

                
                <div class="bg-red-50 border border-red-100 rounded-2xl p-6 md:p-8">
                    <h2 class="text-lg font-bold text-red-700 mb-2">Zona Berbahaya</h2>
                    <p class="text-red-600/80 text-sm mb-6">Menghapus akun akan menghilangkan semua data jurnal dan presensi secara permanen.</p>
                    
                    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-lg shadow-red-500/30 transition text-sm">
                        Hapus Akun Saya
                    </button>

                    
                    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'confirm-user-deletion','show' => $errors->userDeletion->isNotEmpty(),'focusable' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'confirm-user-deletion','show' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->userDeletion->isNotEmpty()),'focusable' => true]); ?>
                        <form method="post" action="<?php echo e(route('profile.destroy')); ?>" class="p-6">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('delete'); ?>

                            <h2 class="text-lg font-bold text-slate-900">
                                Apakah Anda yakin ingin menghapus akun?
                            </h2>

                            <p class="mt-1 text-sm text-slate-600">
                                Setelah akun dihapus, semua data akan hilang permanen. Masukkan password Anda untuk konfirmasi.
                            </p>

                            <div class="mt-6">
                                <label for="password" class="sr-only">Password</label>
                                <input id="password" name="password" type="password" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition" placeholder="Password Anda">
                                <?php $__errorArgs = ['password', 'userDeletion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mt-6 flex justify-end gap-3">
                                <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-slate-700 font-bold hover:bg-slate-50 transition">
                                    Batal
                                </button>
                                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow transition">
                                    Ya, Hapus Akun
                                </button>
                            </div>
                        </form>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
                </div>

            </div>
        </div>
    </div>

</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/profile/edit.blade.php ENDPATH**/ ?>