@extends('layouts.app')

@section('title', 'Detail Verifikasi')

@section('content')
<div class="space-y-6">

    <a href="{{ auth()->user()->role === 'admin' ? route('verifikasi.akhir') : (auth()->user()->role === 'tim_penilai' ? route('penilaian.index') : route('verifikasi.awal')) }}"
       class="text-sm text-blue-600 font-medium">
        ← Kembali ke {{ auth()->user()->role === 'tim_penilai' ? 'Daftar Penilaian' : 'Verifikasi' }}
    </a>

    <div>
        <h1 class="text-2xl font-bold text-slate-800 mt-4">Detail Pengajuan Beasiswa</h1>
        <p class="text-sm text-slate-500 mt-1">
            Periksa informasi mahasiswa dan dokumen persyaratan.
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl p-6">

        <h2 class="font-bold text-slate-800 mb-5">Informasi Mahasiswa</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-xs text-slate-400">Nama Mahasiswa</p>
                <p class="font-semibold text-slate-800 mt-1">
                    {{ $application->user->name }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Email</p>
                <p class="font-semibold text-slate-800 mt-1">
                    {{ $application->user->email }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Program Beasiswa</p>
                <p class="font-semibold text-slate-800 mt-1">
                    {{ $application->scholarship->name }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">IPK Mahasiswa</p>
                <p class="font-bold {{ $application->gpa_score >= $application->scholarship->min_gpa ? 'text-emerald-600' : 'text-rose-600' }} mt-1 text-base">
                    {{ number_format($application->gpa_score, 2) }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Minimal IPK Beasiswa</p>
                <p class="font-bold text-amber-600 mt-1 text-base">
                    {{ number_format($application->scholarship->min_gpa, 2) }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Status Pengajuan</p>
                <p class="font-semibold text-blue-600 mt-1">
                    {{ ucwords(str_replace('_', ' ', $application->status)) }}
                </p>
            </div>

        </div>

    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6">

        <h2 class="font-bold text-slate-800 mb-5">Dokumen Persyaratan</h2>

        <div class="space-y-4">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-slate-50 rounded-xl">
                <div>
                    <p class="font-semibold text-slate-700 text-sm">Berkas Pendaftaran (Transkrip / KHS)</p>
                    <p class="text-xs text-slate-400 mt-1">Dokumen persyaratan akademik mahasiswa</p>
                </div>

                @if($application->document_file)
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="openPdfModal('Berkas Pendaftaran (Transkrip / KHS)', '{{ route('files.application', [$application, 'application']) }}')"
                                class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-100 transition">
                            Pratinjau Modal
                        </button>
                        <a href="{{ route('files.application', [$application, 'application']) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold text-center hover:bg-blue-700 transition">
                            Lihat Dokumen
                        </a>
                    </div>
                @else
                    <span class="text-xs text-red-500">Dokumen belum tersedia</span>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-slate-50 rounded-xl">
                <div>
                    <p class="font-semibold text-slate-700 text-sm">Surat Pernyataan</p>
                    <p class="text-xs text-slate-400 mt-1">Surat pernyataan tidak sedang menerima beasiswa lain</p>
                </div>

                @if($application->statement_file)
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="openPdfModal('Surat Pernyataan', '{{ route('files.application', [$application, 'statement']) }}')"
                                class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-100 transition">
                            Pratinjau Modal
                        </button>
                        <a href="{{ route('files.application', [$application, 'statement']) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold text-center hover:bg-blue-700 transition">
                            Lihat Dokumen
                        </a>
                    </div>
                @else
                    <span class="text-xs text-slate-400">Belum tersedia</span>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-slate-50 rounded-xl">
                <div>
                    <p class="font-semibold text-slate-700 text-sm">Sertifikat Prestasi / Keaktifan Organisasi <span class="text-xs font-normal text-slate-400">(Opsional)</span></p>
                    <p class="text-xs text-slate-400 mt-1">Dasar penilaian komponen Prestasi &amp; Keaktifan (bobot 30%)</p>
                </div>

                @if($application->achievement_file)
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="openPdfModal('Sertifikat Prestasi / Keaktifan Organisasi', '{{ route('files.application', [$application, 'achievement']) }}')"
                                class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-100 transition">
                            Pratinjau Modal
                        </button>
                        <a href="{{ route('files.application', [$application, 'achievement']) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold text-center hover:bg-blue-700 transition">
                            Lihat Dokumen
                        </a>
                    </div>
                @else
                    <span class="text-xs text-slate-400">Tidak dilampirkan (dapat dinilai 0)</span>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-slate-50 rounded-xl">
                <div>
                    <p class="font-semibold text-slate-700 text-sm">Motivation Letter</p>
                    <p class="text-xs text-slate-400 mt-1">Dasar penilaian komponen Motivation Letter (bobot 30%)</p>
                </div>

                @if($application->motivation_letter_file)
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="openPdfModal('Motivation Letter', '{{ route('files.application', [$application, 'motivation']) }}')"
                                class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-100 transition">
                            Pratinjau Modal
                        </button>
                        <a href="{{ route('files.application', [$application, 'motivation']) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold text-center hover:bg-blue-700 transition">
                            Lihat Dokumen
                        </a>
                    </div>
                @else
                    <span class="text-xs text-slate-400">Belum tersedia</span>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-slate-50 rounded-xl">
                <div>
                    <p class="font-semibold text-slate-700 text-sm">Surat Rekomendasi Admin</p>
                    <p class="text-xs text-slate-400 mt-1">Diterbitkan oleh Subbag Kemahasiswaan setelah disetujui</p>
                </div>

                @if($application->recommendation_letter_file)
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="openPdfModal('Surat Rekomendasi Admin', '{{ route('files.application', [$application, 'recommendation']) }}')"
                                class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-100 transition">
                            Pratinjau Modal
                        </button>
                        <a href="{{ route('files.application', [$application, 'recommendation']) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold text-center hover:bg-blue-700 transition">
                            Lihat Dokumen
                        </a>
                    </div>
                @else
                    <span class="text-xs text-slate-400">Belum tersedia</span>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-slate-50 rounded-xl">
                <div>
                    <p class="font-semibold text-slate-700 text-sm">Bukti Kelolosan Resmi</p>
                    <p class="text-xs text-slate-400 mt-1">Surat atau bukti penerimaan dari penyelenggara</p>
                </div>

                @if($application->acceptance_proof_file)
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="openPdfModal('Bukti Kelolosan Resmi', '{{ route('files.application', [$application, 'acceptance']) }}')"
                                class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-100 transition">
                            Pratinjau Modal
                        </button>
                        <a href="{{ route('files.application', [$application, 'acceptance']) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold text-center hover:bg-blue-700 transition">
                            Lihat Bukti
                        </a>
                    </div>
                @else
                    <span class="text-xs text-red-500">Belum diunggah</span>
                @endif
            </div>

        </div>

    </div>

    @if($application->final_score !== null)
    <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-slate-800">Hasil Penilaian Berbobot (Tim Penilai)</h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Dinilai oleh {{ $application->reviewer?->name ?? 'Tim Penilai' }}
                    {{ $application->reviewed_at ? '· '.$application->reviewed_at->format('d M Y H:i') : '' }}
                </p>
            </div>
            @if(isset($computedRank) && $computedRank)
                @php
                    $quota = $application->scholarship->quota;
                    $inQuota = $quota === null || $computedRank <= $quota;
                @endphp
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $inQuota ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                    Peringkat #{{ $computedRank }} {{ $totalRanked ? 'dari '.$totalRanked : '' }}
                    @if($quota !== null)
                        · {{ $inQuota ? 'Masuk Kuota ('.$quota.')' : 'Di Luar Kuota ('.$quota.')' }}
                    @endif
                </span>
            @endif
        </div>
        @php
            $wAcad = $application->academic_weight ?? 40;
            $wAch = $application->achievement_weight ?? 30;
            $wMot = $application->motivation_weight ?? 30;
        @endphp
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase">Akademik ({{ $wAcad }}%)</p>
                <p class="text-xl font-extrabold text-slate-800 mt-1">{{ number_format((float) $application->academic_score, 2) }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase">Prestasi ({{ $wAch }}%)</p>
                <p class="text-xl font-extrabold text-slate-800 mt-1">{{ number_format((float) $application->achievement_score, 2) }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase">Motivation ({{ $wMot }}%)</p>
                <p class="text-xl font-extrabold text-slate-800 mt-1">{{ number_format((float) $application->motivation_score, 2) }}</p>
            </div>
            <div class="rounded-xl bg-blue-50 border border-blue-200 p-4">
                <p class="text-[11px] font-bold text-blue-600 uppercase">Skor Akhir</p>
                <p class="text-2xl font-extrabold text-blue-700 mt-1">{{ number_format((float) $application->final_score, 2) }}</p>
            </div>
        </div>
        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-4">
            <p class="text-xs font-bold text-slate-700">Catatan Umpan Balik Tim Penilai</p>
            <p class="text-sm text-slate-600 mt-1 whitespace-pre-line">{{ $application->reviewer_notes ?: 'Tidak ada catatan tambahan.' }}</p>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-white border border-slate-200 rounded-2xl p-6">
            <h2 class="font-bold text-slate-800 mb-2">Catatan Dosen PA</h2>
            <p class="text-sm text-slate-600 whitespace-pre-line">{{ $application->dosen_notes ?: 'Belum ada catatan.' }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6">
            <h2 class="font-bold text-slate-800 mb-2">Catatan Admin</h2>
            <p class="text-sm text-slate-600 whitespace-pre-line">{{ $application->admin_notes ?: 'Belum ada catatan.' }}</p>
        </div>
    </div>

    @if(auth()->user()->role === 'tim_penilai' && $application->status === 'verified_by_dosen')
    @php
        $autoAcademicScore = \App\Models\ScholarshipApplication::calculateAcademicScore((float) $application->gpa_score);
        $wAcad = (int) ($application->scholarship->academic_weight ?? 40);
        $wAch = (int) ($application->scholarship->achievement_weight ?? 30);
        $wMot = (int) ($application->scholarship->motivation_weight ?? 30);
    @endphp
    <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-slate-800">Form Penilaian Berbobot Tim Penilai</h2>
                <p class="text-sm text-slate-500 mt-1">Skor Akademik dihitung otomatis dari IPK. Input nilai Prestasi &amp; Keaktifan serta Motivation Letter pada skala 0–100.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 shrink-0">
                Bobot Beasiswa (Admin): {{ $wAcad }}% · {{ $wAch }}% · {{ $wMot }}%
            </span>
        </div>

        <form action="{{ route('penilaian.store', $application) }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                    <label class="block text-xs font-semibold text-slate-500">Skor Akademik ({{ $wAcad }}%)</label>
                    <p class="text-2xl font-extrabold text-slate-800 mt-1" id="calc-academic"
                       data-val="{{ $autoAcademicScore }}"
                       data-w-acad="{{ $wAcad }}"
                       data-w-ach="{{ $wAch }}"
                       data-w-mot="{{ $wMot }}">{{ number_format($autoAcademicScore, 2) }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">({{ number_format((float) $application->gpa_score, 2) }} / 4.00) × 100</p>
                </div>

                <div>
                    <label for="achievement_score" class="block text-xs font-semibold text-slate-700 mb-1.5">Skor Prestasi ({{ $wAch }}%) <span class="text-rose-500">*</span></label>
                    <input id="achievement_score" name="achievement_score" type="number" min="0" max="100" step="0.01" required
                           value="{{ old('achievement_score', $application->achievement_file ? '' : '0') }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold focus:border-blue-500 focus:ring-blue-500">
                    <p class="text-[11px] text-slate-400 mt-1">{{ $application->achievement_file ? 'Rentang 0–100.' : 'Tidak ada berkas prestasi; dapat diberi 0.' }}</p>
                    @error('achievement_score') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="motivation_score" class="block text-xs font-semibold text-slate-700 mb-1.5">Skor Motivation ({{ $wMot }}%) <span class="text-rose-500">*</span></label>
                    <input id="motivation_score" name="motivation_score" type="number" min="0" max="100" step="0.01" required
                           value="{{ old('motivation_score') }}"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold focus:border-blue-500 focus:ring-blue-500">
                    <p class="text-[11px] text-slate-400 mt-1">Rentang 0–100.</p>
                    @error('motivation_score') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="rounded-xl bg-blue-50 border border-blue-200 p-4">
                    <label class="block text-xs font-bold text-blue-700">Estimasi Skor Akhir</label>
                    <p class="text-2xl font-extrabold text-blue-700 mt-1" id="calc-final">{{ number_format($autoAcademicScore * ($wAcad / 100), 2) }}</p>
                    <p class="text-[11px] text-blue-600 mt-0.5">{{ $wAcad }}% + {{ $wAch }}% + {{ $wMot }}%</p>
                </div>
            </div>

            <div>
                <label for="reviewer_notes" class="block text-sm font-semibold text-slate-700 mb-2">Catatan Umpan Balik Tim Penilai</label>
                <textarea id="reviewer_notes" name="reviewer_notes" rows="4"
                          class="w-full border border-slate-200 rounded-xl p-4 text-sm focus:border-blue-500 focus:ring-blue-500"
                          placeholder="Tuliskan umpan balik objektif terhadap prestasi dan motivation letter pendaftar...">{{ old('reviewer_notes') }}</textarea>
                @error('reviewer_notes') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition-colors">
                    Simpan Penilaian &amp; Teruskan ke Admin
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const acadEl = document.getElementById('calc-academic');
            const academic = parseFloat(acadEl?.dataset.val || '0');
            const wAcad = parseInt(acadEl?.dataset.wAcad || '40', 10) / 100;
            const wAch = parseInt(acadEl?.dataset.wAch || '30', 10) / 100;
            const wMot = parseInt(acadEl?.dataset.wMot || '30', 10) / 100;
            const achInput = document.getElementById('achievement_score');
            const motInput = document.getElementById('motivation_score');
            const finalEl = document.getElementById('calc-final');

            function recalc() {
                const ach = Math.min(100, Math.max(0, parseFloat(achInput?.value || '0') || 0));
                const mot = Math.min(100, Math.max(0, parseFloat(motInput?.value || '0') || 0));
                const totalScore = (academic * wAcad) + (ach * wAch) + (mot * wMot);
                if (finalEl) finalEl.textContent = totalScore.toFixed(2);
            }

            achInput?.addEventListener('input', recalc);
            motInput?.addEventListener('input', recalc);
            recalc();
        });
    </script>
    @endif

    @if(auth()->user()->role === 'dosen_pa' && $application->status === 'pending')

    <div class="bg-white border border-slate-200 rounded-2xl p-6">

        <h2 class="font-bold text-slate-800 mb-2">Keputusan Dosen PA</h2>

        <p class="text-sm text-slate-500 mb-5">
            Berikan keputusan berdasarkan hasil pemeriksaan dokumen mahasiswa.
        </p>

        <form action="{{ route('verifikasi.dosen', $application->id) }}"
              method="POST" class="space-y-5">

            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Catatan Verifikasi
                </label>

                <textarea name="dosen_notes" rows="4"
                          class="w-full border border-slate-200 rounded-xl p-4 text-sm"
                          placeholder="Masukkan catatan atau alasan penolakan...">{{ old('dosen_notes') }}</textarea>
            </div>

            @error('decision')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror

            <div class="flex flex-col sm:flex-row justify-end gap-3">

                <button name="decision" value="reject"
                        class="px-6 py-3 bg-red-50 text-red-600 rounded-xl text-sm font-semibold">
                    Tolak Berkas
                </button>

                <button name="decision" value="verify"
                        class="px-6 py-3 bg-blue-600 text-white rounded-xl text-sm font-semibold">
                    Verifikasi Berkas
                </button>

            </div>

        </form>

    </div>

    @endif

    @if(auth()->user()->role == 'admin' && in_array($application->status, ['assessed_by_reviewer', 'loa_submitted'], true))

    <div class="bg-white border border-slate-200 rounded-2xl p-6">

        <h2 class="font-bold text-slate-800 mb-2">{{ $application->status === 'assessed_by_reviewer' ? 'Penetapan Kelolosan & Surat Rekomendasi Admin' : 'Konfirmasi LoA/SK' }}</h2>

        <p class="text-sm text-slate-500 mb-5">
            {{ $application->status === 'assessed_by_reviewer' ? 'Unggah surat rekomendasi bagi pendaftar yang lolos kuota atau tetapkan tidak lolos kuota.' : 'Periksa bukti kelolosan resmi sebelum menetapkan mahasiswa sebagai Awardee.' }}
        </p>

        @if($application->status === 'assessed_by_reviewer')
            <div class="mb-5 p-4 bg-blue-50 border border-blue-100 rounded-xl">
                <p class="text-sm text-blue-700">
                    Berkas telah diverifikasi Dosen PA dan dinilai oleh Tim Penilai (Skor Akhir: <strong>{{ number_format((float) $application->final_score, 2) }}</strong>{{ isset($computedRank) && $computedRank ? ' · Peringkat #'.$computedRank : '' }}).
                </p>
            </div>
        @endif

        <form action="{{ route('verifikasi.admin', $application->id) }}"
              method="POST" enctype="multipart/form-data" class="space-y-5">

            @csrf

            @if($application->status === 'assessed_by_reviewer')
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Surat Rekomendasi (PDF)</label>
                    <input type="file" name="recommendation_letter_file" accept=".pdf,application/pdf" required class="block w-full text-sm text-slate-600">
                    @error('recommendation_letter_file')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            @elseif($application->status === 'loa_submitted')
                @if(! $application->scholarship->duration_months)
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800">
                        Durasi beasiswa belum diatur.
                        <a href="{{ route('beasiswa.edit', $application->scholarship) }}" class="font-bold underline hover:text-amber-900">Atur durasi</a>
                        sebelum menetapkan Awardee.
                    </div>
                @endif
                <div>
                    <label for="award_start_date" class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Mulai Beasiswa <span class="text-rose-500">*</span></label>
                    <input id="award_start_date" type="date" name="award_start_date" value="{{ old('award_start_date', $application->award_start_date?->format('Y-m-d')) }}" required class="w-full sm:w-64 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                    @if($application->scholarship->duration_months)
                        <p class="mt-1 text-xs text-slate-400">Durasi {{ $application->scholarship->duration_months }} bulan. Masa berlaku beasiswa dan jadwal alumni dihitung dari tanggal ini.</p>
                    @endif
                    @error('award_start_date')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Catatan Admin
                </label>

                <textarea name="admin_notes" rows="4"
                          class="w-full border border-slate-200 rounded-xl p-4 text-sm"
                          placeholder="Masukkan catatan verifikasi...">{{ old('admin_notes') }}</textarea>
            </div>

            @error('decision')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror

            <div class="flex flex-col sm:flex-row justify-end gap-3">

                <button name="decision" value="reject" formnovalidate
                        class="px-6 py-3 bg-red-50 text-red-600 rounded-xl text-sm font-semibold">
                    Tolak Pengajuan
                </button>

                <button name="decision" value="approve"
                        class="px-6 py-3 bg-emerald-600 text-white rounded-xl text-sm font-semibold">
                    {{ $application->status === 'assessed_by_reviewer' ? 'Setujui & Terbitkan Rekomendasi' : 'Tetapkan Awardee' }}
                </button>

            </div>

        </form>

    </div>

    @endif

</div>

<!-- Modal Pratinjau PDF -->
<div id="pdfPreviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl overflow-hidden flex flex-col max-h-[90vh]">
        <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-200">
            <h3 id="pdfModalTitle" class="text-sm font-bold text-slate-800">Pratinjau Dokumen</h3>
            <div class="flex items-center gap-3">
                <a id="pdfModalNewTab" href="#" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-blue-600 hover:underline">
                    Buka di Tab Baru ↗
                </a>
                <button type="button" onclick="closePdfModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    ✕
                </button>
            </div>
        </div>
        <div class="flex-1 bg-slate-100">
            <iframe id="pdfModalFrame" src="" class="w-full h-[75vh] border-0"></iframe>
        </div>
    </div>
</div>

<script>
function openPdfModal(title, url) {
    const modal = document.getElementById('pdfPreviewModal');
    document.getElementById('pdfModalTitle').textContent = title;
    document.getElementById('pdfModalFrame').src = url;
    document.getElementById('pdfModalNewTab').href = url;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closePdfModal() {
    const modal = document.getElementById('pdfPreviewModal');
    document.getElementById('pdfModalFrame').src = '';
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('pdfPreviewModal')?.addEventListener('click', function (e) {
    if (e.target === this) {
        closePdfModal();
    }
});
</script>
@endsection