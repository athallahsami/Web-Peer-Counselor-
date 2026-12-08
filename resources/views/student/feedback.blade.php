@extends('layouts.app')

@section('title', 'Feedback Sesi — Peer Counselor')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-8">
        <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-lg shadow-blue-100/40 sm:p-8">
            <h1 class="text-2xl font-extrabold text-slate-900">
                Sesi selesai. Terima kasih sudah bercerita 💙
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Ceritakan pengalamanmu supaya Peer Counselor bisa terus berkembang.
            </p>

            <form method="POST" action="{{ route('sesi.feedback.store') }}" class="mt-6 space-y-6">
                @csrf

                {{-- Rating Bintang 1-5 --}}
                <div>
                    <label class="block text-sm font-bold text-slate-800">Bagaimana sesi tadi?</label>
                    <input type="hidden" name="rating" id="rating-value" value="{{ old('rating', 4) }}">
                    <div class="mt-3 flex items-center gap-2" id="star-container">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button"
                                    onclick="setRating({{ $i }})"
                                    data-star="{{ $i }}"
                                    class="star-btn text-3xl transition hover:scale-110 {{ $i <= old('rating', 4) ? 'text-pink-400' : 'text-pink-100' }}">
                                ★
                            </button>
                        @endfor
                    </div>
                </div>

                {{-- Pilihan Perasaan --}}
                <div>
                    <label class="block text-sm font-bold text-slate-800">Apa yang kamu rasakan?</label>
                    <input type="hidden" name="perasaan" id="perasaan-value" value="{{ old('perasaan', 'Merasa lega') }}">
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach($feelings as $feeling)
                            <button type="button"
                                    onclick="selectFeeling('{{ $feeling }}', this)"
                                    class="feeling-chip rounded-xl border px-4 py-2 text-xs font-semibold transition {{ old('perasaan', 'Merasa lega') === $feeling ? 'border-pink-300 bg-pink-50 text-pink-600' : 'border-blue-100 bg-blue-50/70 text-blue-700 hover:bg-blue-100' }}">
                                {{ $feeling }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Komentar Opsional --}}
                <div>
                    <label for="komentar" class="block text-sm font-bold text-slate-800">Komentar (opsional)</label>
                    <textarea
                        id="komentar"
                        name="komentar"
                        rows="4"
                        placeholder="Tuliskan masukan singkat tanpa data pribadi..."
                        class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 placeholder-slate-400 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                    >{{ old('komentar') }}</textarea>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit"
                            class="rounded-2xl bg-pink-400 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-pink-500">
                        Kirim feedback
                    </button>
                    <a href="{{ route('home') }}"
                       class="rounded-2xl bg-blue-50 px-6 py-3 text-sm font-bold text-blue-600 transition hover:bg-blue-100">
                        Lewati
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan Sesi --}}
    <div class="lg:col-span-4 space-y-4">
        <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900">Ringkasan sesi</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-slate-400">Konselor</dt>
                    <dd class="font-bold text-slate-800">{{ $sesi->konselor?->nama ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-400">Masuk sebagai</dt>
                    <dd class="font-bold text-slate-800">{{ $sesi->nama_samaran }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-400">Durasi</dt>
                    <dd class="font-bold text-slate-800">{{ $durasiAktual }} menit</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-3xl border border-pink-100 bg-pink-50/90 p-5 text-xs leading-relaxed text-pink-600">
            Feedback bersifat anonim dan hanya dilihat konselor. Riwayat chat tetap dihapus dari browsermu.
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function setRating(val) {
        document.getElementById('rating-value').value = val;
        document.querySelectorAll('.star-btn').forEach((btn) => {
            const star = parseInt(btn.dataset.star, 10);
            btn.classList.toggle('text-pink-400', star <= val);
            btn.classList.toggle('text-pink-100', star > val);
        });
    }

    function selectFeeling(val, el) {
        document.getElementById('perasaan-value').value = val;
        document.querySelectorAll('.feeling-chip').forEach((btn) => {
            btn.classList.remove('border-pink-300', 'bg-pink-50', 'text-pink-600');
            btn.classList.add('border-blue-100', 'bg-blue-50/70', 'text-blue-700');
        });
        el.classList.remove('border-blue-100', 'bg-blue-50/70', 'text-blue-700');
        el.classList.add('border-pink-300', 'bg-pink-50', 'text-pink-600');
    }
</script>
@endpush
