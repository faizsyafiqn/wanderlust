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
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        if (!Auth::check()) {
            abort(403, 'Akses ditolak. Anda bukan ' . $peran . '.');
        }

        $userRole = strtolower(trim((string) ($request->user()?->role ?? '')));
        $expectedRole = strtolower(trim($peran));

        $matches = $expectedRole === 'pemilik'
            ? in_array($userRole, ['pemilik', 'ptw'], true)
            : $userRole === $expectedRole;

        if (!$matches) {
            abort(403, 'Akses ditolak. Anda bukan ' . $peran . '.');
        }

        return $next($request);
    }
}