@extends('layouts.app')

@section('title', 'Kelola Quick Replies — Peer Counselor')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Kelola Quick Replies</h1>
        <p class="mt-1 text-sm text-slate-500">Tambah, ubah, atau hapus template balasan cepat yang muncul di Dashboard Konselor.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Form Tambah Template --}}
        <div class="lg:col-span-4">
            <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Tambah template baru</h2>

                <form method="POST" action="{{ route('konselor.quick_replies.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="judul" class="block text-xs font-bold text-slate-700">Judul</label>
                        <input type="text" id="judul" name="judul" required value="{{ old('judul') }}"
                               placeholder="Contoh: Penutup hangat"
                               class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                    </div>

                    <div>
                        <label for="kategori" class="block text-xs font-bold text-slate-700">Kategori</label>
                        <select id="kategori" name="kategori"
                                class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="isi_template" class="block text-xs font-bold text-slate-700">Isi balasan</label>
                        <textarea id="isi_template" name="isi_template" rows="4" required
                                  placeholder="Tulis kalimat balasan cepat..."
                                  class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">{{ old('isi_template') }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full rounded-2xl bg-blue-500 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-600">
                        Simpan template
                    </button>
                </form>
            </div>
        </div>

        {{-- Daftar Template --}}
        <div class="lg:col-span-8 space-y-4">
            @forelse($templates as $tpl)
                <div class="rounded-3xl border border-slate-100 bg-white/95 p-5 shadow-sm">
                    <form method="POST" action="{{ route('konselor.quick_replies.update', $tpl->id_template) }}" class="space-y-3">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <input type="text" name="judul" value="{{ $tpl->judul }}" required
                                   class="flex-1 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-sm font-bold text-slate-800 outline-none focus:border-blue-400 focus:bg-white">

                            <select name="kategori"
                                    class="rounded-xl border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 outline-none">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ $tpl->kategori === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <textarea name="isi_template" rows="2" required
                                  class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs text-slate-700 outline-none focus:border-blue-400 focus:bg-white">{{ $tpl->isi_template }}</textarea>

                        <div class="flex items-center justify-end gap-2">
                            <button type="submit"
                                    class="rounded-xl bg-blue-50 px-4 py-1.5 text-xs font-bold text-blue-600 transition hover:bg-blue-100">
                                Simpan perubahan
                            </button>
                    </form>
                            <form method="POST" action="{{ route('konselor.quick_replies.destroy', $tpl->id_template) }}" onsubmit="return confirm('Hapus template ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded-xl bg-pink-50 px-4 py-1.5 text-xs font-bold text-pink-600 transition hover:bg-pink-100">
                                    Hapus
                                </button>
                            </form>
                        </div>
                </div>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-200 bg-white/80 p-10 text-center text-sm text-slate-400">
                    Belum ada template Quick Replies.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
