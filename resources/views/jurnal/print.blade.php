<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    {{-- Judul ini akan jadi nama file saat disimpan PDF --}}
    <title>Jurnal-{{ str_replace(' ', '-', $kegiatan->jadwal->dataKelas->nama_kelas) }}-{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d-m-Y') }}</title>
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
            <td width="40%">: {{ $kegiatan->jadwal->dataGuru->nama }}</td>
            <td width="15%"><strong>Hari/Tgl</strong></td>
            <td width="30%">: {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <td><strong>Mapel</strong></td>
            <td>: {{ $kegiatan->jadwal->mapel }}</td>
            <td><strong>Jam Ke</strong></td>
            <td>: {{ $kegiatan->jadwal->jam_ke }}</td>
        </tr>
        <tr>
            <td><strong>Kelas</strong></td>
            <td>: {{ $kegiatan->jadwal->dataKelas->nama_kelas }}</td>
            <td></td>
            <td></td>
        </tr>
    </table>

    {{-- LOGIKA MEMISAHKAN CATATAN --}}
    @php
        $parts = explode('|', $kegiatan->catatan);
        $status = str_replace('Status:', '', $parts[0] ?? '-');
        $kendala = str_replace('Kendala:', '', $parts[1] ?? '-');
        $deskripsi = $parts[2] ?? $kegiatan->catatan;
    @endphp

    <div class="box">
        <strong>Materi Pokok:</strong><br>
        {{ $kegiatan->materi }}
        <br><br>
        <strong>Aktivitas Pembelajaran:</strong><br>
        {{ $deskripsi }}
        <br><br>
        <table style="width: 100%; border-top: 1px dashed #ccc; margin-top: 10px; padding-top: 10px;">
            <tr>
                <td width="50%"><strong>Status KBM:</strong> {{ $status }}</td>
                <td width="50%"><strong>Kendala:</strong> {{ $kendala }}</td>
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
            @if($kegiatan->presensi && $kegiatan->presensi->detail->count() > 0)
                @foreach($kegiatan->presensi->detail as $index => $absen)
                <tr>
                    <td style="text-align: center">{{ $index + 1 }}</td>
                    <td style="text-align: center">{{ $absen->siswa->nis }}</td>
                    <td>{{ $absen->siswa->nama }}</td>
                    <td style="text-align: center; text-transform: uppercase; font-size: 11px;">
                        @if($absen->status == 'hadir')
                            Hadir
                        @else
                            <span class="text-red">{{ $absen->status }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4" style="text-align: center; padding: 20px;">Belum ada data absensi.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div style="margin-top: 50px; float: right; text-align: center; width: 250px;">
        <p>Salatiga, {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y') }}</p>
        <p>Guru Mata Pelajaran,</p>
        <br><br><br><br>
        <p style="text-decoration: underline; font-weight: bold;">{{ $kegiatan->jadwal->dataGuru->nama }}</p>
        <p>NIP. -</p>
    </div>

</body>
</html>