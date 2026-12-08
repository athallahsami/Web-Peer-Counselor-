@extends('layouts.app')

@section('title', 'Catatan Sesi — Peer Counselor')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Catatan sesi</h1>
        <p class="mt-1 text-sm text-slate-500">Catatan pribadi konselor. Tidak dapat dilihat siswa.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Form Catatan Konselor --}}
        <div class="lg:col-span-8">
            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm sm:p-8">
                <div class="flex items-center gap-3 pb-5 border-b border-slate-100">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-pink-100 text-sm font-bold text-pink-600">
                        {{ strtoupper(substr($sesi->nama_samaran, 0, 1)) }}
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">{{ $sesi->nama_samaran }}</p>
                        <p class="text-xs text-slate-400">
                            {{ $sesi->tanggal_sesi?->translatedFormat('d M Y') }} · {{ $sesi->durasi_menit }} menit · {{ ucfirst($sesi->status) }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('konselor.catatan.store', $sesi->id_sesi) }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="isi_catatan" class="block text-sm font-bold text-slate-800">Catatan konselor</label>
                        <textarea
                            id="isi_catatan"
                            name="isi_catatan"
                            rows="5"
                            required
                            placeholder="Tuliskan poin penting sesi, tanpa data pribadi yang tidak perlu..."
                            class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 placeholder-slate-400 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                        >{{ old('isi_catatan') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-800">Tindak lanjut</label>
                        <input type="hidden" name="tindak_lanjut" id="tindak-lanjut-input" value="{{ old('tindak_lanjut', 'pantau_lagi') }}">
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            @foreach(['tidak_perlu' => 'Tidak perlu', 'pantau_lagi' => 'Pantau lagi', 'rujuk_guru_bk' => 'Rujuk ke Guru BK'] as $val => $label)
                                <button type="button"
                                        onclick="selectTindakLanjut('{{ $val }}', this)"
                                        class="tl-chip rounded-xl border px-4 py-2 text-xs font-semibold transition {{ old('tindak_lanjut', 'pantau_lagi') === $val ? 'border-pink-300 bg-pink-50 text-pink-600' : 'border-blue-100 bg-blue-50/70 text-blue-700 hover:bg-blue-100' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <button type="submit"
                                class="rounded-2xl bg-blue-500 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-600">
                            Simpan catatan
                        </button>
                        <a href="{{ route('konselor.riwayat') }}"
                           class="rounded-2xl bg-blue-50 px-6 py-3 text-sm font-bold text-blue-600 transition hover:bg-blue-100">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Sidebar: Feedback Siswa & Catatan Sebelumnya --}}
        <div class="lg:col-span-4 space-y-4">
            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Feedback dari siswa</h2>
                @if($sesi->feedback)
                    <div class="mt-3 flex items-center gap-1 text-xl">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $sesi->feedback->rating ? 'text-pink-400' : 'text-pink-100' }}">★</span>
                        @endfor
                    </div>
                    @if($sesi->feedback->perasaan)
                        <p class="mt-2 text-xs font-semibold text-pink-600">{{ $sesi->feedback->perasaan }}</p>
                    @endif
                    @if($sesi->feedback->komentar)
                        <p class="mt-2 text-xs italic text-slate-600">"{{ $sesi->feedback->komentar }}"</p>
                    @endif
                @else
                    <p class="mt-2 text-xs text-slate-400">Siswa belum mengisi feedback.</p>
                @endif
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Catatan sebelumnya</h2>
                <div class="mt-3 space-y-2.5">
                    @forelse($previousNotes as $note)
                        <div class="rounded-2xl bg-blue-50/70 p-3.5">
                            <p class="text-xs font-medium text-slate-800">{{ $note->isi_catatan }}</p>
                            <p class="mt-1.5 text-[11px] text-slate-400">
                                {{ $note->created_at?->translatedFormat('d M') }} · {{ $note->konselor?->nama ?? 'Konselor' }}
                            </p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada catatan untuk sesi ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function selectTindakLanjut(val, el) {
        document.getElementById('tindak-lanjut-input').value = val;
        document.querySelectorAll('.tl-chip').forEach((btn) => {
            btn.classList.remove('border-pink-300', 'bg-pink-50', 'text-pink-600');
            btn.classList.add('border-blue-100', 'bg-blue-50/70', 'text-blue-700');
        });
        el.classList.remove('border-blue-100', 'bg-blue-50/70', 'text-blue-700');
        el.classList.add('border-pink-300', 'bg-pink-50', 'text-pink-600');
    }
</script>
@endpush
