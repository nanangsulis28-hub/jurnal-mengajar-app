<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JadwalSeninSeeder extends Seeder
{
    public function run()
    {
        // 1. BERSIHKAN DATA HARI SENIN
        DB::table('jadwal_pelajaran')->where('hari', 'Senin')->delete();

        // 2. DATA JADWAL HARI SENIN (KHUSUS KELAS XII)
        $polaJadwal = [







            // === JAM 1 - 2 ===



            '1-2' => [



                8  => 5,



                15 => 23,



                16 => 19,



                23 => 13,



                24 => 20,



                25 => 34,



                3  => 8,



                30 => 21,



                31 => 16,



                36 => 28,



                39 => 50,



            ],







            // === JAM 3 ===



            '3-3' => [



                8 => 5, 15 => 23, 16 => 19, 23 => 13, 24 => 20,



                25 => 34, 3 => 8, 30 => 21, 31 => 16,



                36 => 58, 39 => 50,



            ],







            // === JAM 4 ===



            '4-4' => [



                8 => 5, 15 => 23, 16 => 19, 23 => 13, 24 => 20,



                25 => 34, 3 => 8, 30 => 21, 31 => 16,



                36 => 58, 39 => 28,



            ],







            // === JAM 5 ===



            '5-5' => [



                8 => 5, 15 => 23,



                16 => 18,



                23 => 43,



                24 => 20, 25 => 34, 3 => 8,



                30 => 14, // FM 1 -> SHIROT AMIN



                31 => 16,



                36 => 50,



                39 => 28,



            ],







            // === JAM 6 ===



            '6-6' => [



                8 => 5, 15 => 23,



                16 => 18,



                23 => 43,



                24 => 20, 25 => 34, 3 => 8,



                30 => 14, // FM 1 -> SHIROT AMIN



                31 => 16,



                36 => 50,



                39 => 1,



            ],







            // === JAM 7 (FM 1 KHUSUS) ===



            '7-7' => [



                8 => 5, 15 => 23,



                16 => 18,



                23 => 43,



                24 => 20, 25 => 34, 3 => 8,



                30 => 7,  // ✅ FM 1 JAM 7 (MUH ABDUH)



                31 => 16,



                36 => 50,



                39 => 1,



            ],







            // === JAM 8 - 10 ===



            '8-10' => [



                8 => 5, 15 => 23,



                16 => 12,



                23 => 4,



                24 => 20, 25 => 34, 3 => 8,



                30 => 18,



                31 => 16,



                36 => 50,



                39 => 49,



            ],



        ];

        // 3. EKSEKUSI LOOPING
        foreach ($polaJadwal as $rangeJam => $dataKelas) {
            [$start, $end] = explode('-', $rangeJam);

            for ($jam = $start; $jam <= $end; $jam++) {
                
                // A. HITUNG WAKTU OTOMATIS
                $waktu = $this->getWaktu($jam);

                foreach ($dataKelas as $kelasId => $guruId) {
                    
                    // B. AMBIL MAPEL OTOMATIS DARI TABEL GURU
                    $guru = DB::table('gurus')->where('id', $guruId)->first();
                    $namaMapel = $guru ? $guru->mapel : 'Mapel Umum'; // Default jika data guru tidak lengkap

                    DB::table('jadwal_pelajaran')->insert([
                        'hari'        => 'Senin',
                        'jam_ke'      => $jam,
                        'kelas_id'    => $kelasId,
                        'guru_id'     => $guruId,
                        'mapel'       => $namaMapel,        // <-- Mapel terisi otomatis
                        'jam_mulai'   => $waktu['mulai'],   // <-- Waktu terisi otomatis
                        'jam_selesai' => $waktu['selesai'], // <-- Waktu terisi otomatis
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

        // Istirahat
        if ($jamKe > 4) $jamMulai->addMinutes(15);
        if ($jamKe > 8) $jamMulai->addMinutes(20);

        $jamSelesai = $jamMulai->copy()->addMinutes($durasi);

        return [
            'mulai'   => $jamMulai->format('H:i:s'),
            'selesai' => $jamSelesai->format('H:i:s')
        ];
    }
}