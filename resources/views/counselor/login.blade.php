@extends('layouts.app')

@section('title', 'Masuk sebagai Konselor — Peer Counselor')
@section('hide_nav', true)

@section('content')
<div class="flex min-h-[78vh] items-center justify-center py-8">
    <div class="w-full max-w-md rounded-3xl border border-slate-100 bg-white/95 p-8 shadow-xl shadow-blue-100/40">
        <div class="text-center">
            <img
                src="{{ asset('images/logo-peer-counselor.jpg') }}"
                alt="Logo Peer Counselor"
                class="mx-auto h-14 w-14 rounded-2xl object-cover shadow-sm ring-1 ring-slate-100"
            />
            <h1 class="mt-4 text-2xl font-extrabold text-slate-900">Masuk sebagai Admin Konselor</h1>
            <p class="mt-1 text-xs text-slate-500">Hanya akun admin yang sudah terdaftar yang dapat masuk.</p>
        </div>

        <form method="POST" action="{{ route('konselor.login.submit') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="identity" class="block text-xs font-bold text-slate-700">Username atau email</label>
                <input
                    type="text"
                    id="identity"
                    name="identity"
                    value="{{ old('identity') }}"
                    placeholder="nama@sekolah.sch.id"
                    required
                    autofocus
                    class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 placeholder-slate-400 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                />
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700">Kata sandi</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                    class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 placeholder-slate-400 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100"
                />
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-500 focus:ring-blue-400">
                    Ingat saya
                </label>
            </div>

            <button
                type="submit"
                class="w-full rounded-2xl bg-blue-500 px-6 py-3.5 text-sm font-bold text-white shadow-md shadow-blue-200 transition hover:bg-blue-600"
            >
                Masuk
            </button>
        </form>

        <div class="mt-5 rounded-2xl border border-pink-100 bg-pink-50/90 px-4 py-3 text-center text-xs font-medium text-pink-600">
            Siswa tidak perlu masuk, cukup pakai nama samaran.
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
