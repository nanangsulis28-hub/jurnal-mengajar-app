<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    use HasFactory;
    
    protected $table = 'presensis';
    protected $guarded = ['id'];
    
    // --- SOLUSI ERROR TIMESTAMP ---
    public $timestamps = false; // MATIKAN TIMESTAMP OTOMATIS

    // 1. RELASI KE DETAIL (SISWA HADIR/SAKIT/DLL)
    public function detail()
    {
        return $this->hasMany(DetailPresensi::class, 'presensi_id');
    }

    // 2. RELASI PENTING (JEMBATAN KE JADWAL)
    // Ini wajib ada supaya Controller bisa panggil: ->with('kegiatan.jadwal')
    public function kegiatan()
    {
        return $this->belongsTo(KegiatanMengajar::class, 'kegiatan_id');
    }
}