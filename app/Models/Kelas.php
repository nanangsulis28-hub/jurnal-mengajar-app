<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    // Hati-hati, nama tabel Bapak 'kelas' (bukan classes)
    protected $table = 'kelas'; 
    protected $guarded = ['id'];

    // Relasi: Satu kelas punya banyak Siswa
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }
}