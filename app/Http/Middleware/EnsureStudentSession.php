<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Melindungi halaman portal mahasiswa berbasis session (nama + NIM).
 */
class EnsureStudentSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('student.nim')) {
            return redirect()
                ->route('mahasiswa.login')
                ->with('warning', 'Silakan masuk dengan NIM Anda terlebih dahulu.');
        }

        return $next($request);
    }
}
