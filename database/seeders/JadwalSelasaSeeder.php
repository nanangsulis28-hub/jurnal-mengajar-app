<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JadwalSelasaSeeder extends Seeder
{
    public function run()
    {
        // 1. BERSIHKAN DATA HARI SELASA
        DB::table('jadwal_pelajaran')->where('hari', 'Selasa')->delete();

        // 2. DATA JADWAL SELASA (SILAKAN ISI DI SINI)
        $polaJadwal = [



            



            // === JAM 1 - 2 (07.30 - 08.50) ===



            '1-2' => [



                8  => 5,  // XII TMI 1 -> MASYKUR



                15 => 29, // XII TKR 1 -> ISRU



                16 => 37, // XII TKR 2 -> HARYONO



                23 => 1,  // XII TSM 1 -> DWI ASTANTO



                24 => 34, // XII TSM 2 -> ARIF NUR



                25 => 20, // XII TSM 3 -> M EKO



                3  => 8,  // XII RPL 1 -> MARIANTO



                30 => 19, // XII FM 1  -> WINARSIH (MTK)



                31 => 16, // XII FM 2  -> ESTI



                36 => 28, // [BENAR] XII KL 1 -> NUR'AINI (B. JAWA)



                39 => 50, // XII AN 1  -> WITTY (INGGRIS)



            ],







            // === JAM 3 (08.50 - 09.30) ===



            '3-3' => [



                8  => 5,  



                15 => 29, 



                16 => 18, 



                23 => 30, // XII TSM 1 -> SOLIKIN



                24 => 34, 



                25 => 20, 



                3  => 8,  



                30 => 19, // XII FM 1 -> WINARSIH



                31 => 16, 



                36 => 58, // XII KL 1 -> JEPANG



                39 => 30  // XII AN 1 -> SOLIKIN



            ],







            // === JAM 4 (09.30 - 10.10) ===



            '4-4' => [



                8  => 5,  



                15 => 29, 



                16 => 18, 



                23 => 30, 



                24 => 34, 



                25 => 20, 



                3  => 8,  



                30 => 19, // XII FM 1 -> WINARSIH



                31 => 16, 



                36 => 47, // XII KL 1 -> INDAH WANING



                39 => 28  // [BENAR] XII AN 1 -> NUR'AINI (B. JAWA)



            ],







            // === JAM 5 (10.30 - 11.10) ===



            '5-5' => [



                8  => 5,  



                15 => 29, 



                16 => 18, 



                23 => 35, // XII TSM 1 -> ANDIKA



                24 => 38, 



                25 => 20, 



                3  => 8,  



                30 => 18, // XII FM 1 -> AGUNG YUWANA (PKK)



                31 => 16, 



                36 => 47, 



                39 => 28, // [BENAR] XII AN 1 -> NUR'AINI (B. JAWA)



            ],







            // === JAM 6 (11.10 - 11.50) ===



            '6-6' => [



                8  => 5,  



                15 => 23, 



                16 => 27, 



                23 => 35, 



                24 => 38, 



                25 => 20, 



                3  => 8,  



                30 => 18, // XII FM 1 -> AGUNG YUWANA



                31 => 16, 



                36 => 30, 



                39 => 4   // XII AN 1 -> ELYA



            ],







            // === JAM 7 (12.35 - 13.15) ===



            '7-7' => [



                8  => 5, 



                15 => 23, 



                16 => 27, 



                23 => 58, // XII TSM 1 -> B. JEPANG



                24 => 38, 



                25 => 20, 



                3  => 8,  



                30 => 30, // [REVISI] XII FM 1 -> SOLIKIN (B. ARAB) - SEBELUMNYA SALAH 28



                31 => 16, 



                36 => 49, // XII KL 1 -> SUSANTI



                39 => 22  // XII AN 1 -> FITRIANI



            ],







            // === JAM 8 (13.15 - 13.55) ===



            '8-8' => [



                8  => 5, 



                15 => 23, 



                16 => 43, 



                23 => 58, 



                24 => 38, 



                25 => 20, 



                3  => 8,  



                30 => 14, // XII FM 1 -> SHIROT AMIN (PAI)



                31 => 16, 



                36 => 49, 



                39 => 14  // XII AN 1 -> SHIROT AMIN



            ],







            // === JAM 9 - 10 (13.55 - 15.10) ===



            '9-10' => [



                8  => 5, 



                15 => 23, 



                16 => 43, 



                23 => 4,  // [REVISI] XII TSM 1 -> ELYA (PKK) - SEBELUMNYA SALAH 28



                24 => 38, 



                25 => 20, 



                3  => 8,  



                30 => 14, // XII FM 1 -> SHIROT AMIN



                31 => 16, 



                36 => 44, // XII KL 1 -> FITA (BK)



                39 => 14  // XII AN 1 -> SHIROT AMIN



            ],



        ];

        // 3. EKSEKUSI OTOMATIS
        foreach ($polaJadwal as $rangeJam => $dataKelas) {
            [$start, $end] = explode('-', $rangeJam);

            for ($jam = $start; $jam <= $end; $jam++) {
                // Hitung Waktu Otomatis
                $waktu = $this->getWaktu($jam);

                foreach ($dataKelas as $kelasId => $guruId) {
                    // Ambil Mapel Otomatis dari Tabel Guru
                    $guru = DB::table('gurus')->where('id', $guruId)->first();
                    $namaMapel = $guru ? $guru->mapel : '-';

                    DB::table('jadwal_pelajaran')->insert([
                        'hari'        => 'Selasa',
                        'jam_ke'      => $jam,
                        'kelas_id'    => $kelasId,
                        'guru_id'     => $guruId,
                        'mapel'       => $namaMapel,        // <-- Mapel Otomatis
                        'jam_mulai'   => $waktu['mulai'],   // <-- Waktu Otomatis
                        'jam_selesai' => $waktu['selesai'], // <-- Waktu Otomatis
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }
        }
    }

    // RUMUS WAKTU (45 Menit/JP + Istirahat)
    private function getWaktu($jamKe) {
        $jamMulai = Carbon::createFromTime(7, 0, 0); 
        $durasi = 45; 
        
        $jamMulai->addMinutes(($jamKe - 1) * $durasi);

        // Tambah Istirahat
        if ($jamKe > 4) $jamMulai->addMinutes(15); // Istirahat 1
        if ($jamKe > 8) $jamMulai->addMinutes(20); // Istirahat 2

        $jamSelesai = $jamMulai->copy()->addMinutes($durasi);

        return [
            'mulai'   => $jamMulai->format('H:i:s'),
            'selesai' => $jamSelesai->format('H:i:s')
        ];
    }
}