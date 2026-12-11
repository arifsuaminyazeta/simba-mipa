@extends('layouts.app')

@section('title', 'Verifikasi Akhir')

@section('content')
@php
    $activeStatus = $statusFilter ?? 'all';
    $historyStatusLabels = [
        'approved_by_admin' => 'Disetujui Admin',
        'awardee_confirmed' => 'Awardee Ditetapkan',
        'rejected_by_admin' => 'Ditolak Admin',
    ];
@endphp

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Verifikasi beasiswa</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">Verifikasi Akhir Beasiswa</h1>
            <p class="mt-1 text-xs text-slate-500">
                Validasi bukti kelolosan resmi mahasiswa sebelum penetapan status Awardee.
            </p>
        </div>
        <a href="{{ route('verifikasi.peringkat') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 shadow-xs transition-colors shrink-0">
            <span>Lihat Daftar Peringkat</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </a>
    </div>

    @if($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <a href="{{ route('verifikasi.akhir', ['status' => $activeStatus === 'pending' ? 'all' : 'pending', 'search' => request('search')]) }}"
            class="flex items-center justify-between rounded-2xl border {{ $activeStatus === 'pending' ? 'border-amber-400 ring-2 ring-amber-100' : 'border-slate-200/90 hover:border-slate-300' }} bg-white p-5 shadow-xs transition">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menunggu Persetujuan</p>
                <h2 class="mt-1 text-2xl font-extrabold text-amber-600">{{ $countPending }}</h2>
                <p class="mt-1 text-[11px] font-medium text-amber-600">Perlu ditinjau</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>

        <a href="{{ route('verifikasi.akhir', ['status' => $activeStatus === 'approved' ? 'all' : 'approved', 'search' => request('search')]) }}"
            class="flex items-center justify-between rounded-2xl border {{ $activeStatus === 'approved' ? 'border-emerald-400 ring-2 ring-emerald-100' : 'border-slate-200/90 hover:border-slate-300' }} bg-white p-5 shadow-xs transition">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Disetujui</p>
                <h2 class="mt-1 text-2xl font-extrabold text-emerald-600">{{ $countApproved }}</h2>
                <p class="mt-1 text-[11px] font-medium text-emerald-600">Pengajuan disetujui</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>

        <a href="{{ route('verifikasi.akhir', ['status' => $activeStatus === 'rejected' ? 'all' : 'rejected', 'search' => request('search')]) }}"
            class="flex items-center justify-between rounded-2xl border {{ $activeStatus === 'rejected' ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200/90 hover:border-slate-300' }} bg-white p-5 shadow-xs transition">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ditolak</p>
                <h2 class="mt-1 text-2xl font-extrabold text-rose-600">{{ $countRejected }}</h2>
                <p class="mt-1 text-[11px] font-medium text-rose-600">Pengajuan ditolak</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>

    </div>

    <form method="GET" action="{{ route('verifikasi.akhir') }}" class="flex flex-col gap-3 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs sm:flex-row">
        <input type="hidden" name="status" value="{{ $statusFilter }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama mahasiswa..."
            class="min-w-0 flex-1 rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500">
        <select name="scholarship_id" class="rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500 sm:w-64">
            <option value="">Semua Program Beasiswa</option>
            @foreach($scholarships as $sch)
                <option value="{{ $sch->id }}" @selected((string) request('scholarship_id') === (string) $sch->id)>
                    {{ $sch->name }} {{ $sch->quota !== null ? '(Kuota: '.$sch->quota.')' : '(Tanpa Batas)' }}
                </option>
            @endforeach
        </select>
        <button class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-blue-700">Filter</button>
    </form>

    @if(isset($selectedScholarship) && $selectedScholarship && $selectedScholarship->quota !== null)
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-2xl border border-indigo-200 bg-indigo-50 px-5 py-4 text-xs text-indigo-900">
            <div>
                <p class="font-bold">Pemeringkatan Kuota: {{ $selectedScholarship->name }}</p>
                <p class="text-[11px] text-indigo-700 mt-0.5">Kuota maksimal <strong>{{ $selectedScholarship->quota }} orang</strong>. Daftar di bawah diurutkan dari Skor Akhir tertinggi ke terendah.</p>
            </div>
            <form method="POST" action="{{ route('verifikasi.quota.finalize', $selectedScholarship) }}" onsubmit="return confirm('Tolak otomatis seluruh pendaftar berstatus sudah dinilai yang berada di luar kuota ({{ $selectedScholarship->quota }} besar)?')">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold text-xs hover:bg-indigo-700 transition-colors shrink-0">
                    Tolak Otomatis Di Luar Kuota
                </button>
            </form>
        </div>
    @endif

    @if($recommendationApplications && $loaApplications)
    @foreach([
        ['title' => 'Pemeringkatan Kuota & Antrean Surat Rekomendasi (Sudah Dinilai Tim Penilai)', 'applications' => $recommendationApplications, 'empty' => 'Tidak ada pengajuan yang menunggu penetapan kuota & surat rekomendasi.', 'isRanking' => true],
        ['title' => 'Antrean Konfirmasi LoA/SK', 'applications' => $loaApplications, 'empty' => 'Tidak ada LoA/SK yang menunggu konfirmasi.', 'isRanking' => false],
    ] as $queue)
        <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-800">{{ $queue['title'] }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-slate-100 bg-slate-50 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">{{ $queue['isRanking'] ? 'Peringkat' : 'No' }}</th>
                            <th class="px-5 py-3.5">Mahasiswa</th>
                            <th class="px-5 py-3.5">Program Beasiswa</th>
                            <th class="px-5 py-3.5">{{ $queue['isRanking'] ? 'Skor Akhir (40/30/30)' : 'IPK' }}</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($queue['applications'] as $item)
                            @php
                                $rankInfo = $ranksByAppId[$item->id] ?? null;
                                $rankNumber = $rankInfo['rank'] ?? null;
                                $quota = $item->scholarship->quota;
                                $inQuota = $rankNumber !== null && ($quota === null || $rankNumber <= $quota);
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/60">
                                <td class="px-5 py-4">
                                    @if($queue['isRanking'] && $rankNumber !== null)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $inQuota ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                            #{{ $rankNumber }} {{ $quota !== null ? ($inQuota ? '· Masuk Kuota' : '· Luar Kuota') : '' }}
                                        </span>
                                    @else
                                        {{ $queue['applications']->firstItem() + $loop->index }}
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <p class="text-[13px] font-bold text-slate-900">{{ $item->user->name }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-400">{{ $item->user->email }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p>{{ $item->scholarship->name }}</p>
                                    @if($quota !== null)
                                        <p class="text-[10px] text-slate-400 mt-0.5">Kuota: {{ $quota }} orang</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @if($queue['isRanking'] && $item->final_score !== null)
                                        <p class="font-extrabold text-blue-700 text-sm">{{ number_format((float) $item->final_score, 2) }}</p>
                                        <p class="text-[10px] text-slate-400">A:{{ number_format((float) $item->academic_score, 0) }} · P:{{ number_format((float) $item->achievement_score, 0) }} · M:{{ number_format((float) $item->motivation_score, 0) }}</p>
                                    @else
                                        <span class="font-bold text-blue-600">{{ number_format((float) $item->gpa_score, 2) }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">{{ ucwords(str_replace('_', ' ', $item->status)) }}</td>
                                <td class="px-5 py-4 text-right">
                                    <button type="button" onclick="document.getElementById('verification-detail-modal-{{ $item->id }}').showModal()" class="inline-flex items-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-[11px] font-semibold text-blue-700 transition-colors hover:bg-blue-100">Detail</button>
                                </td>
                            </tr>
                            <dialog id="verification-detail-modal-{{ $item->id }}" class="m-auto w-[calc(100%-2rem)] max-w-3xl rounded-2xl border border-slate-200 bg-white p-0 text-left shadow-2xl">
                                <div class="dialog-scroll">
                                    <div class="sticky top-0 z-10 flex items-start justify-between border-b border-slate-100 bg-white" style="min-height:72px;padding:14px 24px;">
                                        <div><p class="text-[10px] font-bold uppercase tracking-wider text-blue-600">Detail verifikasi</p><h3 class="mt-1 text-sm font-bold text-slate-800">{{ $item->user->name }}</h3><p class="mt-0.5 text-xs text-slate-400">{{ $item->scholarship->name }}</p></div>
                                        <button type="button" onclick="document.getElementById('verification-detail-modal-{{ $item->id }}').close()" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100">✕</button>
                                    </div>
                                    <div class="space-y-5 px-6 py-5">
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                            <div class="rounded-xl bg-slate-50 p-4"><p class="text-[11px] text-slate-400">Mahasiswa</p><p class="mt-1 text-xs font-bold text-slate-800">{{ $item->user->nim_nip }} · {{ $item->user->major }}</p></div>
                                            <div class="rounded-xl bg-slate-50 p-4"><p class="text-[11px] text-slate-400">IPK</p><p class="mt-1 text-sm font-bold text-blue-600">{{ number_format((float) $item->gpa_score, 2) }}</p></div>
                                        </div>
                                        <div class="space-y-2.5">
                                            <p class="text-xs font-bold text-slate-800">Dokumen Pengajuan</p>
                                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                                @foreach([
                                                    ['label' => 'KHS / Berkas Pendaftaran', 'file' => $item->document_file, 'type' => 'application'],
                                                    ['label' => 'Surat Pernyataan Tidak Menerima Beasiswa Lain', 'file' => $item->statement_file, 'type' => 'statement'],
                                                    ['label' => 'Sertifikat Prestasi / Organisasi (Opsional)', 'file' => $item->achievement_file, 'type' => 'achievement'],
                                                    ['label' => 'Motivation Letter', 'file' => $item->motivation_letter_file, 'type' => 'motivation'],
                                                    ['label' => 'Surat Rekomendasi', 'file' => $item->recommendation_letter_file, 'type' => 'recommendation'],
                                                    ['label' => 'Bukti Kelolosan LoA/SK', 'file' => $item->acceptance_proof_file, 'type' => 'acceptance'],
                                                ] as $doc)
                                                    <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3">
                                                        <span class="text-xs font-semibold text-slate-800">{{ $doc['label'] }}</span>
                                                        @if($doc['file'])
                                                            <a href="{{ route('files.application', [$item, $doc['type']]) }}" target="_blank" rel="noopener noreferrer"
                                                               class="shrink-0 rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-100 transition">
                                                                Lihat PDF
                                                            </a>
                                                        @else
                                                            <span class="shrink-0 text-xs font-medium text-slate-400">Belum tersedia</span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @if($item->final_score !== null)
                                            <div class="rounded-xl border border-blue-200 bg-blue-50/70 p-4 space-y-2">
                                                <div class="flex items-center justify-between text-xs">
                                                    <span class="font-bold text-blue-900">Hasil Penilaian Tim Penilai</span>
                                                    <span class="font-extrabold text-blue-700">Skor Akhir: {{ number_format((float) $item->final_score, 2) }}</span>
                                                </div>
                                                <p class="text-[11px] text-blue-800">
                                                    Akademik ({{ $item->academic_weight ?? 40 }}%): <strong>{{ number_format((float) $item->academic_score, 2) }}</strong> ·
                                                    Prestasi ({{ $item->achievement_weight ?? 30 }}%): <strong>{{ number_format((float) $item->achievement_score, 2) }}</strong> ·
                                                    Motivation ({{ $item->motivation_weight ?? 30 }}%): <strong>{{ number_format((float) $item->motivation_score, 2) }}</strong>
                                                </p>
                                                @if($item->reviewer_notes)
                                                    <p class="text-[11px] text-slate-700 pt-1 border-t border-blue-200/70"><strong>Umpan Balik Penilai:</strong> {{ $item->reviewer_notes }}</p>
                                                @endif
                                            </div>
                                        @endif
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                            <div class="rounded-xl border border-slate-200 p-4"><p class="text-xs font-bold text-slate-800">Catatan Dosen PA</p><p class="mt-2 whitespace-pre-line text-xs text-slate-600">{{ $item->dosen_notes ?: 'Belum ada catatan.' }}</p></div>
                                            <div class="rounded-xl border border-slate-200 p-4"><p class="text-xs font-bold text-slate-800">Catatan Admin</p><p class="mt-2 whitespace-pre-line text-xs text-slate-600">{{ $item->admin_notes ?: 'Belum ada catatan.' }}</p></div>
                                        </div>
                                        @if(in_array($item->status, ['assessed_by_reviewer', 'loa_submitted'], true))
                                            <form action="{{ route('verifikasi.admin', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-4 border-t border-slate-100 pt-5">
                                                @csrf
                                                <input type="hidden" name="application_id" value="{{ $item->id }}">
                                                @if($item->status === 'assessed_by_reviewer')
                                                    <div><label class="mb-1.5 block text-xs font-semibold text-slate-700">Surat Rekomendasi (PDF) *</label><input type="file" name="recommendation_letter_file" accept=".pdf,application/pdf" required class="block w-full text-xs text-slate-600"></div>
                                                @endif
                                                @if($item->status === 'loa_submitted')
                                                    @if(! $item->scholarship->duration_months)
                                                        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
                                                            Durasi beasiswa belum diatur.
                                                            <a href="{{ route('beasiswa.edit', $item->scholarship) }}" class="font-bold underline hover:text-amber-900">Atur durasi</a>
                                                            sebelum menetapkan Awardee.
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Tanggal mulai beasiswa <span class="text-rose-500">*</span></label>
                                                        <input type="date" name="award_start_date" value="{{ old('application_id') == $item->id ? old('award_start_date') : '' }}" required class="w-full rounded-xl border-slate-200 text-xs focus:border-blue-500 focus:ring-blue-500">
                                                        <p class="mt-1 text-[11px] text-slate-400">
                                                            @if($item->scholarship->duration_months)
                                                                Durasi {{ $item->scholarship->duration_months }} bulan. Jadwal Alumni akan dihitung dari tanggal mulai ini.
                                                            @else
                                                                Isi tanggal mulai setelah durasi beasiswa diatur.
                                                            @endif
                                                        </p>
                                                    </div>
                                                @endif
                                                <div><label class="mb-1.5 block text-xs font-semibold text-slate-700">Catatan Admin</label><textarea name="admin_notes" rows="3" class="w-full rounded-xl border-slate-200 text-xs">{{ $item->admin_notes }}</textarea></div>
                                                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-white py-4 sm:flex-row sm:justify-end"><button type="submit" name="decision" value="reject" formnovalidate class="rounded-xl border border-rose-200 bg-rose-50 px-5 py-2.5 text-xs font-semibold text-rose-700">Tolak</button><button type="submit" name="decision" value="approve" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-xs font-semibold text-white">{{ $item->status === 'verified_by_dosen' ? 'Setujui Pengajuan' : 'Tetapkan Awardee' }}</button></div>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </dialog>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-xs text-slate-400">{{ $queue['empty'] }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $queue['applications']->links() }}</div>
        </section>
    @endforeach
    @endif

    @foreach([
        ['title' => 'Riwayat Pengajuan Disetujui', 'applications' => $approvedApplications, 'empty' => 'Belum ada pengajuan yang disetujui.'],
        ['title' => 'Riwayat Pengajuan Ditolak', 'applications' => $rejectedApplications, 'empty' => 'Belum ada pengajuan yang ditolak Admin.'],
    ] as $history)
        @if($history['applications'])
            <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-bold text-slate-800">{{ $history['title'] }}</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-slate-100 bg-slate-50 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-5 py-3.5">No</th>
                                <th class="px-5 py-3.5">Mahasiswa</th>
                                <th class="px-5 py-3.5">Program Beasiswa</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Tanggal Pengajuan</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($history['applications'] as $item)
                                <tr class="transition-colors hover:bg-slate-50/60">
                                    <td class="px-5 py-4">{{ $history['applications']->firstItem() + $loop->index }}</td>
                                    <td class="px-5 py-4">
                                        <p class="text-[13px] font-bold text-slate-900">{{ $item->user->name }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-400">{{ $item->user->nim_nip }} · {{ $item->user->email }}</p>
                                    </td>
                                    <td class="px-5 py-4">{{ $item->scholarship->name }}</td>
                                    <td class="px-5 py-4">{{ $historyStatusLabels[$item->status] ?? ucwords(str_replace('_', ' ', $item->status)) }}</td>
                                    <td class="px-5 py-4">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button" onclick="document.getElementById('history-detail-modal-{{ $item->id }}').showModal()" class="inline-flex items-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-[11px] font-semibold text-blue-700 transition-colors hover:bg-blue-100">Detail</button>
                                    </td>
                                </tr>
                                <dialog id="history-detail-modal-{{ $item->id }}" aria-labelledby="history-detail-title-{{ $item->id }}" class="m-auto w-[calc(100%-2rem)] max-w-3xl rounded-2xl border border-slate-200 bg-white p-0 text-left shadow-2xl">
                                    <div class="dialog-scroll">
                                        <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-100 bg-white" style="min-height:72px;padding:14px 24px;">
                                            <div class="min-w-0">
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-blue-600">Detail Pengajuan</p>
                                                <h3 id="history-detail-title-{{ $item->id }}" class="mt-1 text-sm font-bold text-slate-800">{{ $item->user->name }}</h3>
                                                <p class="mt-0.5 text-xs text-slate-400">{{ $item->scholarship->name }}</p>
                                            </div>
                                            <button type="button" onclick="document.getElementById('history-detail-modal-{{ $item->id }}').close()" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100" aria-label="Tutup">✕</button>
                                        </div>
                                        <div class="space-y-5 p-6">
                                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                                <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4">
                                                    <p class="text-[11px] font-medium text-slate-400">NPM & Program Studi</p>
                                                    <p class="mt-1.5 text-xs font-bold text-slate-800">{{ $item->user->nim_nip }} · {{ $item->user->major }}</p>
                                                </div>
                                                <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4">
                                                    <p class="text-[11px] font-medium text-slate-400">IPK Mahasiswa</p>
                                                    <p class="mt-1.5 text-sm font-bold text-blue-600">{{ number_format((float) $item->gpa_score, 2) }}</p>
                                                </div>
                                                <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4">
                                                    <p class="text-[11px] font-medium text-slate-400">Status Saat Ini</p>
                                                    <p class="mt-1.5 text-xs font-bold text-slate-800">{{ $historyStatusLabels[$item->status] ?? ucwords(str_replace('_', ' ', $item->status)) }}</p>
                                                </div>
                                            </div>

                                            @if($item->status === 'awardee_confirmed')
                                                <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                                                    <p class="text-xs font-bold text-emerald-800">Masa Beasiswa</p>
                                                    <div class="mt-2 grid grid-cols-1 gap-2 text-xs sm:grid-cols-3">
                                                        <p class="text-slate-600">Mulai: <span class="font-semibold text-slate-800">{{ $item->award_start_date?->format('d M Y') ?? 'Belum diisi' }}</span></p>
                                                        <p class="text-slate-600">Durasi: <span class="font-semibold text-slate-800">{{ $item->award_duration_months ?? $item->scholarship->duration_months ?? '-' }} bulan</span></p>
                                                        <p class="text-slate-600">Selesai: <span class="font-semibold text-slate-800">{{ $item->expectedEndDate()?->format('d M Y') ?? '-' }}</span></p>
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="space-y-3">
                                                <p class="text-xs font-bold text-slate-800">Dokumen Pengajuan</p>
                                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                                    @foreach([
                                                        ['label' => 'KHS / Berkas Pendaftaran', 'file' => $item->document_file, 'type' => 'application'],
                                                        ['label' => 'Surat Pernyataan Tidak Menerima Beasiswa Lain', 'file' => $item->statement_file, 'type' => 'statement'],
                                                        ['label' => 'Surat Rekomendasi', 'file' => $item->recommendation_letter_file, 'type' => 'recommendation'],
                                                        ['label' => 'Bukti Kelolosan LoA/SK', 'file' => $item->acceptance_proof_file, 'type' => 'acceptance'],
                                                    ] as $doc)
                                                        <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3.5">
                                                            <span class="text-xs font-semibold text-slate-800">{{ $doc['label'] }}</span>
                                                            @if($doc['file'])
                                                                <a href="{{ route('files.application', [$item, $doc['type']]) }}" target="_blank" rel="noopener noreferrer"
                                                                   class="shrink-0 rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-100 transition">
                                                                    Lihat PDF
                                                                </a>
                                                            @else
                                                                <span class="shrink-0 text-xs font-medium text-slate-400">Belum tersedia</span>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            @if(in_array($item->status, ['approved_by_admin', 'loa_submitted', 'awardee_confirmed'], true))
                                                <form action="{{ route('verifikasi.recommendation.replace', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-3 rounded-xl border border-blue-100 bg-blue-50/50 p-4">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div>
                                                        <label class="mb-1.5 block text-xs font-semibold text-slate-700">Unggah ulang Surat Rekomendasi (PDF)</label>
                                                        <input type="file" name="recommendation_letter_file" accept=".pdf,application/pdf" required class="block w-full text-xs text-slate-600">
                                                        @error('recommendation_letter_file')
                                                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div class="flex justify-end">
                                                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">Perbarui Surat Rekomendasi</button>
                                                    </div>
                                                </form>
                                            @endif

                                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                                <div class="rounded-xl border border-slate-200 p-4">
                                                    <p class="text-xs font-bold text-slate-800">Catatan Dosen PA</p>
                                                    <p class="mt-2 whitespace-pre-line text-xs leading-relaxed text-slate-600">{{ $item->dosen_notes ?: 'Tidak ada catatan.' }}</p>
                                                </div>
                                                <div class="rounded-xl border border-slate-200 p-4">
                                                    <p class="text-xs font-bold text-slate-800">Catatan Admin</p>
                                                    <p class="mt-2 whitespace-pre-line text-xs leading-relaxed text-slate-600">{{ $item->admin_notes ?: 'Tidak ada catatan.' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </dialog>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-12 text-center text-xs text-slate-400">{{ $history['empty'] }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 px-5 py-4">{{ $history['applications']->links() }}</div>
            </section>
        @endif
    @endforeach

</div>

@if($errors->any() && old('application_id'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('verification-detail-modal-{{ old('application_id') }}')?.showModal();
        });
    </script>
@endif
@endsection