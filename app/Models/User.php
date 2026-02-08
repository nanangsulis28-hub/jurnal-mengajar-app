<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// === PANGGIL MODEL CCTV (PENTING) ===
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id', // Pastikan ini ada jika pakai role
        'avatar',  // <--- TAMBAHAN UNTUK FOTO PROFIL
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Laravel 10 pakai 'hashed', kalau error ganti jadi 'string'
    ];

    // ==========================================
    // 1. SENSOR CANGGIH (LOG PERUBAHAN DATA)
    // ==========================================
    protected static function boot()
    {
        parent::boot();

        // Sensor: Saat data user DI-UPDATE
        static::updated(function ($user) {
            // Pastikan ada user yang login (yang melakukan edit)
            if (Auth::check()) {
                
                // A. CEK JIKA GANTI PASSWORD
                if ($user->wasChanged('password')) {
                    ActivityLog::create([
                        'user_id'    => Auth::id(), // Siapa yang ngedit
                        'activity'   => '🔒 UPDATE KEAMANAN: Password Telah Diubah', // Pesan CCTV
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ]);
                }

                // B. CEK JIKA GANTI EMAIL
                if ($user->wasChanged('email')) {
                    ActivityLog::create([
                        'user_id'    => Auth::id(),
                        'activity'   => '✏️ UPDATE PROFIL: Mengubah Email Menjadi ' . $user->email,
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ]);
                }

                // C. CEK JIKA GANTI FOTO / AVATAR
                if ($user->wasChanged('avatar')) {
                    ActivityLog::create([
                        'user_id'    => Auth::id(),
                        'activity'   => '📸 UPDATE PROFIL: Mengganti Foto Profil',
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ]);
                }
            }
        });
    }

    // ==========================================
    // 2. RELASI KE DATA GURU
    // ==========================================
    public function guru()
    {
        return $this->hasOne(Guru::class, 'user_id');
    }
}