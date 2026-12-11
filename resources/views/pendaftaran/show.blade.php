@extends('layouts.app')

@section('title', 'Detail Pengajuan Beasiswa')

@section('content')
@php
    $statusBadge = match ($application->status) {
        'awardee_confirmed', 'accepted' => ['label' => 'Resmi Awardee', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'loa_submitted' => ['label' => 'LoA / SK Diunggah (Menunggu Verifikasi)', 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
        'approved_by_admin', 'approved' => ['label' => 'Lolos Kuota · Surat Rekomendasi Terbit', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'assessed_by_reviewer' => ['label' => 'Sudah Dinilai Tim Penilai (Menunggu Pemeringkatan Admin)', 'class' => 'bg-violet-50 text-violet-700 border-violet-200'],
        'verified_by_dosen' => ['label' => 'Diverifikasi Dosen PA (Menunggu Tim Penilai)', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
        'rejected_by_dosen' => ['label' => 'Ditolak Dosen PA', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
        'rejected_by_admin', 'rejected' => ['label' => 'Tidak Lolos Kuota / Ditolak Admin', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
        default => ['label' => 'Menunggu Verifikasi Dosen PA', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
    };
@endphp

<div class="max-w-5xl mx-auto space-y-6">
    <a href="{{ route('mahasiswa.pendaftaran.index') }}" class="text-sm text-blue-600 font-medium">← Kembali ke Pendaftaran</a>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">{{ $application->scholarship->name }}</h1>
                <p class="text-sm text-slate-500 mt-1">Diajukan {{ $application->created_at->format('d M Y') }}</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $statusBadge['class'] }}">
                {{ $statusBadge['label'] }}
            </span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-6">
            <div>
                <p class="text-xs text-slate-400">IPK saat mendaftar</p>
                <p class="font-semibold text-slate-800 mt-1">{{ number_format((float) $application->gpa_score, 2) }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400">IPK minimum beasiswa</p>
                <p class="font-semibold text-slate-800 mt-1">{{ number_format((float) $application->scholarship->min_gpa, 2) }}</p>
            </div>
        </div>
    </div>

    @if($application->final_score !== null)
    @php
        $wAcad = $application->academic_weight ?? 40;
        $wAch = $application->achievement_weight ?? 30;
        $wMot = $application->motivation_weight ?? 30;
    @endphp
    <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-800">Transparansi Hasil Penilaian Seleksi</h2>
                <p class="text-xs text-slate-400 mt-0.5">Rincian nilai berbobot ({{ $wAcad }}% Akademik · {{ $wAch }}% Prestasi · {{ $wMot }}% Motivation Letter) dari Tim Penilai FMIPA.</p>
            </div>
            @if(isset($computedRank) && $computedRank)
                @php
                    $quota = $application->scholarship->quota;
                    $inQuota = $quota === null || $computedRank <= $quota;
                @endphp
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $inQuota ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                    Peringkat #{{ $computedRank }} {{ $totalRanked ? 'dari '.$totalRanked.' pendaftar dinilai' : '' }}
                    @if($quota !== null)
                        · {{ $inQuota ? 'Dalam Kuota ('.$quota.')' : 'Di Luar Kuota ('.$quota.')' }}
                    @endif
                </span>
            @endif
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase">Akademik ({{ $wAcad }}%)</p>
                <p class="text-xl font-extrabold text-slate-800 mt-1">{{ number_format((float) $application->academic_score, 2) }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Bobot: {{ number_format((float) $application->academic_score * ($wAcad / 100), 2) }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase">Prestasi ({{ $wAch }}%)</p>
                <p class="text-xl font-extrabold text-slate-800 mt-1">{{ number_format((float) $application->achievement_score, 2) }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Bobot: {{ number_format((float) $application->achievement_score * ($wAch / 100), 2) }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                <p class="text-[11px] font-semibold text-slate-400 uppercase">Motivation ({{ $wMot }}%)</p>
                <p class="text-xl font-extrabold text-slate-800 mt-1">{{ number_format((float) $application->motivation_score, 2) }}</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Bobot: {{ number_format((float) $application->motivation_score * ($wMot / 100), 2) }}</p>
            </div>
            <div class="rounded-xl bg-blue-50 border border-blue-200 p-4">
                <p class="text-[11px] font-bold text-blue-600 uppercase">Skor Akhir</p>
                <p class="text-2xl font-extrabold text-blue-700 mt-1">{{ number_format((float) $application->final_score, 2) }}</p>
                <p class="text-[10px] text-blue-600 mt-0.5">Skala maksimal 100.00</p>
            </div>
        </div>

        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-4">
            <p class="text-xs font-bold text-slate-700">Catatan Umpan Balik Tim Penilai</p>
            <p class="text-sm text-slate-600 mt-1 whitespace-pre-line">{{ $application->reviewer_notes ?: 'Tidak ada catatan umpan balik tambahan.' }}</p>
        </div>
    </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <h2 class="font-bold text-slate-800 mb-5">Dokumen Pengajuan</h2>
        <div class="space-y-3">
            @foreach([
                ['label' => '1. KHS / Transkrip Nilai Terbaru', 'file' => $application->document_file, 'type' => 'application'],
                ['label' => '2. Surat Pernyataan Tidak Menerima Beasiswa Lain', 'file' => $application->statement_file, 'type' => 'statement'],
                ['label' => '3. Sertifikat Prestasi / Keaktifan Organisasi (Opsional)', 'file' => $application->achievement_file, 'type' => 'achievement'],
                ['label' => '4. Motivation Letter', 'file' => $application->motivation_letter_file, 'type' => 'motivation'],
                ['label' => 'Surat Rekomendasi Fakultas', 'file' => $application->recommendation_letter_file, 'type' => 'recommendation'],
                ['label' => 'Bukti Kelolosan LoA/SK', 'file' => $application->acceptance_proof_file, 'type' => 'acceptance'],
            ] as $document)
                <div class="flex items-center justify-between gap-3 p-4 bg-slate-50 rounded-xl">
                    <span class="text-sm font-medium text-slate-700">{{ $document['label'] }}</span>
                    @if($document['file'])
                        @if($document['type'] === 'recommendation')
                            <a href="{{ route('mahasiswa.pendaftaran.recommendation', $application) }}" class="text-xs font-semibold text-blue-600 hover:underline">Unduh PDF</a>
                        @else
                            <a href="{{ route('files.application', [$application, $document['type']]) }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-blue-600 hover:underline">Lihat PDF</a>
                        @endif
                    @else
                        @if($document['type'] === 'recommendation')
                            <span class="text-xs text-amber-600 font-medium">
                                {{ in_array($application->status, ['rejected_by_dosen', 'rejected_by_admin'], true) ? 'Tidak diterbitkan (pengajuan ditolak)' : 'Menunggu dokumen dari Admin' }}
                            </span>
                        @elseif($document['type'] === 'acceptance')
                            <span class="text-xs text-slate-400">
                                {{ $application->status === 'approved_by_admin' ? 'Silakan unggah LoA/SK Anda' : 'Menunggu tahap unggah LoA/SK' }}
                            </span>
                        @elseif($document['type'] === 'achievement')
                            <span class="text-xs text-slate-400">Tidak dilampirkan (opsional)</span>
                        @else
                            <span class="text-xs text-slate-400">Belum tersedia</span>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>
    </div>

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

    @if($application->status === 'pending')
        <div class="flex justify-end gap-3">
            <a href="{{ route('mahasiswa.pendaftaran.edit', $application) }}" class="px-4 py-2 border border-blue-200 text-blue-700 rounded-lg text-sm font-semibold">Ubah Pengajuan</a>
            <form action="{{ route('mahasiswa.pendaftaran.destroy', $application) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="px-4 py-2 border border-rose-200 text-rose-700 rounded-lg text-sm font-semibold" onclick="return confirm('Batalkan pengajuan ini?')">Batalkan</button>
            </form>
        </div>
    @elseif($application->status === 'approved_by_admin')
        <div class="flex justify-end">
            <a href="{{ route('mahasiswa.pendaftaran.upload', $application) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold">Unggah LoA/SK</a>
        </div>
    @endif
</div>
@endsection