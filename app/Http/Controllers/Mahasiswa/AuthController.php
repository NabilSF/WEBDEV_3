<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\MahasiswaLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('student.nim')) {
            return redirect()->route('mahasiswa.dashboard');
        }

        return view('mahasiswa.login');
    }

    public function authenticate(MahasiswaLoginRequest $request): RedirectResponse
    {
        $request->session()->regenerate();
        $request->session()->put('student', [
            'nama' => trim((string) $request->validated('nama')),
            'nim' => strtoupper((string) $request->validated('nim')),
        ]);

        return redirect()->route('mahasiswa.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('student');
        $request->session()->regenerateToken();

        return redirect()
            ->route('mahasiswa.login')
            ->with('success', 'Anda sudah keluar dari dashboard mahasiswa.');
    }
}
