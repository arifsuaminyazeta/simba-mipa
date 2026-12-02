@extends('layouts.app')

@section('title', 'Dashboard Dosen Pembimbing Akademik')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Portal Dosen Pembimbing Akademik</h1>
            <p class="text-xs text-slate-500 mt-1">
                Selamat datang, <span class="font-semibold text-slate-700">{{ $dosen->name }}</span>. Verifikasi berkas rekomendasi beasiswa dan pantau stabilitas IPK mahasiswa bimbingan Anda.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-semibold border border-indigo-200">
                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                {{ $dosen->major ? 'Jurusan '.$dosen->major : 'FMIPA Universitas Lampung' }}
            </span>
        </div>
    </div>

    <!-- Metrik Dosen PA -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Perlu Verifikasi Awal</p>
                <h3 class="text-2xl font-extrabold text-amber-600 mt-1">{{ $pendingVerificationsCount }} Berkas</h3>
                <p class="text-[11px] text-amber-600 font-medium mt-1">Menunggu persetujuan PA</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Mahasiswa Bimbingan</p>
                <h3 class="text-2xl font-extrabold text-blue-600 mt-1">{{ $totalAdvisees }} Orang</h3>
                <p class="text-[11px] text-blue-600 font-medium mt-1">{{ $activeAwardeesCount }} Awardee aktif</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">KHS Belum Diverifikasi</p>
                <h3 class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $pendingKhsCount }} Laporan</h3>
                <p class="text-[11px] text-indigo-600 font-medium mt-1">Evaluasi semester awardee</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Peringatan EWS</p>
                <h3 class="text-2xl font-extrabold text-rose-600 mt-1">{{ $ewsAlertsCount }} Laporan</h3>
                <p class="text-[11px] text-rose-600 font-semibold mt-1">Status Warning / Kritis</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
    </div>

    <!-- 1. Daftar Berkas Menunggu Verifikasi Tahap 1 -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Pengajuan Rekomendasi Beasiswa Masuk (Verifikasi Tahap 1)</h2>
                <p class="text-xs text-slate-400">Periksa berkas syarat mahasiswa bimbingan sebelum diteruskan ke Subbag Kemahasiswaan FMIPA.</p>
            </div>
            <a href="{{ route('verifikasi.awal') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Mahasiswa Bimbingan</th>
                        <th class="px-6 py-3.5">Beasiswa yang Diajukan</th>
                        <th class="px-6 py-3.5">IPK Pengajuan</th>
                        <th class="px-6 py-3.5">Tanggal Ajuan</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($pendingApplications as $application)
                        @php
                            $minGpa = (float) ($application->scholarship->min_gpa ?? 0);
                            $gpaScore = (float) ($application->gpa_score ?? 0);
                            $meetsGpa = $gpaScore >= $minGpa;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $application->user->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $application->user->nim_nip }} · {{ $application->user->major }}</p>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $application->scholarship->name ?? '-' }}
                                <span class="block text-[11px] text-slate-400">Min. IPK {{ number_format($minGpa, 2) }}</span>
                            </td>
                            <td class="px-6 py-4 font-bold {{ $meetsGpa ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ number_format($gpaScore, 2) }}
                            </td>
                            <td class="px-6 py-4 text-[11px] text-slate-500">
                                {{ $application->created_at?->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('verifikasi.detail', $application) }}" class="inline-flex items-center justify-center px-4 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-[11px] transition-colors shadow-xs">
                                    Periksa & Verifikasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-xs text-slate-400">
                                Tidak ada pengajuan rekomendasi beasiswa yang menunggu verifikasi Anda saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Monitoring KHS & Early Warning System (EWS) Awardee Bimbingan -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Monitoring KHS Semesteran & Status EWS Awardee</h2>
                <p class="text-xs text-slate-400">Verifikasi laporan KHS dan kirimkan catatan evaluasi / jadwal konseling bagi status Warning maupun Kritis.</p>
            </div>
            <a href="{{ route('akademik.monitoring') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 shrink-0">Kelola Monitoring EWS &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Awardee Bimbingan</th>
                        <th class="px-6 py-3.5">Semester</th>
                        <th class="px-6 py-3.5">IPS / IPK</th>
                        <th class="px-6 py-3.5">Status EWS</th>
                        <th class="px-6 py-3.5">Verifikasi KHS</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentEvaluations as $eval)
                        @php
                            $ews = strtolower((string) $eval->ews_status);
                            $ewsBadge = match ($ews) {
                                'kritis' => 'bg-rose-50 text-rose-700 border-rose-200',
                                'warning' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $eval->user->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $eval->scholarship->name ?? 'Awardee Beasiswa' }}</p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700">Semester {{ $eval->semester_ke }}</td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800">{{ number_format((float) $eval->ips_score, 2) }}</span>
                                <span class="text-slate-400">/</span>
                                <span class="font-bold text-blue-600">{{ number_format((float) $eval->ipk_score, 2) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold border uppercase {{ $ewsBadge }}">
                                    {{ $eval->ews_status ?: 'aman' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($eval->verification_status === 'verified')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Terverifikasi</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Menunggu Verifikasi</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('akademik.monitoring') }}" class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-[11px] transition-colors">
                                    {{ in_array($ews, ['warning', 'kritis'], true) ? 'Beri Notice / Konseling' : 'Evaluasi KHS' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-xs text-slate-400">
                                Belum ada laporan KHS semesteran dari mahasiswa bimbingan berstatus Awardee.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. Daftar Seluruh Mahasiswa Bimbingan & Status Akun -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Daftar Mahasiswa Bimbingan PA</h2>
                <p class="text-xs text-slate-400">Rekap status akademik, kepesertaan beasiswa, dan status keaktifan akun mahasiswa bimbingan Anda.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500">{{ $totalAdvisees }} Mahasiswa</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Nama & NPM</th>
                        <th class="px-6 py-3.5">Program Studi</th>
                        <th class="px-6 py-3.5">Status Akademik</th>
                        <th class="px-6 py-3.5">Status Beasiswa</th>
                        <th class="px-6 py-3.5">IPK Terakhir</th>
                        <th class="px-6 py-3.5">Status Akun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($advisees as $student)
                        @php
                            $latestEval = $student->semesterEvaluations->first();
                            $acadBadge = match ($student->academic_status) {
                                'lulus' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'cuti' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $student->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $student->nim_nip ?: '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $student->major ?: '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold border capitalize {{ $acadBadge }}">
                                    {{ $student->academic_status ?: 'aktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($student->is_awardee)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        Awardee Aktif
                                    </span>
                                @elseif($student->is_alumni_awardee)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold bg-violet-50 text-violet-700 border border-violet-200">
                                        Alumni Awardee
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        Mahasiswa Umum
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800">
                                {{ $latestEval ? number_format((float) $latestEval->ipk_score, 2) : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($student->is_active)
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-rose-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-xs text-slate-400">
                                Belum ada mahasiswa bimbingan yang dipetakan ke akun Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection