@extends('layouts.app')

@section('title', 'Rujuk ke Guru BK — Peer Counselor')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Rujuk ke Guru BK</h1>
        <p class="mt-1 text-sm text-slate-500">Gunakan bila siswa membutuhkan pendampingan lebih lanjut.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm sm:p-8">
                <form method="POST" action="{{ route('konselor.rujukan.store', $sesi->id_sesi) }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700">Nama samaran siswa</label>
                        <input
                            type="text"
                            value="{{ $sesi->nama_samaran }}"
                            readonly
                            class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700">Tingkat urgensi</label>
                        <input type="hidden" name="tingkat_urgensi" id="urgensi-input" value="{{ old('tingkat_urgensi', $sesi->rujukan?->tingkat_urgensi ?? 'sedang') }}">
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach(['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $val => $label)
                                <button type="button"
                                        onclick="selectUrgensi('{{ $val }}', this)"
                                        class="urg-chip rounded-xl border px-5 py-2 text-xs font-semibold transition {{ old('tingkat_urgensi', $sesi->rujukan?->tingkat_urgensi ?? 'sedang') === $val ? 'border-pink-300 bg-pink-50 text-pink-600' : 'border-blue-100 bg-blue-50/70 text-blue-700 hover:bg-blue-100' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="kategori_masalah" class="block text-xs font-bold text-slate-700">Kategori masalah (opsional)</label>
                        <input
                            type="text"
                            id="kategori_masalah"
                            name="kategori_masalah"
                            value="{{ old('kategori_masalah', $sesi->rujukan?->kategori_masalah) }}"
                            placeholder="Contoh: Perundungan, Tekanan Akademik, Keluarga"
                            class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 placeholder-slate-400 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                        />
                    </div>

                    <div>
                        <label for="alasan_rujukan" class="block text-xs font-bold text-slate-700">Alasan rujukan</label>
                        <textarea
                            id="alasan_rujukan"
                            name="alasan_rujukan"
                            rows="4"
                            required
                            placeholder="Tuliskan ringkasan singkat tanpa data pribadi yang tidak perlu..."
                            class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 placeholder-slate-400 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                        >{{ old('alasan_rujukan', $sesi->rujukan?->alasan_rujukan) }}</textarea>
                    </div>

                    <input type="hidden" name="nama_guru_bk" value="Bu Rina, S.Pd.">

                    <label class="flex items-center gap-3 text-xs font-medium text-slate-700">
                        <input type="checkbox"
                               name="persetujuan_siswa"
                               value="1"
                               {{ old('persetujuan_siswa', $sesi->rujukan?->persetujuan_siswa) ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-slate-300 text-pink-500 focus:ring-pink-400">
                        Siswa sudah diberi tahu dan setuju untuk dirujuk
                    </label>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <button type="submit"
                                class="rounded-2xl bg-pink-400 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-pink-500">
                            Kirim rujukan
                        </button>
                        <a href="{{ route('konselor.dashboard', ['sesi' => $sesi->id_sesi]) }}"
                           class="rounded-2xl bg-blue-50 px-6 py-3 text-sm font-bold text-blue-600 transition hover:bg-blue-100">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Guru BK bertugas</h2>
                <div class="mt-4 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">B</span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Bu Rina, S.Pd.</p>
                        <p class="text-xs text-slate-400">Guru BK · Ruang BK lantai 1</p>
                    </div>
                </div>

                <hr class="my-5 border-slate-100">

                <p class="text-xs font-bold text-slate-700">Setelah rujukan dikirim:</p>
                <ol class="mt-2 space-y-1.5 text-xs text-slate-500 list-decimal pl-4">
                    <li>Guru BK menerima notifikasi</li>
                    <li>Siswa dihubungi secara pribadi</li>
                    <li>Status rujukan tampil di dashboard</li>
                </ol>
            </div>

            <div class="rounded-3xl border border-pink-100 bg-pink-50/90 p-5 text-xs leading-relaxed text-pink-600">
                Data rujukan hanya bisa dilihat konselor dan Guru BK yang bersangkutan.
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function selectUrgensi(val, el) {
        document.getElementById('urgensi-input').value = val;
        document.querySelectorAll('.urg-chip').forEach((btn) => {
            btn.classList.remove('border-pink-300', 'bg-pink-50', 'text-pink-600');
            btn.classList.add('border-blue-100', 'bg-blue-50/70', 'text-blue-700');
        });
        el.classList.remove('border-blue-100', 'bg-blue-50/70', 'text-blue-700');
        el.classList.add('border-pink-300', 'bg-pink-50', 'text-pink-600');
    }
</script>
@endpush
