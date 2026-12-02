@extends('layouts.app')

@section('title', 'Kelola Profil')

@section('content')
@php
    $isMahasiswa = $user->role === 'mahasiswa';
    $dosenPa = $isMahasiswa && $user->dosen_pa_id
        ? \App\Models\User::find($user->dosen_pa_id)
        : null;

    $accountStatusLabel = match (true) {
        $isMahasiswa && $user->academic_status === 'lulus' && ($user->is_awardee || $user->is_alumni_awardee) => 'Alumni Awardee (Lulus)',
        $isMahasiswa && $user->academic_status === 'lulus' => 'Alumni (Lulus)',
        $isMahasiswa && $user->is_alumni_awardee => 'Alumni Awardee (Masih Kuliah)',
        $isMahasiswa && $user->is_awardee => 'Awardee Aktif',
        $isMahasiswa => 'Mahasiswa Umum (' . ucfirst($user->academic_status ?: 'aktif') . ')',
        $user->role === 'dosen_pa' => 'Dosen Pembimbing Akademik',
        default => 'Administrator Fakultas',
    };
@endphp

<div class="space-y-8">
    <!-- Header (Disamakan dengan Dashboard) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Kelola Profil</h1>
            <p class="text-xs text-slate-500 mt-1">
                {{ $isMahasiswa
                    ? 'Lihat data akademik Anda dan perbarui informasi kontak, foto profil, maupun kata sandi.'
                    : 'Perbarui informasi akun, kontak aktif, foto profil, dan kata sandi Anda.' }}
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-200/80">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                {{ $accountStatusLabel }}
            </span>
        </div>
    </div>

    @if(session('status') === 'profile-updated')
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
            Profil berhasil diperbarui.
        </div>
    @elseif(session('status') === 'password-updated')
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
            Kata sandi berhasil diperbarui.
        </div>
    @endif

    <!-- Form Informasi Akun -->
    <div class="bg-white border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-xs">
        <h2 class="text-sm font-bold text-slate-800 mb-1">Informasi Akun</h2>
        <p class="text-xs text-slate-500 mb-6">
            {{ $isMahasiswa
                ? 'Data akademik bersifat read-only. Anda dapat memperbarui email, nomor HP/WhatsApp, dan foto profil.'
                : 'Pastikan email dan nomor telepon aktif untuk keperluan verifikasi dan koordinasi akademik.' }}
        </p>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PATCH')

            <div class="flex flex-col sm:flex-row sm:items-center gap-4 pb-3 border-b border-slate-100">
                @if($user->avatar)
                    <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" style="width: 64px; height: 64px;" class="rounded-2xl object-cover border border-slate-200 shrink-0">
                @else
                    <div style="width: 64px; height: 64px;" class="rounded-2xl bg-blue-600 text-white font-bold flex items-center justify-center text-lg shrink-0">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0 flex-1">
                    <label for="avatar" class="block text-xs font-semibold text-slate-700 mb-1.5">Foto Profil (JPG/PNG/WEBP, maks. 2MB)</label>
                    <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    @error('avatar')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    @if($isMahasiswa)
                        <input type="text" id="name" value="{{ $user->name }}" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-500 text-xs cursor-not-allowed">
                    @else
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500">
                    @endif
                    @error('name')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor Telepon / WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500">
                    @error('phone')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">{{ $isMahasiswa ? 'NPM & Jurusan' : 'NIP & Jurusan' }}</label>
                    <input type="text" value="{{ implode(' · ', array_filter([$user->nim_nip, $user->major])) ?: '-' }}" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-500 text-xs cursor-not-allowed">
                </div>

                @if($isMahasiswa)
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Dosen Pembimbing Akademik (PA)</label>
                        <input type="text" value="{{ $dosenPa?->name ?? 'Belum dipetakan oleh Admin' }}" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-500 text-xs cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Akun & Akademik</label>
                        <input type="text" value="{{ $accountStatusLabel }}" disabled class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-500 text-xs cursor-not-allowed">
                    </div>
                @endif
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition-colors shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

 <!-- Form Ubah Kata Sandi -->
    <div class="bg-white border border-slate-200/90 rounded-2xl p-5 sm:p-6 shadow-xs">
        <h2 class="text-sm font-bold text-slate-800 mb-1">Ubah Kata Sandi</h2>
        <p class="text-xs text-slate-500 mb-6">Gunakan kata sandi minimal 8 karakter untuk menjaga keamanan akun.</p>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                <div>
                    <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                    <div class="relative">
                        <input type="password" id="current_password" name="current_password" required style="padding-right: 40px;" class="w-full rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500">
                        <button type="button" data-toggle-password="current_password" aria-label="Tampilkan atau sembunyikan kata sandi" style="right: 12px;" class="absolute inset-y-0 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="icon-eye w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg class="icon-eye-off w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('current_password', 'updatePassword')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required style="padding-right: 40px;" class="w-full rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500">
                        <button type="button" data-toggle-password="password" aria-label="Tampilkan atau sembunyikan kata sandi" style="right: 12px;" class="absolute inset-y-0 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="icon-eye w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg class="icon-eye-off w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('password', 'updatePassword')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required style="padding-right: 40px;" class="w-full rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500">
                        <button type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan atau sembunyikan kata sandi" style="right: 12px;" class="absolute inset-y-0 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="icon-eye w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg class="icon-eye-off w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition-colors shadow-xs">
                    Perbarui Kata Sandi
                </button>
            </div>
        </form>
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