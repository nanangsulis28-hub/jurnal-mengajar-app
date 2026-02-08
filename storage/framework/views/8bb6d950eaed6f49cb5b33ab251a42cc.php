<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Siswa - <?php echo e($guru->nama); ?></title>
    <style>
        /* SETTING HALAMAN CETAK (A4 LANDSCAPE) */
        @page { size: A4 landscape; margin: 10mm; }
        
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 10pt; 
            margin: 0;
            padding-top: 60px; /* Jarak untuk toolbar */
            background-color: #525659; /* Background abu-abu ala PDF Viewer */
        }

        /* TAMPILAN KERTAS */
        .paper {
            background: white;
            width: 297mm; 
            min-height: 210mm;
            margin: 0 auto 20px auto;
            padding: 10mm 15mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }

        /* TOOLBAR ATAS */
        .toolbar {
            position: fixed; top: 0; left: 0; width: 100%; height: 50px;
            background: #323639; color: white; display: flex; align-items: center; 
            justify-content: space-between; padding: 0 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); 
            z-index: 9999; font-family: sans-serif;
        }
        .btn {
            padding: 8px 15px; border-radius: 4px; text-decoration: none; font-size: 12px; 
            font-weight: bold; margin-left: 10px; cursor: pointer; border: none;
        }
        .btn-print { background: #007bff; color: white; }
        .btn-print:hover { background: #0056b3; }
        .btn-close { background: #dc3545; color: white; }
        .btn-close:hover { background: #a71d2a; }

        /* HEADER LAPORAN */
        h1, h2 { margin: 0; text-align: center; text-transform: uppercase; }
        h1 { font-size: 16pt; font-weight: 900; }
        h2 { font-size: 12pt; margin-top: 5px; }
        .alamat { text-align: center; font-size: 10pt; font-style: italic; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }

        /* TABEL LAPORAN */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: center; vertical-align: middle; }
        th { background-color: #e0e0e0; font-weight: bold; font-size: 9pt; }
        td { font-size: 10pt; }
        .text-left { text-align: left; padding-left: 5px; }
        .nama-siswa { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px; }

        /* WARNA STATUS ABSEN */
        .status-h { color: #000; }
        .status-i { color: blue; font-weight: bold; }
        .status-s { color: #d97706; font-weight: bold; }
        .status-a { color: red; font-weight: bold; background-color: #fee2e2; }

        .page-break { page-break-before: always; }

        /* SAAT DIPRINT */
        @media print {
            body { background: white; padding-top: 0; }
            .paper { width: 100%; margin: 0; padding: 0; box-shadow: none; }
            .toolbar { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="toolbar no-print">
        <div style="font-weight:bold; font-size:14px;">Pratinjau Cetak Laporan</div>
        <div>
            <span style="font-size: 11px; color: #aaa; margin-right: 10px;">Tips: Pilih "Save as PDF" di pengaturan printer.</span>
            <button onclick="window.print()" class="btn btn-print">🖨️ Cetak / Download PDF</button>
            <button onclick="window.close()" class="btn btn-close">✕ Tutup</button>
        </div>
    </div>

    <div class="paper">
        
        
        <?php
            $groupedRiwayat = $riwayat->groupBy(function($item) {
                return $item->jadwal->dataKelas->nama_kelas;
            });
        ?>

        <?php $__currentLoopData = $groupedRiwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $namaKelas => $kegiatans): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            
            <div class="<?php echo e(!$loop->first ? 'page-break' : ''); ?>">
                
                
                <div class="header">
                    <h1>SMK MUHAMMADIYAH 04 BOYOLALI</h1>
                    <h2>REKAPITULASI PRESENSI SISWA</h2>
                    <div class="alamat">Alamat: Jl. Raya Boyolali - Semarang KM. X, Boyolali, Jawa Tengah</div>
                </div>

                
                <table style="border: none; margin-bottom: 10px; width: 100%;">
                    <tr style="border: none;">
                        <td style="border: none; text-align: left; width: 10%;"><strong>KELAS</strong></td>
                        <td style="border: none; text-align: left; width: 40%;">: <?php echo e($namaKelas); ?></td>
                        <td style="border: none; text-align: left; width: 10%;"><strong>PERIODE</strong></td>
                        <td style="border: none; text-align: left;">: <?php echo e($periode); ?></td>
                    </tr>
                    <tr style="border: none;">
                        <td style="border: none; text-align: left;"><strong>GURU</strong></td>
                        <td style="border: none; text-align: left;">: <?php echo e($guru->nama); ?></td>
                        <td style="border: none; text-align: left;"><strong>MAPEL</strong></td>
                        <td style="border: none; text-align: left;">: <?php echo e($kegiatans->first()->jadwal->mapel); ?></td>
                    </tr>
                </table>

                
                <?php
                    $listTanggal = $kegiatans->sortBy('tanggal');
                    
                    // GROUPING TANGGAL BERDASARKAN BULAN (UNTUK HEADER)
                    $bulanGroup = $listTanggal->groupBy(function($item) {
                        return \Carbon\Carbon::parse($item->tanggal)->translatedFormat('F Y');
                    });

                    // SISWA UNIK
                    $listSiswa = collect();
                    foreach($kegiatans as $keg) {
                        if($keg->presensi && $keg->presensi->detail) {
                            foreach($keg->presensi->detail as $det) {
                                if(!$listSiswa->has($det->siswa_id)) {
                                    $listSiswa->put($det->siswa_id, [
                                        'nama' => $det->siswa->nama,
                                        'nis'  => $det->siswa->nis
                                    ]);
                                }
                            }
                        }
                    }
                    $listSiswa = $listSiswa->sortBy('nama');
                ?>

                
                <table>
                    <thead>
                        
                        <tr>
                            <th rowspan="2" width="30">NO</th>
                            <th rowspan="2" width="60">NIS</th>
                            <th rowspan="2">NAMA SISWA</th>
                            
                            
                            <?php $__currentLoopData = $bulanGroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bulan => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <th colspan="<?php echo e($items->count()); ?>" style="background-color: #d1d5db; font-size: 8pt; text-transform: uppercase;">
                                    <?php echo e($bulan); ?>

                                </th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            
                            <th colspan="4" width="10%">TOTAL</th>
                        </tr>

                        
                        <tr>
                            <?php $__currentLoopData = $listTanggal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <th style="font-size: 8pt; width: 35px;">
                                    <?php echo e(\Carbon\Carbon::parse($keg->tanggal)->format('d')); ?>

                                </th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            
                            <th width="30" style="background: #d1fae5;">H</th>
                            <th width="30" style="background: #dbeafe;">I</th>
                            <th width="30" style="background: #fef3c7;">S</th>
                            <th width="30" style="background: #fee2e2;">A</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $listSiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswaId => $dataSiswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $tH=0; $tI=0; $tS=0; $tA=0; ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>
                                <td><?php echo e($dataSiswa['nis']); ?></td>
                                <td class="text-left nama-siswa"><?php echo e($dataSiswa['nama']); ?></td>

                                
                                <?php $__currentLoopData = $listTanggal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $status = '-';
                                        if($keg->presensi) {
                                            $detail = $keg->presensi->detail->where('siswa_id', $siswaId)->first();
                                            if($detail) {
                                                $kode = match($detail->status) { 'hadir'=>'H', 'izin'=>'I', 'sakit'=>'S', 'alfa'=>'A', default=>'-' };
                                                $status = $kode;
                                                if($kode=='H') $tH++; elseif($kode=='I') $tI++; elseif($kode=='S') $tS++; elseif($kode=='A') $tA++;
                                            }
                                        }
                                    ?>
                                    <td class="status-<?php echo e(strtolower($status)); ?>"><?php echo e($status); ?></td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                
                                <td style="background: #f0fdf4;"><b><?php echo e($tH); ?></b></td>
                                <td style="background: #eff6ff;"><b><?php echo e($tI); ?></b></td>
                                <td style="background: #fffbeb;"><b><?php echo e($tS); ?></b></td>
                                <td style="background: #fef2f2; color: red;"><b><?php echo e($tA); ?></b></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="<?php echo e(3 + $listTanggal->count() + 4); ?>">Data Kosong</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                
                <div style="page-break-inside: avoid;">
                    <table style="border: none; margin-top: 10px;">
                        <tr style="border: none;">
                            <td style="border: none; width: 70%;"></td>
                            <td style="border: none; text-align: center;">
                                <p>Boyolali, <?php echo e(now()->translatedFormat('d F Y')); ?></p>
                                <p>Guru Mata Pelajaran,</p>
                                <br><br><br>
                                <p style="text-decoration: underline; font-weight: bold;"><?php echo e($guru->nama); ?></p>
                                <p>NIP. <?php echo e($guru->nip ?? '-'); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/jurnal/print_rekap.blade.php ENDPATH**/ ?>