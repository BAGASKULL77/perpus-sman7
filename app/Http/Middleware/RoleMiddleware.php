<?php
// app/Http/Middleware/RoleMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): mixed
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== $role) {
            // Redirect ke portal yang sesuai
            if (Auth::user()->role === 'siswa') {
                return redirect()->route('siswa.portal.dashboard')
                    ->with('error', 'Akses ditolak. Anda dialihkan ke portal siswa.');
            }
            return redirect()->route('dashboard')
                ->with('error', 'Akses ditolak.');
        }

        return $next($request);
    }
}