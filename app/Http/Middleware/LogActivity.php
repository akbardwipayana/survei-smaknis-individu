<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $user = $request->user();

        if (!$user) {
            return $response;
        }

        // Catat hanya aktivitas yang mengubah data.
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $response;
        }

        // Login dan logout dicatat melalui event Laravel.
        $path = trim($request->path(), '/');

        if (in_array($path, ['login', 'logout'])) {
            return $response;
        }

        // Hindari log aktivitas yang sedang dibuka.
        if (str_starts_with($path, 'admin/activity-logs')) {
            return $response;
        }

        // Jangan catat request yang gagal.
        if ($response->getStatusCode() >= 400) {
            return $response;
        }

        $method = $request->method();

        $action = match ($method) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => 'other',
        };

        $routeName = $request->route()?->getName();

        $module = $this->getModule($path);

        $actionLabel = match ($action) {
            'create' => 'menambahkan data',
            'update' => 'memperbarui data',
            'delete' => 'menghapus data',
            default => 'melakukan aktivitas',
        };

        ActivityLog::create([
            'user_id' => $user->id,
            'user_name' => $user->nama ?? 'Pengguna',
            'user_role' => $user->role,
            'action' => $action,
            'module' => $module,
            'description' => ucfirst($user->nama ?? 'Pengguna')
                . ' ' . $actionLabel . ' pada modul ' . $module . '.',
            'method' => $method,
            'url' => $request->path(),
            'ip_address' => $request->ip(),
            'user_agent' => substr(
                (string) $request->userAgent(),
                0,
                1000
            ),
            'properties' => [
                'route_name' => $routeName,
            ],
        ]);

        return $response;
    }

    private function getModule(string $path): string
    {
        return match (true) {
            str_contains($path, 'users') => 'Manajemen Pengguna',
            str_contains($path, 'surveys') => 'Manajemen Survei',
            str_contains($path, 'questions') => 'Manajemen Soal',
            str_contains($path, 'options') => 'Opsi Jawaban',
            str_contains($path, 'profile') => 'Profil',
            str_contains($path, 'reports') => 'Laporan',
            str_contains($path, 'respondents') => 'Responden',
            default => 'Sistem',
        };
    }
}