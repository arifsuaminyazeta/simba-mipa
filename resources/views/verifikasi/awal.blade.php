@extends('layouts.app')

@section('title', 'Verifikasi Awal')

@section('content')
@php
    $activeStatus = $statusFilter ?? 'all';
    $statusLabels = [
        'pending'           => ['text' => 'Menunggu Verifikasi PA', 'badge' => 'bg-amber-50 text-amber-700',   'modal' => 'text-amber-600'],
        'verified_by_dosen' => ['text' => 'Terverifikasi PA',       'badge' => 'bg-blue-50 text-blue-700',     'modal' => 'text-blue-600'],
        'rejected_by_dosen' => ['text' => 'Ditolak Dosen PA',       'badge' => 'bg-rose-50 text-rose-700',     'modal' => 'text-rose-600'],
        'approved_by_admin' => ['text' => 'Disetujui Admin',        'badge' => 'bg-emerald-50 text-emerald-700','modal' => 'text-emerald-600'],
        'rejected_by_admin' => ['text' => 'Ditolak Admin',          'badge' => 'bg-rose-50 text-rose-700',     'modal' => 'text-rose-600'],
        'loa_submitted'     => ['text' => 'LoA/SK Diunggah',        'badge' => 'bg-indigo-50 text-indigo-700', 'modal' => 'text-indigo-600'],
        'awardee_confirmed' => ['text' => 'Awardee Ditetapkan',     'badge' => 'bg-emerald-50 text-emerald-700','modal' => 'text-emerald-600'],
    ];
@endphp

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 mb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Verifikasi Berkas Mahasiswa</h1>
            <p class="text-xs text-slate-500 mt-1">Periksa kelengkapan berkas pendaftaran beasiswa mahasiswa bimbingan.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-200/80">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                Dosen Pembimbing Akademik
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

