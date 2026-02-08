<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JadwalRabuSeeder extends Seeder
{
    public function run()
    {
        // 1. BERSIHKAN DATA HARI RABU
        DB::table('jadwal_pelajaran')->where('hari', 'Rabu')->delete();

        $polaJadwal = [



            



            // === JAM 1 - 2 (07.30 - 08.50) ===



            '1-2' => [



                8  => 24, // XII TMI 1 -> YULIANTO (Tim: 5/24)



                15 => 29, // XII TKR 1 -> ISRU (Tim: 29/41)



                16 => 28, // XII TKR 2 -> NUR AINI



                23 => 21, // XII TSM 1 -> DEA NOVIANA



                24 => 20, // XII TSM 2 -> M. EKO (Tim: 20/33)



                25 => 34, // XII TSM 3 -> ARIF NUR (Tim: 34/35)



                3  => 8,  // XII RPL   -> MARIANTO



                30 => 56, // XII FM 1  -> JIHAN



                31 => 16, // [FIX] XII FM 2  -> ESTI (Sesuai Koreksi: Jam 1-3) ✅



                36 => 13, // XII KL 1  -> NUR ROCHMAN



                39 => 36, // [FIX] XII AN 1  -> BURHANUDIN (Sesuai Koreksi) ✅



            ],







            // === JAM 3 (08.50 - 09.30) ===



            '3-3' => [



                8 => 24, 15 => 29, 



                16 => 30, // XII TKR 2 -> SOLIKIN



                23 => 21, 24 => 20, 25 => 34, 3 => 8, 



                30 => 50, // XII FM 1 -> WITTY



                31 => 16, // [FIX] XII FM 2 -> Masih ESTI ✅



                36 => 13, 



                39 => 4   // XII AN 1 -> ELYA



            ],







            // === JAM 4 (09.30 - 10.10) ===



            '4-4' => [



                8 => 24, 15 => 29, 16 => 30, 23 => 21, 24 => 20, 25 => 34, 



                3  => 36, // XII RPL -> Ganti BURHANUDIN



                30 => 50, // XII FM 1 -> WITTY



                31 => 26, // XII FM 2 -> Ganti RETNO/IKA



                36 => 13, 



                39 => 4   // XII AN 1 -> ELYA



            ],







            // === JAM 5 (10.30 - 11.10) ===



            '5-5' => [



                8 => 24, 15 => 29, 



                16 => 12, // XII TKR 2 -> AAN ERIZA



                23 => 54, // XII TSM 1 -> ANITA ARUM



                24 => 20, 25 => 34, 3 => 36, 



                30 => 50, // XII FM 1 -> WITTY



                31 => 26, // XII FM 2 -> RETNO



                36 => 3,  // XII KL 1 -> RINI



                39 => 4   // XII AN 1 -> ELYA



            ],







            // === JAM 6 - 7 (11.10 - 13.20) ===



            '6-7' => [



                8 => 24, 15 => 29, 



                16 => 12, // XII TKR 2 -> AAN ERIZA



                23 => 54, // XII TSM 1 -> ANITA ARUM



                24 => 20, 25 => 34, 3 => 36, 



                30 => 16, // [FIX] XII FM 1 -> ESTI (Sesuai Koreksi: Jam 6-7) ✅



                31 => 26, // XII FM 2 -> RETNO



                36 => 3,  // XII KL 1 -> RINI



                39 => 58  // XII AN 1 -> BAHASA JEPANG



            ],

            // NOTE: RABU PULANG JAM 7 (13.20 WIB)



        ];

        // 3. EKSEKUSI OTOMATIS
        foreach ($polaJadwal as $rangeJam => $dataKelas) {
            [$start, $end] = explode('-', $rangeJam);

            for ($jam = $start; $jam <= $end; $jam++) {
                $waktu = $this->getWaktu($jam);

                foreach ($dataKelas as $kelasId => $guruId) {
                    $guru = DB::table('gurus')->where('id', $guruId)->first();
                    $namaMapel = $guru ? $guru->mapel : '-';

                    DB::table('jadwal_pelajaran')->insert([
                        'hari'        => 'Rabu',
                        'jam_ke'      => $jam,
                        'kelas_id'    => $kelasId,
                        'guru_id'     => $guruId,
                        'mapel'       => $namaMapel,
                        'jam_mulai'   => $waktu['mulai'],
                        'jam_selesai' => $waktu['selesai'],
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }
        }
    }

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