@extends('layouts.app')

@section('title', 'Dashboard Tim Penilai')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Halo, {{ $reviewer->name }}!</h1>
            <p class="text-xs text-slate-500 mt-1">Tinjau berkas pendaftar yang telah diverifikasi Dosen PA dan berikan penilaian berbobot secara objektif.</p>
        </div>
        <a href="{{ route('penilaian.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 shadow-xs transition-all shrink-0">
            <span>Mulai Penilaian Berkas</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Menunggu Penilaian</p>
            <h3 class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($waitingAssessmentCount) }} Berkas</h3>
            <p class="text-[11px] text-slate-500 mt-1">Lolos validasi Dosen PA</p>
        </div>
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Total Sudah Dinilai</p>
            <h3 class="text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format($assessedCount) }} Berkas</h3>
            <p class="text-[11px] text-slate-500 mt-1">Siap / sudah diperingkat Admin</p>
        </div>
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Dinilai Oleh Anda</p>
            <h3 class="text-2xl font-extrabold text-violet-600 mt-1">{{ number_format($assessedByMeCount) }} Berkas</h3>
            <p class="text-[11px] text-slate-500 mt-1">Kontribusi penilaian Anda</p>
        </div>
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Rata-Rata Skor Akhir</p>
            <h3 class="text-2xl font-extrabold text-blue-600 mt-1">{{ $averageFinalScore !== null ? number_format((float) $averageFinalScore, 2) : '-' }}</h3>
            <p class="text-[11px] text-slate-500 mt-1">Skala 0 – 100 (40/30/30)</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-800">Rekap Kuota &amp; Progres per Beasiswa</h2>
        </div>
        <div class="p-5 space-y-3">
            @forelse($scholarshipRecaps as $scholarship)
                <a href="{{ route('penilaian.index', ['scholarship_id' => $scholarship->id]) }}"
                   class="flex items-center justify-between gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 px-5 py-4 hover:border-blue-200 hover:bg-blue-50/30 transition-colors">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-slate-800 truncate">{{ $scholarship->name }}</h3>
                        <div class="mt-1.5 flex flex-wrap items-center gap-4 text-xs text-slate-500">
                            <span>Menunggu Nilai: <strong class="font-bold text-amber-600">{{ $scholarship->waiting_review_count }}</strong></span>
                            <span>Sudah Dinilai: <strong class="font-bold text-emerald-600">{{ $scholarship->assessed_count }}</strong></span>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-blue-600 shrink-0">
                        Kuota: {{ $scholarship->quota ?? '-' }}
                    </span>
                </a>
            @empty
                <div class="py-8 text-center text-xs text-slate-400">
                    Belum ada program beasiswa yang tersedia.
                </div>
            @endforelse
        </div>
    </div>

    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Antrean Berkas Menunggu Penilaian</h2>
                <p class="text-xs text-slate-400">Berkas pendaftar yang telah diverifikasi keabsahannya oleh Dosen PA.</p>
            </div>
            <a href="{{ route('penilaian.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Mahasiswa</th>
                        <th class="px-6 py-3.5">Beasiswa</th>
                        <th class="px-6 py-3.5">IPK / Skor Akademik</th>
                        <th class="px-6 py-3.5">Sertifikat Prestasi</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($pendingAssessments as $app)
                        @php $autoAcademic = \App\Models\ScholarshipApplication::calculateAcademicScore((float) $app->gpa_score); @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-800">{{ $app->user->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $app->user->nim_nip }} · {{ $app->user->major }}</p>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700">{{ $app->scholarship->name }}</td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800">{{ number_format((float) $app->gpa_score, 2) }}</span>
                                <span class="text-slate-400">/</span>
                                <span class="font-semibold text-blue-600">{{ number_format($autoAcademic, 2) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($app->achievement_file)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Tersedia</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600">Tidak dilampirkan</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('penilaian.detail', $app) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-blue-600 text-white text-[11px] font-semibold hover:bg-blue-700 transition-colors">
                                    Nilai Berkas
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-xs text-slate-400">
                                Tidak ada berkas yang menunggu penilaian saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($recentAssessments->isNotEmpty())
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-800">Penilaian Terbaru</h2>
            <p class="text-xs text-slate-400">Riwayat berkas yang sudah dinilai oleh Tim Penilai.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Mahasiswa</th>
                        <th class="px-6 py-3.5">Beasiswa</th>
                        <th class="px-6 py-3.5">Akademik / Prestasi / Motivasi</th>
                        <th class="px-6 py-3.5">Skor Akhir</th>
                        <th class="px-6 py-3.5 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($recentAssessments as $app)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $app->user->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $app->scholarship->name }}</td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ number_format((float) $app->academic_score, 2) }} /
                                {{ number_format((float) $app->achievement_score, 2) }} /
                                {{ number_format((float) $app->motivation_score, 2) }}
                            </td>
                            <td class="px-6 py-4 font-extrabold text-blue-700">{{ number_format((float) $app->final_score, 2) }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('penilaian.detail', $app) }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat &rarr;</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
