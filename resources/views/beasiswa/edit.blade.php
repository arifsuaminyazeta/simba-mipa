@extends('layouts.app')

@section('title', 'Edit Beasiswa')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    <div class="border-b border-slate-200 pb-4">
        <a href="{{ route('beasiswa.index') }}" class="mb-3 inline-flex items-center gap-2 text-xs font-semibold text-slate-500 transition-colors hover:text-blue-600">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Kelola Beasiswa
        </a>

        <p class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Administrasi akademik</p>
        <h1 class="text-2xl font-bold tracking-tight text-slate-800 mt-1">Edit Beasiswa</h1>
        <p class="text-xs text-slate-500 mt-1">Perbarui informasi program beasiswa.</p>
    </div>

    <form action="{{ route('beasiswa.update', $scholarship->id) }}"
          method="POST"
          class="space-y-5 rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="md:col-span-2">
                <label for="name" class="mb-1.5 block text-xs font-semibold text-slate-700">Nama Beasiswa</label>
                <input id="name" type="text" name="name"
                       value="{{ old('name', $scholarship->name) }}"
                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="provider" class="mb-1.5 block text-xs font-semibold text-slate-700">Instansi Penyedia</label>
                <input id="provider" type="text" name="provider"
                       value="{{ old('provider', $scholarship->provider) }}"
                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>
                @error('provider') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="mb-1.5 block text-xs font-semibold text-slate-700">Deskripsi &amp; Persyaratan</label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Uraikan manfaat beasiswa, syarat akademik, dan informasi penting lainnya..."
                          class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $scholarship->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="registration_url" class="mb-1.5 block text-xs font-semibold text-slate-700">Tautan Portal Pendaftaran (Opsional)</label>
                <input id="registration_url" type="url" name="registration_url"
                       value="{{ old('registration_url', $scholarship->registration_url) }}"
                       placeholder="https://beasiswa.penyelenggara.id/daftar"
                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                @error('registration_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="min_gpa" class="mb-1.5 block text-xs font-semibold text-slate-700">Minimal IPK</label>
                <input id="min_gpa" type="number" name="min_gpa"
                       value="{{ old('min_gpa', $scholarship->min_gpa) }}"
                       min="0" max="4" step="0.01"
                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>
                @error('min_gpa') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="quota" class="mb-1.5 block text-xs font-semibold text-slate-700">Kuota Penerima (Opsional)</label>
                <input id="quota" type="number" name="quota"
                       value="{{ old('quota', $scholarship->quota) }}"
                       min="1"
                       placeholder="Kosongkan jika tanpa batas"
                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                <p class="text-xs text-slate-400 mt-1">
                    Awardee terkonfirmasi saat ini: {{ $scholarship->awardees_count ?? 0 }}. Kosongkan untuk tanpa batas.
                </p>
                @error('quota') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="open_date" class="mb-1.5 block text-xs font-semibold text-slate-700">Tanggal Pembukaan</label>
                <input id="open_date" type="date" name="open_date"
                       value="{{ old('open_date', $scholarship->open_date->format('Y-m-d')) }}"
                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>
                @error('open_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="close_date" class="mb-1.5 block text-xs font-semibold text-slate-700">Tanggal Penutupan</label>
                <input id="close_date" type="date" name="close_date"
                       value="{{ old('close_date', $scholarship->close_date->format('Y-m-d')) }}"
                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>
                @error('close_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="duration_months" class="mb-1.5 block text-xs font-semibold text-slate-700">Durasi Beasiswa (bulan)</label>
                <input id="duration_months" type="number" name="duration_months"
                       value="{{ old('duration_months', $scholarship->duration_months) }}"
                       min="1" max="65535" step="1" placeholder="Contoh: 12"
                       class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                       required>
                @error('duration_months') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="status" class="mb-1.5 block text-xs font-semibold text-slate-700">Status</label>
                <select id="status" name="status" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="open" @selected(old('status', $scholarship->status) === 'open')>Dibuka</option>
                    <option value="closed" @selected(old('status', $scholarship->status) === 'closed')>Ditutup</option>
                </select>
                @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

        </div>

        <div class="flex flex-col-reverse justify-end gap-2 border-t border-slate-100 pt-5 sm:flex-row">

            <a href="{{ route('beasiswa.index') }}"
               class="rounded-xl border border-slate-200 px-5 py-2.5 text-xs font-semibold text-slate-600 transition-colors hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-blue-700">
                Simpan Perubahan
            </button>

        </div>

    </form>
</div>
@endsection
