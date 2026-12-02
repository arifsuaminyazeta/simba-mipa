<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'npm' => [
                'required',
                'string',
                'max:30',
                'regex:/^[0-9]{10}$/',
                'unique:users,nim_nip',
            ],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email:rfc',
                'max:255',
                'regex:/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i',
                'unique:users,email',
            ],
            'major' => [
                'required',
                Rule::in(['Ilmu Komputer', 'Matematika', 'Fisika', 'Kimia', 'Biologi']),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'npm.required' => 'NPM wajib diisi.',
            'npm.regex' => 'NPM harus terdiri dari 10 digit angka.',
            'npm.unique' => 'NPM sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Format email harus menggunakan domain yang valid (contoh: nama@domain.com).',
            'email.unique' => 'Email sudah digunakan.',
            'major.required' => 'Program studi wajib dipilih.',
            'major.in' => 'Program studi tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'nim_nip' => $data['npm'],
            'email' => $data['email'],
            'major' => $data['major'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => 'mahasiswa',
            'academic_status' => 'aktif',
            'is_awardee' => false,
            'is_active' => true,
        ]);

        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard.mahasiswa');
    }
}