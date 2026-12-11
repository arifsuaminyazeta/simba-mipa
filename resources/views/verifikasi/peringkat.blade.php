@extends('layouts.app')

@section('title', 'Peringkat Beasiswa')

@section('content')
@php
    $statusLabels = [
        'assessed_by_reviewer' => ['label' => 'Sudah Dinilai (Menunggu Admin)', 'class' => 'bg-violet-50 text-violet-700 border-violet-200'],
        'approved_by_admin' => ['label' => 'Lolos · Rekomendasi Terbit', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'loa_submitted' => ['label' => 'LoA/SK Diunggah', 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
        'awardee_confirmed' => ['label' => 'Awardee Resmi', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-300'],
        'rejected_by_admin' => ['label' => 'Tidak Lolos Kuota / Ditolak', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
    ];
@endphp

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Seleksi kompetitif</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">Daftar Peringkat per Beasiswa</h1>
            <p class="mt-1 text-xs text-slate-500">Seluruh pendaftar yang telah dinilai Tim Penilai, diurutkan otomatis dari Skor Akhir tertinggi ke terendah.</p>
        </div>
        <a href="{{ route('verifikasi.akhir') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 shrink-0">
            <span>← Kembali ke Verifikasi Berkas</span>
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('verifikasi.peringkat') }}" class="flex flex-col sm:flex-row gap-3 rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs">
        <select name="scholarship_id" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-blue-500 sm:w-80">
            <option value="">Semua Program Beasiswa</option>
            @foreach($allScholarships as $sch)
                <option value="{{ $sch->id }}" @selected((string) $scholarshipId === (string) $sch->id)>
                    {{ $sch->name }} {{ $sch->quota !== null ? '(Kuota: '.$sch->quota.')' : '(Tanpa Batas)' }}
                </option>
            @endforeach
        </select>
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau NPM mahasiswa..."
               class="min-w-0 flex-1 rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:border-blue-500 focus:ring-blue-500">
        <div class="flex gap-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition-colors">Filter</button>
            @if($scholarshipId || $search !== '')
                <a href="{{ route('verifikasi.peringkat') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    @forelse($scholarships as $scholarship)
        @php
            $rankedApps = $scholarship->getRelation('rankedApplications');
            $quota = $scholarship->quota;
        @endphp
        <section class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-bold text-slate-800">{{ $scholarship->name }}</h2>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $scholarship->status === 'open' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                            {{ $scholarship->status === 'open' ? 'Dibuka' : 'Ditutup' }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">
                        {{ $scholarship->provider }} ·
                        Kuota: <strong class="text-blue-600">{{ $quota !== null ? $quota.' orang' : 'Tanpa batas' }}</strong> ·
                        Total dinilai: <strong class="text-slate-700">{{ $scholarship->total_scored_count }} pendaftar</strong>
                    </p>
                </div>

                @if($scholarship->pending_outside_quota_count > 0)
                    <form method="POST" action="{{ route('verifikasi.quota.finalize', $scholarship) }}"
                          onsubmit="return confirm('Tolak otomatis {{ $scholarship->pending_outside_quota_count }} pendaftar yang berada di luar kuota ({{ $quota }} besar) untuk {{ $scholarship->name }}?')">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 transition-colors shrink-0">
                            Tolak Otomatis Luar Kuota ({{ $scholarship->pending_outside_quota_count }})
                        </button>
                    </form>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3.5">Peringkat</th>
                            <th class="px-5 py-3.5">Mahasiswa</th>
                            <th class="px-4 py-3.5">IPK</th>
                            <th class="px-4 py-3.5">Akademik (40%)</th>
                            <th class="px-4 py-3.5">Prestasi (30%)</th>
                            <th class="px-4 py-3.5">Motivation (30%)</th>
                            <th class="px-4 py-3.5">Skor Akhir</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($rankedApps as $app)
                            @php
                                $rank = (int) $app->computed_rank;
                                $inQuota = $quota === null || $rank <= $quota;
                                $pill = $statusLabels[$app->status] ?? ['label' => ucwords(str_replace('_', ' ', $app->status)), 'class' => 'bg-slate-100 text-slate-600 border-slate-200'];
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition-colors {{ ! $inQuota ? 'bg-rose-50/20' : '' }}">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $inQuota ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                        #{{ $rank }}
                                        @if($quota !== null)
                                            <span class="font-semibold">· {{ $inQuota ? 'Masuk Kuota' : 'Luar Kuota' }}</span>
                                        @endif
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-bold text-slate-800">{{ $app->user->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $app->user->nim_nip }} · {{ $app->user->major }}</p>
                                </td>
                                <td class="px-4 py-4 font-semibold text-slate-700">{{ number_format((float) $app->gpa_score, 2) }}</td>
                                <td class="px-4 py-4 text-slate-600">
                                    {{ number_format((float) $app->academic_score, 2) }}
                                    <span class="text-[10px] text-slate-400">({{ $app->academic_weight ?? 40 }}%)</span>
                                </td>
                                <td class="px-4 py-4 text-slate-600">
                                    {{ number_format((float) $app->achievement_score, 2) }}
                                    <span class="text-[10px] text-slate-400">({{ $app->achievement_weight ?? 30 }}%)</span>
                                </td>
                                <td class="px-4 py-4 text-slate-600">
                                    {{ number_format((float) $app->motivation_score, 2) }}
                                    <span class="text-[10px] text-slate-400">({{ $app->motivation_weight ?? 30 }}%)</span>
                                </td>
                                <td class="px-4 py-4 font-extrabold text-blue-700 text-sm">{{ number_format((float) $app->final_score, 2) }}</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $pill['class'] }}">
                                        {{ $pill['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('verifikasi.detail', $app) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 text-blue-700 font-semibold text-[11px] hover:bg-blue-100 transition-colors">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-8 text-center text-xs text-slate-400">
                                    Belum ada pendaftar yang dinilai Tim Penilai untuk program beasiswa ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <div class="bg-white border border-slate-200/90 rounded-2xl p-12 text-center text-xs text-slate-400">
            Belum ada data program beasiswa.
        </div>
    @endforelse
</div>
@endsection
