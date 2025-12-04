<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $roleName)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Mapping nama role → role_id
        $roleMap = [
            'admin'   => 1,
            'perawat' => 2,
        ];

        // Pastikan nama role valid
        if (!isset($roleMap[$roleName])) {
            return abort(403, 'Role tidak dikenali.');
        }

        // Cek apakah user punya role yang benar
        if (Auth::user()->role_id != $roleMap[$roleName]) {
            return abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
