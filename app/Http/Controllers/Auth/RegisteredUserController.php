<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Guru; // ✅ Pastikan Model Guru di-import
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. VALIDASI DATA INPUT
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            
            // ✅ VALIDASI TOKEN SEKOLAH (PENGAMAN)
            // Mengecek apakah kode yang diinput sama dengan yang ada di file .env
            'token_sekolah' => ['required', function ($attribute, $value, $fail) {
                if ($value !== env('REGISTRATION_TOKEN')) {
                    $fail('Kode Token Sekolah SALAH! Silakan minta kode yang benar kepada Admin.');
                }
            }],
        ]);

        // 2. BUAT USER BARU (LOGIN)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            
            // Pastikan kolom di database Bapak namanya 'role' atau 'role_id'
            // Jika pakai angka (1=admin, 2=guru), ganti jadi: 'role_id' => 2,
            'role' => 'guru', 
        ]);

        // 3. BUAT DATA GURU (PROFIL)
        // Ini otomatis dibuat agar tidak error saat buka dashboard/jadwal
        Guru::create([
            'user_id'   => $user->id,
            'nama'      => $user->name,
            'nip'       => null, // Nanti dilengkapi di edit profil
            'kode_guru' => strtoupper(substr($user->name, 0, 3)) . rand(100, 999), // Generate Kode Unik (misal: BUD123)
            'mapel'     => 'Mapel Umum', // Default
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard'));
    }
}