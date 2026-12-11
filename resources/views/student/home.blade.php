@extends('layouts.app')

@section('title', 'Beranda — Peer Counselor')

@section('content')
<div class="py-6 lg:py-10">
    <div class="grid items-center gap-10 lg:grid-cols-12">
        {{-- Bagian Kiri: Headline & Info Privasi --}}
        <div class="lg:col-span-6 space-y-6">
            <div class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white/90 px-3.5 py-1.5 text-xs font-semibold text-slate-600 shadow-sm">
                <span class="h-2.5 w-2.5 rounded-full {{ $onlineCount > 0 ? 'bg-emerald-500 animate-pulse' : 'bg-amber-400' }}"></span>
                @if($onlineCount > 0)
                    {{ $onlineCount }} Peer Counselor sedang online
                @else   
                    Konselor sedang offline — kamu tetap bisa masuk ke ruang tunggu
                @endif
            </div>

            <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                Ada yang mengganjal?
                <span class="block text-pink-500">Ceritakan ke teman sebaya.</span>
            </h1>

            <p class="max-w-xl text-base leading-relaxed text-slate-600">
                Ruang obrolan pribadi dengan Peer Counselor. Tanpa daftar, tanpa kata sandi,
                dan tanpa menyebut nama aslimu.
            </p>

            <div class="inline-block rounded-2xl border border-pink-100 bg-pink-50/90 px-4 py-3 text-sm font-medium text-pink-600">
                Riwayat obrolan otomatis terhapus dari browser saat sesi selesai.
            </div>
        </div>

        {{-- Bagian Kanan: Form Nama Samaran --}}
        <div class="lg:col-span-6">
            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-xl shadow-blue-100/40 sm:p-8">
                @if($activeSesi)
                    <div class="mb-5 rounded-2xl border border-blue-200 bg-blue-50/80 p-4">
                        <p class="text-sm font-semibold text-blue-900">
                            Kamu masih punya sesi aktif sebagai <span class="underline">{{ $activeSesi->nama_samaran }}</span>.
                        </p>
                        <a href="{{ route('sesi.room') }}"
                           class="mt-3 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                            Lanjutkan ke Private Room &rarr;
                        </a>
                    </div>
                @endif

                <h2 class="text-xl font-bold text-slate-900">Mulai dengan nama samaran</h2>
                <p class="mt-1 text-sm text-slate-500">Pilih satu saran atau tulis sendiri.</p>

                <form method="POST" action="{{ route('sesi.start') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <input
                            type="text"
                            id="nama_samaran"
                            name="nama_samaran"
                            value="{{ old('nama_samaran') }}"
                            placeholder="Contoh: Awan Biru"
                            maxlength="50"
                            required
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 placeholder-slate-400 outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                        />
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach($suggestions as $item)
                            <button
                                type="button"
                                onclick="document.getElementById('nama_samaran').value = '{{ $item }}'"
                                class="rounded-xl border border-blue-100 bg-blue-50/80 px-3.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                            >
                                {{ $item }}
                            </button>
                        @endforeach
                    </div>

                    <button
                        type="submit"
                        class="mt-2 w-full rounded-2xl bg-blue-500 px-6 py-3.5 text-sm font-bold text-white shadow-md shadow-blue-200 transition hover:bg-blue-600 active:scale-[0.99]"
                    >
                        Mulai bercerita
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- 4 Kartu Fitur Bawah --}}
    <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-3xl border border-slate-100 bg-white/90 p-5 shadow-sm">
            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 1.657-1.343 3-3 3s-3-1.343-3-3 1.343-3 3-3 3 1.343 3 3zm0 0c0 1.657 1.343 3 3 3s3-1.343 3-3-1.343-3-3-3-3 1.343-3 3zm-7 8a7 7 0 0114 0" />
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Mode anonim</h3>
            <p class="mt-1 text-xs text-slate-500">Masuk hanya dengan nama samaran tanpa akun atau password.</p>
        </div>

        <div class="rounded-3xl border border-slate-100 bg-white/90 p-5 shadow-sm">
            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-pink-50 text-pink-500">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Private Room 1-on-1</h3>
            <p class="mt-1 text-xs text-slate-500">Hanya kamu dan satu konselor yang terhubung di ruang obrolan.</p>
        </div>

        <div class="rounded-3xl border border-slate-100 bg-white/90 p-5 shadow-sm">
            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Kirim screenshot</h3>
            <p class="mt-1 text-xs text-slate-500">Tunjukkan masalah lewat gambar secara aman dan privat.</p>
        </div>

        <div class="rounded-3xl border border-slate-100 bg-white/90 p-5 shadow-sm">
            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-pink-50 text-pink-500">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Timer sesi</h3>
            <p class="mt-1 text-xs text-slate-500">Pengingat durasi 30–45 menit agar sesi tetap terukur.</p>
        </div>
    </div>
</div>
@endsection
