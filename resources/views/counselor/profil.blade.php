@extends('layouts.app')

@section('title', 'Profil Admin — Peer Counselor')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Profil admin konselor</h1>
        <p class="mt-1 text-sm text-slate-500">Atur nama tampilan yang dilihat siswa di Private Room serta keamanan akunmu.</p>
    </div>

    <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm sm:p-8">
        <form method="POST" action="{{ route('konselor.profil.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-bold text-slate-500">Email terdaftar</label>
                    <input type="text" value="{{ $konselor->email }}" readonly
                           class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500">Username</label>
                    <input type="text" value="{{ $konselor->username }}" readonly
                           class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500">
                </div>
            </div>

            <div>
                <label for="nama" class="block text-xs font-bold text-slate-700">Nama tampilan (terlihat oleh siswa)</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $konselor->nama) }}" required
                       placeholder="Contoh: Kak Nadia"
                       class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="kelas" class="block text-xs font-bold text-slate-700">Kelas / Jabatan</label>
                    <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $konselor->kelas) }}"
                           class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label for="no_hp" class="block text-xs font-bold text-slate-700">No. HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $konselor->no_hp) }}"
                           class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                </div>
            </div>

            <hr class="border-slate-100">

            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Ganti password (opsional)</p>

            <div>
                <label for="current_password" class="block text-xs font-bold text-slate-700">Password saat ini</label>
                <input type="password" id="current_password" name="current_password"
                       class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="new_password" class="block text-xs font-bold text-slate-700">Password baru</label>
                    <input type="password" id="new_password" name="new_password"
                           class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-xs font-bold text-slate-700">Ulangi password baru</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation"
                           class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="rounded-2xl bg-blue-500 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-blue-600">
                    Simpan profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
