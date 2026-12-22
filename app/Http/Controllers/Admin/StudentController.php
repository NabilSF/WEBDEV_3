<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $students = User::role('mahasiswa')
            ->whereNotNull('nim')
            ->withCount('loans')
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $query->where(function ($builder) use ($keyword): void {
                    $builder->where('name', 'like', "%{$keyword}%")
                        ->orWhere('nim', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function create(): View
    {
        return view('admin.students.form', ['student' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'nim' => strtoupper(trim((string) $request->input('nim'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Za-z0-9]+$/',
                'unique:users,nim',
            ],
        ], [
            'nim.regex' => 'NIM hanya boleh berisi huruf dan angka.',
            'nim.unique' => 'NIM tersebut sudah terdaftar.',
        ]);

        $student = User::create([
            'name' => trim($validated['name']),
            'nim' => $validated['nim'],
            'email' => strtolower($validated['nim']) . '@pending.inventra.local',
            'password' => Hash::make(Str::random(48)),
        ]);

        Role::firstOrCreate([
            'name' => 'mahasiswa',
            'guard_name' => 'web',
        ]);

        $student->assignRole('mahasiswa');

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(User $student): View
    {
        abort_unless($student->hasRole('mahasiswa'), 404);

        return view('admin.students.form', compact('student'));
    }

    public function update(Request $request, User $student): RedirectResponse
    {
        abort_unless($student->hasRole('mahasiswa'), 404);

        $request->merge([
            'nim' => strtoupper(trim((string) $request->input('nim'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('users', 'nim')->ignore($student->id),
            ],
        ], [
            'nim.regex' => 'NIM hanya boleh berisi huruf dan angka.',
            'nim.unique' => 'NIM tersebut sudah digunakan akun lain.',
        ]);

        $student->update([
            'name' => trim($validated['name']),
            'nim' => $validated['nim'],
        ]);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(User $student): RedirectResponse
    {
        abort_unless($student->hasRole('mahasiswa'), 404);

        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Akun mahasiswa berhasil dihapus. Riwayat peminjaman tetap tersimpan.');
    }
}
