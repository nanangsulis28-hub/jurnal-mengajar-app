<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Guru;

class UpdateUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. UPDATE ADMIN (ID 1)
        // Password: 110308
        $admin = User::find(1);
        if ($admin) {
            $admin->update([
                'email' => 'admin@gmail.com',
                'password' => Hash::make('110308'),
            ]);
            $this->command->info('✅ Admin Updated: Pass 110308');
        }

        // 2. UPDATE SEMUA GURU
        // Email: nama + kode + @gmail.com
        // Password: 12345678
        $gurus = Guru::all();
        
        foreach ($gurus as $guru) {
            if ($guru->user) {
                // Format email: nama + id_guru + @gmail.com
                // Contoh: dwiastanto1@gmail.com
                $cleanName = Str::slug($guru->nama, ''); // Hapus spasi & titik
                $newEmail = $cleanName . $guru->id . '@gmail.com';

                $guru->user->update([
                    'email' => $newEmail,
                    'password' => Hash::make('12345678'), // Password Guru 1-8
                ]);
                
                // Update NIP di tabel guru juga biar rapi (sesuai kode/ID)
                $guru->update(['nip' => $guru->id]); 
            }
        }

        $this->command->info('✅ Sukses! ' . $gurus->count() . ' Guru telah diupdate password & emailnya.');
    }
}