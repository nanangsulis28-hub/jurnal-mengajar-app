<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    
    <title>Jurnal-<?php echo e(str_replace(' ', '-', $kegiatan->jadwal->dataKelas->nama_kelas)); ?>-<?php echo e(\Carbon\Carbon::parse($kegiatan->tanggal)->format('d-m-Y')); ?></title>
    <style>
        body { font-family: 'Times New Roman', sans-serif; padding: 40px; color: #000; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; font-weight: bold; }
        .header p { margin: 5px 0; font-size: 14px; }
        
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px; font-size: 14px; vertical-align: top; }
        
        .box { border: 1px solid #000; padding: 15px; margin-bottom: 20px; font-size: 14px; line-height: 1.5; }
        
        .absensi-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .absensi-table th, .absensi-table td { border: 1px solid #000; padding: 8px; font-size: 12px; }
        .absensi-table th { background-color: #f0f0f0; font-weight: bold; text-align: center; }
        
        .print-btn { 
            background: #2563eb; color: white; padding: 12px 24px; border-radius: 8px; 
            border: none; cursor: pointer; position: fixed; top: 20px; right: 20px; 
            font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.1); font-family: sans-serif;
        }
        .print-btn:hover { background: #1d4ed8; }
        
        .text-red { color: #dc2626; font-weight: bold; }
        
        /* Sembunyikan tombol saat dicetak */
        @media print { 
            .print-btn { display: none; } 
            @page { size: A4; margin: 2cm; }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="print-btn">
        🖨️ Cetak / Simpan PDF
    </button>

    <div class="header">
        <h1>Laporan Jurnal Mengajar</h1>
        <p>SMK INDONESIA MAJU</p>
        <p style="font-size: 12px; font-style: italic;">Jl. Pendidikan No. 123, Kota Pelajar</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="15%"><strong>Guru</strong></td>
            <td width="40%">: <?php echo e($kegiatan->jadwal->dataGuru->nama); ?></td>
            <td width="15%"><strong>Hari/Tgl</strong></td>
            <td width="30%">: <?php echo e(\Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('l, d F Y')); ?></td>
        </tr>
        <tr>
            <td><strong>Mapel</strong></td>
            <td>: <?php echo e($kegiatan->jadwal->mapel); ?></td>
            <td><strong>Jam Ke</strong></td>
            <td>: <?php echo e($kegiatan->jadwal->jam_ke); ?></td>
        </tr>
        <tr>
            <td><strong>Kelas</strong></td>
            <td>: <?php echo e($kegiatan->jadwal->dataKelas->nama_kelas); ?></td>
            <td></td>
            <td></td>
        </tr>
    </table>

    
    <?php
        $parts = explode('|', $kegiatan->catatan);
        $status = str_replace('Status:', '', $parts[0] ?? '-');
        $kendala = str_replace('Kendala:', '', $parts[1] ?? '-');
        $deskripsi = $parts[2] ?? $kegiatan->catatan;
    ?>

    <div class="box">
        <strong>Materi Pokok:</strong><br>
        <?php echo e($kegiatan->materi); ?>

        <br><br>
        <strong>Aktivitas Pembelajaran:</strong><br>
        <?php echo e($deskripsi); ?>

        <br><br>
        <table style="width: 100%; border-top: 1px dashed #ccc; margin-top: 10px; padding-top: 10px;">
            <tr>
                <td width="50%"><strong>Status KBM:</strong> <?php echo e($status); ?></td>
                <td width="50%"><strong>Kendala:</strong> <?php echo e($kendala); ?></td>
            </tr>
        </table>
    </div>

    <h3>Rekap Absensi Siswa</h3>
    <table class="absensi-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">NIS</th>
                <th width="55%">Nama Siswa</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if($kegiatan->presensi && $kegiatan->presensi->detail->count() > 0): ?>
                <?php $__currentLoopData = $kegiatan->presensi->detail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $absen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="text-align: center"><?php echo e($index + 1); ?></td>
                    <td style="text-align: center"><?php echo e($absen->siswa->nis); ?></td>
                    <td><?php echo e($absen->siswa->nama); ?></td>
                    <td style="text-align: center; text-transform: uppercase; font-size: 11px;">
                        <?php if($absen->status == 'hadir'): ?>
                            Hadir
                        <?php else: ?>
                            <span class="text-red"><?php echo e($absen->status); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 20px;">Belum ada data absensi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top: 50px; float: right; text-align: center; width: 250px;">
        <p>Salatiga, <?php echo e(\Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y')); ?></p>
        <p>Guru Mata Pelajaran,</p>
        <br><br><br><br>
        <p style="text-decoration: underline; font-weight: bold;"><?php echo e($kegiatan->jadwal->dataGuru->nama); ?></p>
        <p>NIP. -</p>
    </div>

</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/jurnal/print.blade.php ENDPATH**/ ?>