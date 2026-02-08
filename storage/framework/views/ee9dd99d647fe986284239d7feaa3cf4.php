<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jurnal | SMK Muhammadiyah 04 Boyolali</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: sans-serif; background-color: #F0F4F8; }
        .glass { background: white; border: 1px solid #e2e8f0; border-radius: 1.5rem; padding: 2rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .btn-absen:checked + label { transform: scale(1.05); font-weight: 800; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .hadir:checked + label { background-color: #22c55e; color: white; border-color: #22c55e; }
        .izin:checked + label { background-color: #3b82f6; color: white; border-color: #3b82f6; }
        .sakit:checked + label { background-color: #f59e0b; color: white; border-color: #f59e0b; }
        .alpa:checked + label { background-color: #ef4444; color: white; border-color: #ef4444; }
    </style>
</head>
<body class="p-6">
    <div class="max-w-5xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-slate-800">Edit Jurnal & Absensi</h1>
            <a href="<?php echo e(route('jurnal.index')); ?>" class="text-slate-500 font-bold hover:text-blue-600">Kembali</a>
        </div>

        <form action="<?php echo e(route('jurnal.update', $kegiatan->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-2 glass">
                    <h3 class="font-bold text-lg mb-4 text-blue-600">Data Pembelajaran</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Materi</label>
                            <input type="text" name="materi" value="<?php echo e($kegiatan->materi); ?>" class="w-full border rounded-lg px-4 py-2 font-bold text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Aktivitas</label>
                            <textarea name="kegiatan" rows="3" class="w-full border rounded-lg px-4 py-2"><?php echo e($deskripsi); ?></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Status</label>
                                <select name="status" class="w-full border rounded-lg px-4 py-2">
                                    <option value="Selesai" <?php echo e($status == 'Selesai' ? 'selected' : ''); ?>>Selesai</option>
                                    <option value="Berlanjut" <?php echo e($status == 'Berlanjut' ? 'selected' : ''); ?>>Berlanjut</option>
                                    <option value="Ujian" <?php echo e($status == 'Ujian' ? 'selected' : ''); ?>>Ujian</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kendala</label>
                                <select name="kendala" class="w-full border rounded-lg px-4 py-2">
                                    <option value="Tidak Ada" <?php echo e($kendala == 'Tidak Ada' ? 'selected' : ''); ?>>Tidak Ada</option>
                                    <option value="Siswa Ramai" <?php echo e($kendala == 'Siswa Ramai' ? 'selected' : ''); ?>>Siswa Ramai</option>
                                    <option value="Sarpras" <?php echo e($kendala == 'Sarpras' ? 'selected' : ''); ?>>Sarpras</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="glass">
                    <h3 class="font-bold text-lg mb-4 text-orange-500">Edit Absensi Siswa</h3>
                    <div class="max-h-[400px] overflow-y-auto pr-2 space-y-2">
                        <?php $__currentLoopData = $kegiatan->presensi->detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-3 border rounded-lg bg-slate-50">
                            <p class="text-xs font-bold text-slate-700 mb-2 truncate"><?php echo e($detail->siswa->nama); ?></p>
                            <div class="grid grid-cols-4 gap-1">
                                <div><input type="radio" name="absen[<?php echo e($detail->siswa_id); ?>]" value="H" id="h<?php echo e($detail->id); ?>" class="hidden btn-absen hadir" <?php echo e($currentAbsensi[$detail->siswa_id] == 'H' ? 'checked' : ''); ?>><label for="h<?php echo e($detail->id); ?>" class="block text-center text-xs font-bold py-1 rounded bg-white border cursor-pointer">H</label></div>
                                <div><input type="radio" name="absen[<?php echo e($detail->siswa_id); ?>]" value="I" id="i<?php echo e($detail->id); ?>" class="hidden btn-absen izin" <?php echo e($currentAbsensi[$detail->siswa_id] == 'I' ? 'checked' : ''); ?>><label for="i<?php echo e($detail->id); ?>" class="block text-center text-xs font-bold py-1 rounded bg-white border cursor-pointer">I</label></div>
                                <div><input type="radio" name="absen[<?php echo e($detail->siswa_id); ?>]" value="S" id="s<?php echo e($detail->id); ?>" class="hidden btn-absen sakit" <?php echo e($currentAbsensi[$detail->siswa_id] == 'S' ? 'checked' : ''); ?>><label for="s<?php echo e($detail->id); ?>" class="block text-center text-xs font-bold py-1 rounded bg-white border cursor-pointer">S</label></div>
                                <div><input type="radio" name="absen[<?php echo e($detail->siswa_id); ?>]" value="A" id="a<?php echo e($detail->id); ?>" class="hidden btn-absen alpa" <?php echo e($currentAbsensi[$detail->siswa_id] == 'A' ? 'checked' : ''); ?>><label for="a<?php echo e($detail->id); ?>" class="block text-center text-xs font-bold py-1 rounded bg-white border cursor-pointer">A</label></div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <button type="submit" class="w-full mt-4 bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700">Update Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/jurnal/edit.blade.php ENDPATH**/ ?>