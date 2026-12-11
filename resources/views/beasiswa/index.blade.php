@extends('layouts.app')

@section('title', 'Kelola Beasiswa')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col gap-4 border-b border-slate-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Administrasi akademik</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">Kelola Beasiswa</h1>
            <p class="mt-1 text-xs text-slate-500">Kelola informasi, kuota, dan periode program beasiswa.</p>
        </div>

        <button type="button" onclick="document.getElementById('scholarship-create-modal').showModal()"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-xs transition-colors hover:bg-blue-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Beasiswa
        </button>
    </div>

    @if(session('success'))
        <div role="status" class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div role="alert" class="flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    <dialog id="scholarship-create-modal" class="m-auto w-[calc(100%-2rem)] max-w-3xl rounded-2xl border border-slate-200 bg-white p-0 text-left shadow-2xl">
        <div class="dialog-scroll">
            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-blue-600">Program baru</p>
                    <h3 class="mt-1 text-base font-bold text-slate-800">Tambah Beasiswa</h3>
                </div>
                <button type="button" onclick="document.getElementById('scholarship-create-modal').close()" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">✕</button>
            </div>
            <form action="{{ route('beasiswa.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Nama Beasiswa <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('form_mode') === 'create' ? old('name') : '' }}" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Instansi Penyedia <span class="text-rose-500">*</span></label>
                        <input type="text" name="provider" value="{{ old('form_mode') === 'create' ? old('provider') : '' }}" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Minimal IPK <span class="text-rose-500">*</span></label>
                        <input type="number" name="min_gpa" value="{{ old('form_mode') === 'create' ? old('min_gpa') : '' }}" step="0.01" min="0" max="4" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Kuota Penerima</label>
                        <input type="number" name="quota" value="{{ old('form_mode') === 'create' ? old('quota') : '' }}" min="1" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Tanggal Pembukaan <span class="text-rose-500">*</span></label>
                        <input type="date" name="open_date" value="{{ old('form_mode') === 'create' ? old('open_date') : '' }}" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Tanggal Penutupan <span class="text-rose-500">*</span></label>
                        <input type="date" name="close_date" value="{{ old('form_mode') === 'create' ? old('close_date') : '' }}" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Durasi Beasiswa (bulan) <span class="text-rose-500">*</span></label>
                        <input type="number" name="duration_months" value="{{ old('form_mode') === 'create' ? old('duration_months') : '' }}" min="1" max="65535" step="1" placeholder="Contoh: 12" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">URL Pendaftaran <span class="text-rose-500">*</span></label>
                        <input type="url" name="registration_url" value="{{ old('form_mode') === 'create' ? old('registration_url') : '' }}" placeholder="https://" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Deskripsi</label>
                        <textarea name="description" rows="3" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('form_mode') === 'create' ? old('description') : '' }}</textarea>
                    </div>
                    <div class="md:col-span-2 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 space-y-2.5" data-weight-group>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-bold text-slate-700">Bobot Penilaian Tim Penilai (%)</p>
                            <div class="flex items-center gap-2">
                                <span data-weight-badge class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Total: 100% ✓
                                </span>
                                <button type="button" data-weight-reset class="hidden px-2 py-0.5 rounded-lg border border-slate-200 bg-white text-[11px] font-semibold text-slate-600 hover:bg-slate-100">
                                    Kembalikan Awal
                                </button>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-2.5">
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-slate-600">Akademik (%)</label>
                                <input type="number" name="academic_weight" data-initial-weight="40" value="{{ old('form_mode') === 'create' ? old('academic_weight', 40) : 40 }}" min="0" max="100" step="1" required class="w-full rounded-xl border-slate-200 bg-white text-sm font-semibold focus:border-blue-500 focus:ring-blue-500 js-weight-input">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-slate-600">Prestasi (%)</label>
                                <input type="number" name="achievement_weight" data-initial-weight="30" value="{{ old('form_mode') === 'create' ? old('achievement_weight', 30) : 30 }}" min="0" max="100" step="1" required class="w-full rounded-xl border-slate-200 bg-white text-sm font-semibold focus:border-blue-500 focus:ring-blue-500 js-weight-input">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-semibold text-slate-600">Motivation (%)</label>
                                <input type="number" name="motivation_weight" data-initial-weight="30" value="{{ old('form_mode') === 'create' ? old('motivation_weight', 30) : 30 }}" min="0" max="100" step="1" required class="w-full rounded-xl border-slate-200 bg-white text-sm font-semibold focus:border-blue-500 focus:ring-blue-500 js-weight-input">
                            </div>
                        </div>
                        <p data-weight-error class="hidden text-[11px] font-semibold text-rose-600"></p>
                        @if(old('form_mode') === 'create')
                            @error('academic_weight') <p class="text-[11px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Status</label>
                        <select name="status" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="open" @selected(old('form_mode') !== 'create' || old('status', 'open') === 'open')>Dibuka</option>
                            <option value="closed" @selected(old('form_mode') === 'create' && old('status') === 'closed')>Ditutup</option>
                        </select>
                    </div>
                </div>
                <input type="hidden" name="form_mode" value="create">
                @if($errors->any() && old('form_mode') === 'create')
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">Periksa kembali isian beasiswa yang ditandai belum valid.</div>
                @endif
                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <button type="button" onclick="document.getElementById('scholarship-create-modal').close()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed">Simpan Beasiswa</button>
                </div>
            </form>
        </div>
    </dialog>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="flex items-center justify-between rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Beasiswa</p>
                <h2 class="mt-1 text-2xl font-extrabold text-blue-600">{{ $total ?? 0 }}</h2>
                <p class="mt-1 text-[11px] font-medium text-blue-600">Seluruh program terdaftar</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Beasiswa Aktif</p>
                <h2 class="mt-1 text-2xl font-extrabold text-emerald-600">{{ $active ?? 0 }}</h2>
                <p class="mt-1 text-[11px] font-medium text-emerald-600">Program sedang dibuka</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="flex items-center justify-between rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pendaftar</p>
                <h2 class="mt-1 text-2xl font-extrabold text-indigo-600">{{ $applications ?? 0 }}</h2>
                <p class="mt-1 text-[11px] font-medium text-indigo-600">Seluruh pengajuan mahasiswa</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>

    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">

        <form action="{{ route('beasiswa.index') }}" method="GET"
              class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/40 p-5 md:flex-row">

            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama atau penyedia beasiswa..."
                   class="min-w-0 flex-1 rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500">

            <select name="status"
                    class="rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500 md:w-48">
                <option value="">Semua Status</option>
                <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Dibuka</option>
                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Ditutup</option>
            </select>

            <button class="rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-blue-700">
                Filter
            </button>

            @if(request('search') || request('status'))
                <a href="{{ route('beasiswa.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif

        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-slate-100 bg-slate-50 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">No</th>
                        <th class="px-5 py-3.5">Nama Beasiswa</th>
                        <th class="px-5 py-3.5">Penyedia</th>
                        <th class="px-5 py-3.5">Minimal IPK</th>
                        <th class="px-5 py-3.5">Sisa Kuota</th>
                        <th class="px-5 py-3.5">Periode</th>
                        <th class="px-5 py-3.5">Durasi</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-700">

                    @forelse($scholarships as $item)
                    @php
                        $awardeesCount = (int) ($item->awardees_count ?? 0);
                        $dynamicRemaining = $item->quota !== null ? max(0, $item->quota - $awardeesCount) : null;
                    @endphp
                    <tr class="transition-colors hover:bg-slate-50/60">

                        <td class="px-5 py-4 text-slate-500">
                            {{ $scholarships->firstItem() + $loop->index }}
                        </td>

                        <td class="px-5 py-4">
                            <p class="text-[13px] font-bold text-slate-900">{{ $item->name }}</p>
                            @if($item->registration_url)
                                <a href="{{ $item->registration_url }}" target="_blank" rel="noopener noreferrer"
                                   class="text-xs text-blue-600 hover:underline">
                                    Portal pendaftaran ↗
                                </a>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-slate-600">
                            {{ $item->provider }}
                        </td>

                        <td class="px-5 py-4">
                            {{ number_format($item->min_gpa, 2) }}
                        </td>

                        <td class="px-5 py-4">
                            @if($item->quota === null)
                                <span class="font-semibold text-slate-700">Tanpa batas</span>
                            @else
                                <span class="font-semibold text-slate-800">{{ $dynamicRemaining }}</span>
                                <span class="text-slate-400">/ {{ $item->quota }}</span>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-[11px] text-slate-500">
                            {{ $item->open_date->format('d/m/Y') }}
                            <br>
                            sampai {{ $item->close_date->format('d/m/Y') }}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            @if($item->duration_months)
                                <span class="font-semibold text-slate-700">{{ $item->duration_months }} bulan</span>
                            @else
                                <span class="text-[11px] font-medium text-amber-600">Belum diatur</span>
                            @endif
                        </td>

                        <td class="px-5 py-4">
                            @if($item->status == 'open')
                                <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                                    Dibuka
                                </span>
                            @else
                                <span class="inline-flex rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[10px] font-bold text-rose-700">
                                    Ditutup
                                </span>
                            @endif
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">

                                <button type="button" onclick="document.getElementById('scholarship-detail-modal-{{ $item->id }}').showModal()"
                                   class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-[11px] font-semibold text-blue-700 transition-colors hover:bg-blue-100">
                                    Detail
                                </button>

                                <button type="button" onclick="document.getElementById('scholarship-edit-modal-{{ $item->id }}').showModal()"
                                   class="rounded-lg border border-slate-200 px-3 py-1.5 text-[11px] font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                                    Edit
                                </button>

                                <form action="{{ route('beasiswa.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus beasiswa ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-[11px] font-semibold text-rose-700 transition-colors hover:bg-rose-100">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    <dialog id="scholarship-detail-modal-{{ $item->id }}" class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl border border-slate-200 bg-white p-0 text-left shadow-2xl">
                        <div class="dialog-scroll p-6">
                            <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-100 bg-white" style="min-height:72px;padding:14px 24px;">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-blue-600">{{ $item->provider }}</p>
                                    <h3 class="mt-1 text-lg font-bold text-slate-800">{{ $item->name }}</h3>
                                </div>
                                <button type="button" onclick="document.getElementById('scholarship-detail-modal-{{ $item->id }}').close()" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100">✕</button>
                            </div>
                            <div class="mt-5 grid grid-cols-2 gap-3 text-xs">
                                <div class="rounded-xl bg-slate-50 p-3"><p class="text-slate-400">Minimal IPK</p><p class="mt-1 font-bold text-slate-800">{{ number_format($item->min_gpa, 2) }}</p></div>
                                <div class="rounded-xl bg-slate-50 p-3"><p class="text-slate-400">Kuota</p><p class="mt-1 font-bold text-slate-800">{{ $item->remaining_quota }} / {{ $item->quota ?? 'Tanpa batas' }}</p></div>
                                <div class="rounded-xl bg-slate-50 p-3"><p class="text-slate-400">Durasi</p><p class="mt-1 font-bold text-slate-800">{{ $item->duration_months ? $item->duration_months.' bulan' : 'Belum diatur' }}</p></div>
                                <div class="col-span-2 rounded-xl bg-slate-50 p-3"><p class="text-slate-400">Periode</p><p class="mt-1 font-semibold text-slate-700">{{ $item->open_date->format('d/m/Y') }} - {{ $item->close_date->format('d/m/Y') }}</p></div>
                            </div>
                            @if($item->description)<p class="mt-4 text-xs leading-relaxed text-slate-600">{{ $item->description }}</p>@endif
                            <div class="mt-5 flex justify-end border-t border-slate-100 bg-white py-4">
                                <button type="button" onclick="document.getElementById('scholarship-detail-modal-{{ $item->id }}').close()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-600">Tutup</button>
                            </div>
                        </div>
                    </dialog>

                    <dialog id="scholarship-edit-modal-{{ $item->id }}" class="admin-modal m-auto overflow-hidden rounded-2xl bg-white p-0 text-left shadow-2xl">
                        <div class="dialog-scroll">
                            <div class="admin-modal-header sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-amber-600">Perbarui data</p>
                                    <h3 class="mt-0.5 text-base font-bold text-slate-800">Edit Beasiswa</h3>
                                </div>
                                <button type="button" onclick="document.getElementById('scholarship-edit-modal-{{ $item->id }}').close()" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">✕</button>
                            </div>
                            <form action="{{ route('beasiswa.update', $item) }}" method="POST" class="admin-modal-form" style="padding: 0;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="form_mode" value="edit-{{ $item->id }}">
                                <div class="grid grid-cols-1 gap-3 md:grid-cols-2" style="box-sizing: border-box; width: 100%; padding: 20px 24px 12px;">
                                    <div class="md:col-span-2"><label class="mb-1 block text-xs font-semibold text-slate-700">Nama Beasiswa <span class="text-rose-500">*</span></label><input type="text" name="name" value="{{ old('form_mode') === 'edit-'.$item->id ? old('name') : $item->name }}" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"></div>
                                    <div class="md:col-span-2"><label class="mb-1 block text-xs font-semibold text-slate-700">Instansi Penyedia <span class="text-rose-500">*</span></label><input type="text" name="provider" value="{{ old('form_mode') === 'edit-'.$item->id ? old('provider') : $item->provider }}" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"></div>
                                    <div><label class="mb-1 block text-xs font-semibold text-slate-700">Minimal IPK <span class="text-rose-500">*</span></label><input type="number" name="min_gpa" value="{{ old('form_mode') === 'edit-'.$item->id ? old('min_gpa') : $item->min_gpa }}" step="0.01" min="0" max="4" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"></div>
                                    <div><label class="mb-1 block text-xs font-semibold text-slate-700">Kuota</label><input type="number" name="quota" value="{{ old('form_mode') === 'edit-'.$item->id ? old('quota') : $item->quota }}" min="1" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"></div>
                                    <div><label class="mb-1 block text-xs font-semibold text-slate-700">Tanggal Pembukaan <span class="text-rose-500">*</span></label><input type="date" name="open_date" value="{{ old('form_mode') === 'edit-'.$item->id ? old('open_date') : $item->open_date->format('Y-m-d') }}" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"></div>
                                    <div><label class="mb-1 block text-xs font-semibold text-slate-700">Tanggal Penutupan <span class="text-rose-500">*</span></label><input type="date" name="close_date" value="{{ old('form_mode') === 'edit-'.$item->id ? old('close_date') : $item->close_date->format('Y-m-d') }}" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"></div>
                                    <div><label class="mb-1 block text-xs font-semibold text-slate-700">Durasi Beasiswa (bulan) <span class="text-rose-500">*</span></label><input type="number" name="duration_months" value="{{ old('form_mode') === 'edit-'.$item->id ? old('duration_months') : $item->duration_months }}" min="1" max="65535" step="1" placeholder="Contoh: 12" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"></div>
                                    <div class="md:col-span-2"><label class="mb-1 block text-xs font-semibold text-slate-700">URL Pendaftaran <span class="text-rose-500">*</span></label><input type="url" name="registration_url" value="{{ old('form_mode') === 'edit-'.$item->id ? old('registration_url') : $item->registration_url }}" required class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"></div>
                                    <div class="md:col-span-2"><label class="mb-1 block text-xs font-semibold text-slate-700">Deskripsi</label><textarea name="description" rows="3" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('form_mode') === 'edit-'.$item->id ? old('description') : $item->description }}</textarea></div>
                                    <div class="md:col-span-2 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 space-y-2.5" data-weight-group>
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <p class="text-xs font-bold text-slate-700">Bobot Penilaian Tim Penilai (%)</p>
                                            <div class="flex items-center gap-2">
                                                <span data-weight-badge class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Total: 100% ✓
                                                </span>
                                                <button type="button" data-weight-reset class="hidden px-2 py-0.5 rounded-lg border border-slate-200 bg-white text-[11px] font-semibold text-slate-600 hover:bg-slate-100">
                                                    Kembalikan Awal
                                                </button>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2.5">
                                            <div>
                                                <label class="mb-1 block text-[11px] font-semibold text-slate-600">Akademik (%)</label>
                                                <input type="number" name="academic_weight" data-initial-weight="{{ $item->academic_weight ?? 40 }}" value="{{ old('form_mode') === 'edit-'.$item->id ? old('academic_weight', $item->academic_weight ?? 40) : ($item->academic_weight ?? 40) }}" min="0" max="100" step="1" required class="w-full rounded-xl border-slate-200 bg-white text-sm font-semibold focus:border-blue-500 focus:ring-blue-500 js-weight-input">
                                            </div>
                                            <div>
                                                <label class="mb-1 block text-[11px] font-semibold text-slate-600">Prestasi (%)</label>
                                                <input type="number" name="achievement_weight" data-initial-weight="{{ $item->achievement_weight ?? 30 }}" value="{{ old('form_mode') === 'edit-'.$item->id ? old('achievement_weight', $item->achievement_weight ?? 30) : ($item->achievement_weight ?? 30) }}" min="0" max="100" step="1" required class="w-full rounded-xl border-slate-200 bg-white text-sm font-semibold focus:border-blue-500 focus:ring-blue-500 js-weight-input">
                                            </div>
                                            <div>
                                                <label class="mb-1 block text-[11px] font-semibold text-slate-600">Motivation (%)</label>
                                                <input type="number" name="motivation_weight" data-initial-weight="{{ $item->motivation_weight ?? 30 }}" value="{{ old('form_mode') === 'edit-'.$item->id ? old('motivation_weight', $item->motivation_weight ?? 30) : ($item->motivation_weight ?? 30) }}" min="0" max="100" step="1" required class="w-full rounded-xl border-slate-200 bg-white text-sm font-semibold focus:border-blue-500 focus:ring-blue-500 js-weight-input">
                                            </div>
                                        </div>
                                        <p data-weight-error class="hidden text-[11px] font-semibold text-rose-600"></p>
                                        @if(old('form_mode') === 'edit-'.$item->id)
                                            @error('academic_weight') <p class="text-[11px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                                        @endif
                                    </div>
                                    <div><label class="mb-1 block text-xs font-semibold text-slate-700">Status</label><select name="status" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"><option value="open" @selected((old('form_mode') === 'edit-'.$item->id ? old('status') : $item->status) === 'open')>Dibuka</option><option value="closed" @selected((old('form_mode') === 'edit-'.$item->id ? old('status') : $item->status) === 'closed')>Ditutup</option></select></div>
                                </div>
                                <div class="admin-modal-footer flex flex-col-reverse gap-2 sm:flex-row sm:justify-end" style="margin: 0; padding: 14px 24px 16px;">
                                    <button type="button" onclick="document.getElementById('scholarship-edit-modal-{{ $item->id }}').close()" class="rounded-xl border border-slate-200 px-5 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                                    <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </dialog>
                    @empty

                    <tr>
                        <td colspan="9" class="px-5 py-12 text-center text-xs text-slate-400">
                            Belum ada data beasiswa.
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 px-5 py-4">
            {{ $scholarships->links() }}
        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-weight-group]').forEach(function (group) {
        const inputs = group.querySelectorAll('.js-weight-input');
        const badge = group.querySelector('[data-weight-badge]');
        const errorEl = group.querySelector('[data-weight-error]');
        const resetBtn = group.querySelector('[data-weight-reset]');
        const form = group.closest('form');
        const dialog = group.closest('dialog');
        const submitBtn = form?.querySelector('button[type="submit"]');

        function revertWeights(noticeText) {
            inputs.forEach(function (el) {
                el.value = el.dataset.initialWeight ?? '0';
            });
            validateWeights();
            if (errorEl && noticeText) {
                errorEl.textContent = noticeText;
                errorEl.classList.remove('hidden');
            }
        }

        function validateWeights() {
            let sum = 0;
            inputs.forEach(function (el) {
                let val = parseInt(el.value || '0', 10);
                if (isNaN(val) || val < 0) { val = 0; el.value = '0'; }
                if (val > 100) { val = 100; el.value = '100'; }
                sum += val;
            });

            const valid = sum === 100;

            if (badge) {
                if (valid) {
                    badge.textContent = 'Total: 100% ✓';
                    badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';
                } else {
                    const diffText = sum < 100 ? `Kurang ${100 - sum}%` : `Lebih ${sum - 100}%`;
                    badge.textContent = `Total: ${sum}% (${diffText})`;
                    badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200';
                }
            }

            if (resetBtn) {
                resetBtn.classList.toggle('hidden', valid);
            }

            if (errorEl) {
                if (valid) {
                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                } else {
                    const diffText = sum < 100 ? `kurang ${100 - sum}%` : `lebih ${sum - 100}%`;
                    errorEl.textContent = `Total bobot harus tepat 100%, tidak boleh kurang atau lebih (saat ini ${sum}%, ${diffText}). Tombol simpan dikunci sampai total 100%.`;
                    errorEl.classList.remove('hidden');
                }
            }

            if (submitBtn) {
                submitBtn.disabled = !valid;
            }

            return valid;
        }

        inputs.forEach((el) => el.addEventListener('input', validateWeights));
        resetBtn?.addEventListener('click', () => revertWeights(''));
        dialog?.addEventListener('close', function () {
            if (!validateWeights()) {
                revertWeights('');
            }
        });
        form?.addEventListener('submit', function (e) {
            if (!validateWeights()) {
                e.preventDefault();
                revertWeights('Total bobot tidak tepat 100%, sehingga bobot dikembalikan ke nilai awal (100%). Sesuaikan hingga total tepat 100% agar dapat disimpan.');
            }
        });
        validateWeights();
    });

    @if($errors->any() && old('form_mode') === 'create')
        document.getElementById('scholarship-create-modal')?.showModal();
    @elseif($errors->any() && old('form_mode') && str_starts_with(old('form_mode'), 'edit-'))
        document.getElementById('scholarship-edit-modal-{{ str_replace('edit-', '', old('form_mode')) }}')?.showModal();
    @endif
});
</script>
@endsection
