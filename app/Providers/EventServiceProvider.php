<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

// === IMPORT PENTING (JANGAN DIHAPUS) ===
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout; // <--- Sensor Logout
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        // ==========================================
        // 1. SENSOR SAAT LOGIN (MASUK)
        // ==========================================
        Event::listen(Login::class, function ($event) {
            if (Auth::check()) {
                $jam = now()->format('H:i'); // Ambil jam saat ini
                
                ActivityLog::create([
                    'user_id'    => $event->user->id,
                    'activity'   => "✅ Login Masuk Sistem (Jam $jam WIB)", // Ada jamnya
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }
        });

        // ==========================================
        // 2. SENSOR SAAT LOGOUT (KELUAR)
        // ==========================================
        Event::listen(Logout::class, function ($event) {
            if ($event->user) {
                $jam = now()->format('H:i'); // Ambil jam saat ini
                
                ActivityLog::create([
                    'user_id'    => $event->user->id,
                    'activity'   => "👋 Logout Keluar Sistem (Jam $jam WIB)", // Ada jamnya
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            }
        });
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}