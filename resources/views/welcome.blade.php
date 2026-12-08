@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-b from-blue-50/60 to-transparent py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 text-center">
        <!-- Badge Info -->
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-100/70 border border-blue-200 text-blue-700 text-xs font-semibold mb-6">
            <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
            <span>Pendaftaran Periode Genap 2026 Dibuka</span>
        </div>

        <h1 class="text-3xl lg:text-5xl font-extrabold text-slate-900 tracking-tight max-w-3xl mx-auto leading-tight mb-4">
            Sistem Informasi Pengelolaan Beasiswa Terpadu FMIPA
        </h1>
        <p class="text-sm lg:text-base text-slate-500 max-w-2xl mx-auto mb-8 leading-relaxed">
            Portal resmi pendaftaran, monitoring verifikasi dua tingkat, pelaporan KHS, dan tracking alumni beasiswa Fakultas MIPA Universitas Lampung.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('beasiswa.katalog') }}" class="px-6 py-3 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 shadow-sm shadow-blue-200 transition-all flex items-center gap-2">
                <span>Eksplorasi Beasiswa</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- Fitur Utama & Statistik Awardee -->
<section class="py-16 max-w-7xl mx-auto px-6 lg:px-12">
    <!-- Grid 3 Fitur Utama -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 text-base mb-2">Verifikasi 2 Tingkat</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Penyaringan berkas berjenjang melalui Dosen Pembimbing Akademik (PA) sebelum diteruskan ke Subbag Kemahasiswaan.</p>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 text-base mb-2">Early Warning System</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Pemantauan otomatis IPK awardee tiap semester dengan notifikasi evaluasi cepat sebelum evaluasi beasiswa.</p>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 text-base mb-2">Tracer Study & Alumni</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Pelacakan riwayat kelulusan dan rekam jejak karir bagi penerima program beasiswa FMIPA.</p>
        </div>
    </div>

    <!-- Card Statistik Sebaran Awardee (Konsumsi Public REST API) -->
    <div class="mt-6 bg-white border border-slate-200/90 rounded-2xl p-6 lg:p-8 shadow-xs">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                    <span>Data Real-Time via REST API</span>
                </div>
                <h2 class="text-xl lg:text-2xl font-bold text-slate-900 tracking-tight">
                    Sebaran Penerima Beasiswa (Awardee) FMIPA
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Statistik ringkas jumlah mahasiswa penerima beasiswa aktif dan alumni awardee per jurusan di lingkungan FMIPA Unila.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ url('/api/scholarships') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold text-blue-600 hover:bg-blue-50 hover:border-blue-200 transition">
                    <span>/api/scholarships ↗</span>
                </a>
                <a href="{{ url('/api/awardees/statistics') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold text-blue-600 hover:bg-blue-50 hover:border-blue-200 transition">
                    <span>/api/awardees/statistics ↗</span>
                </a>
            </div>
        </div>

        <!-- Ringkasan Total -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div class="rounded-2xl border border-slate-200/90 bg-slate-50/60 p-5 flex items-center justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Awardee Aktif</p>
                    <p id="api-total-aktif" class="text-2xl font-extrabold text-blue-600 mt-1">-</p>
                    <p class="text-xs text-slate-500 mt-1">Mahasiswa aktif penerima beasiswa</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200/90 bg-slate-50/60 p-5 flex items-center justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Alumni Awardee</p>
                    <p id="api-total-alumni" class="text-2xl font-extrabold text-emerald-600 mt-1">-</p>
                    <p class="text-xs text-slate-500 mt-1">Tercatat dalam basis data alumni</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                </div>
            </div>
        </div>

        <!-- Rincian Per Jurusan -->
        <div class="mt-6 border-t border-slate-100">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mt-6 mb-4">Rincian Awardee Aktif per Jurusan</h3>
            <div id="api-jurusan-list" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <p class="text-xs text-slate-400 col-span-full">Memuat statistik dari API...</p>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', async function () {
    const aktifEl = document.getElementById('api-total-aktif');
    const alumniEl = document.getElementById('api-total-alumni');
    const listEl = document.getElementById('api-jurusan-list');

    try {
        const response = await fetch("{{ url('/api/awardees/statistics') }}");
        if (!response.ok) throw new Error('Gagal mengambil data API');

        const result = await response.json();
        const totalAktif = result.summary?.total_awardee_aktif ?? 0;
        const totalAlumni = result.summary?.total_alumni_awardee ?? 0;
        const items = result.data ?? [];

        aktifEl.textContent = totalAktif + ' Mahasiswa';
        alumniEl.textContent = totalAlumni + ' Alumni';

        if (items.length === 0) {
            listEl.innerHTML = '<p class="text-xs text-slate-400 col-span-full">Belum ada data awardee aktif yang tercatat.</p>';
            return;
        }

        listEl.innerHTML = items.map(item => {
            const percent = totalAktif > 0 ? Math.round((item.total_awardee / totalAktif) * 100) : 0;
            return `
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/50 p-4">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <p class="text-xs font-bold text-slate-800 truncate">${item.jurusan}</p>
                        <span class="text-xs font-extrabold text-blue-600 shrink-0">${item.total_awardee} Mahasiswa</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-200/70 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-600 rounded-full" style="width: ${percent}%"></div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">${percent}% dari total awardee aktif</p>
                </div>
            `;
        }).join('');
    } catch (error) {
        listEl.innerHTML = '<p class="text-xs text-rose-500 col-span-full">Statistik sementara tidak dapat dimuat.</p>';
    }
});
</script>
@endsection