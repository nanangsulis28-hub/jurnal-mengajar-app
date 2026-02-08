<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPresensi extends Model
{
    use HasFactory;
    protected $table = 'detail_presensis';
    protected $guarded = ['id'];
    
    // --- SOLUSI ERROR TIMESTAMP ---
    public $timestamps = false; // MATIKAN TIMESTAMP OTOMATIS

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}