@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
@php
    $modeBadge = match ($studentMode) {
        'alumni_awardee' => [
            'label' => 'Alumni Awardee (Lulus)',
            'bg' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'dot' => 'bg-indigo-600',
        ],
        'alumni_awardee_active' => [
            'label' => 'Alumni Awardee (Masih Kuliah)',
            'bg' => 'bg-violet-50 text-violet-700 border-violet-200',
            'dot' => 'bg-violet-600',
        ],
        'alumni_umum' => [
            'label' => 'Alumni (Lulus)',
            'bg' => 'bg-slate-100 text-slate-700 border-slate-200',
            'dot' => 'bg-slate-500',
        ],
        'awardee' => [
            'label' => 'Awardee Aktif',
            'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'dot' => 'bg-emerald-600',
        ],
        default => [
            'label' => 'Mahasiswa Umum (Calon Pendaftar)',
            'bg' => 'bg-blue-50 text-blue-700 border-blue-200',
            'dot' => 'bg-blue-600',
        ],
    };

    $latestIpk = $latestEvaluation?->ipk_score ?? $activeApplication?->gpa_score;
    $latestEws = strtolower((string) ($latestEvaluation?->ews_status ?? 'aman'));
@endphp

<div class="space-y-8">
    <!-- Header & Badge Mode -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Halo, {{ $student->name }}!</h1>
            <p class="text-xs text-slate-500 mt-1">
                @if($studentMode === 'alumni_awardee')
                    Portal Alumni Awardee FMIPA Unila. Lihat arsip akademik dan perbarui data Tracer Study Anda.
                @elseif($studentMode === 'alumni_awardee_active')
                    Anda masih berstatus mahasiswa dan dapat mengajukan beasiswa lain selama memenuhi persyaratan.
                @elseif($studentMode === 'awardee')
                    Pantau informasi beasiswa aktif, laporkan KHS semesteran, dan cek status Early Warning System (EWS).
                @elseif($studentMode === 'alumni_umum')
                    Status akademik Anda tercatat Lulus. Pengajuan rekomendasi beasiswa baru telah ditutup.
                @else
                    Eksplorasi katalog beasiswa FMIPA, ajukan surat rekomendasi, dan pantau progres verifikasi Anda.
                @endif
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold border {{ $modeBadge['bg'] }}">
                <span class="w-2 h-2 rounded-full {{ $modeBadge['dot'] }}"></span>
                Status: {{ $modeBadge['label'] }}
            </span>
        </div>
    </div>

    <!-- Banner Kontekstual Sesuai Mode -->
    @if($studentMode === 'awardee')
        @php
            $ewsBanner = match ($latestEws) {
                'kritis' => [
                    'wrap' => 'bg-rose-50 border-rose-200',
                    'icon' => 'bg-rose-600 text-white',
                    'title' => 'text-rose-900',
                    'desc' => 'text-rose-700',
                    'heading' => 'Peringatan Akademik EWS: Status KRITIS',
                    'text' => 'IPK/IPS Anda berada di bawah batas aman beasiswa. Segera lakukan konseling akademik dengan Dosen PA dan unggah KHS terbaru.',
                ],
                'warning' => [
                    'wrap' => 'bg-amber-50 border-amber-200',
                    'icon' => 'bg-amber-600 text-white',
                    'title' => 'text-amber-900',
                    'desc' => 'text-amber-700',
                    'heading' => 'Perhatian Akademik EWS: Status WARNING',
                    'text' => 'Performa akademik memerlukan perhatian agar status Awardee tetap aman. Periksa catatan evaluasi Dosen PA Anda.',
                ],
                default => [
                    'wrap' => 'bg-blue-50 border-blue-200',
                    'icon' => 'bg-blue-600 text-white',
                    'title' => 'text-blue-900',
                    'desc' => 'text-blue-700',
                    'heading' => 'Kewajiban Pelaporan KHS Semesteran Awardee',
                    'text' => 'Unggah KHS terbaru beserta nilai IPS/IPK setiap akhir semester untuk pemantauan EWS. Pengajuan rekomendasi baru otomatis dikunci selama masa penerimaan.',
                ],
            };
        @endphp
        <div class="border rounded-2xl p-4 flex items-start gap-4 {{ $ewsBanner['wrap'] }}">
            <div class="p-2 rounded-xl shrink-0 mt-0.5 {{ $ewsBanner['icon'] }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h4 class="text-xs font-bold {{ $ewsBanner['title'] }}">{{ $ewsBanner['heading'] }}</h4>
                    <p class="text-[11px] mt-0.5 {{ $ewsBanner['desc'] }}">{{ $ewsBanner['text'] }}</p>
                </div>
                <a href="{{ route('mahasiswa.akademik.upload') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-600 text-white rounded-xl text-xs font-semibold hover:bg-blue-700 shrink-0">
                    <span>Unggah KHS</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    @elseif($studentMode === 'alumni_awardee')
        <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-4 flex items-start gap-4">
            <div class="p-2 bg-indigo-600 text-white rounded-xl shrink-0 mt-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h4 class="text-xs font-bold text-indigo-900">Tracer Study & Jejaring Alumni Awardee FMIPA</h4>
                    <p class="text-[11px] text-indigo-700 mt-0.5">
                        {{ $tracer ? 'Data Tracer Study Anda sudah tercatat. Anda dapat memperbarui karier atau status kesediaan berbagi (opt-in) kapan saja.' : 'Lengkapi formulir Tracer Study alumni penerima beasiswa dan tentukan kesediaan Anda untuk tampil di direktori publik.' }}
                    </p>
                </div>
                <a href="{{ route('mahasiswa.tracer.form') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-600 text-white rounded-xl text-xs font-semibold hover:bg-indigo-700 shrink-0">
                    <span>{{ $tracer ? 'Perbarui Tracer Study' : 'Isi Tracer Study' }}</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    @elseif($studentMode === 'alumni_awardee_active')
        <div class="bg-violet-50 border border-violet-200 rounded-2xl p-4 flex items-start gap-4">
            <div class="p-2 bg-violet-600 text-white rounded-xl shrink-0 mt-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6m15 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h4 class="text-xs font-bold text-violet-900">Alumni Awardee · Masih Aktif Kuliah</h4>
                    <p class="text-[11px] text-violet-700 mt-0.5">Riwayat beasiswa sebelumnya tetap tercatat. Anda dapat mengajukan beasiswa lain selama status akademik belum lulus dan memenuhi persyaratan.</p>
                </div>
                <a href="{{ route('mahasiswa.beasiswa.katalog') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-violet-600 text-white rounded-xl text-xs font-semibold hover:bg-violet-700 shrink-0">
                    <span>Lihat Katalog Beasiswa</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    @elseif($studentMode === 'mahasiswa_umum')
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-start gap-4">
            <div class="p-2 bg-blue-600 text-white rounded-xl shrink-0 mt-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div class="flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h4 class="text-xs font-bold text-blue-900">Pengajuan Surat Rekomendasi Beasiswa FMIPA</h4>
                    <p class="text-[11px] text-blue-700 mt-0.5">Pilih program beasiswa aktif pada katalog, unggah berkas persyaratan, dan pantau persetujuan berjenjang dari Dosen PA hingga Admin Fakultas.</p>
                </div>
                <a href="{{ route('mahasiswa.beasiswa.katalog') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-600 text-white rounded-xl text-xs font-semibold hover:bg-blue-700 shrink-0">
                    <span>Eksplorasi Katalog</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    @endif

    <!-- 1. Akses Umum: Ringkasan Data Akademik Profil (Read-Only) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Identitas Akademik</p>
            <h3 class="text-base font-extrabold text-slate-800 mt-1">{{ $student->nim_nip ?: 'NPM Belum Diisi' }}</h3>
            <p class="text-[11px] text-slate-500 font-medium mt-1">{{ $student->major ?: 'FMIPA Unila' }} · {{ ucfirst($student->academic_status ?: 'aktif') }}</p>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Dosen Pembimbing Akademik</p>
            <h3 class="text-sm font-bold text-slate-800 mt-1 leading-snug">{{ $dosenPa?->name ?? 'Belum Dipetakan' }}</h3>
            <p class="text-[11px] text-slate-400 font-medium mt-1">{{ $dosenPa?->nim_nip ? 'NIP. '.$dosenPa->nim_nip : 'Hubungi Admin Fakultas' }}</p>
        </div>

        @if(in_array($studentMode, ['awardee', 'alumni_awardee'], true))
            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                    {{ $studentMode === 'alumni_awardee' ? 'Riwayat Beasiswa' : 'Beasiswa Aktif' }}
                </p>
                <h3 class="text-base font-extrabold text-blue-700 mt-1 truncate">
                    {{ $activeApplication?->scholarship?->name ?? 'Awardee FMIPA' }}
                </h3>
                <p class="text-[11px] text-blue-600 font-semibold mt-1">
                    {{ $studentMode === 'alumni_awardee' ? 'Arsip Beasiswa Terdahulu' : 'Pengajuan baru terkunci' }}
                </p>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">IPK & Status EWS</p>
                <h3 class="text-2xl font-extrabold {{ $latestEws === 'kritis' ? 'text-rose-600' : ($latestEws === 'warning' ? 'text-amber-600' : 'text-emerald-600') }} mt-1">
                    {{ $latestIpk !== null ? number_format((float) $latestIpk, 2) : '-' }}
                </h3>
                <p class="text-[11px] font-semibold mt-1 uppercase {{ $latestEws === 'kritis' ? 'text-rose-600' : ($latestEws === 'warning' ? 'text-amber-600' : 'text-emerald-600') }}">
                    Status EWS: {{ $latestEvaluation?->ews_status ?? 'Aman' }}
                </p>
            </div>
        @else
            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Pengajuan</p>
                <h3 class="text-2xl font-extrabold text-blue-700 mt-1">{{ $applications->count() }} Berkas</h3>
                <p class="text-[11px] text-blue-600 font-medium mt-1">Permohonan rekomendasi</p>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Profil & Keamanan</p>
                    <p class="text-xs text-slate-600 mt-1">Perbarui email, nomor HP/WA, foto profil, atau kata sandi.</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="mt-2 inline-flex items-center text-xs font-semibold text-blue-600 hover:text-blue-700">
                    Kelola Profil &rarr;
                </a>
            </div>
        @endif
    </div>

    <!-- 2. Bagian Khusus Mode: Alumni Awardee (Tracer Study Summary + Arsip Read-Only) -->
    @if($studentMode === 'alumni_awardee')
        <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Status Tracer Study & Direktori Publik</h2>
                    <p class="text-xs text-slate-400">Formulir tracer study dan pengaturan kesediaan berbagi pengalaman kepada mahasiswa FMIPA.</p>
                </div>
                <a href="{{ route('mahasiswa.tracer.form') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors shrink-0">
                    {{ $tracer ? 'Edit Data Tracer' : 'Lengkapi Tracer Study' }}
                </a>
            </div>
            <div class="p-6">
                @if($tracer)
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <p class="text-[10px] font-semibold text-slate-400 uppercase">Status Aktivitas</p>
                            <p class="font-bold text-slate-800 mt-1 capitalize">{{ str_replace('_', ' ', $tracer->employment_status) }}</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <p class="text-[10px] font-semibold text-slate-400 uppercase">Instansi & Jabatan</p>
                            <p class="font-bold text-slate-800 mt-1">{{ $tracer->job_title ?: '-' }}</p>
                            <p class="text-[11px] text-slate-500">{{ $tracer->company_name ?: '-' }} {{ $tracer->city ? '· '.$tracer->city : '' }}</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <p class="text-[10px] font-semibold text-slate-400 uppercase">Masa Tunggu Kerja</p>
                            <p class="font-bold text-slate-800 mt-1">{{ $tracer->waiting_months !== null ? $tracer->waiting_months.' Bulan' : '-' }}</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <p class="text-[10px] font-semibold text-slate-400 uppercase">Direktori Publik (Opt-In)</p>
                            @if($tracer->ready_for_sharing)
                                <span class="inline-flex mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    ✓ Ditampilkan di Direktori
                                </span>
                            @else
                                <span class="inline-flex mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-200/70 text-slate-600">
                                    Disembunyikan (Privat)
                                </span>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="text-center py-6">
                        <p class="text-xs font-semibold text-slate-700">Anda belum mengisi formulir Tracer Study</p>
                        <p class="text-[11px] text-slate-400 mt-1">Silakan isi data karier/studi lanjut Anda untuk pendataan alumni awardee FMIPA Unila.</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- 3. Riwayat Laporan KHS & Evaluasi EWS (Untuk Awardee Aktif & Arsip Read-Only Alumni Awardee) -->
    @if(in_array($studentMode, ['awardee', 'alumni_awardee'], true))
        <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-slate-800">
                        {{ $studentMode === 'alumni_awardee' ? 'Arsip Laporan KHS & Evaluasi Akademik (Read-Only)' : 'Riwayat Laporan KHS & Status EWS' }}
                    </h2>
                    <p class="text-xs text-slate-400">Hasil verifikasi KHS semesteran, indikator EWS, dan catatan evaluasi dari Dosen PA maupun Admin.</p>
                </div>
                @if($studentMode === 'awardee')
                    <a href="{{ route('mahasiswa.akademik.upload') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition-colors shrink-0">
                        + Unggah KHS Semester
                    </a>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500">
                        Mode Arsip (Terkunci)
                    </span>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3.5">Semester</th>
                            <th class="px-6 py-3.5">IPS / IPK</th>
                            <th class="px-6 py-3.5">Status EWS</th>
                            <th class="px-6 py-3.5">Verifikasi</th>
                            <th class="px-6 py-3.5">Catatan Evaluasi & Konseling</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($evaluations as $eval)
                            @php
                                $ews = strtolower((string) $eval->ews_status);
                                $ewsClass = match ($ews) {
                                    'kritis' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'warning' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                };
                                $evalNote = $eval->dosen_notes ?? $eval->admin_notes ?? $eval->notes ?? null;
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-800">Semester {{ $eval->semester_ke }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-700">{{ number_format((float) $eval->ips_score, 2) }}</span>
                                    <span class="text-slate-400">/</span>
                                    <span class="font-bold text-blue-600">{{ number_format((float) $eval->ipk_score, 2) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold border uppercase {{ $ewsClass }}">
                                        {{ $eval->ews_status ?: 'aman' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($eval->verification_status === 'verified')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Terverifikasi</span>
                                    @elseif($eval->verification_status === 'rejected')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">Perlu Perbaikan</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Menunggu Verifikasi</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-[11px] text-slate-600 max-w-md">
                                    {{ $evalNote ?: 'Belum ada catatan evaluasi.' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-xs text-slate-400">
                                    Belum ada riwayat laporan KHS yang diunggah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- 4. Status Pengajuan Rekomendasi Beasiswa & Step Tracker -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-800">
                    {{ in_array($studentMode, ['awardee', 'alumni_awardee', 'alumni_awardee_active', 'alumni_umum'], true) ? 'Riwayat Pengajuan Beasiswa Anda' : 'Status Pengajuan Rekomendasi Beasiswa Anda' }}
                </h2>
                <p class="text-xs text-slate-400">Tahapan verifikasi berkas oleh Dosen Pembimbing Akademik dan Subbag Kemahasiswaan FMIPA.</p>
            </div>
            @if(in_array($studentMode, ['mahasiswa_umum', 'alumni_awardee_active'], true))
                <a href="{{ route('mahasiswa.beasiswa.katalog') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition-colors shrink-0">
                    + Ajukan Rekomendasi Baru
                </a>
            @endif
        </div>

        <div class="p-6 space-y-5">
            @forelse($applications as $application)
                @php
                    $status = $application->status;
                    $isRejectedByDosen = $status === 'rejected_by_dosen';
                    $isRejectedByAdmin = $status === 'rejected_by_admin';
                    $isRejected = in_array($status, ['rejected', 'rejected_by_dosen', 'rejected_by_admin'], true);

                    $step2Done = in_array($status, [
                        'verified_by_dosen',
                        'assessed_by_reviewer',
                        'approved_by_admin',
                        'rejected_by_admin',
                        'approved',
                        'loa_submitted',
                        'awardee_confirmed',
                        'accepted',
                    ], true);

                    $step3Done = in_array($status, [
                        'assessed_by_reviewer',
                        'approved_by_admin',
                        'rejected_by_admin',
                        'approved',
                        'loa_submitted',
                        'awardee_confirmed',
                        'accepted',
                    ], true);

                    $step4Done = in_array($status, [
                        'approved_by_admin',
                        'approved',
                        'loa_submitted',
                        'awardee_confirmed',
                        'accepted',
                    ], true);

                    $statusPill = match ($status) {
                        'awardee_confirmed', 'accepted' => ['label' => '✓ Resmi Awardee', 'class' => 'bg-emerald-100 text-emerald-800'],
                        'loa_submitted' => ['label' => 'LoA / SK Diunggah (Menunggu Verifikasi)', 'class' => 'bg-indigo-100 text-indigo-800'],
                        'approved_by_admin', 'approved' => ['label' => '✓ Lolos Kuota · Surat Rekomendasi Terbit', 'class' => 'bg-emerald-100 text-emerald-800'],
                        'assessed_by_reviewer' => ['label' => 'Sudah Dinilai Tim Penilai (Menunggu Pemeringkatan Admin)', 'class' => 'bg-violet-100 text-violet-800'],
                        'verified_by_dosen' => ['label' => 'Lolos Dosen PA · Menunggu Tim Penilai', 'class' => 'bg-blue-100 text-blue-800'],
                        'rejected_by_dosen' => ['label' => '✕ Ditolak Dosen PA', 'class' => 'bg-rose-100 text-rose-800'],
                        'rejected_by_admin', 'rejected' => ['label' => '✕ Tidak Lolos Kuota / Ditolak Admin', 'class' => 'bg-rose-100 text-rose-800'],
                        default => ['label' => 'Menunggu Verifikasi Dosen PA', 'class' => 'bg-amber-100 text-amber-800'],
                    };

                    $appNotes = $application->admin_notes ?: ($application->reviewer_notes ?: ($application->dosen_notes ?: ($application->notes ?? null)));
                @endphp

                <div class="border border-slate-200/80 rounded-2xl p-5 bg-slate-50/50">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-slate-200/80">
                        <div>
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 mb-1.5">
                                {{ $application->scholarship->provider ?? 'Mitra Beasiswa' }}
                            </span>
                            <h3 class="text-base font-bold text-slate-900">{{ $application->scholarship->name ?? 'Program Beasiswa' }}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">
                                Diajukan pada: {{ $application->created_at?->format('d M Y') }} · IPK Pengajuan: <strong class="text-slate-600">{{ number_format((float) $application->gpa_score, 2) }}</strong>
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold self-start md:self-auto {{ $statusPill['class'] }}">
                            {{ $statusPill['label'] }}
                        </span>
                    </div>

                    <!-- Step Tracker 4 Tahap -->
                    <div class="pt-5 grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-bold shrink-0">✓</div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">1. Unggah 4 Berkas</p>
                                <p class="text-[11px] text-slate-400">Permohonan &amp; dokumen persyaratan terkirim</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full {{ $step2Done ? 'bg-emerald-600 text-white' : ($isRejectedByDosen ? 'bg-rose-600 text-white' : 'bg-amber-500 text-white') }} flex items-center justify-center text-xs font-bold shrink-0">
                                {{ $step2Done ? '✓' : ($isRejectedByDosen ? '!' : '2') }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">2. Validasi Dosen PA</p>
                                <p class="text-[11px] text-slate-400">
                                    {{ $step2Done ? 'KHS & pernyataan valid' : ($isRejectedByDosen ? 'Ditolak oleh Dosen PA' : 'Menunggu pemeriksaan Dosen PA') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full {{ $step3Done ? 'bg-emerald-600 text-white' : ($status === 'verified_by_dosen' ? 'bg-amber-500 text-white' : 'bg-slate-200 text-slate-600') }} flex items-center justify-center text-xs font-bold shrink-0">
                                {{ $step3Done ? '✓' : '3' }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">3. Penilaian Tim Penilai</p>
                                <p class="text-[11px] text-slate-400">
                                    @if($step3Done)
                                        Skor Akhir: {{ number_format((float) $application->final_score, 2) }}
                                    @elseif($status === 'verified_by_dosen')
                                        Menunggu penilaian berbobot
                                    @else
                                        Penilaian bobot 40/30/30
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full {{ $step4Done ? 'bg-emerald-600 text-white' : ($isRejectedByAdmin ? 'bg-rose-600 text-white' : ($status === 'assessed_by_reviewer' ? 'bg-amber-500 text-white' : 'bg-slate-200 text-slate-600')) }} flex items-center justify-center text-xs font-bold shrink-0">
                                {{ $step4Done ? '✓' : ($isRejectedByAdmin ? '!' : '4') }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">4. Kuota &amp; Rekomendasi</p>
                                <p class="text-[11px] text-slate-400">
                                    @if($step4Done)
                                        Surat rekomendasi resmi diterbitkan
                                    @elseif($isRejectedByAdmin)
                                        Tidak lolos kuota / ditolak Admin
                                    @elseif($status === 'assessed_by_reviewer')
                                        Menunggu pemeringkatan kuota Admin
                                    @else
                                        Pemeringkatan &amp; rekomendasi fakultas
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($appNotes)
                        <div class="mt-4 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs text-slate-600">
                            <span class="font-bold text-slate-800">Catatan Verifikator:</span> {{ $appNotes }}
                        </div>
                    @endif

                    <!-- Tombol Aksi Sesuai Status Pengajuan -->
                    <div class="mt-5 pt-4 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-2">
                        <a href="{{ route('mahasiswa.pendaftaran.show', $application) }}" class="text-xs font-semibold text-slate-600 hover:text-blue-600">
                            Lihat Detail Berkas &rarr;
                        </a>

                        <div class="flex flex-wrap items-center gap-2">
                            @if($status === 'pending' && in_array($studentMode, ['mahasiswa_umum', 'alumni_awardee_active'], true))
                                <a href="{{ route('mahasiswa.pendaftaran.edit', $application) }}" class="px-3.5 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50">
                                    Ubah Draf
                                </a>
                                <form method="POST" action="{{ route('mahasiswa.pendaftaran.destroy', $application) }}" onsubmit="return confirm('Batalkan pengajuan rekomendasi beasiswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100">
                                        Batalkan
                                    </button>
                                </form>
                            @endif

                            @if($step4Done && $application->recommendation_letter_file)
                                <a href="{{ route('mahasiswa.pendaftaran.recommendation', $application) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                    Unduh Surat Rekomendasi
                                </a>
                            @endif

                            @if(in_array($status, ['approved_by_admin', 'approved'], true) && in_array($studentMode, ['mahasiswa_umum', 'alumni_awardee_active'], true))
                                <a href="{{ route('mahasiswa.pendaftaran.upload', $application) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                    Unggah Bukti LoA / SK
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <p class="text-xs font-semibold text-slate-700">Belum ada pengajuan surat rekomendasi beasiswa</p>
                    <p class="text-[11px] text-slate-400 mt-1">
                        {{ in_array($studentMode, ['mahasiswa_umum', 'alumni_awardee_active'], true) ? 'Mulai eksplorasi katalog beasiswa FMIPA untuk mengajukan surat rekomendasi.' : 'Tidak ada riwayat pengajuan rekomendasi yang tercatat pada akun Anda.' }}
                    </p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- 5. Pengumuman Aktif untuk Mahasiswa (Target link dari lonceng notifikasi) -->
    <div id="pengumuman" class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Pengumuman & Informasi Beasiswa Terbaru</h2>
                <p class="text-xs text-slate-400">Informasi resmi dari Subbag Kemahasiswaan FMIPA Unila.</p>
            </div>
            <a href="{{ route('announcements.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Semua Pengumuman &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($announcements as $announcement)
                <div class="p-5 hover:bg-slate-50/60 transition-colors">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <h3 class="text-xs font-bold text-slate-800">{{ $announcement->title }}</h3>
                        <span class="text-[11px] text-slate-400 shrink-0">{{ $announcement->created_at?->format('d M Y') }}</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">{{ \Illuminate\Support\Str::limit($announcement->content, 180) }}</p>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">
                    Belum ada pengumuman aktif saat ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection