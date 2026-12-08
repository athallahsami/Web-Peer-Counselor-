@extends('layouts.app')

@section('title', 'Riwayat Sesi — Peer Counselor')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Riwayat sesi</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan sesi konseling yang sudah kamu tangani.</p>
        </div>

        <a href="{{ route('konselor.laporan') }}"
           class="inline-flex items-center gap-2 rounded-2xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-600">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak Laporan Bulanan
        </a>
    </div>

    {{-- 3 Kartu Metrik --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-3xl border border-blue-100 bg-blue-50/70 p-6">
            <p class="text-xs font-semibold text-slate-500">Sesi hari ini</p>
            <p class="mt-2 text-3xl font-extrabold text-blue-600">{{ $sesiHariIni }}</p>
        </div>
        <div class="rounded-3xl border border-blue-100 bg-blue-50/70 p-6">
            <p class="text-xs font-semibold text-slate-500">Total sesi bulan ini</p>
            <p class="mt-2 text-3xl font-extrabold text-blue-600">{{ $sesiBulanIni }}</p>
        </div>
        <div class="rounded-3xl border border-pink-100 bg-pink-50/80 p-6">
            <p class="text-xs font-semibold text-slate-500">Dirujuk ke Guru BK</p>
            <p class="mt-2 text-3xl font-extrabold text-pink-500">{{ $totalDirujuk }}</p>
        </div>
    </div>

    {{-- Tabel Riwayat --}}
    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white/95 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-blue-50/60 text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Nama samaran</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Durasi</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sessions as $sesi)
                        @php
                            $durasi = '-';
                            if ($sesi->started_at && $sesi->ended_at) {
                                $durasi = max(1, (int) $sesi->started_at->diffInMinutes($sesi->ended_at)) . ' menit';
                            } elseif ($sesi->status === 'aktif') {
                                $durasi = $sesi->durasi_menit . ' menit';
                            }

                            $badgeClass = match ($sesi->status) {
                                'aktif' => 'bg-blue-50 text-blue-600',
                                'menunggu' => 'bg-amber-50 text-amber-600',
                                'selesai' => 'bg-emerald-50 text-emerald-600',
                                'dirujuk' => 'bg-pink-50 text-pink-600',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">
                                        {{ strtoupper(substr($sesi->nama_samaran, 0, 1)) }}
                                    </span>
                                    <span class="font-bold text-slate-800">{{ $sesi->nama_samaran }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                {{ $sesi->tanggal_sesi?->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $durasi }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-block rounded-full px-3 py-1 text-xs font-bold {{ $badgeClass }}">
                                    {{ ucfirst($sesi->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('konselor.catatan', $sesi->id_sesi) }}"
                                   class="text-xs font-bold text-blue-600 hover:underline">
                                    Lihat catatan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-400">
                                Belum ada riwayat sesi yang ditangani.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
