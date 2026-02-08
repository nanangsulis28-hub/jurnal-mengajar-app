<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;
    
    // Nama tabel di database
    protected $table = 'gurus';
    
    // Guarded kosong agar bisa update data dengan mudah
    protected $guarded = [];

    // --- SOLUSI ERROR "Unknown column updated_at" ---
    // Baris ini memberitahu Laravel: "Jangan isi kolom waktu otomatis di tabel ini"
    public $timestamps = false; 
    // ------------------------------------------------

    // 1. Relasi ke User (Akun Login)
    // Digunakan untuk mengecek status akun (Aktif/Belum)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // 2. Relasi ke Jadwal
    // PENTING: Digunakan untuk menghitung statistik "Beban Mengajar" di Data Guru
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'guru_id');
    }

    // 3. Relasi ke Jurnal (Kegiatan Mengajar)
    // Opsional: Jika nanti Bapak mau menampilkan total jurnal yang sudah diisi guru tersebut
    public function kegiatanMengajar()
    {
        return $this->hasManyThrough(KegiatanMengajar::class, Jadwal::class, 'guru_id', 'jadwal_id');
    }
}