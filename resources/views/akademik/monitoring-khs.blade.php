@extends('layouts.app')

@section('title', 'Monitoring EWS Bimbingan')

@section('content')
@php
    $activeEws = $ewsFilter ?? 'all';
    $activeVerif = $verifFilter ?? 'all';
@endphp

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 mb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Early Warning System (EWS) Akademik</h1>
            <p class="text-xs text-slate-500 mt-1">Pantau tren dan stabilitas IPK mahasiswa bimbingan penerima beasiswa untuk mencegah sanksi evaluasi mitra.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-200/80">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                Dosen Pembimbing Akademik
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $error)
                <p class="font-medium">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Ringkasan Status EWS (3 Kartu, Ukuran Angka & "Laporan" Sama Besar Seperti Dashboard) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <a href="{{ route('akademik.monitoring', ['ews' => $activeEws === 'aman' ? 'all' : 'aman', 'verif' => $activeVerif, 'search' => request('search')]) }}"
           class="bg-white border {{ $activeEws === 'aman' ? 'border-emerald-400 ring-2 ring-emerald-100' : 'border-slate-200/90 hover:border-slate-300' }} rounded-2xl p-5 shadow-xs flex items-center justify-between transition">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Status Aman</p>
                <h3 class="text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format($safeCount, 0, ',', '.') }} Laporan</h3>
                <p class="text-xs text-emerald-600 font-semibold mt-1">IPK di atas ambang batas aman</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </a>

        <a href="{{ route('akademik.monitoring', ['ews' => $activeEws === 'warning' ? 'all' : 'warning', 'verif' => $activeVerif, 'search' => request('search')]) }}"
           class="bg-white border {{ $activeEws === 'warning' ? 'border-amber-400 ring-2 ring-amber-100' : 'border-slate-200/90 hover:border-slate-300' }} rounded-2xl p-5 shadow-xs flex items-center justify-between transition">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Peringatan / Warning</p>
                <h3 class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($warningCount, 0, ',', '.') }} Laporan</h3>
                <p class="text-xs text-amber-600 font-semibold mt-1">Mendekati ambang batas minimal</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </a>

        <a href="{{ route('akademik.monitoring', ['ews' => $activeEws === 'kritis' ? 'all' : 'kritis', 'verif' => $activeVerif, 'search' => request('search')]) }}"
           class="bg-white border {{ $activeEws === 'kritis' ? 'border-rose-400 ring-2 ring-rose-100' : 'border-slate-200/90 hover:border-slate-300' }} rounded-2xl p-5 shadow-xs flex items-center justify-between transition">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kritis / Bahaya</p>
                <h3 class="text-2xl font-extrabold text-rose-600 mt-1">{{ number_format($criticalCount, 0, ',', '.') }} Laporan</h3>
                <p class="text-xs text-rose-600 font-semibold mt-1">IPK di bawah syarat beasiswa</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
            </div>
        </a>
    </div>

    <!-- Tabel Monitoring Mahasiswa Bimbingan -->
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden mt-8">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Daftar Mahasiswa Bimbingan Penerima Beasiswa</h2>
                <p class="text-xs text-slate-400 mt-0.5">Pantau evaluasi berkala dan lakukan verifikasi KHS anak bimbingan Anda.</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-lg bg-slate-100 text-slate-600">Total: {{ number_format($totalCount, 0, ',', '.') }} Evaluasi</span>
        </div>

        <!-- Bar Filter & Live Search -->
        <div class="p-5 pb-0">
            <form id="ews-filter-form" method="GET" action="{{ route('akademik.monitoring') }}" class="flex flex-col lg:flex-row gap-3">
                <div class="relative flex-1 flex items-center">
                    <input type="text" id="ews-live-search" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama, NPM, atau program beasiswa..."
                        autocomplete="off"
                        class="w-full border border-slate-200 rounded-xl pl-4 pr-10 py-2.5 text-xs sm:text-sm outline-none focus:border-blue-600 transition">
                    <button type="button" id="ews-clear-btn"
                        style="position:absolute; right:14px; top:50%; transform:translateY(-50%);"
                        class="{{ request('search') ? '' : 'hidden' }} flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                        ✕
                    </button>
                </div>

                <select id="ews-status-select" name="ews"
                    class="min-w-[180px] border border-slate-200 rounded-xl pl-4 pr-10 py-2.5 text-xs sm:text-sm bg-white text-slate-700 outline-none focus:border-blue-600 transition">
                    <option value="all" {{ $activeEws === 'all' ? 'selected' : '' }}>Semua Indikator EWS</option>
                    <option value="aman" {{ $activeEws === 'aman' ? 'selected' : '' }}>Aman & Stabil</option>
                    <option value="warning" {{ $activeEws === 'warning' ? 'selected' : '' }}>Perlu Perhatian</option>
                    <option value="kritis" {{ $activeEws === 'kritis' ? 'selected' : '' }}>Kritis / Bahaya</option>
                </select>

                <select id="ews-verif-select" name="verif"
                    class="min-w-[185px] border border-slate-200 rounded-xl pl-4 pr-10 py-2.5 text-xs sm:text-sm bg-white text-slate-700 outline-none focus:border-blue-600 transition">
                    <option value="all" {{ $activeVerif === 'all' ? 'selected' : '' }}>Semua Verifikasi</option>
                    <option value="pending" {{ $activeVerif === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="verified" {{ $activeVerif === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="revision" {{ $activeVerif === 'revision' ? 'selected' : '' }}>Perlu Revisi</option>
                </select>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition">
                    Cari
                </button>
            </form>
        </div>

        <div id="ews-table-wrapper" class="mt-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider text-[10px] border-y border-slate-100">
                        <tr>
                            <th class="px-6 py-3.5">Mahasiswa</th>
                            <th class="px-6 py-3.5">Program Beasiswa</th>
                            <th class="px-4 py-3.5 text-center">IPS</th>
                            <th class="px-4 py-3.5 text-center">IPK</th>
                            <th class="px-5 py-3.5 text-center">Indikator EWS</th>
                            <th class="px-5 py-3.5 text-center">Status Verifikasi</th>
                            <th class="px-6 py-3.5 text-center">Tindakan Dosen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($evaluations as $evaluation)
                            @php
                                $ewsStyles = [
                                    'aman' => [
                                        'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'dot' => 'bg-emerald-600',
                                        'label' => 'Aman & Stabil',
                                    ],
                                    'warning' => [
                                        'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'dot' => 'bg-amber-600 animate-pulse',
                                        'label' => 'Perlu Perhatian',
                                    ],
                                    'kritis' => [
                                        'badge' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        'dot' => 'bg-rose-600 animate-pulse',
                                        'label' => 'Kritis / Bahaya',
                                    ],
                                    'revoked' => [
                                        'badge' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        'dot' => 'bg-rose-600 animate-pulse',
                                        'label' => 'Dicabut',
                                    ],
                                ];
                                $currentEws = $ewsStyles[$evaluation->ews_status] ?? $ewsStyles['aman'];

                                $verifStyles = [
                                    'pending' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'revision' => 'bg-rose-50 text-rose-700 border-rose-200',
                                ];
                                $verifLabels = [
                                    'pending' => 'Menunggu Verifikasi',
                                    'verified' => 'Terverifikasi',
                                    'revision' => 'Perlu Revisi',
                                ];
                                $minGpa = (float) ($evaluation->scholarship->min_gpa ?? 3.0);
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-900 text-[13px]">{{ $evaluation->user->name ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $evaluation->user->nim_nip ?? '-' }} · Semester {{ $evaluation->semester_ke }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-800 text-xs">{{ $evaluation->scholarship->name ?? '-' }}</span>
                                    <p class="text-[10px] text-blue-600 mt-0.5">Min. IPK: {{ number_format($minGpa, 2, ',', '.') }}</p>
                                </td>
                                <td class="px-4 py-4 text-center font-bold {{ $evaluation->ips_score < $minGpa ? 'text-rose-600' : ($evaluation->ips_score < $minGpa + 0.25 ? 'text-amber-600' : 'text-emerald-600') }}">
                                    {{ number_format((float) $evaluation->ips_score, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $currentEws['badge'] }} border">
                                        {{ number_format((float) $evaluation->ipk_score, 2, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium {{ $currentEws['badge'] }} border">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $currentEws['dot'] }}"></span>
                                        {{ $currentEws['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $verifStyles[$evaluation->verification_status] ?? 'bg-slate-50 text-slate-600 border-slate-200' }}">
                                        {{ $verifLabels[$evaluation->verification_status] ?? ucfirst($evaluation->verification_status) }}
                                    </span>
                                    @if($evaluation->evaluator_notes)
                                        <p class="text-[10px] text-slate-400 mt-1 max-w-[170px] truncate mx-auto" title="{{ $evaluation->evaluator_notes }}">
                                            Catatan: {{ $evaluation->evaluator_notes }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        @if($evaluation->khs_file)
                                            <a href="{{ asset('storage/'.$evaluation->khs_file) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-[11px] transition-all shadow-xs" title="Lihat Berkas KHS">
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                <span>Lihat KHS</span>
                                            </a>
                                        @endif

                                        <button type="button" onclick="document.getElementById('verify-modal-{{ $evaluation->id }}').showModal()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border {{ $evaluation->verification_status === 'verified' ? 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100' }} font-semibold text-[11px] transition-all shadow-xs">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span>{{ $evaluation->verification_status === 'verified' ? 'Ubah Verifikasi' : 'Verifikasi' }}</span>
                                        </button>
                                    </div>

                                    <!-- Dialog Modal Verifikasi KHS -->
                                    <dialog id="verify-modal-{{ $evaluation->id }}" class="m-auto w-[calc(100%-2rem)] max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white p-0 text-left shadow-2xl">
                                        <div class="dialog-scroll text-left">
                                            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white" style="min-height:72px;padding:16px 24px;">
                                                <div>
                                                    <p class="text-[10px] font-bold uppercase tracking-wider text-blue-600">Evaluasi Akademik Semester {{ $evaluation->semester_ke }}</p>
                                                    <h3 class="text-sm font-bold text-slate-800 mt-0.5">{{ $evaluation->user->name }}</h3>
                                                    <p class="text-xs text-slate-400 mt-0.5">{{ $evaluation->user->nim_nip }} · {{ $evaluation->scholarship->name ?? '-' }}</p>
                                                </div>
                                                <button type="button" autofocus onclick="document.getElementById('verify-modal-{{ $evaluation->id }}').close()" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center text-sm font-bold focus:outline-none">✕</button>
                                            </div>

                                            <!-- 3 Kotak IPS / IPK / Syarat Beasiswa Sejajar Horizontal -->
                                            <div style="padding:18px 24px 0;">
                                                <div style="display:flex !important; flex-direction:row !important; gap:10px; width:100%;">
                                                    <div style="flex:1 1 0%; min-width:0;" class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3 text-center">
                                                        <p class="text-[11px] font-medium text-slate-400">IPS Semester</p>
                                                        <p class="mt-1 text-base font-extrabold text-slate-800">{{ number_format((float) $evaluation->ips_score, 2, ',', '.') }}</p>
                                                    </div>
                                                    <div style="flex:1 1 0%; min-width:0;" class="rounded-xl border border-blue-100 bg-blue-50/50 p-3 text-center">
                                                        <p class="text-[11px] font-medium text-blue-600">IPK Kumulatif</p>
                                                        <p class="mt-1 text-base font-extrabold text-blue-600">{{ number_format((float) $evaluation->ipk_score, 2, ',', '.') }}</p>
                                                    </div>
                                                    <div style="flex:1 1 0%; min-width:0;" class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3 text-center">
                                                        <p class="text-[11px] font-medium text-slate-400">Syarat Beasiswa</p>
                                                        <p class="mt-1 text-base font-extrabold text-slate-700">{{ number_format($minGpa, 2, ',', '.') }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <form action="{{ route('akademik.verify', $evaluation) }}" method="POST" class="space-y-4" style="padding:18px 24px 0;">
                                                @csrf
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Keputusan Pembimbing Akademik <span class="text-rose-500">*</span></label>
                                                    <div style="display:flex !important; flex-direction:row !important; gap:12px;" class="text-xs">
                                                        <label style="flex:1 1 0%;" class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-emerald-50/50 has-checked:border-emerald-500 has-checked:bg-emerald-50 has-checked:text-emerald-800 font-semibold transition-all">
                                                            <input type="radio" name="decision" value="verify" @checked(old('decision', $evaluation->verification_status) !== 'revision') required class="text-emerald-600 focus:ring-emerald-500">
                                                            <span>Setujui (Verified)</span>
                                                        </label>
                                                        <label style="flex:1 1 0%;" class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-rose-50/50 has-checked:border-rose-500 has-checked:bg-rose-50 has-checked:text-rose-800 font-semibold transition-all">
                                                            <input type="radio" name="decision" value="revision" @checked(old('decision', $evaluation->verification_status) === 'revision') required class="text-rose-600 focus:ring-rose-500">
                                                            <span>Perlu Revisi</span>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label for="notes-{{ $evaluation->id }}" class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Evaluasi / Rekomendasi PA <span class="font-normal text-slate-400">(Wajib jika perlu revisi)</span></label>
                                                    <textarea id="notes-{{ $evaluation->id }}" name="evaluator_notes" rows="3" placeholder="Tuliskan catatan akademik atau anjuran untuk mahasiswa..." class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 text-slate-800 font-medium">{{ old('evaluator_notes', $evaluation->evaluator_notes) }}</textarea>
                                                </div>

                                                <div class="flex items-center justify-end gap-2 border-t border-slate-100 bg-white py-4">
                                                    <button type="button" onclick="document.getElementById('verify-modal-{{ $evaluation->id }}').close()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50 transition-colors">Batal</button>
                                                    <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition-colors shadow-xs">Simpan Keputusan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </dialog>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <p class="text-xs font-semibold text-slate-700">Tidak ada laporan KHS yang sesuai filter</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Laporan KHS anak bimbingan Anda akan otomatis muncul di tabel ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($evaluations->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">
                    {{ $evaluations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('ews-filter-form');
    const searchInput = document.getElementById('ews-live-search');
    const ewsSelect = document.getElementById('ews-status-select');
    const verifSelect = document.getElementById('ews-verif-select');
    const clearBtn = document.getElementById('ews-clear-btn');
    const tableWrapper = document.getElementById('ews-table-wrapper');

    if (!form || !searchInput || !ewsSelect || !verifSelect || !tableWrapper) return;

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
        const ews = ewsSelect.value;
        const verif = verifSelect.value;

        if (q !== '') params.set('search', q);
        if (ews && ews !== 'all') params.set('ews', ews);
        if (verif && verif !== 'all') params.set('verif', verif);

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
            const updatedWrapper = doc.getElementById('ews-table-wrapper');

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

    ewsSelect.addEventListener('change', function () {
        clearTimeout(debounceTimer);
        fetchLiveResults();
    });

    verifSelect.addEventListener('change', function () {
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