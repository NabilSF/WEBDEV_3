<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function login(): View|RedirectResponse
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
            'nim' => ['required', 'string', 'max:30'],
            'email' => [
                'required',
                'email',
                'max:255',
                'ends_with:@student.uns.ac.id',
                'unique:users,email',
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.ends_with' => 'Gunakan email kampus @student.uns.ac.id.',
            'email.unique' => 'Email kampus sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $name = trim($validated['name']);
        $nim = strtoupper(trim($validated['nim']));
        $email = strtolower($validated['email']);

        $student = DB::transaction(function () use ($name, $nim, $email, $validated) {
            $existing = User::where('nim', $nim)->first();

            if ($existing) {
                $isPending = str_ends_with(
                    strtolower($existing->email),
                    '@pending.inventra.local'
                ) || str_ends_with(
                    strtolower($existing->email),
                    '@mahasiswa.inventra.local'
                );

                if (! $isPending ||
                    strtolower(trim($existing->name)) !== strtolower($name)) {
                    return null;
                }

                $existing->update([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make($validated['password']),
                ]);

                $student = $existing;
            } else {
                $student = User::create([
                    'name' => $name,
                    'nim' => $nim,
                    'email' => $email,
                    'password' => Hash::make($validated['password']),
                ]);
            }

            Role::firstOrCreate([
                'name' => 'mahasiswa',
                'guard_name' => 'web',
            ]);

            $student->assignRole('mahasiswa');

            return $student;
        });

        if (! $student) {
            return back()
                ->withErrors([
                    'nim' => 'NIM tidak cocok dengan data pendaftaran atau sudah memiliki akun.',
                ])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        Auth::login($student);
        $request->session()->regenerate();

        return redirect()
            ->route('mahasiswa.dashboard')
            ->with('success', 'Pendaftaran berhasil. Selamat datang di Inventra!');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => strtolower($validated['email']),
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
