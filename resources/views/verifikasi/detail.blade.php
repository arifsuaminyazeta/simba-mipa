@extends('layouts.app')

@section('title', 'Detail Verifikasi')

@section('content')
<div class="space-y-6">

    <a href="{{ auth()->user()->role == 'admin' ? route('verifikasi.akhir') : route('verifikasi.awal') }}"
       class="text-sm text-blue-600 font-medium">
        ← Kembali ke Verifikasi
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

    @if(auth()->user()->role == 'admin' && in_array($application->status, ['verified_by_dosen', 'loa_submitted'], true))

    <div class="bg-white border border-slate-200 rounded-2xl p-6">

        <h2 class="font-bold text-slate-800 mb-2">{{ $application->status === 'verified_by_dosen' ? 'Verifikasi Rekomendasi Admin' : 'Konfirmasi LoA/SK' }}</h2>

        <p class="text-sm text-slate-500 mb-5">
            {{ $application->status === 'verified_by_dosen' ? 'Unggah surat rekomendasi dan simpan keputusan verifikasi.' : 'Periksa bukti kelolosan resmi sebelum menetapkan mahasiswa sebagai Awardee.' }}
        </p>

        @if($application->status === 'verified_by_dosen')
            <div class="mb-5 p-4 bg-blue-50 border border-blue-100 rounded-xl">
                <p class="text-sm text-blue-700">Berkas mahasiswa telah melewati verifikasi awal oleh Dosen PA.</p>
            </div>
        @endif

        <form action="{{ route('verifikasi.admin', $application->id) }}"
              method="POST" enctype="multipart/form-data" class="space-y-5">

            @csrf

            @if($application->status === 'verified_by_dosen')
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
                    {{ $application->status === 'verified_by_dosen' ? 'Setujui Pengajuan' : 'Tetapkan Awardee' }}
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