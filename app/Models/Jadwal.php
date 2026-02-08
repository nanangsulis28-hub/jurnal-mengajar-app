<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    // Sambungkan ke tabel yang benar
    protected $table = 'jadwal_pelajaran';
    protected $guarded = ['id'];

    // ==========================================
    // 1. RELASI UTAMA (YANG DIPAKAI DI JADWAL BARU)
    // ==========================================
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // ==========================================
    // 2. RELASI CADANGAN (BIAR KODINGAN LAMA GAK ERROR)
    // ==========================================
    public function dataGuru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function dataKelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}