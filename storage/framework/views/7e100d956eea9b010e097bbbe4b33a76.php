<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Siswa</title>
    <style>
        /* SETUP KERTAS & FONT */
        @page { margin: 20px 30px; } /* Margin agak lega dikit */
        
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt; /* Font Ukuran Standar Jelas */
        }

        /* KOP SURAT CENTER & RAPI */
        .kop-surat {
            width: 100%;
            border-bottom: 4px double #000; /* Garis ganda tebal */
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
            line-height: 1.2;
        }
        .kop-nama { font-size: 20pt; font-weight: bold; margin: 0; }
        .kop-alamat { font-size: 12pt; margin: 5px 0 0 0; }

        /* INFO KELAS */
        .info-tabel { width: 100%; margin-bottom: 15px; font-weight: bold; font-size: 11pt; }

        /* TABEL UTAMA */
        table.table-data {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
        }

        table.table-data th, table.table-data td {
            border: 1px solid #000;
            padding: 5px 3px; /* Padding enak dilihat */
            text-align: center;
            vertical-align: middle;
        }

        table.table-data th {
            background-color: #eee;
            font-weight: bold;
            font-size: 9pt;
        }

        /* KOLOM SPESIFIK */
        .col-no { width: 30px; }
        
        .col-nama { 
            text-align: left !important; 
            padding-left: 10px !important;
            min-width: 220px; /* Lebar minimal nama */
            font-size: 10pt;
        }

        /* Kolom Tanggal */
        .col-tgl { width: 20px; font-size: 9pt; }
        
        /* Kolom Total */
        .col-total { width: 30px; font-weight: bold; font-size: 10pt; }

        /* WARNA STATUS */
        .bg-alfa { background-color: #ffcccc; color: red; font-weight: bold; }
        .bg-sakit { background-color: #ffffcc; }
        .bg-izin  { background-color: #e6f7ff; }

        /* GARIS PEMISAH TEBAL */
        .bt { border-right: 2px solid #222 !important; }

        /* FOOTER TANDA TANGAN */
        .footer { width: 100%; margin-top: 30px; }
        .ttd-box { width: 300px; text-align: center; float: right; margin-right: 20px; font-size: 11pt; }
    </style>
</head>
<body>

    <?php
        if (!function_exists('getSymbol')) {
            function getSymbol($status) {
                $s = strtolower($status);
                if($s == 'hadir') return '•';
                if($s == 'sakit') return 'S';
                if($s == 'izin') return 'I';
                if($s == 'alfa') return 'A';
                return ''; 
            }
        }
        if (!function_exists('getColor')) {
            function getColor($status) {
                $s = strtolower($status);
                if($s == 'alfa') return 'bg-alfa';
                if($s == 'sakit') return 'bg-sakit';
                if($s == 'izin') return 'bg-izin';
                return '';
            }
        }
    ?>

    <div class="kop-surat">
        <div class="kop-nama">SMK MUHAMMADIYAH 04 BOYOLALI</div>
        <div class="kop-alamat">Jl. Siswodipuran, Boyolali, Jawa Tengah</div>
    </div>

    <table class="info-tabel">
        <tr>
            <td width="100px">KELAS</td>
            <td width="300px">: <?php echo e(strtoupper($kelas->nama_kelas)); ?></td>
            <td width="100px">PERIODE</td>
            <td>: <?php echo e(strtoupper(\Carbon\Carbon::createFromDate($tahun, $bulan)->translatedFormat('F Y'))); ?></td>
        </tr>
    </table>

    <table class="table-data">
        <thead>
            <tr>
                <th rowspan="2" class="col-no">NO</th>
                <th rowspan="2" class="col-nama">NAMA SISWA</th>
                <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th colspan="2" class="bt"><?php echo e(\Carbon\Carbon::parse($date)->format('d')); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <th colspan="4">TOTAL</th>
            </tr>
            <tr>
                <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th style="font-size: 7pt; padding:1px;">P</th>
                    <th style="font-size: 7pt; padding:1px;" class="bt">S</th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <th class="col-total" style="background:#dff0d8">H</th>
                <th class="col-total" style="background:#fcf8e3">S</th>
                <th class="col-total" style="background:#d9edf7">I</th>
                <th class="col-total" style="background:#f2dede; color:red">A</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $h=0; $s=0; $i=0; $a=0; ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td class="col-nama"><?php echo e(strtoupper($siswa->nama)); ?></td>
                    
                    <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $pagi = $dataAbsensi[$date]['pagi'][$siswa->id] ?? null;
                            $siang = $dataAbsensi[$date]['siang'][$siswa->id] ?? null;

                            foreach([strtolower($pagi), strtolower($siang)] as $val){
                                if($val=='hadir') $h++; elseif($val=='sakit') $s++; elseif($val=='izin') $i++; elseif($val=='alfa') $a++;
                            }
                        ?>

                        <td class="col-tgl <?php echo e(getColor($pagi)); ?>"><?php echo e(getSymbol($pagi)); ?></td>
                        <td class="col-tgl bt <?php echo e(getColor($siang)); ?>"><?php echo e(getSymbol($siang)); ?></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <td style="background:#efffe9; font-weight:bold;"><?php echo e($h); ?></td>
                    <td><?php echo e($s); ?></td>
                    <td><?php echo e($i); ?></td>
                    <td style="color:red; font-weight:bold;"><?php echo e($a); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="footer">
        <div class="ttd-box">
            Boyolali, <?php echo e(\Carbon\Carbon::now()->translatedFormat('d F Y')); ?><br>
            Wali Kelas <?php echo e($kelas->nama_kelas); ?>

            <br><br><br><br><br>
            _______________________<br>
            NIP. .......................
        </div>
    </div>

</body>
</html><?php /**PATH E:\catatan mengajar guru\ujian-nanang\resources\views/admin/laporan/pdf_rekap_absensi.blade.php ENDPATH**/ ?>