<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $currentRole = session('user_role', auth()->user()?->role ?? 'admin');

        if (!in_array($currentRole, $roles)) {
            $roleNames = [
                'admin' => 'Administrator Persandian Diskominfo',
                'auditor' => 'Petugas Patroli / Auditor Teknis TTIS',
                'opd' => 'Penanggung Jawab IT OPD',
                'executive' => 'Pimpinan (Kabid / Kadis)'
            ];

            $activeName = $roleNames[$currentRole] ?? $currentRole;
            $allowedList = implode(', ', array_map(fn($r) => $roleNames[$r] ?? $r, $roles));

            return redirect()->route('dashboard')->with('error', "Akses Ditolak: Halaman ini tidak dapat diakses oleh peran [{$activeName}]. Akses khusus diperuntukkan bagi: [{$allowedList}] sesuai ketentuan otorisasi TTIS Diskominfo Kab. Cirebon.");
        }

        return $next($request);
    }
}
