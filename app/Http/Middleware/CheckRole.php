<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk menggunakan akun kedinasan Anda terlebih dahulu.');
        }

        $currentRole = Auth::user()->role;

        if (!in_array($currentRole, $roles, true)) {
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