<!-- Ringkasan Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <a href="{{ route('verifikasi.awal', ['status' => $activeStatus === 'pending' ? 'all' : 'pending', 'search' => request('search')]) }}"
           class="bg-white border {{ $activeStatus === 'pending' ? 'border-amber-400 ring-2 ring-amber-100' : 'border-slate-200/90 hover:border-slate-300' }} rounded-2xl p-5 shadow-xs flex items-center justify-between transition">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Menunggu Verifikasi</p>
                <h2 class="text-2xl font-extrabold text-amber-600 mt-1">{{ $countPending }} Berkas</h2>
                <p class="text-xs text-amber-600 font-semibold mt-1">Menunggu persetujuan PA</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>

        <a href="{{ route('verifikasi.awal', ['status' => $activeStatus === 'verified' ? 'all' : 'verified', 'search' => request('search')]) }}"
           class="bg-white border {{ $activeStatus === 'verified' ? 'border-emerald-400 ring-2 ring-emerald-100' : 'border-slate-200/90 hover:border-slate-300' }} rounded-2xl p-5 shadow-xs flex items-center justify-between transition">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Terverifikasi</p>
                <h2 class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $countVerified }} Berkas</h2>
                <p class="text-xs text-emerald-600 font-semibold mt-1">Lolos verifikasi awal PA</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>

        <a href="{{ route('verifikasi.awal', ['status' => $activeStatus === 'rejected' ? 'all' : 'rejected', 'search' => request('search')]) }}"
           class="bg-white border {{ $activeStatus === 'rejected' ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200/90 hover:border-slate-300' }} rounded-2xl p-5 shadow-xs flex items-center justify-between transition">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Ditolak</p>
                <h2 class="text-2xl font-extrabold text-rose-600 mt-1">{{ $countRejected }} Berkas</h2>
                <p class="text-xs text-rose-600 font-semibold mt-1">Perlu perbaikan berkas</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>
    </div>

    <!-- Tabel Daftar Berkas -->
    <section class="bg-white border border-slate-200 rounded-2xl p-5">
        <form id="verifikasi-filter-form" method="GET" action="{{ route('verifikasi.awal') }}" class="mb-5 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1 flex items-center">
                <input type="text" id="live-search-input" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama, NPM, atau beasiswa..."
                    autocomplete="off"
                    class="w-full border border-slate-200 rounded-xl pl-4 pr-10 py-3 text-sm outline-none focus:border-blue-600 transition">
                <button type="button" id="clear-search-btn"
                    style="position:absolute; right:14px; top:50%; transform:translateY(-50%);"
                    class="{{ request('search') ? '' : 'hidden' }} flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    ✕
                </button>
            </div>
            <select id="live-status-select" name="status"
                class="min-w-[190px] border border-slate-200 rounded-xl pl-4 pr-10 py-3 text-sm bg-white text-slate-700 outline-none focus:border-blue-600 transition">
                <option value="all" {{ $activeStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="pending" {{ $activeStatus === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="verified" {{ $activeStatus === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="rejected" {{ $activeStatus === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition">
                Cari
            </button>
        </form>

        <div id="verifikasi-table-wrapper">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                            <th class="px-3 py-4">No</th>
                            <th class="px-3 py-4">Mahasiswa</th>
                            <th class="px-3 py-4">Beasiswa</th>
                            <th class="px-3 py-4">IPK</th>
                            <th class="px-3 py-4">Status</th>
                            <th class="px-3 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($applications as $item)
                            @php
                                $isPending = $item->status === 'pending';
                                $meetsGpa = (float) $item->gpa_score >= (float) $item->scholarship->min_gpa;
                                $meta = $statusLabels[$item->status] ?? [
                                    'text'  => ucwords(str_replace('_', ' ', $item->status)),
                                    'badge' => 'bg-slate-100 text-slate-700',
                                    'modal' => 'text-blue-600',
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-4 text-slate-600">{{ $applications->firstItem() + $loop->index }}</td>
                                <td class="px-3 py-4">
                                    <p class="font-semibold text-slate-800">{{ $item->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $item->user->nim_nip }} · {{ $item->user->major }}</p>
                                </td>
                                <td class="px-3 py-4">
                                    <p class="font-medium text-slate-700">{{ $item->scholarship->name }}</p>
                                    <p class="text-xs text-slate-400">Diajukan {{ $item->created_at->translatedFormat('d M Y') }}</p>
                                </td>
                                <td class="px-3 py-4">
                                    <span class="font-bold {{ $meetsGpa ? 'text-blue-600' : 'text-rose-600' }}">
                                        {{ number_format((float) $item->gpa_score, 2) }}
                                    </span>
                                    <span class="block text-[11px] text-slate-400">Min. {{ number_format((float) $item->scholarship->min_gpa, 2) }}</span>
                                </td>
                                <td class="px-3 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $meta['badge'] }}">
                                        {{ $meta['text'] }}
                                    </span>
                                </td>
                                <td class="px-3 py-4 text-center">
                                    <button type="button"
                                        onclick="document.getElementById('dosen-verify-modal-{{ $item->id }}').showModal()"
                                        class="px-4 py-2 {{ $isPending ? 'bg-blue-50 text-blue-600 hover:bg-blue-100' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} rounded-lg text-xs font-semibold transition">
                                        {{ $isPending ? 'Periksa Berkas' : 'Detail' }}
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal Periksa Berkas Dosen PA -->
                            <dialog id="dosen-verify-modal-{{ $item->id }}" class="m-auto w-[calc(100%-2rem)] max-w-3xl rounded-2xl border border-slate-200 bg-white p-0 text-left shadow-2xl">
                                <div class="dialog-scroll">
                                    <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-100 bg-white" style="min-height:72px;padding:16px 24px;">
                                        <div class="min-w-0">
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-blue-600">Verifikasi Awal Dosen PA</p>
                                            <h3 class="mt-1 text-base font-bold text-slate-800">{{ $item->user->name }}</h3>
                                            <p class="mt-0.5 text-xs text-slate-400">{{ $item->scholarship->name }}</p>
                                        </div>
                                        <button type="button" autofocus onclick="document.getElementById('dosen-verify-modal-{{ $item->id }}').close()"
                                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 focus:outline-none">
                                            ✕
                                        </button>
                                    </div>

                                    <div class="space-y-5 p-6">
                                        <!-- Info Akademik -->
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                            <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4">
                                                <p class="text-[11px] font-medium text-slate-400">NPM & Program Studi</p>
                                                <p class="mt-1.5 text-xs font-bold text-slate-800">{{ $item->user->nim_nip }} · {{ $item->user->major }}</p>
                                            </div>
                                            <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4">
                                                <p class="text-[11px] font-medium text-slate-400">IPK Mahasiswa</p>
                                                <p class="mt-1.5 text-sm font-bold {{ $meetsGpa ? 'text-emerald-600' : 'text-rose-600' }}">
                                                    {{ number_format((float) $item->gpa_score, 2) }}
                                                    <span class="text-[11px] font-normal text-slate-400">(Min. {{ number_format((float) $item->scholarship->min_gpa, 2) }})</span>
                                                </p>
                                            </div>
                                            <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-4">
                                                <p class="text-[11px] font-medium text-slate-400">Status Saat Ini</p>
                                                <p class="mt-1.5 text-xs font-bold {{ $meta['modal'] }}">{{ $meta['text'] }}</p>
                                            </div>
                                        </div>

                                        <!-- Dokumen Persyaratan -->
                                        <div class="space-y-3">
                                            <p class="text-xs font-bold text-slate-800">Dokumen Persyaratan Mahasiswa</p>
                                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                                @foreach([
                                                    ['label' => 'Berkas Pendaftaran', 'file' => $item->document_file],
                                                    ['label' => 'Surat Pernyataan', 'file' => $item->statement_file],
                                                    ['label' => 'Esai Motivasi', 'file' => $item->motivation_file],
                                                ] as $doc)
                                                    <div class="flex flex-col justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4">
                                                        <div>
                                                            <p class="text-xs font-semibold text-slate-800">{{ $doc['label'] }}</p>
                                                            <p class="mt-0.5 text-[11px] text-slate-400">Format PDF</p>
                                                        </div>
                                                        @if($doc['file'])
                                                            <a href="{{ asset('storage/'.$doc['file']) }}" target="_blank"
                                                               class="inline-flex w-full items-center justify-center rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-100 transition">
                                                                Lihat PDF
                                                            </a>
                                                        @else
                                                            <span class="inline-flex w-full items-center justify-center rounded-lg bg-rose-50/70 px-3 py-2 text-xs font-medium text-rose-500">
                                                                Belum diunggah
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        @if($isPending)
                                            <form action="{{ route('verifikasi.dosen', $item) }}" method="POST" class="space-y-4 border-t border-slate-100 pt-5">
                                                @csrf
                                                <div>
                                                    <label class="mb-1.5 block text-xs font-semibold text-slate-700">
                                                        Catatan Verifikasi Dosen PA <span class="font-normal text-slate-400">(Wajib diisi jika menolak berkas)</span>
                                                    </label>
                                                    <textarea name="dosen_notes" rows="3"
                                                        placeholder="Tulis catatan kelengkapan berkas atau alasan penolakan..."
                                                        class="w-full rounded-xl border border-slate-200 p-3 text-xs outline-none focus:border-blue-600">{{ old('dosen_notes', $item->dosen_notes) }}</textarea>
                                                </div>
                                                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-white pt-4 sm:flex-row sm:justify-end">
                                                    <button type="submit" name="decision" value="reject"
                                                        class="rounded-xl border border-rose-200 bg-rose-50 px-5 py-2.5 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition">
                                                        Tolak Berkas
                                                    </button>
                                                    <button type="submit" name="decision" value="verify"
                                                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-blue-700 transition">
                                                        Verifikasi Berkas
                                                    </button>
                                                </div>
                                            </form>
                                        @else
                                            <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4">
                                                <p class="text-xs font-bold text-slate-800">Catatan Dosen PA</p>
                                                <p class="mt-1.5 whitespace-pre-line text-xs leading-relaxed text-slate-600">{{ $item->dosen_notes ?: 'Tidak ada catatan.' }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </dialog>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-slate-400">Tidak ada data berkas yang sesuai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">{{ $applications->links() }}</div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('verifikasi-filter-form');
    const searchInput = document.getElementById('live-search-input');
    const statusSelect = document.getElementById('live-status-select');
    const clearBtn = document.getElementById('clear-search-btn');
    const tableWrapper = document.getElementById('verifikasi-table-wrapper');

    if (!form || !searchInput || !statusSelect || !tableWrapper) return;

    let debounceTimer = null;
    let activeController = null;

    function toggleClearButton() {
        if (!clearBtn) return;
        clearBtn.classList.toggle('hidden', searchInput.value.trim() === '');
    }

    async function fetchLiveResults() {
        if (activeController) activeController.abort();
        activeController = new AbortController();

        const params = new URLSearchParams();
        const q = searchInput.value.trim();
        const st = statusSelect.value;

        if (q !== '') params.set('search', q);
        if (st && st !== 'all') params.set('status', st);

        const queryString = params.toString();
        const baseUrl = form.getAttribute('action');
        const url = queryString ? `${baseUrl}?${queryString}` : baseUrl;

        tableWrapper.classList.add('opacity-60');

        try {
            const response = await fetch(url, {
                headers: { 'Accept': 'text/html' },
                signal: activeController.signal
            });
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const updatedWrapper = doc.getElementById('verifikasi-table-wrapper');

            if (updatedWrapper) {
                tableWrapper.innerHTML = updatedWrapper.innerHTML;
                window.history.replaceState({}, '', url);
            }
        } catch (err) {
            if (err.name !== 'AbortError') {
                console.error(err);
            }
        } finally {
            tableWrapper.classList.remove('opacity-60');
        }
    }

    searchInput.addEventListener('input', function () {
        toggleClearButton();
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchLiveResults, 250);
    });

    statusSelect.addEventListener('change', function () {
        clearTimeout(debounceTimer);
        fetchLiveResults();
    });

    clearBtn?.addEventListener('click', function () {
        searchInput.value = '';
        toggleClearButton();
        searchInput.focus();
        fetchLiveResults();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchLiveResults();
    });
});
</script>
@endsection