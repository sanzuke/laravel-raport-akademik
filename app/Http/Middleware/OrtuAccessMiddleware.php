<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class OrtuAccessMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // hanya berlaku untuk role ortu
        if ($user->hasRole('ortu')) {
            $studentId = $request->route('student');
            if ($user->student_id != $studentId) {
                abort(403, 'Anda tidak diizinkan melihat raport siswa lain.');
            }
        }

        return $next($request);
    }
}
