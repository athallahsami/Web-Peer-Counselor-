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

    <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white/95 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-blue-50/60 text-xs font-semibold text-slate-600">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Siswa &amp; Tanggal</th>
                        <th class="px-5 py-4">Kategori &amp; Urgensi</th>
                        <th class="px-5 py-4">Alasan Rujukan</th>
                        <th class="px-5 py-4">Status &amp; Catatan Guru BK</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rujukans as $index => $rujukan)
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
                        <tr class="align-top hover:bg-slate-50/60">
                            <td class="px-5 py-4 font-semibold text-slate-400">
                                {{ $rujukans->firstItem() + $index }}
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-sm font-bold text-slate-900">
                                    {{ $rujukan->sesiChat?->nama_samaran ?? 'Siswa Anonim' }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-400">
                                    {{ $rujukan->created_at?->translatedFormat('d M Y, H:i') }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-500">
                                    BK: {{ $rujukan->nama_guru_bk }}
                                </p>
                            </td>
                            <td class="px-5 py-4 space-y-1.5">
                                <p class="font-semibold text-slate-700">
                                    {{ $rujukan->kategori_masalah ?: 'Umum' }}
                                </p>
                                <div class="flex flex-wrap gap-1">
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $urgensiClass }}">
                                        {{ ucfirst($rujukan->tingkat_urgensi) }}
                                    </span>
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $statusClass }}">
                                        {{ ucfirst($rujukan->status) }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4 max-w-xs text-slate-700 leading-relaxed">
                                {{ $rujukan->alasan_rujukan }}
                            </td>
                            <td class="px-5 py-4 min-w-[260px]">
                                <form method="POST" action="{{ route('konselor.rujukan_list.update', $rujukan->id_rujukan) }}" class="space-y-2">
                                    @csrf
                                    @method('PATCH')

                                    <div class="flex items-center gap-2">
                                        <select name="status"
                                                class="rounded-xl border border-slate-200 bg-slate-50/70 px-2.5 py-1.5 text-xs font-semibold text-slate-700 outline-none focus:border-blue-400 focus:bg-white">
                                            @foreach(['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $val => $label)
                                                <option value="{{ $val }}" {{ $rujukan->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>

                                        <button type="submit"
                                                class="rounded-xl bg-blue-500 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-blue-600">
                                            Update
                                        </button>
                                    </div>

                                    <input type="text" name="catatan_guru_bk" value="{{ $rujukan->catatan_guru_bk }}"
                                           placeholder="Catatan tindak lanjut Guru BK..."
                                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-xs text-slate-800 outline-none focus:border-blue-400 focus:bg-white">
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('konselor.catatan', $rujukan->id_sesi) }}"
                                   class="inline-block rounded-xl bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-600 hover:bg-blue-100">
                                    Lihat catatan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-400">
                                Belum ada data rujukan ke Guru BK.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rujukans->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $rujukans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
