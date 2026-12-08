@extends('layouts.app')

@section('title', 'Daftar Rujukan Guru BK — Peer Counselor')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Daftar rujukan Guru BK</h1>
            <p class="mt-1 text-sm text-slate-500">Pantau dan perbarui status tindak lanjut rujukan bersama Guru BK.</p>
        </div>

        <form method="GET" action="{{ route('konselor.rujukan_list') }}" class="flex flex-wrap items-center gap-2">
            <select name="urgensi" onchange="this.form.submit()"
                    class="rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 outline-none">
                <option value="">Semua urgensi</option>
                @foreach(['tinggi' => 'Urgensi Tinggi', 'sedang' => 'Urgensi Sedang', 'rendah' => 'Urgensi Rendah'] as $val => $label)
                    <option value="{{ $val }}" {{ $urgensiFilter === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()"
                    class="rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 outline-none">
                <option value="">Semua status</option>
                @foreach(['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $val => $label)
                    <option value="{{ $val }}" {{ $statusFilter === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="space-y-4">
        @forelse($rujukans as $rujukan)
            @php
                $urgensiClass = match ($rujukan->tingkat_urgensi) {
                    'tinggi' => 'bg-pink-100 text-pink-700',
                    'sedang' => 'bg-amber-50 text-amber-700',
                    default => 'bg-blue-50 text-blue-700',
                };
                $statusClass = match ($rujukan->status) {
                    'selesai' => 'bg-emerald-50 text-emerald-700',
                    'diproses' => 'bg-blue-50 text-blue-700',
                    default => 'bg-amber-50 text-amber-700',
                };
            @endphp
            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-base font-extrabold text-slate-900">
                                {{ $rujukan->sesiChat?->nama_samaran ?? 'Siswa Anonim' }}
                            </span>
                            <span class="rounded-full px-3 py-0.5 text-[11px] font-bold {{ $urgensiClass }}">
                                Urgensi {{ ucfirst($rujukan->tingkat_urgensi) }}
                            </span>
                            <span class="rounded-full px-3 py-0.5 text-[11px] font-bold {{ $statusClass }}">
                                {{ ucfirst($rujukan->status) }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">
                            Kategori: {{ $rujukan->kategori_masalah ?: 'Umum' }} · Guru BK: {{ $rujukan->nama_guru_bk }} · {{ $rujukan->created_at?->translatedFormat('d M Y, H:i') }}
                        </p>
                        <p class="mt-3 text-sm text-slate-700">{{ $rujukan->alasan_rujukan }}</p>
                    </div>

                    <a href="{{ route('konselor.catatan', $rujukan->id_sesi) }}"
                       class="rounded-xl bg-blue-50 px-3.5 py-2 text-xs font-bold text-blue-600 hover:bg-blue-100">
                        Lihat catatan sesi
                    </a>
                </div>

                <form method="POST" action="{{ route('konselor.rujukan_list.update', $rujukan->id_rujukan) }}" class="mt-4 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-12">
                    @csrf
                    @method('PATCH')

                    <div class="sm:col-span-3">
                        <select name="status"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs font-semibold text-slate-700 outline-none focus:border-blue-400 focus:bg-white">
                            @foreach(['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $val => $label)
                                <option value="{{ $val }}" {{ $rujukan->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-7">
                        <input type="text" name="catatan_guru_bk" value="{{ $rujukan->catatan_guru_bk }}"
                               placeholder="Catatan tindak lanjut dari Guru BK..."
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-xs text-slate-800 outline-none focus:border-blue-400 focus:bg-white">
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit"
                                class="w-full rounded-xl bg-blue-500 px-4 py-2 text-xs font-bold text-white transition hover:bg-blue-600">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-200 bg-white/80 p-10 text-center text-sm text-slate-400">
                Belum ada data rujukan ke Guru BK.
            </div>
        @endforelse
    </div>
</div>
@endsection
