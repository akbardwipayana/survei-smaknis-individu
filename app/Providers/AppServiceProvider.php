<?php

namespace App\Providers;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(Login::class, function (Login $event) {
            $user = $event->user;

            ActivityLog::create([
                'user_id' => $user->id,
                'user_name' => $user->nama ?? 'Pengguna',
                'user_role' => $user->role,
                'action' => 'login',
                'module' => 'Autentikasi',
                'description' => ($user->nama ?? 'Pengguna')
                    . ' berhasil login ke sistem.',
                'method' => 'POST',
                'url' => 'login',
                'ip_address' => request()->ip(),
                'user_agent' => substr(
                    (string) request()->userAgent(),
                    0,
                    1000
                ),
            ]);
        });

        Event::listen(Logout::class, function (Logout $event) {
            $user = $event->user;

            if (!$user) {
                return;
            }

            ActivityLog::create([
                'user_id' => $user->id,
                'user_name' => $user->nama ?? 'Pengguna',
                'user_role' => $user->role,
                'action' => 'logout',
                'module' => 'Autentikasi',
                'description' => ($user->nama ?? 'Pengguna')
                    . ' telah logout dari sistem.',
                'method' => 'POST',
                'url' => 'logout',
                'ip_address' => request()->ip(),
                'user_agent' => substr(
                    (string) request()->userAgent(),
                    0,
                    1000
                ),
            ]);
        });
    }
}