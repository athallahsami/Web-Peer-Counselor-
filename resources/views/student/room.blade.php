@extends('layouts.app')

@section('title', 'Private Room — Peer Counselor')

@section('nav_right')
    <form method="POST" action="{{ route('sesi.quick_exit') }}" id="quick-exit-form">
        @csrf
        <button type="submit"
                title="Tekan Esc 2x untuk keluar cepat"
                class="rounded-full border border-pink-200 bg-pink-50 px-3.5 py-1.5 text-xs font-bold text-pink-600 transition hover:bg-pink-100">
            Keluar Cepat (Esc 2x)
        </button>
    </form>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    {{-- Area Chat Utama --}}
    <div class="lg:col-span-8 flex h-[76vh] flex-col rounded-3xl border border-slate-100 bg-white/95 shadow-lg shadow-blue-100/40 overflow-hidden">
        {{-- Header Chat --}}
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-pink-100 text-sm font-bold text-pink-600">
                    {{ strtoupper(substr($sesi->konselor?->nama ?? 'P', 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900" id="counselor-name">
                        {{ $sesi->konselor ? $sesi->konselor->nama . ' · Peer Counselor' : 'Menunggu Peer Counselor...' }}
                    </h2>
                    <p class="text-xs text-slate-500" id="counselor-status">
                        {{ $sesi->konselor ? ucfirst($sesi->konselor->status_aktif) . ' · Private Room' : 'Sesi dalam antrean' }}
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('sesi.finish') }}" onsubmit="return confirm('Yakin ingin menyelesaikan sesi chat ini? Riwayat akan dibersihkan dari browsermu.')">
                @csrf
                <button type="submit"
                        class="rounded-2xl bg-pink-400 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-pink-500">
                    Selesaikan Chat
                </button>
            </form>
        </div>

        {{-- Daftar Pesan --}}
        <div id="chat-messages" class="flex-1 space-y-3 overflow-y-auto bg-slate-50/40 p-5">
            @foreach($sesi->messages as $msg)
                @if($msg->tipe_pengirim === 'sistem')
                    <div class="flex justify-center" data-msg-id="{{ $msg->id_message }}">
                        <span class="rounded-full border border-slate-200 bg-white px-4 py-1 text-[11px] font-medium text-slate-500 shadow-xs">
                            {{ $msg->isi }}
                        </span>
                    </div>
                @elseif($msg->tipe_pengirim === 'siswa')
                    <div class="flex justify-end" data-msg-id="{{ $msg->id_message }}">
                        <div class="max-w-[75%] space-y-2 rounded-2xl rounded-br-sm bg-blue-500 px-4 py-2.5 text-sm text-white shadow-sm">
                            @if($msg->media_url)
                                <a href="{{ route('chat.media', $msg->id_message) }}" target="_blank" class="block overflow-hidden rounded-xl">
                                    <img src="{{ route('chat.media', $msg->id_message) }}" alt="Screenshot" class="max-h-60 w-full object-cover">
                                </a>
                            @endif
                            @if($msg->isi)
                                <p class="whitespace-pre-wrap leading-relaxed">{{ $msg->isi }}</p>
                            @endif
                            <span class="block text-right text-[10px] text-blue-100">{{ $msg->created_at?->format('H:i') }}</span>
                        </div>
                    </div>
                @else
                    <div class="flex justify-start" data-msg-id="{{ $msg->id_message }}">
                        <div class="max-w-[75%] space-y-2 rounded-2xl rounded-bl-sm bg-blue-50 px-4 py-2.5 text-sm text-slate-800 shadow-xs">
                            @if($msg->media_url)
                                <a href="{{ route('chat.media', $msg->id_message) }}" target="_blank" class="block overflow-hidden rounded-xl">
                                    <img src="{{ route('chat.media', $msg->id_message) }}" alt="Gambar" class="max-h-60 w-full object-cover">
                                </a>
                            @endif
                            @if($msg->isi)
                                <p class="whitespace-pre-wrap leading-relaxed">{{ $msg->isi }}</p>
                            @endif
                            <span class="block text-[10px] text-slate-400">{{ $msg->created_at?->format('H:i') }}</span>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        {{-- Preview Gambar sebelum kirim --}}
        <div id="image-preview-bar" class="hidden items-center justify-between border-t border-slate-100 bg-blue-50/70 px-4 py-2 text-xs text-blue-800">
            <span id="image-preview-name" class="truncate font-medium"></span>
            <button type="button" onclick="clearImageInput()" class="font-bold text-pink-600 hover:underline">Hapus</button>
        </div>

        {{-- Input Pesan --}}
        <form id="student-chat-form" class="flex items-center gap-2 border-t border-slate-100 bg-white p-4">
            <label for="gambar-input"
                   class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-pink-50 text-pink-500 transition hover:bg-pink-100"
                   title="Kirim gambar / screenshot">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <input type="file" id="gambar-input" name="gambar" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="previewSelectedImage(this)">
            </label>

            <input
                type="text"
                id="student-message-input"
                name="isi"
                placeholder="Tulis pesanmu di sini..."
                autocomplete="off"
                class="flex-1 rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 outline-none focus:border-blue-400 focus:bg-white"
            />

            <button type="submit"
                    class="rounded-2xl bg-blue-500 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-600">
                Kirim
            </button>
        </form>
    </div>

    {{-- Sidebar Info Sesi & Timer --}}
    <div class="lg:col-span-4 space-y-4">
        <div class="rounded-3xl border border-slate-100 bg-white/95 p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status sesi</p>
            <p id="timer-display" class="mt-2 text-4xl font-extrabold tracking-tight text-blue-600">
                @if($sesi->status === 'aktif' && $sesi->started_at)
                    {{ sprintf('%02d:%02d', intdiv($remainingSeconds, 60), $remainingSeconds % 60) }}
                @else
                    --:--
                @endif
            </p>
            <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                @php
                    $totalSec = max(1, $sesi->durasi_menit * 60);
                    $pct = ($sesi->status === 'aktif' && $sesi->started_at)
                        ? min(100, max(0, ($remainingSeconds / $totalSec) * 100))
                        : 0;
                @endphp
                <div id="timer-bar" class="h-full rounded-full bg-blue-500 transition-all" style="width: {{ $pct }}%"></div>
            </div>
            <p class="mt-2 text-xs text-slate-500">
                <span id="sesi-status-label">
                    {{ $sesi->status === 'aktif' ? 'Sesi aktif' : 'Menunggu persetujuan konselor' }}
                </span>
                · durasi <span id="sesi-durasi">{{ $sesi->durasi_menit }}</span> menit
            </p>

            <hr class="my-5 border-slate-100">

            <p class="text-xs font-semibold text-slate-400">Masuk sebagai</p>
            <div class="mt-2 flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">
                    {{ strtoupper(substr($sesi->nama_samaran, 0, 1)) }}
                </span>
                <span class="text-sm font-bold text-slate-800">{{ $sesi->nama_samaran }}</span>
            </div>

            <div class="mt-5 rounded-2xl border border-pink-100 bg-pink-50/80 p-4 text-xs leading-relaxed text-pink-600">
                Pesan hanya bisa dilihat kamu dan konselor. Riwayat dihapus saat selesai.
            </div>

            <div class="mt-5">
                <p class="text-xs font-bold text-slate-700">Butuh bantuan lebih?</p>
                <p class="mt-1 text-xs text-slate-500">Konselor bisa merujukmu ke Guru BK dengan persetujuanmu.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const chatBox = document.getElementById('chat-messages');
    const chatForm = document.getElementById('student-chat-form');
    const msgInput = document.getElementById('student-message-input');
    const fileInput = document.getElementById('gambar-input');
    const timerDisplay = document.getElementById('timer-display');
    const timerBar = document.getElementById('timer-bar');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let lastMsgId = {{ $sesi->messages->last()?->id_message ?? 0 }};
    let remainingSeconds = {{ $remainingSeconds }};
    let totalMinutes = {{ $sesi->durasi_menit }};
    let sesiStatus = '{{ $sesi->status }}';
    let lastEscTime = 0;

    chatBox.scrollTop = chatBox.scrollHeight;

    // Shortcut Esc 2x untuk Keluar Cepat
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const now = Date.now();
            if (now - lastEscTime < 800) {
                document.getElementById('quick-exit-form').submit();
            }
            lastEscTime = now;
        }
    });

    function previewSelectedImage(input) {
        const bar = document.getElementById('image-preview-bar');
        const label = document.getElementById('image-preview-name');
        if (input.files && input.files[0]) {
            label.textContent = 'Gambar dipilih: ' + input.files[0].name;
            bar.classList.remove('hidden');
            bar.classList.add('flex');
        }
    }

    function clearImageInput() {
        fileInput.value = '';
        const bar = document.getElementById('image-preview-bar');
        bar.classList.add('hidden');
        bar.classList.remove('flex');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function appendMessage(msg) {
        if (document.querySelector(`[data-msg-id="${msg.id_message}"]`)) return;

        const wrapper = document.createElement('div');
        wrapper.setAttribute('data-msg-id', msg.id_message);

        if (msg.tipe_pengirim === 'sistem') {
            wrapper.className = 'flex justify-center';
            wrapper.innerHTML = `<span class="rounded-full border border-slate-200 bg-white px-4 py-1 text-[11px] font-medium text-slate-500 shadow-xs">${escapeHtml(msg.isi || '')}</span>`;
        } else {
            const isStudent = msg.tipe_pengirim === 'siswa';
            wrapper.className = isStudent ? 'flex justify-end' : 'flex justify-start';
            const bubbleClass = isStudent
                ? 'max-w-[75%] space-y-2 rounded-2xl rounded-br-sm bg-blue-500 px-4 py-2.5 text-sm text-white shadow-sm'
                : 'max-w-[75%] space-y-2 rounded-2xl rounded-bl-sm bg-blue-50 px-4 py-2.5 text-sm text-slate-800 shadow-xs';
            const timeClass = isStudent ? 'block text-right text-[10px] text-blue-100' : 'block text-[10px] text-slate-400';

            let inner = '';
            if (msg.media_url) {
                inner += `<a href="${msg.media_url}" target="_blank" class="block overflow-hidden rounded-xl"><img src="${msg.media_url}" alt="Gambar" class="max-h-60 w-full object-cover"></a>`;
            }
            if (msg.isi) {
                inner += `<p class="whitespace-pre-wrap leading-relaxed">${escapeHtml(msg.isi)}</p>`;
            }
            inner += `<span class="${timeClass}">${msg.time || ''}</span>`;

            wrapper.innerHTML = `<div class="${bubbleClass}">${inner}</div>`;
        }

        chatBox.appendChild(wrapper);
        chatBox.scrollTop = chatBox.scrollHeight;
        lastMsgId = Math.max(lastMsgId, msg.id_message);
    }

    function renderTimer() {
        const mins = Math.floor(remainingSeconds / 60);
        const secs = remainingSeconds % 60;
        timerDisplay.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        const pct = Math.min(100, Math.max(0, (remainingSeconds / Math.max(1, totalMinutes * 60)) * 100));
        timerBar.style.width = pct + '%';
    }

    setInterval(() => {
        if (sesiStatus === 'aktif' && remainingSeconds > 0) {
            remainingSeconds--;
            renderTimer();
        }
    }, 1000);

    let isSending = false;
    const submitBtn = chatForm.querySelector('button[type="submit"]');

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (isSending) return;
        if (!msgInput.value.trim() && (!fileInput.files || !fileInput.files[0])) return;

        isSending = true;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Mengirim...';
        submitBtn.classList.add('opacity-60', 'cursor-not-allowed');

        try {
            const formData = new FormData(chatForm);
            const res = await fetch('{{ route('sesi.send') }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: formData,
            });
            const data = await res.json();
            if (res.ok && data.message) {
                appendMessage(data.message);
                msgInput.value = '';
                clearImageInput();
            } else if (data.error) {
                alert(data.error);
            }
        } catch (err) {
            alert('Gagal mengirim pesan. Coba lagi.');
        } finally {
            isSending = false;
            submitBtn.disabled = false;
            submitBtn.textContent = 'Kirim';
            submitBtn.classList.remove('opacity-60', 'cursor-not-allowed');
            msgInput.focus();
        }
    });

    let isPollingStudent = false;
    setInterval(async () => {
        if (isPollingStudent) return;
        isPollingStudent = true;
        try {
            const res = await fetch(`{{ route('sesi.messages') }}?after=${lastMsgId}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.messages) {
                data.messages.forEach(appendMessage);
            }
            remainingSeconds = data.remaining_seconds;
            totalMinutes = data.durasi_menit;
            sesiStatus = data.status;
            document.getElementById('sesi-durasi').textContent = data.durasi_menit;
            document.getElementById('sesi-status-label').textContent = data.status === 'aktif'
                ? 'Sesi aktif'
                : 'Menunggu persetujuan konselor';

            if (data.status === 'aktif') {
                renderTimer();
            }

            if (data.konselor_nama) {
                document.getElementById('counselor-name').textContent = data.konselor_nama + ' · Peer Counselor';
            }
            if (data.status === 'aktif' && data.konselor_status) {
                const statusLabel = data.konselor_status.charAt(0).toUpperCase() + data.konselor_status.slice(1);
                document.getElementById('counselor-status').textContent = statusLabel + ' · Private Room';
            }

            if (data.status === 'selesai' || data.status === 'dirujuk') {
                window.location.href = '{{ route('sesi.feedback') }}';
            }
        } catch (err) {} finally {
            isPollingStudent = false;
        }
    }, 3500);
</script>
@endpush
