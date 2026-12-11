@extends('layouts.app')

@section('title', 'Edit Beasiswa')

@section('content')
<div class="max-w-4xl space-y-6">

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

            <div class="md:col-span-2 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 space-y-3" data-weight-group>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-bold text-slate-800">Bobot Penilaian Tim Penilai (%)</p>
                        <p class="text-[11px] text-slate-500">Tentukan persentase komponen penilaian untuk beasiswa ini. Total harus tepat 100%.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span data-weight-badge class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Total: {{ (int) old('academic_weight', $scholarship->academic_weight ?? 40) + (int) old('achievement_weight', $scholarship->achievement_weight ?? 30) + (int) old('motivation_weight', $scholarship->motivation_weight ?? 30) }}%
                        </span>
                        <button type="button" data-weight-reset class="hidden px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-[11px] font-semibold text-slate-600 hover:bg-slate-100">
                            Kembalikan Awal
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="academic_weight" class="mb-1 block text-[11px] font-semibold text-slate-600">Akademik / IPK (%)</label>
                        <input id="academic_weight" type="number" name="academic_weight" data-initial-weight="{{ $scholarship->academic_weight ?? 40 }}" value="{{ old('academic_weight', $scholarship->academic_weight ?? 40) }}" min="0" max="100" step="1" required class="w-full rounded-xl border-slate-200 bg-white text-sm font-semibold focus:border-blue-500 focus:ring-blue-500 js-weight-input">
                    </div>
                    <div>
                        <label for="achievement_weight" class="mb-1 block text-[11px] font-semibold text-slate-600">Prestasi &amp; Keaktifan (%)</label>
                        <input id="achievement_weight" type="number" name="achievement_weight" data-initial-weight="{{ $scholarship->achievement_weight ?? 30 }}" value="{{ old('achievement_weight', $scholarship->achievement_weight ?? 30) }}" min="0" max="100" step="1" required class="w-full rounded-xl border-slate-200 bg-white text-sm font-semibold focus:border-blue-500 focus:ring-blue-500 js-weight-input">
                    </div>
                    <div>
                        <label for="motivation_weight" class="mb-1 block text-[11px] font-semibold text-slate-600">Motivation Letter (%)</label>
                        <input id="motivation_weight" type="number" name="motivation_weight" data-initial-weight="{{ $scholarship->motivation_weight ?? 30 }}" value="{{ old('motivation_weight', $scholarship->motivation_weight ?? 30) }}" min="0" max="100" step="1" required class="w-full rounded-xl border-slate-200 bg-white text-sm font-semibold focus:border-blue-500 focus:ring-blue-500 js-weight-input">
                    </div>
                </div>
                <p data-weight-error class="hidden text-xs font-semibold text-rose-600"></p>
                @error('academic_weight') <p class="text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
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
<script>
document.addEventListener('DOMContentLoaded', function () {
    const group = document.querySelector('[data-weight-group]');
    if (!group) return;
    const inputs = group.querySelectorAll('.js-weight-input');
    const badge = group.querySelector('[data-weight-badge]');
    const errorEl = group.querySelector('[data-weight-error]');
    const resetBtn = group.querySelector('[data-weight-reset]');
    const form = group.closest('form');
    const submitBtn = form?.querySelector('button[type="submit"]');
    function revertWeights(noticeText) {
        inputs.forEach((el) => { el.value = el.dataset.initialWeight ?? '0'; });
        updateTotal();
        if (errorEl && noticeText) {
            errorEl.textContent = noticeText;
            errorEl.classList.remove('hidden');
        }
    }
    function updateTotal() {
        let sum = 0;
        inputs.forEach((el) => {
            let val = parseInt(el.value || '0', 10);
            if (isNaN(val) || val < 0) { val = 0; el.value = '0'; }
            if (val > 100) { val = 100; el.value = '100'; }
            sum += val;
        });
        const valid = sum === 100;
        if (badge) {
            const diffText = sum < 100 ? `Kurang ${100 - sum}%` : `Lebih ${sum - 100}%`;
            badge.textContent = valid ? 'Total: 100% ✓' : `Total: ${sum}% (${diffText}, harus tepat 100%)`;
            badge.className = valid
                ? 'inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0'
                : 'inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 shrink-0';
        }
        if (resetBtn) resetBtn.classList.toggle('hidden', valid);
        if (errorEl) {
            if (valid) { errorEl.textContent = ''; errorEl.classList.add('hidden'); }
            else {
                const diffText = sum < 100 ? `kurang ${100 - sum}%` : `lebih ${sum - 100}%`;
                errorEl.textContent = `Total bobot harus tepat 100%, tidak boleh kurang atau lebih (saat ini ${sum}%, ${diffText}).`;
                errorEl.classList.remove('hidden');
            }
        }
        if (submitBtn) submitBtn.disabled = !valid;
        return valid;
    }
    inputs.forEach((el) => el.addEventListener('input', updateTotal));
    resetBtn?.addEventListener('click', () => revertWeights(''));
    form?.addEventListener('submit', function (e) {
        if (!updateTotal()) {
            e.preventDefault();
            revertWeights('Total bobot tidak tepat 100%, sehingga bobot dikembalikan ke nilai awal (100%). Sesuaikan hingga total tepat 100% agar dapat disimpan.');
        }
    });
    updateTotal();
});
</script>
@endsection
