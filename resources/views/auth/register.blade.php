@extends('layouts.guest')

@section('title', 'Registrasi SIMBA-MIPA')

@section('content')
<div class="w-full min-h-[650px] px-4 py-12 bg-blue-50 flex items-center justify-center">
    <div class="w-full max-w-md p-7 bg-white border border-slate-200 rounded-xl shadow-lg">
        <div class="text-center mb-6">
            <div class="mx-auto mb-4 w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-700">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 0v6m3-3h-6"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-slate-800">Buat Akun</h2>
            <p class="text-xs text-slate-500 mt-2">Daftarkan akun mahasiswa SIMBA-MIPA</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-100 rounded text-xs text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded outline-none focus:border-blue-600">
            </div>

            <div class="mb-4">
                <label for="npm" class="block text-xs font-semibold text-slate-700 mb-2">NPM</label>
                <input id="npm" type="text" name="npm" value="{{ old('npm') }}" required
                    class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded outline-none focus:border-blue-600">
            </div>

            <div class="mb-4">
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-2">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded outline-none focus:border-blue-600">
            </div>

            <div class="mb-4">
                <label for="major" class="block text-xs font-semibold text-slate-700 mb-2">Program Studi</label>
                <select id="major" name="major" required class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded bg-white outline-none focus:border-blue-600">
                    <option value="">Pilih Program Studi</option>
                    @foreach (['Ilmu Komputer', 'Matematika', 'Fisika', 'Kimia', 'Biologi'] as $major)
                        <option value="{{ $major }}" {{ old('major') == $major ? 'selected' : '' }}>{{ $major }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-2">Password</label>
                <div class="relative">
                    <input id="password" type="password" name="password" minlength="8" required style="padding-right: 40px;"
                        class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded outline-none focus:border-blue-600">
                    <button type="button" data-toggle-password="password" aria-label="Tampilkan atau sembunyikan password" style="right: 12px;"
                        class="absolute inset-y-0 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="icon-eye w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg class="icon-eye-off w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                    </button>
                </div>
                <p class="mt-1 text-[11px] text-slate-500">Password minimal 8 karakter.</p>
            </div>

            <div class="mb-5">
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-2">Konfirmasi Password</label>
                <div class="relative">
                    <input id="password_confirmation" type="password" name="password_confirmation" required style="padding-right: 40px;"
                        class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded outline-none focus:border-blue-600">
                    <button type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan atau sembunyikan konfirmasi password" style="right: 12px;"
                        class="absolute inset-y-0 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="icon-eye w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg class="icon-eye-off w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                    </button>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded p-3 mb-5">
                <p class="text-xs text-blue-700 leading-relaxed">
                    Registrasi khusus mahasiswa FMIPA. Akun dosen dan admin dikelola oleh administrator sistem.
                </p>
            </div>

            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold py-3 rounded transition">
                DAFTAR
            </button>
        </form>

        <div class="text-center mt-5">
            <p class="text-xs text-slate-500">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="text-blue-700 font-semibold">Masuk</a>
            </p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.getAttribute('data-toggle-password'));
                if (!input) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';

                btn.querySelector('.icon-eye')?.classList.toggle('hidden', isPassword);
                btn.querySelector('.icon-eye-off')?.classList.toggle('hidden', !isPassword);
            });
        });
    });
</script>
@endsection