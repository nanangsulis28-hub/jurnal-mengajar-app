<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Siswa - {{ $guru->nama }}</title>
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
        
        {{-- LOGIKA GROUPING DATA PER KELAS --}}
        @php
            $groupedRiwayat = $riwayat->groupBy(function($item) {
                return $item->jadwal->dataKelas->nama_kelas;
            });
        @endphp

        @foreach($groupedRiwayat as $namaKelas => $kegiatans)
            
            <div class="{{ !$loop->first ? 'page-break' : '' }}">
                
                {{-- KOP SURAT --}}
                <div class="header">
                    <h1>SMK MUHAMMADIYAH 04 BOYOLALI</h1>
                    <h2>REKAPITULASI PRESENSI SISWA</h2>
                    <div class="alamat">Alamat: Jl. Raya Boyolali - Semarang KM. X, Boyolali, Jawa Tengah</div>
                </div>

                {{-- INFO KELAS --}}
                <table style="border: none; margin-bottom: 10px; width: 100%;">
                    <tr style="border: none;">
                        <td style="border: none; text-align: left; width: 10%;"><strong>KELAS</strong></td>
                        <td style="border: none; text-align: left; width: 40%;">: {{ $namaKelas }}</td>
                        <td style="border: none; text-align: left; width: 10%;"><strong>PERIODE</strong></td>
                        <td style="border: none; text-align: left;">: {{ $periode }}</td>
                    </tr>
                    <tr style="border: none;">
                        <td style="border: none; text-align: left;"><strong>GURU</strong></td>
                        <td style="border: none; text-align: left;">: {{ $guru->nama }}</td>
                        <td style="border: none; text-align: left;"><strong>MAPEL</strong></td>
                        <td style="border: none; text-align: left;">: {{ $kegiatans->first()->jadwal->mapel }}</td>
                    </tr>
                </table>

                {{-- PERSIAPAN DATA MATRIKS --}}
                @php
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
                @endphp

                {{-- TABEL DATA --}}
                <table>
                    <thead>
                        {{-- BARIS 1: JUDUL KOLOM & HEADER BULAN --}}
                        <tr>
                            <th rowspan="2" width="30">NO</th>
                            <th rowspan="2" width="60">NIS</th>
                            <th rowspan="2">NAMA SISWA</th>
                            
                            {{-- LOOP HEADER BULAN --}}
                            @foreach($bulanGroup as $bulan => $items)
                                <th colspan="{{ $items->count() }}" style="background-color: #d1d5db; font-size: 8pt; text-transform: uppercase;">
                                    {{ $bulan }}
                                </th>
                            @endforeach
                            
                            <th colspan="4" width="10%">TOTAL</th>
                        </tr>

                        {{-- BARIS 2: TANGGAL-TANGGALNYA --}}
                        <tr>
                            @foreach($listTanggal as $keg)
                                <th style="font-size: 8pt; width: 35px;">
                                    {{ \Carbon\Carbon::parse($keg->tanggal)->format('d') }}
                                </th>
                            @endforeach
                            
                            <th width="30" style="background: #d1fae5;">H</th>
                            <th width="30" style="background: #dbeafe;">I</th>
                            <th width="30" style="background: #fef3c7;">S</th>
                            <th width="30" style="background: #fee2e2;">A</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($listSiswa as $siswaId => $dataSiswa)
                            @php $tH=0; $tI=0; $tS=0; $tA=0; @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $dataSiswa['nis'] }}</td>
                                <td class="text-left nama-siswa">{{ $dataSiswa['nama'] }}</td>

                                {{-- DATA ABSENSI HARIAN --}}
                                @foreach($listTanggal as $keg)
                                    @php
                                        $status = '-';
                                        if($keg->presensi) {
                                            $detail = $keg->presensi->detail->where('siswa_id', $siswaId)->first();
                                            if($detail) {
                                                $kode = match($detail->status) { 'hadir'=>'H', 'izin'=>'I', 'sakit'=>'S', 'alfa'=>'A', default=>'-' };
                                                $status = $kode;
                                                if($kode=='H') $tH++; elseif($kode=='I') $tI++; elseif($kode=='S') $tS++; elseif($kode=='A') $tA++;
                                            }
                                        }
                                    @endphp
                                    <td class="status-{{ strtolower($status) }}">{{ $status }}</td>
                                @endforeach

                                {{-- REKAP TOTAL --}}
                                <td style="background: #f0fdf4;"><b>{{ $tH }}</b></td>
                                <td style="background: #eff6ff;"><b>{{ $tI }}</b></td>
                                <td style="background: #fffbeb;"><b>{{ $tS }}</b></td>
                                <td style="background: #fef2f2; color: red;"><b>{{ $tA }}</b></td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ 3 + $listTanggal->count() + 4 }}">Data Kosong</td></tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- TANDA TANGAN --}}
                <div style="page-break-inside: avoid;">
                    <table style="border: none; margin-top: 10px;">
                        <tr style="border: none;">
                            <td style="border: none; width: 70%;"></td>
                            <td style="border: none; text-align: center;">
                                <p>Boyolali, {{ now()->translatedFormat('d F Y') }}</p>
                                <p>Guru Mata Pelajaran,</p>
                                <br><br><br>
                                <p style="text-decoration: underline; font-weight: bold;">{{ $guru->nama }}</p>
                                <p>NIP. {{ $guru->nip ?? '-' }}</p>
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
        @endforeach
    </div>

</body>
</html>