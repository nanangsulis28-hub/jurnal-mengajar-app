<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi kecuali ID (Solusi praktis)
    protected $guarded = ['id'];
    
    // Matikan timestamp karena tabel siswas tidak punya kolom created_at/updated_at
    public $timestamps = false; 

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Saya tambahkan relasi ke User agar fitur Reset Password Siswa nanti lancar
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}