<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JadwalKamisSeeder extends Seeder
{
    public function run()
    {
        // 1. BERSIHKAN DATA
        DB::table('jadwal_pelajaran')->where('hari', 'Kamis')->delete();

        // 2. DATA JADWAL KAMIS (SILAKAN ISI DI SINI)
        $polaJadwal = [



            



            // === JAM 1 - 2 (07.30 - 08.50) ===



            '1-2' => [



                8  => 5,  // XII TMI 1 -> MASYKUR (Tim: 5/40)



                15 => 23, // XII TKR 1 -> WAHID (Tim: 23/29)



                16 => 19, // XII TKR 2 -> WINARSIH (Matematika)



                23 => 13, // XII TSM 1 -> NUR ROCHMAN



                24 => 20, // XII TSM 2 -> M. EKO (Tim: 20/33)



                25 => 34, // XII TSM 3 -> ARIF NUR (Tim: 34/35)



                3  => 8,  // [FIX] XII RPL 1 -> MARIANTO (Jam 1-2) ✅



                30 => 21, // XII FM 1  -> DEA NOVIANA



                31 => 16, // XII FM 2  -> ESTI (Full Day)



                36 => 28, // XII KL 1  -> NUR AINI



                39 => 50, // XII AN 1  -> WITTY



            ],







            // === JAM 3 - 4 (08.50 - 10.10) ===



            '3-4' => [



                8  => 5, 15 => 23, 16 => 19, 



                23 => 13, 24 => 20, 25 => 34, 



                3  => 8,  // [FIX] XII RPL 1 -> MARIANTO (Jam 3-4 Terakhir) ✅



                30 => 21, 31 => 16, 



                36 => 58, // XII KL 1 -> B. JEPANG



                39 => 28  // XII AN 1 -> NUR AINI



            ],







            // === JAM 5 (10.30 - 11.10) ===



            '5-5' => [



                8  => 5, 15 => 23, 



                16 => 18, // XII TKR 2 -> AGUNG YUWANA



                23 => 43, // XII TSM 1 -> JULVITA



                24 => 20, 25 => 34, 



                3  => 36, // [GANTI] XII RPL 1 -> BURHANUDIN (Mulai Jam 5) ✅



                30 => 14, // XII FM 1 -> SHIROT AMIN



                31 => 16, 



                36 => 50, // XII KL 1 -> WITTY



                39 => 28  // XII AN 1 -> NUR AINI



            ],







            // === JAM 6 (11.10 - 11.50) ===



            '6-6' => [



                8  => 5, 15 => 23, 16 => 18, 



                23 => 43, 24 => 20, 25 => 34, 



                3  => 36, // [FIX] XII RPL 1 -> BURHANUDIN ✅



                30 => 14, 31 => 16, 36 => 50, 



                39 => 1   // XII AN 1 -> DWI ASTANTO



            ],







            // === JAM 7 (12.35 - 13.15) ===



            '7-7' => [



                8  => 5, 15 => 23, 16 => 18, 



                23 => 43, 24 => 20, 25 => 34, 



                3  => 36, // [FIX] XII RPL 1 -> BURHANUDIN ✅



                30 => 14, 31 => 16, 36 => 50, 



                39 => 1   // XII AN 1 -> DWI ASTANTO



            ],







            // === JAM 8 (13.15 - 13.55) ===



            '8-8' => [



                8  => 5, 15 => 23, 



                16 => 43, // XII TKR 2 -> JULVITA



                23 => 4,  // XII TSM 1 -> ELYA



                24 => 20, 25 => 34, 



                3  => 36, // [FIX] XII RPL 1 -> BURHANUDIN ✅



                30 => 7,  // [VALID] XII FM 1 -> MUH ABDUH (IPAS/Arab)



                31 => 16, 



                36 => 30, // XII KL 1 -> SOLIKIN



                39 => 14  // XII AN 1 -> SHIROT



            ],







            // === JAM 9 - 10 (13.55 - 15.10) ===



            '9-10' => [



                8  => 5, 15 => 23, 



                16 => 43, // XII TKR 2 -> JULVITA



                23 => 4,  // XII TSM 1 -> ELYA



                24 => 20, 25 => 34, 



                3  => 36, // [FIX] XII RPL 1 -> BURHANUDIN (Sampai Selesai) ✅



                30 => 1,  // XII FM 1 -> DWI ASTANTO



                31 => 16, 



                36 => 44, // XII KL 1 -> FITA PUJI (BK)



                39 => 14  // XII AN 1 -> SHIROT



            ],



        ]; 

        // 3. EKSEKUSI
        foreach ($polaJadwal as $rangeJam => $dataKelas) {
            [$start, $end] = explode('-', $rangeJam);

            for ($jam = $start; $jam <= $end; $jam++) {
                $waktu = $this->getWaktu($jam);

                foreach ($dataKelas as $kelasId => $guruId) {
                    // AMBIL MAPEL DARI TABEL GURU
                    $guru = DB::table('gurus')->where('id', $guruId)->first();
                    $namaMapel = $guru ? $guru->mapel : '-';

                    DB::table('jadwal_pelajaran')->insert([
                        'hari'        => 'Kamis',
                        'jam_ke'      => $jam,
                        'kelas_id'    => $kelasId,
                        'guru_id'     => $guruId,
                        'mapel'       => $namaMapel,        // <-- Otomatis
                        'jam_mulai'   => $waktu['mulai'],   // <-- Otomatis
                        'jam_selesai' => $waktu['selesai'], // <-- Otomatis
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }
        }
    }

    // RUMUS WAKTU
    private function getWaktu($jamKe) {
        $jamMulai = Carbon::createFromTime(7, 0, 0); 
        $durasi = 45; 
        $jamMulai->addMinutes(($jamKe - 1) * $durasi);
        
        if ($jamKe > 4) $jamMulai->addMinutes(15);
        if ($jamKe > 8) $jamMulai->addMinutes(20);

        $jamSelesai = $jamMulai->copy()->addMinutes($durasi);
        return ['mulai' => $jamMulai->format('H:i:s'), 'selesai' => $jamSelesai->format('H:i:s')];
    }
}