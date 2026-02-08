<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JadwalJumatSeeder extends Seeder
{
    public function run()
    {
        DB::table('jadwal_pelajaran')->where('hari', 'Jumat')->delete();

        // 2. DATA JADWAL JUMAT
        // == ISI DATA JUMAT DI SINI ==

        $polaJadwal = [



            



            // === JAM 2 - 3 (08.10 - 09.30) ===



            '2-3' => [



                8  => 24, // XII TMI 1 -> YULIANTO (Tim: 24/40)



                15 => 41, // XII TKR 1 -> ANWAR MUBAROK (Tim: 41/54)



                16 => 45, // XII TKR 2 -> DETA NUR ARYANA



                23 => 25, // XII TSM 1 -> SRI WAHYUDI (BK)



                24 => 34, // XII TSM 2 -> ARIF NUR (Tim: 34/35)



                25 => 38, // XII TSM 3 -> DODY (Tim: 38/42)



                3  => 55, // XII RPL   -> OKTAVIAN



                30 => 14, // XII FM 1  -> SHIROT AMIN



                31 => 16, // XII FM 2  -> ESTI (Tim: 16/51)



                36 => 4,  // XII KL 1  -> ELYA



                39 => 50, // XII AN 1  -> WITTY



            ],







            // === JAM 4 (09.30 - 10.10) ===



            '4-4' => [



                8  => 24, 15 => 41, 16 => 45, 



                23 => 49, // XII TSM 1 -> SUSANTI (Ganti Guru)



                24 => 34, 25 => 38, 3 => 55, 



                30 => 14, 31 => 16, 36 => 4, 39 => 50



            ],







            // === JAM 5 (10.30 - 11.00) ===



            // (Perubahan: FM1, KL, AN Ganti Guru)



            '5-5' => [



                8  => 24, 15 => 41, 



                16 => 45, // XII TKR 2 -> Masih P. Deta



                23 => 49, 24 => 34, 25 => 38, 3 => 55, 



                30 => 50, // XII FM 1 -> WITTY



                31 => 16, 



                36 => 3,  // XII KL 1 -> RINI



                39 => 14, // XII AN 1 -> SHIROT



            ],







            // === JAM 6 - 7 (11.00 - 13.20) ===



            // (Perubahan: TKR 2 Ganti Bahasa Jepang)



            '6-7' => [



                8  => 24, 15 => 41, 



                16 => 58, // XII TKR 2 -> BAHASA JEPANG



                23 => 49, 24 => 34, 25 => 38, 3 => 55, 



                30 => 50, 31 => 16, 



                36 => 3,  // XII KL 1 -> RINI



                39 => 14, // XII AN 1 -> SHIROT



            ],


            // NOTE: JUMAT PULANG JAM 7



        ];

        foreach ($polaJadwal as $rangeJam => $dataKelas) {
            [$start, $end] = explode('-', $rangeJam);

            for ($jam = $start; $jam <= $end; $jam++) {
                $waktu = $this->getWaktu($jam);

                foreach ($dataKelas as $kelasId => $guruId) {
                    // AMBIL MAPEL
                    $guru = DB::table('gurus')->where('id', $guruId)->first();
                    $namaMapel = $guru ? $guru->mapel : '-';

                    DB::table('jadwal_pelajaran')->insert([
                        'hari'        => 'Jumat',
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

    // RUMUS WAKTU KHUSUS JUMAT
    private function getWaktu($jamKe) {
        $jamMulai = Carbon::createFromTime(7, 0, 0); // Mulai jam 07:00
        $durasi = 40; // BIASANYA JUMAT 40 MENIT (Ubah angka ini jika tetap 45)
        
        $jamMulai->addMinutes(($jamKe - 1) * $durasi);
        
        // Istirahat Jumat biasanya setelah jam ke-4 atau ke-5 (Sesuaikan)
        if ($jamKe > 4) $jamMulai->addMinutes(15); 

        $jamSelesai = $jamMulai->copy()->addMinutes($durasi);
        return ['mulai' => $jamMulai->format('H:i:s'), 'selesai' => $jamSelesai->format('H:i:s')];
    }
}