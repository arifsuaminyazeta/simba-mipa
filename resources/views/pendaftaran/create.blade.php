@extends('layouts.app')

@section('title', 'Formulir Pendaftaran Beasiswa')

@section('content')
<div class="space-y-8">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('mahasiswa.pendaftaran.index') }}" class="text-xs font-semibold text-blue-600 hover:underline flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Kembali ke Status Pendaftaran
                </a>
            </div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">{{ isset($application) ? 'Ubah Pengajuan Beasiswa' : 'Formulir Pengajuan Beasiswa' }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Lengkapi data dan dokumen persyaratan untuk diteruskan ke Dosen PA dan Subbag Kemahasiswaan.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-200">
                Tahap 1: Verifikasi Berkas
            </span>
        </div>
    </div>

    @php
        $isEditing = isset($application);
        $selectedScholarship = $scholarships->firstWhere('id', old('scholarship_id', $application->scholarship_id ?? null)) ?? $scholarships->first();
        $hasNoDosenPa = ! $isEditing && ! auth()->user()?->dosen_pa_id;
        $hasActiveScholarship = ! $isEditing && auth()->user()?->hasActiveScholarship();
        $isBlocked = $hasNoDosenPa || $hasActiveScholarship;
    @endphp
    <form action="{{ $isEditing ? route('pendaftaran.update', $application) : route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($isEditing)
            @method('PUT')
        @endif
        @if($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif
        @if($hasNoDosenPa)
            <div class="flex items-start gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <p class="font-bold">Pengajuan Beasiswa Belum Dapat Dilakukan</p>
                    <p class="mt-0.5">Dosen Pembimbing Akademik (PA) Anda belum ditetapkan oleh Admin. Hubungi Subbag Kemahasiswaan untuk pemetaan Dosen PA sebelum mengajukan berkas.</p>
                </div>
            </div>
        @endif
        @if($hasActiveScholarship)
            @php
                $activeAwardee = auth()->user()->activeAwardeeApplication();
                $awardEndDate = $activeAwardee?->expectedEndDate();
            @endphp
            <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl text-sm">
                Anda masih menerima beasiswa aktif{{ $awardEndDate ? ' hingga '.$awardEndDate->format('d M Y') : '' }} dan tidak dapat mengajukan beasiswa baru sampai masa beasiswa berakhir.
            </div>
        @endif

        <!-- 1. Bagian Identitas Akademik Terverifikasi (Readonly) -->
        <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs">
            <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100 mb-5">
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                    01
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Data Akademik Pemohon (Tersinkronisasi SSO)</h3>
                    <p class="text-[11px] text-slate-400">Data berikut diambil otomatis dari pangkalan data akademik FMIPA Unila.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1.5">Nama Lengkap Mahasiswa</label>
                    <input type="text" value="{{ auth()->user()->name }}" readonly class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 font-medium cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1.5">Nomor Pokok Mahasiswa (NPM)</label>
                    <input type="text" value="{{ auth()->user()->nim_nip }}" readonly class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 font-mono font-medium cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1.5">Program Studi</label>
                    <input type="text" value="{{ auth()->user()->major }}" readonly class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 font-medium cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1.5">Semester Aktif</label>
                    <input type="text" value="{{ $latestEvaluation?->semester_ke ? 'Semester '.$latestEvaluation->semester_ke : 'Belum ada data' }}" readonly class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 font-medium cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1.5">IPK Kumulatif Terakhir</label>
                    <input
                        type="{{ $latestGpa !== null ? 'text' : 'number' }}"
                        name="{{ $latestGpa === null ? 'gpa_score' : '' }}"
                        value="{{ $latestGpa !== null ? number_format((float) $latestGpa, 2, '.', '') : old('gpa_score', $application->gpa_score ?? '') }}"
                        min="0" max="4" step="0.01"
                        {{ $latestGpa !== null ? 'readonly' : 'required' }}
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-emerald-600 font-bold {{ $latestGpa !== null ? 'cursor-not-allowed' : '' }}">
                    @if($latestGpa === null)
                        <p class="mt-1 text-[10px] text-slate-400">Masukkan IPK sesuai transkrip yang diunggah.</p>
                    @endif
                    @error('gpa_score')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1.5">Dosen Pembimbing Akademik (PA)</label>
                    <input type="text" value="{{ auth()->user()->academicAdvisor?->name ?? 'Belum ditentukan' }}" readonly class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 {{ auth()->user()->academicAdvisor ? 'text-blue-700' : 'text-rose-600' }} font-semibold cursor-not-allowed">
                </div>
            </div>
        </div>

        <!-- 2. Pemilihan Program Beasiswa -->
        <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs">
            <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100 mb-5">
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                    02
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Pilihan Beasiswa</h3>
                    <p class="text-[11px] text-slate-400">Pilih program beasiswa yang sedang membuka kuota pendaftaran.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Program Beasiswa yang Dilamar <span class="text-rose-500">*</span></label>
                    <select name="scholarship_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600 text-slate-800 font-medium">
                        @forelse($scholarships as $scholarship)
                            <option value="{{ $scholarship->id }}" @selected(old('scholarship_id', $application->scholarship_id ?? null) == $scholarship->id)>
                                {{ $scholarship->name }} — Kuota: {{ $scholarship->quota ?? '-' }} Mahasiswa
                            </option>
                        @empty
                            <option value="">Tidak ada beasiswa yang sedang dibuka</option>
                        @endforelse
                    </select>
                </div>

                <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-100 text-xs text-blue-800 space-y-1">
                    <p class="font-bold flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Persyaratan Beasiswa:
                    </p>
                    <ul class="list-disc list-inside text-[11px] text-blue-700 space-y-0.5 ml-1">
                        <li>IPK minimal {{ $selectedScholarship ? number_format((float) $selectedScholarship->min_gpa, 2) : '-' }} (skala 4.00)</li>
                        <li>Unggah seluruh dokumen dalam format PDF.</li>
                        <li>Mahasiswa yang sudah menjadi Awardee tidak dapat mengajukan beasiswa baru.</li>
                    </ul>
                </div>
                @error('scholarship_id')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- 3. Unggah Berkas Persyaratan (PDF) -->
        <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs">
            <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100 mb-5">
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">
                    03
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Unggah Dokumen Berkas</h3>
                    <p class="text-[11px] text-slate-400">Format yang diterima adalah PDF dengan ukuran maksimal 2 MB per file.</p>
                </div>
            </div>

            <div class="space-y-4">
                <!-- File 1: Transkrip / KHS -->
                @php
                    $hasExistingDoc = $isEditing && !empty($application->document_file);
                @endphp
                <div class="border border-slate-200 rounded-xl p-4 space-y-3" data-file-box="document_file" data-required-file="true">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <p class="text-xs font-bold text-slate-800">1. Transkrip Nilai / KHS Kumulatif Terakhir <span class="text-rose-500">*</span></p>
                            <p class="text-[11px] text-slate-400">KHS resmi berbarcode atau bertandatangan Dosen PA.</p>
                        </div>
                        <div class="shrink-0">
                            <label class="cursor-pointer px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold inline-flex items-center gap-2 transition-all">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span data-btn-label>{{ $hasExistingDoc ? 'Ganti Berkas PDF' : 'Pilih Berkas PDF' }}</span>
                                <input type="file" name="document_file" accept=".pdf,application/pdf" {{ $isEditing ? '' : 'required' }} class="hidden js-pdf-input">
                            </label>
                        </div>
                    </div>

                    <!-- Box Konfirmasi & Pratinjau Berkas 1 -->
                    <div data-preview-panel class="{{ $hasExistingDoc ? '' : 'hidden' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50/60 px-3.5 py-2.5 text-xs">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="min-w-0">
                                <p data-file-name class="font-semibold text-slate-800 truncate">
                                    {{ $hasExistingDoc ? basename($application->document_file) : '' }}
                                </p>
                                <p data-file-meta class="text-[11px] text-emerald-700">
                                    {{ $hasExistingDoc ? 'Berkas tersimpan · Siap diverifikasi' : '' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a data-preview-link href="{{ $hasExistingDoc ? route('files.application', [$application, 'application']) : '#' }}" target="_blank" rel="noopener noreferrer"
                               class="px-3 py-1.5 rounded-lg bg-white border border-emerald-200 text-emerald-700 hover:bg-emerald-100 font-semibold text-[11px] inline-flex items-center gap-1 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Lihat PDF
                            </a>
                        </div>
                    </div>
                    <p data-file-error class="hidden text-[11px] font-medium text-rose-600"></p>
                    @error('document_file')
                        <p class="text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- File 2: Surat Pernyataan Bebas Beasiswa -->
                @php
                    $hasExistingStatement = $isEditing && !empty($application->statement_file);
                @endphp
                <div class="border border-slate-200 rounded-xl p-4 space-y-3" data-file-box="statement_file" data-required-file="true">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <p class="text-xs font-bold text-slate-800">2. Surat Pernyataan Tidak Menerima Beasiswa Lain <span class="text-rose-500">*</span></p>
                            <p class="text-[11px] text-slate-400">Bermaterai Rp 10.000 dan ditandatangani pemohon.</p>
                        </div>
                        <div class="shrink-0">
                            <label class="cursor-pointer px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold inline-flex items-center gap-2 transition-all">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span data-btn-label>{{ $hasExistingStatement ? 'Ganti Berkas PDF' : 'Pilih Berkas PDF' }}</span>
                                <input type="file" name="statement_file" accept=".pdf,application/pdf" {{ $isEditing ? '' : 'required' }} class="hidden js-pdf-input">
                            </label>
                        </div>
                    </div>

                    <!-- Box Konfirmasi & Pratinjau Berkas 2 -->
                    <div data-preview-panel class="{{ $hasExistingStatement ? '' : 'hidden' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50/60 px-3.5 py-2.5 text-xs">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="min-w-0">
                                <p data-file-name class="font-semibold text-slate-800 truncate">
                                    {{ $hasExistingStatement ? basename($application->statement_file) : '' }}
                                </p>
                                <p data-file-meta class="text-[11px] text-emerald-700">
                                    {{ $hasExistingStatement ? 'Berkas tersimpan · Siap diverifikasi' : '' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a data-preview-link href="{{ $hasExistingStatement ? route('files.application', [$application, 'statement']) : '#' }}" target="_blank" rel="noopener noreferrer"
                               class="px-3 py-1.5 rounded-lg bg-white border border-emerald-200 text-emerald-700 hover:bg-emerald-100 font-semibold text-[11px] inline-flex items-center gap-1 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Lihat PDF
                            </a>
                        </div>
                    </div>
                    <p data-file-error class="hidden text-[11px] font-medium text-rose-600"></p>
                    @error('statement_file')
                        <p class="text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- File 3: Sertifikat Prestasi / Keaktifan Organisasi (Opsional) -->
                @php
                    $hasExistingAchievement = $isEditing && !empty($application->achievement_file);
                @endphp
                <div class="border border-slate-200 rounded-xl p-4 space-y-3" data-file-box="achievement_file">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2">
                                <p class="text-xs font-bold text-slate-800">3. Sertifikat Prestasi / Bukti Keaktifan Organisasi</p>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600">Opsional</span>
                            </div>
                            <p class="text-[11px] text-slate-400">Jika tidak diunggah, Tim Penilai dapat memberi nilai 0 pada komponen prestasi tanpa menghalangi pendaftaran.</p>
                        </div>
                        <div class="shrink-0">
                            <label class="cursor-pointer px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold inline-flex items-center gap-2 transition-all">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span data-btn-label>{{ $hasExistingAchievement ? 'Ganti Berkas PDF' : 'Pilih Berkas PDF' }}</span>
                                <input type="file" name="achievement_file" accept=".pdf,application/pdf" class="hidden js-pdf-input">
                            </label>
                        </div>
                    </div>

                    <div data-preview-panel class="{{ $hasExistingAchievement ? '' : 'hidden' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50/60 px-3.5 py-2.5 text-xs">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="min-w-0">
                                <p data-file-name class="font-semibold text-slate-800 truncate">
                                    {{ $hasExistingAchievement ? basename($application->achievement_file) : '' }}
                                </p>
                                <p data-file-meta class="text-[11px] text-emerald-700">
                                    {{ $hasExistingAchievement ? 'Berkas opsional tersimpan · Siap dinilai' : '' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a data-preview-link href="{{ $hasExistingAchievement ? route('files.application', [$application, 'achievement']) : '#' }}" target="_blank" rel="noopener noreferrer"
                               class="px-3 py-1.5 rounded-lg bg-white border border-emerald-200 text-emerald-700 hover:bg-emerald-100 font-semibold text-[11px] inline-flex items-center gap-1 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Lihat PDF
                            </a>
                        </div>
                    </div>
                    <p data-file-error class="hidden text-[11px] font-medium text-rose-600"></p>
                    @error('achievement_file')
                        <p class="text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- File 4: Motivation Letter (Wajib) -->
                @php
                    $hasExistingMotivation = $isEditing && !empty($application->motivation_letter_file);
                @endphp
                <div class="border border-slate-200 rounded-xl p-4 space-y-3" data-file-box="motivation_letter_file" data-required-file="true">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <p class="text-xs font-bold text-slate-800">4. Motivation Letter <span class="text-rose-500">*</span></p>
                            <p class="text-[11px] text-slate-400">Dasar penilaian komitmen dan urgensi kebutuhan beasiswa oleh Tim Penilai.</p>
                        </div>
                        <div class="shrink-0">
                            <label class="cursor-pointer px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold inline-flex items-center gap-2 transition-all">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span data-btn-label>{{ $hasExistingMotivation ? 'Ganti Berkas PDF' : 'Pilih Berkas PDF' }}</span>
                                <input type="file" name="motivation_letter_file" accept=".pdf,application/pdf" {{ $isEditing ? '' : 'required' }} class="hidden js-pdf-input">
                            </label>
                        </div>
                    </div>

                    <div data-preview-panel class="{{ $hasExistingMotivation ? '' : 'hidden' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50/60 px-3.5 py-2.5 text-xs">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="min-w-0">
                                <p data-file-name class="font-semibold text-slate-800 truncate">
                                    {{ $hasExistingMotivation ? basename($application->motivation_letter_file) : '' }}
                                </p>
                                <p data-file-meta class="text-[11px] text-emerald-700">
                                    {{ $hasExistingMotivation ? 'Berkas tersimpan · Siap dinilai' : '' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a data-preview-link href="{{ $hasExistingMotivation ? route('files.application', [$application, 'motivation']) : '#' }}" target="_blank" rel="noopener noreferrer"
                               class="px-3 py-1.5 rounded-lg bg-white border border-emerald-200 text-emerald-700 hover:bg-emerald-100 font-semibold text-[11px] inline-flex items-center gap-1 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Lihat PDF
                            </a>
                        </div>
                    </div>
                    <p data-file-error class="hidden text-[11px] font-medium text-rose-600"></p>
                    @error('motivation_letter_file')
                        <p class="text-[11px] font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Ringkasan Status Kelengkapan Berkas Sebelum Kirim -->
                @php
                    $allRequiredReady = $hasExistingDoc && $hasExistingStatement && $hasExistingMotivation;
                @endphp
                <div id="files-confirmation-summary" class="rounded-xl border border-slate-200 bg-slate-50/80 p-4 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-bold text-slate-700">Konfirmasi Kelengkapan Berkas</p>
                        <span id="files-ready-badge" class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $allRequiredReady ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $allRequiredReady ? '3 / 3 Berkas Wajib Siap' : 'Menunggu Berkas Wajib PDF' }}
                        </span>
                    </div>
                    <p id="files-ready-hint" class="text-[11px] text-slate-500 mt-1">
                        {{ $allRequiredReady ? 'Silakan klik "Lihat PDF" pada masing-masing berkas untuk memastikan isi dokumen sudah benar sebelum mengirim.' : 'Lengkapi 3 berkas PDF wajib (KHS, Surat Pernyataan, Motivation Letter). Sertifikat Prestasi bersifat opsional.' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- 4. Pernyataan Kejujuran & Submit -->
        <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="declaration" value="1" required {{ $isBlocked ? 'disabled' : '' }} class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span class="text-xs text-slate-600 leading-snug">
                    Saya menyatakan bahwa seluruh berkas yang diunggah adalah sah dan benar. Jika terbukti ada manipulasi, saya bersedia menerima sanksi akademik sesuai aturan FMIPA Unila.
                </span>
            </label>

            <button type="submit"
                {{ $isBlocked ? 'disabled' : '' }}
                class="px-6 py-3 rounded-xl {{ $isBlocked ? 'bg-slate-300 text-slate-500 cursor-not-allowed' : 'bg-blue-600 text-white hover:bg-blue-700 shadow-sm shadow-blue-200' }} font-bold text-xs shrink-0 flex items-center gap-2 transition-all">
                <span>{{ $isEditing ? 'Simpan Perubahan' : 'Kirim Pengajuan' }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileBoxes = document.querySelectorAll('[data-file-box]');
    const badge = document.getElementById('files-ready-badge');
    const hint = document.getElementById('files-ready-hint');
    const objectUrls = new Map();

    function formatSize(bytes) {
        if (bytes >= 1024 * 1024) {
            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        }
        return Math.max(1, Math.round(bytes / 1024)) + ' KB';
    }

    function updateSummary() {
        const requiredBoxes = document.querySelectorAll('[data-required-file="true"]');
        let requiredReadyCount = 0;
        requiredBoxes.forEach((box) => {
            const panel = box.querySelector('[data-preview-panel]');
            if (panel && !panel.classList.contains('hidden')) {
                requiredReadyCount++;
            }
        });

        const optionalBox = document.querySelector('[data-file-box="achievement_file"]');
        const optionalReady = optionalBox && !optionalBox.querySelector('[data-preview-panel]')?.classList.contains('hidden');

        if (!badge || !hint) return;

        if (requiredReadyCount === requiredBoxes.length) {
            badge.textContent = `${requiredReadyCount} / ${requiredBoxes.length} Berkas Wajib Siap` + (optionalReady ? ' (+1 Opsional)' : '');
            badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700';
            hint.textContent = 'Periksa kembali pratinjau PDF di atas untuk memastikan file tidak tertukar sebelum mengirim pengajuan.';
        } else {
            badge.textContent = `${requiredReadyCount} / ${requiredBoxes.length} Berkas Wajib Terpilih`;
            badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700';
            hint.textContent = 'Lengkapi 3 berkas PDF wajib (KHS, Surat Pernyataan, Motivation Letter). Sertifikat Prestasi bersifat opsional.';
        }
    }

    fileBoxes.forEach((box) => {
        const key = box.getAttribute('data-file-box');
        const input = box.querySelector('.js-pdf-input');
        const btnLabel = box.querySelector('[data-btn-label]');
        const panel = box.querySelector('[data-preview-panel]');
        const nameEl = box.querySelector('[data-file-name]');
        const metaEl = box.querySelector('[data-file-meta]');
        const previewLink = box.querySelector('[data-preview-link]');
        const errorEl = box.querySelector('[data-file-error]');

        if (!input) return;

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            errorEl.classList.add('hidden');
            errorEl.textContent = '';

            if (!file) return;

            if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                errorEl.textContent = 'Format file harus PDF.';
                errorEl.classList.remove('hidden');
                this.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                errorEl.textContent = 'Ukuran file melebihi batas maksimal 2 MB.';
                errorEl.classList.remove('hidden');
                this.value = '';
                return;
            }

            if (objectUrls.has(key)) {
                URL.revokeObjectURL(objectUrls.get(key));
            }

            const blobUrl = URL.createObjectURL(file);
            objectUrls.set(key, blobUrl);

            nameEl.textContent = file.name;
            metaEl.textContent = `PDF · ${formatSize(file.size)} · Siap dikirim`;
            previewLink.href = blobUrl;
            btnLabel.textContent = 'Ganti Berkas PDF';
            panel.classList.remove('hidden');

            updateSummary();
        });
    });

    updateSummary();
});
</script>
@endsection