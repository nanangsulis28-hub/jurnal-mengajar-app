<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanMengajar extends Model
{
    use HasFactory;
    
    protected $table = 'kegiatan_mengajar';
    
    // Gunakan ini biar aman semua input masuk
    protected $guarded = []; 

    // HAPUS ATAU KOMENTARI BARIS DI BAWAH INI
    // public $timestamps = false; 

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }

    public function presensi()
    {
        return $this->hasOne(Presensi::class, 'kegiatan_id');
    }
}