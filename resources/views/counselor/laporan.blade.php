@extends('layouts.app')

@section('title', 'Laporan Bulanan — Peer Counselor')

@section('content')
<div class="space-y-6">
    {{-- Toolbar Kontrol (Disembunyikan saat Print / Save PDF) --}}
    <div class="print:hidden flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-slate-100 bg-white/95 p-5 shadow-sm">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Laporan bulanan Guru BK</h1>
            <p class="mt-0.5 text-xs text-slate-500">Pilih bulan, lalu klik cetak atau simpan sebagai PDF.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <form method="GET" action="{{ route('konselor.laporan') }}" class="flex items-center gap-2">
                <input type="month"
                       name="bulan"
                       value="{{ $bulanInput }}"
                       onchange="this.form.submit()"
                       class="rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 outline-none focus:border-blue-400">
            </form>

            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 rounded-2xl bg-blue-500 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak / Simpan PDF
            </button>

            <a href="{{ route('konselor.riwayat') }}"
               class="rounded-2xl bg-blue-50 px-4 py-2.5 text-xs font-bold text-blue-600 transition hover:bg-blue-100">
                Kembali
            </a>
        </div>
    </div>

    {{-- Lembar Laporan Siap Cetak --}}
    <div class="rounded-3xl border border-slate-100 bg-white p-8 shadow-sm print:rounded-none print:border-0 print:p-0 print:shadow-none">
        {{-- Kop Laporan --}}
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-6">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-peer-counselor.jpg') }}" alt="Logo" class="h-12 w-12 rounded-xl object-cover ring-1 ring-slate-100">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Laporan Layanan Peer Counselor</h2>
                    <p class="text-xs text-slate-500">Rekapitulasi Sesi Konseling Anonim &amp; Rujukan Guru BK</p>
                </div>
            </div>

            <div class="text-right text-xs text-slate-500">
                <p>Periode: <span class="font-bold text-slate-800">{{ $periodeLabel }}</span></p>
                <p>Konselor: <span class="font-bold text-slate-800">{{ $konselor->nama }}</span></p>
                <p>Dicetak: {{ now()->translatedFormat('d M Y, H:i') }}</p>
            </div>
        </div>

        {{-- Ringkasan Angka --}}
        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-2xl border border-blue-100 bg-blue-50/60 p-4">
                <p class="text-[11px] font-semibold text-slate-500">Total sesi</p>
                <p class="mt-1 text-2xl font-extrabold text-blue-600">{{ $totalSesi }}</p>
            </div>
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4">
                <p class="text-[11px] font-semibold text-slate-500">Sesi selesai</p>
                <p class="mt-1 text-2xl font-extrabold text-emerald-600">{{ $totalSelesai }}</p>
            </div>
            <div class="rounded-2xl border border-pink-100 bg-pink-50/70 p-4">
                <p class="text-[11px] font-semibold text-slate-500">Dirujuk ke Guru BK</p>
                <p class="mt-1 text-2xl font-extrabold text-pink-500">{{ $totalDirujuk }}</p>
            </div>
            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                <p class="text-[11px] font-semibold text-slate-500">Rata-rata rating</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-800">{{ $avgRating }} / 5</p>
            </div>
        </div>

        {{-- Tabel 1: Rekap Sesi --}}
        <div class="mt-8">
            <h3 class="text-sm font-bold text-slate-900">1. Rekap Sesi Konseling</h3>
            <div class="mt-3 overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 font-semibold text-slate-600">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Samaran</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Durasi</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Rating</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($sessions as $index => $sesi)
                            @php
                                $durasi = $sesi->started_at && $sesi->ended_at
                                    ? max(1, (int) $sesi->started_at->diffInMinutes($sesi->ended_at)) . ' menit'
                                    : $sesi->durasi_menit . ' menit';
                            @endphp
                            <tr>
                                <td class="px-4 py-2.5 text-slate-500">{{ $index + 1 }}</td>
                                <td class="px-4 py-2.5 font-bold text-slate-800">{{ $sesi->nama_samaran }}</td>
                                <td class="px-4 py-2.5 text-slate-600">{{ $sesi->tanggal_sesi?->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-2.5 text-slate-600">{{ $durasi }}</td>
                                <td class="px-4 py-2.5">{{ ucfirst($sesi->status) }}</td>
                                <td class="px-4 py-2.5">{{ $sesi->feedback ? $sesi->feedback->rating . '/5' : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-slate-400">Tidak ada sesi pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel 2: Rekap Rujukan Guru BK --}}
        <div class="mt-8">
            <h3 class="text-sm font-bold text-slate-900">2. Rekap Rujukan ke Guru BK</h3>
            <div class="mt-3 overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 font-semibold text-slate-600">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Samaran</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Urgensi</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Alasan &amp; Catatan BK</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($rujukans as $idx => $rujukan)
                            <tr>
                                <td class="px-4 py-2.5 text-slate-500">{{ $idx + 1 }}</td>
                                <td class="px-4 py-2.5 font-bold text-slate-800">{{ $rujukan->sesiChat?->nama_samaran ?? '-' }}</td>
                                <td class="px-4 py-2.5 text-slate-600">{{ $rujukan->kategori_masalah ?: 'Umum' }}</td>
                                <td class="px-4 py-2.5 font-semibold">{{ ucfirst($rujukan->tingkat_urgensi) }}</td>
                                <td class="px-4 py-2.5">{{ ucfirst($rujukan->status) }}</td>
                                <td class="px-4 py-2.5 text-slate-600">
                                    <p>{{ $rujukan->alasan_rujukan }}</p>
                                    @if($rujukan->catatan_guru_bk)
                                        <p class="mt-1 italic text-slate-500">Catatan BK: {{ $rujukan->catatan_guru_bk }}</p>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-slate-400">Tidak ada rujukan pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tanda Tangan --}}
        <div class="mt-10 grid grid-cols-2 gap-8 pt-6 text-center text-xs text-slate-600">
            <div>
                <p>Mengetahui,</p>
                <p class="font-bold text-slate-800">Guru Bimbingan Konseling</p>
                <div class="mt-14 border-t border-slate-300 pt-2 font-semibold text-slate-800">Bu Rina, S.Pd.</div>
            </div>
            <div>
                <p>Dilaporkan oleh,</p>
                <p class="font-bold text-slate-800">Peer Counselor</p>
                <div class="mt-14 border-t border-slate-300 pt-2 font-semibold text-slate-800">{{ $konselor->nama }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
