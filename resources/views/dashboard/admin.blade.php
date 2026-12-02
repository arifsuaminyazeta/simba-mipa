@extends('layouts.app')

@section('title', 'Dashboard Administrator')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Ringkasan Sistem Beasiswa FMIPA</h1>
            <p class="text-xs text-slate-500 mt-1">
                Selamat datang, <span class="font-semibold text-slate-700">{{ $admin->name }}</span>. Pantau statistik pendaftar, validasi akhir rekomendasi/LoA, dan evaluasi EWS awardee.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-200/80">
                <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                Subbag Kemahasiswaan & Alumni
            </span>
        </div>
    </div>

    <!-- Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Pengajuan</p>
                <h3 class="text-2xl font-extrabold text-blue-600 mt-1">{{ $totalApplications }}</h3>
                <p class="text-[11px] text-blue-600 font-semibold mt-1">{{ $openScholarshipsCount }} program beasiswa buka</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Verifikasi Akhir</p>
                <h3 class="text-2xl font-extrabold text-amber-600 mt-1">{{ $pendingFinalVerificationsCount }}</h3>
                <p class="text-[11px] text-amber-600 font-semibold mt-1">Rekomendasi & bukti LoA/SK</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Peringatan EWS</p>
                <h3 class="text-2xl font-extrabold text-rose-600 mt-1">{{ $ewsAlertsCount }}</h3>
                <p class="text-[11px] text-rose-600 font-semibold mt-1">Status Warning / Kritis</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Awardee Aktif</p>
                <h3 class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $activeAwardeesCount }}</h3>
                <p class="text-[11px] text-indigo-600 font-medium mt-1">{{ $alumniAwardeesCount }} Alumni ({{ $tracerSubmittedCount }} isi tracer)</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
            </div>
        </div>
    </div>

    <!-- Distribusi Awardee & Pemantauan EWS 5 Jurusan FMIPA -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Distribusi Awardee & Status EWS per Jurusan FMIPA</h2>
                <p class="text-xs text-slate-400">Sebaran penerima beasiswa aktif dan evaluasi akademik lintas 5 jurusan di Fakultas MIPA Unila.</p>
            </div>
            <a href="{{ route('akademik.evaluasi') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">Rekap EWS Lengkap &rarr;</a>
        </div>
        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach($majorStats as $stat)
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                    <p class="text-xs font-bold text-slate-800 truncate">{{ $stat['major'] }}</p>
                    <div class="mt-3 flex items-baseline justify-between">
                        <div>
                            <span class="text-xl font-extrabold text-indigo-600">{{ $stat['awardees'] }}</span>
                            <span class="text-[11px] text-slate-500 ml-1">Awardee</span>
                        </div>
                        @if($stat['ews'] > 0)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                {{ $stat['ews'] }} EWS
                            </span>
                        @else
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aman
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Tabel Verifikasi Akhir (Tahap 2 Rekomendasi & Bukti LoA/SK) -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Menunggu Verifikasi Akhir & Validasi LoA/SK (Subbag)</h2>
                <p class="text-xs text-slate-400">Berkas rekomendasi yang telah disetujui Dosen PA atau bukti kelolosan LoA/SK untuk penetapan Awardee.</p>
            </div>
            <a href="{{ route('verifikasi.akhir') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Mahasiswa</th>
                        <th class="px-6 py-3.5">Program Beasiswa</th>
                        <th class="px-6 py-3.5">IPK Pengajuan</th>
                        <th class="px-6 py-3.5">Tahap Verifikasi</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($pendingFinalApplications as $application)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $application->user->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $application->user->nim_nip }} · {{ $application->user->major }}</p>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $application->scholarship->name ?? '-' }}</td>
                            <td class="px-6 py-4 font-bold text-blue-700">{{ number_format((float) $application->gpa_score, 2) }}</td>
                            <td class="px-6 py-4">
                                @if($application->status === 'loa_submitted')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        Validasi Bukti LoA / SK
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Disetujui Dosen PA
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('verifikasi.detail', $application) }}" class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg bg-blue-600 text-white font-semibold text-[11px] hover:bg-blue-700 transition-colors">
                                    Periksa
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-xs text-slate-400">
                                Tidak ada berkas rekomendasi maupun bukti LoA/SK yang menunggu verifikasi akhir saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pemantauan Cepat Laporan EWS Warning / Kritis -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Daftar Awardee Status EWS (Warning & Kritis)</h2>
                <p class="text-xs text-slate-400">Laporan KHS semesteran awardee yang membutuhkan evaluasi akademik tingkat fakultas.</p>
            </div>
            <a href="{{ route('akademik.evaluasi') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">Kelola Evaluasi KHS &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Awardee</th>
                        <th class="px-6 py-3.5">Jurusan</th>
                        <th class="px-6 py-3.5">Semester</th>
                        <th class="px-6 py-3.5">IPS / IPK</th>
                        <th class="px-6 py-3.5">Status EWS</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentEwsEvaluations as $eval)
                        @php
                            $isKritis = strtolower((string) $eval->ews_status) === 'kritis';
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $eval->user->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $eval->scholarship->name ?? 'Awardee Beasiswa' }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $eval->user->major ?: '-' }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-700">Semester {{ $eval->semester_ke }}</td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-700">{{ number_format((float) $eval->ips_score, 2) }}</span>
                                <span class="text-slate-400">/</span>
                                <span class="font-bold text-rose-600">{{ number_format((float) $eval->ipk_score, 2) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold border uppercase {{ $isKritis ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                    {{ $eval->ews_status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('akademik.evaluasi') }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-[11px]">
                                    Tinjau
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-xs text-slate-400">
                                Tidak ada laporan KHS berstatus Warning maupun Kritis saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection