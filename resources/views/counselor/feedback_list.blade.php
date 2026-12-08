@extends('layouts.app')

@section('title', 'Rekap Feedback — Peer Counselor')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Rekap feedback siswa</h1>
        <p class="mt-1 text-sm text-slate-500">Evaluasi anonim dari siswa setelah menyelesaikan sesi konseling.</p>
    </div>

    {{-- Statistik Feedback --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-3xl border border-pink-100 bg-pink-50/80 p-6">
            <p class="text-xs font-semibold text-slate-500">Rata-rata rating</p>
            <p class="mt-2 text-3xl font-extrabold text-pink-500">
                {{ $avgRating }} <span class="text-base font-bold text-pink-400">/ 5</span>
            </p>
        </div>

        <div class="rounded-3xl border border-blue-100 bg-blue-50/70 p-6">
            <p class="text-xs font-semibold text-slate-500">Total feedback masuk</p>
            <p class="mt-2 text-3xl font-extrabold text-blue-600">{{ $totalFeedback }}</p>
        </div>

        <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Perasaan terbanyak</p>
            <div class="mt-2 flex flex-wrap gap-1.5">
                @forelse($feelingCounts as $feeling => $count)
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">
                        {{ $feeling }} ({{ $count }})
                    </span>
                @empty
                    <span class="text-xs text-slate-400">Belum ada data</span>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Daftar Feedback --}}
    <div class="grid gap-4 md:grid-cols-2">
        @forelse($feedbacks as $fb)
            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1 text-lg">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $fb->rating ? 'text-pink-400' : 'text-pink-100' }}">★</span>
                        @endfor
                    </div>
                    <span class="text-xs text-slate-400">
                        {{ $fb->created_at?->translatedFormat('d M Y, H:i') }}
                    </span>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-slate-800">
                        {{ $fb->sesiChat?->nama_samaran ?? 'Siswa Anonim' }}
                    </span>
                    @if($fb->perasaan)
                        <span class="rounded-full bg-pink-50 px-2.5 py-0.5 text-[11px] font-semibold text-pink-600">
                            {{ $fb->perasaan }}
                        </span>
                    @endif
                </div>

                @if($fb->komentar)
                    <p class="mt-3 rounded-2xl bg-slate-50 p-3.5 text-xs italic leading-relaxed text-slate-600">
                        "{{ $fb->komentar }}"
                    </p>
                @else
                    <p class="mt-3 text-xs text-slate-400">Tanpa komentar tambahan.</p>
                @endif
            </div>
        @empty
            <div class="md:col-span-2 rounded-3xl border border-dashed border-slate-200 bg-white/80 p-10 text-center text-sm text-slate-400">
                Belum ada feedback dari siswa.
            </div>
        @endforelse
    </div>
</div>
@endsection
