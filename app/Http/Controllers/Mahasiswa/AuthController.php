<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function login(Request $request): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->hasRole('mahasiswa')) {
            return redirect()->route('mahasiswa.dashboard');
        }

        return view('mahasiswa.login');
    }

    public function register(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->hasRole('mahasiswa')) {
            return redirect()->route('mahasiswa.dashboard');
        }

        return view('mahasiswa.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:30', 'unique:users,nim'],
            'email' => [
                'required',
                'email',
                'max:255',
                'ends_with:@student.uns.ac.id',
                'unique:users,email',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nim.unique' => 'NIM sudah terdaftar.',
            'email.ends_with' => 'Gunakan email kampus @student.uns.ac.id.',
            'email.unique' => 'Email kampus sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $student = User::create([
            'name' => $validated['name'],
            'nim' => strtoupper($validated['nim']),
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
        ]);

        Role::firstOrCreate([
            'name' => 'mahasiswa',
            'guard_name' => 'web',
        ]);

        $student->assignRole('mahasiswa');

        // Setelah daftar, mahasiswa diarahkan ke halaman login (tidak langsung masuk).
        // Email kampus diisikan otomatis ke form login lewat withInput().
        return redirect()->route('mahasiswa.login')
            ->withInput(['email' => $student->email])
            ->with('success', 'Pendaftaran berhasil. Silakan masuk dengan email kampus dan password Anda.');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower($validated['email']);

        if (! Auth::attempt([
            'email' => $email,
            'password' => $validated['password'],
        ])) {
            return back()
                ->withErrors(['email' => 'Email kampus atau password salah.'])
                ->onlyInput('email');
        }

        if (! Auth::user()->hasRole('mahasiswa')) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'Akun ini bukan akun mahasiswa.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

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