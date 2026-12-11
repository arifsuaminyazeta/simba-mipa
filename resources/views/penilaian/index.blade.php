@extends('layouts.app')

@section('title', 'Penilaian Berkas Beasiswa')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Penilaian Berbobot Seleksi Beasiswa</h1>
            <p class="text-xs text-slate-500 mt-1">Berikan skor Prestasi &amp; Keaktifan (30%) serta Motivation Letter (30%) untuk pendaftar terverifikasi Dosen PA.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Menunggu Dinilai</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $countWaiting }} Berkas</p>
        </div>
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sudah Dinilai</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $countAssessed }} Berkas</p>
        </div>
    </div>

    <form method="GET" action="{{ route('penilaian.index') }}" class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-xs grid grid-cols-1 md:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NPM mahasiswa..." class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-blue-500">
        <select name="scholarship_id" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-blue-500">
            <option value="">Semua Program Beasiswa</option>
            @foreach($scholarships as $sch)
                <option value="{{ $sch->id }}" @selected((string) request('scholarship_id') === (string) $sch->id)>{{ $sch->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-blue-500">
            <option value="all" @selected($statusFilter === 'all')>Semua Status</option>
            <option value="pending" @selected($statusFilter === 'pending')>Menunggu Penilaian</option>
            <option value="assessed" @selected($statusFilter === 'assessed')>Sudah Dinilai</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition-colors">Filter</button>
            <a href="{{ route('penilaian.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3.5">Mahasiswa</th>
                        <th class="px-6 py-3.5">Program Beasiswa</th>
                        <th class="px-6 py-3.5">IPK / Akademik (40%)</th>
                        <th class="px-6 py-3.5">Prestasi (30%)</th>
                        <th class="px-6 py-3.5">Motivation (30%)</th>
                        <th class="px-6 py-3.5">Skor Akhir</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($applications as $app)
                        @php
                            $academicPreview = $app->academic_score !== null
                                ? (float) $app->academic_score
                                : \App\Models\ScholarshipApplication::calculateAcademicScore((float) $app->gpa_score);
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-800">{{ $app->user->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $app->user->nim_nip }} · {{ $app->user->major }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">{{ $app->scholarship->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $app->scholarship->provider }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-700">{{ number_format((float) $app->gpa_score, 2) }}</span>
                                <span class="text-slate-400">→</span>
                                <span class="font-bold text-blue-600">{{ number_format($academicPreview, 2) }}</span>
                            </td>
                            <td class="px-6 py-4 font-semibold">{{ $app->achievement_score !== null ? number_format((float) $app->achievement_score, 2) : '-' }}</td>
                            <td class="px-6 py-4 font-semibold">{{ $app->motivation_score !== null ? number_format((float) $app->motivation_score, 2) : '-' }}</td>
                            <td class="px-6 py-4 font-extrabold text-blue-700">{{ $app->final_score !== null ? number_format((float) $app->final_score, 2) : '-' }}</td>
                            <td class="px-6 py-4">
                                @if($app->status === 'verified_by_dosen')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Menunggu Penilaian</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Sudah Dinilai</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('penilaian.detail', $app) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-xl {{ $app->status === 'verified_by_dosen' ? 'bg-blue-600 text-white hover:bg-blue-700' : 'border border-slate-200 text-slate-700 hover:bg-slate-50' }} text-[11px] font-semibold transition-colors">
                                    {{ $app->status === 'verified_by_dosen' ? 'Nilai Berkas' : 'Detail' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-xs text-slate-400">
                                Tidak ada data pengajuan yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($applications->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $applications->links() }}</div>
        @endif
    </div>
</div>
@endsection
