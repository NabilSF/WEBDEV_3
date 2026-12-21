<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\MahasiswaLoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(Request $request): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->hasRole('mahasiswa')) {
            return redirect()->route('mahasiswa.dashboard');
        }

        return view('mahasiswa.login');
    }

    public function authenticate(MahasiswaLoginRequest $request): RedirectResponse
    {
        $nim = strtoupper((string) $request->validated('nim'));
        $student = User::role('mahasiswa')->where('nim', $nim)->first();

        if ($student === null) {
            return back()
                ->withErrors(['nim' => 'NIM belum terdaftar. Silakan hubungi admin laboratorium.'])
                ->onlyInput('nama', 'nim');
        }

        if (mb_strtolower(trim($student->name)) !== mb_strtolower(trim((string) $request->validated('nama')))) {
            return back()
                ->withErrors(['nama' => 'Nama dan NIM tidak cocok dengan akun mahasiswa yang terdaftar.'])
                ->onlyInput('nama', 'nim');
        }

        Auth::login($student);
        $request->session()->regenerate();
        $request->session()->put('student', [
            'nama' => $student->name,
            'nim' => $student->nim,
        ]);

        return redirect()->route('mahasiswa.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('mahasiswa.login')
            ->with('success', 'Anda sudah keluar dari dashboard mahasiswa.');
    }
}
