<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Peer Counselor')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#f8fbff] text-slate-800 relative overflow-x-hidden">
    {{-- Latar belakang ilustrasi dengan transparansi lembut --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <img
            src="{{ asset('images/bg-peer-counselor.jpg') }}"
            alt=""
            class="h-full w-full object-cover object-left-bottom opacity-60"
        />
        <div class="absolute inset-0 bg-gradient-to-br from-[#f8fbff]/35 via-white/20 to-[#fdf2f8]/35"></div>
    </div>

    {{-- Top Navbar --}}
    <header class="print:hidden sticky top-0 z-30 border-b border-slate-100/80 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img
                    src="{{ asset('images/logo-peer-counselor.jpg') }}"
                    alt="Logo Peer Counselor"
                    class="h-10 w-10 rounded-xl object-cover shadow-sm ring-1 ring-slate-100"
                />
                <span class="text-lg font-bold tracking-tight">
                    <span class="text-pink-500">Peer</span>
                    <span class="text-blue-600">Counselor</span>
                </span>
            </a>

            @unless(View::hasSection('hide_nav'))
                <nav class="hidden items-center gap-1 rounded-full bg-slate-100/80 p-1 sm:flex">
                    @auth('konselor')
                        <a href="{{ route('konselor.dashboard') }}"
                           class="rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('konselor.dashboard') ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('konselor.riwayat') }}"
                           class="rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('konselor.riwayat', 'konselor.catatan', 'konselor.rujukan') ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Riwayat Sesi
                        </a>
                        <a href="{{ route('konselor.rujukan_list') }}"
                           class="rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('konselor.rujukan_list') ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Rujukan BK
                        </a>
                        <a href="{{ route('konselor.quick_replies') }}"
                           class="rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('konselor.quick_replies') ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Quick Replies
                        </a>
                        <a href="{{ route('konselor.feedback_list') }}"
                           class="rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('konselor.feedback_list') ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Feedback
                        </a>
                    @else
                        <a href="{{ route('home') }}"
                           class="rounded-full px-4 py-1.5 text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Beranda
                        </a>
                        <a href="{{ route('sesi.room') }}"
                           class="rounded-full px-4 py-1.5 text-sm font-medium transition {{ request()->routeIs('sesi.room', 'sesi.feedback') ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Private Room
                        </a>
                        <a href="{{ route('konselor.dashboard') }}"
                           class="rounded-full px-4 py-1.5 text-sm font-medium transition {{ request()->routeIs('konselor.login') ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Dashboard Konselor
                        </a>
                    @endauth
                </nav>
            @endunless

            <div class="flex items-center gap-2">
                @auth('konselor')
                    <a href="{{ route('konselor.profil') }}"
                       title="Profil Admin"
                       class="inline-flex items-center gap-2 rounded-full border px-2.5 py-1 text-xs font-semibold transition {{ request()->routeIs('konselor.profil') ? 'border-blue-300 bg-blue-50 text-blue-700' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-pink-400 text-[11px] font-bold text-white">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                        <span class="hidden md:inline pr-1">
                            {{ Auth::guard('konselor')->user()->nama }}
                        </span>
                    </a>
                    <form method="POST" action="{{ route('konselor.logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                            Keluar
                        </button>
                    </form>
                @else
                    @yield('nav_right')
                @endauth

                @unless(View::hasSection('hide_nav'))
                    <button type="button"
                            onclick="document.getElementById('mobile-nav-menu').classList.toggle('hidden')"
                            aria-label="Menu navigasi"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 sm:hidden">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                @endunless
            </div>
        </div>

        @unless(View::hasSection('hide_nav'))
            <div id="mobile-nav-menu" class="hidden border-t border-slate-100 bg-white/95 px-4 py-3 sm:hidden">
                <nav class="flex flex-col gap-1">
                    @auth('konselor')
                        <a href="{{ route('konselor.dashboard') }}"
                           class="rounded-xl px-3.5 py-2 text-sm font-medium {{ request()->routeIs('konselor.dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('konselor.riwayat') }}"
                           class="rounded-xl px-3.5 py-2 text-sm font-medium {{ request()->routeIs('konselor.riwayat', 'konselor.catatan', 'konselor.rujukan', 'konselor.laporan') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                            Riwayat Sesi
                        </a>
                        <a href="{{ route('konselor.rujukan_list') }}"
                           class="rounded-xl px-3.5 py-2 text-sm font-medium {{ request()->routeIs('konselor.rujukan_list') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                            Rujukan BK
                        </a>
                        <a href="{{ route('konselor.quick_replies') }}"
                           class="rounded-xl px-3.5 py-2 text-sm font-medium {{ request()->routeIs('konselor.quick_replies') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                            Quick Replies
                        </a>
                        <a href="{{ route('konselor.feedback_list') }}"
                           class="rounded-xl px-3.5 py-2 text-sm font-medium {{ request()->routeIs('konselor.feedback_list') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                            Feedback
                        </a>
                    @else
                        <a href="{{ route('home') }}"
                           class="rounded-xl px-3.5 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                            Beranda
                        </a>
                        <a href="{{ route('sesi.room') }}"
                           class="rounded-xl px-3.5 py-2 text-sm font-medium {{ request()->routeIs('sesi.room', 'sesi.feedback') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                            Private Room
                        </a>
                        <a href="{{ route('konselor.dashboard') }}"
                           class="rounded-xl px-3.5 py-2 text-sm font-medium {{ request()->routeIs('konselor.login') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                            Dashboard Konselor
                        </a>
                    @endauth
                </nav>
            </div>
        @endunless
    </header>

    {{-- Flash Notifications --}}
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif
        @if(session('info'))
            <div class="mt-4 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-medium text-blue-800">
                {{ session('info') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mt-4 rounded-2xl border border-pink-200 bg-pink-50 px-4 py-3 text-sm text-pink-800">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
