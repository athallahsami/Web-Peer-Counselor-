@extends('layouts.app')

@section('title', 'Dashboard Konselor — Peer Counselor')

@section('content')
<div class="grid gap-5 lg:grid-cols-12">
    {{-- Panel Kiri: Sesi Masuk --}}
    <div class="lg:col-span-3 flex h-[76vh] flex-col rounded-3xl border border-slate-100 bg-white/95 p-4 shadow-sm">
        <div class="flex items-center justify-between px-1">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Sesi masuk</h2>
                <p id="session-count-label" class="text-[11px] text-slate-400">{{ $sessions->count() }} sesi terbaru</p>
            </div>
            <span id="new-session-badge" class="rounded-full bg-pink-50 px-2.5 py-1 text-[11px] font-bold text-pink-600 {{ $newCount > 0 ? '' : 'hidden' }}">
                {{ $newCount }} baru
            </span>
        </div>

        <div id="session-list-container" class="mt-4 flex-1 space-y-2 overflow-y-auto pr-1">
            @forelse($sessions as $sesi)
                @php
                    $isSelected = $activeSesi && $activeSesi->id_sesi === $sesi->id_sesi;
                @endphp
                <a href="{{ route('konselor.dashboard', ['sesi' => $sesi->id_sesi]) }}"
                   class="flex items-center gap-3 rounded-2xl p-3 transition {{ $isSelected ? 'bg-blue-50/90 ring-1 ring-blue-100' : 'hover:bg-slate-50' }}">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">
                        {{ strtoupper(substr($sesi->nama_samaran, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-slate-800">{{ $sesi->nama_samaran }}</p>
                        <p class="truncate text-[11px] text-slate-500">
                            @if($sesi->status === 'menunggu')
                                Menunggu balasan
                            @elseif($sesi->status === 'aktif')
                                Aktif · {{ $sesi->durasi_menit }} menit
                            @elseif($sesi->status === 'dirujuk')
                                Dirujuk ke BK
                            @else
                                Selesai · {{ $sesi->ended_at?->format('H:i') ?? '-' }}
                            @endif
                        </p>
                    </div>
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 p-6 text-center text-xs text-slate-400">
                    Belum ada sesi masuk saat ini.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Panel Tengah: Ruang Chat Konselor --}}
    <div class="lg:col-span-6 flex h-[76vh] flex-col rounded-3xl border border-slate-100 bg-white/95 shadow-sm overflow-hidden">
        @if($activeSesi)
            {{-- Header Sesi --}}
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-pink-100 text-sm font-bold text-pink-600">
                        {{ strtoupper(substr($activeSesi->nama_samaran, 0, 1)) }}
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">{{ $activeSesi->nama_samaran }}</h3>
                        <p class="text-xs text-slate-500">
                            Status: <span class="font-semibold">{{ ucfirst($activeSesi->status) }}</span>
                            @if($activeSesi->status === 'aktif')
                                · sisa <span id="counselor-timer">{{ sprintf('%02d:%02d', intdiv($remainingSeconds, 60), $remainingSeconds % 60) }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if($activeSesi->status === 'menunggu')
                        <form method="POST" action="{{ route('konselor.sesi.claim', $activeSesi->id_sesi) }}">
                            @csrf
                            <button type="submit"
                                    class="rounded-xl bg-blue-500 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-blue-600">
                                Terima Sesi
                            </button>
                        </form>
                    @endif

                    @if($activeSesi->status === 'aktif')
                        <form method="POST" action="{{ route('konselor.sesi.extend', $activeSesi->id_sesi) }}">
                            @csrf
                            <button type="submit"
                                    class="rounded-xl border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                                +10 Menit
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('konselor.rujukan', $activeSesi->id_sesi) }}"
                       class="rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                        Rujuk ke Guru BK
                    </a>

                    @if(in_array($activeSesi->status, ['menunggu', 'aktif'], true))
                        <form method="POST" action="{{ route('konselor.sesi.finish', $activeSesi->id_sesi) }}" onsubmit="return confirm('Tutup sesi ini?')">
                            @csrf
                            <button type="submit"
                                    class="rounded-xl bg-pink-50 px-3 py-1.5 text-xs font-semibold text-pink-600 hover:bg-pink-100">
                                Tutup Sesi
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Daftar Pesan --}}
            <div id="counselor-chat-messages" class="flex-1 space-y-3 overflow-y-auto bg-slate-50/40 p-5">
                @foreach($activeSesi->messages as $msg)
                    @if($msg->tipe_pengirim === 'sistem')
                        <div class="flex justify-center" data-msg-id="{{ $msg->id_message }}">
                            <span class="rounded-full border border-slate-200 bg-white px-4 py-1 text-[11px] font-medium text-slate-500">
                                {{ $msg->isi }}
                            </span>
                        </div>
                    @elseif($msg->tipe_pengirim === 'konselor')
                        <div class="flex justify-end" data-msg-id="{{ $msg->id_message }}">
                            <div class="max-w-[75%] space-y-1.5 rounded-2xl rounded-br-sm bg-blue-500 px-4 py-2.5 text-sm text-white shadow-sm">
                                <p class="whitespace-pre-wrap leading-relaxed">{{ $msg->isi }}</p>
                                <span class="block text-right text-[10px] text-blue-100">{{ $msg->created_at?->format('H:i') }}</span>
                            </div>
                        </div>
                    @else
                        <div class="flex justify-start" data-msg-id="{{ $msg->id_message }}">
                            <div class="max-w-[75%] space-y-2 rounded-2xl rounded-bl-sm bg-blue-50 px-4 py-2.5 text-sm text-slate-800">
                                @if($msg->media_url)
                                    <a href="{{ route('chat.media', $msg->id_message) }}" target="_blank" class="block overflow-hidden rounded-xl">
                                        <img src="{{ route('chat.media', $msg->id_message) }}" alt="Screenshot siswa" class="max-h-60 w-full object-cover">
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

            {{-- Input Balasan --}}
            @if(in_array($activeSesi->status, ['menunggu', 'aktif'], true))
                <form id="counselor-chat-form" class="flex items-center gap-2 border-t border-slate-100 bg-white p-4">
                    <input
                        type="text"
                        id="counselor-message-input"
                        name="isi"
                        placeholder="Tulis balasan atau pilih Quick Replies..."
                        autocomplete="off"
                        required
                        class="flex-1 rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 outline-none focus:border-blue-400 focus:bg-white"
                    />
                    <button type="submit"
                            class="rounded-2xl bg-blue-500 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-600">
                        Kirim
                    </button>
                </form>
            @else
                <div class="border-t border-slate-100 bg-slate-50 px-5 py-3 text-center text-xs text-slate-500">
                    Sesi telah {{ $activeSesi->status }}.
                    <a href="{{ route('konselor.catatan', $activeSesi->id_sesi) }}" class="font-bold text-blue-600 hover:underline">
                        Tulis atau lihat catatan sesi &rarr;
                    </a>
                </div>
            @endif
        @else
            <div class="flex flex-1 flex-col items-center justify-center p-8 text-center">
                <p class="text-sm font-bold text-slate-700">Pilih sesi di panel kiri</p>
                <p class="mt-1 text-xs text-slate-400">Pesan dari siswa yang masuk akan tampil di sini.</p>
            </div>
        @endif
    </div>

    {{-- Panel Kanan: Quick Replies & Status Konselor --}}
    <div class="lg:col-span-3 space-y-4">
        <div class="rounded-3xl border border-slate-100 bg-white/95 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900">Quick Replies</h3>
            <p class="mt-0.5 text-[11px] text-slate-400">Klik untuk mengisi kotak balasan</p>

            <div class="mt-3 space-y-2.5">
                @foreach($quickReplies as $reply)
                    <button type="button"
                            onclick="useQuickReply(@js($reply->isi_template))"
                            class="w-full rounded-2xl border border-blue-100 bg-blue-50/60 p-3 text-left transition hover:bg-blue-100/70">
                        <p class="text-xs font-bold text-slate-800">{{ $reply->judul }}</p>
                        <p class="mt-0.5 line-clamp-2 text-[11px] text-slate-500">{{ $reply->isi_template }}</p>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl border border-slate-100 bg-white/95 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900">Status kamu</h3>
            <form method="POST" action="{{ route('konselor.status') }}" class="mt-3 flex flex-col gap-2">
                @csrf
                @foreach(['online' => 'Online', 'sibuk' => 'Sibuk', 'offline' => 'Offline'] as $val => $label)
                    <button type="submit"
                            name="status_aktif"
                            value="{{ $val }}"
                            class="flex items-center gap-2.5 rounded-2xl border px-3.5 py-2.5 text-xs font-semibold transition {{ $konselor->status_aktif === $val ? 'border-blue-300 bg-blue-50 text-blue-700' : 'border-slate-100 bg-slate-50/70 text-slate-600 hover:bg-slate-100' }}">
                        <span class="h-2.5 w-2.5 rounded-full {{ $val === 'online' ? 'bg-emerald-500' : ($val === 'sibuk' ? 'bg-amber-400' : 'bg-slate-400') }}"></span>
                        {{ $label }}
                    </button>
                @endforeach
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($activeSesi)
<script>
    const chatBox = document.getElementById('counselor-chat-messages');
    const chatForm = document.getElementById('counselor-chat-form');
    const msgInput = document.getElementById('counselor-message-input');
    const timerEl = document.getElementById('counselor-timer');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let lastMsgId = {{ $activeSesi->messages->last()?->id_message ?? 0 }};
    let remainingSeconds = {{ $remainingSeconds }};

    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function useQuickReply(text) {
        if (!msgInput) return;
        msgInput.value = text;
        msgInput.focus();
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
            wrapper.innerHTML = `<span class="rounded-full border border-slate-200 bg-white px-4 py-1 text-[11px] font-medium text-slate-500">${escapeHtml(msg.isi || '')}</span>`;
        } else {
            const isCounselor = msg.tipe_pengirim === 'konselor';
            wrapper.className = isCounselor ? 'flex justify-end' : 'flex justify-start';
            const bubbleClass = isCounselor
                ? 'max-w-[75%] space-y-1.5 rounded-2xl rounded-br-sm bg-blue-500 px-4 py-2.5 text-sm text-white shadow-sm'
                : 'max-w-[75%] space-y-2 rounded-2xl rounded-bl-sm bg-blue-50 px-4 py-2.5 text-sm text-slate-800';
            const timeClass = isCounselor ? 'block text-right text-[10px] text-blue-100' : 'block text-[10px] text-slate-400';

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

    if (timerEl) {
        setInterval(() => {
            if (remainingSeconds > 0) {
                remainingSeconds--;
                const m = Math.floor(remainingSeconds / 60);
                const s = remainingSeconds % 60;
                timerEl.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            }
        }, 1000);
    }

    if (chatForm) {
        let isSending = false;
        const submitBtn = chatForm.querySelector('button[type="submit"]');

        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (isSending) return;

            const text = msgInput.value.trim();
            if (!text) return;

            isSending = true;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengirim...';
            submitBtn.classList.add('opacity-60', 'cursor-not-allowed');

            try {
                const res = await fetch('{{ route('konselor.sesi.send', $activeSesi->id_sesi) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ isi: text }),
                });
                const data = await res.json();
                if (res.ok && data.message) {
                    appendMessage(data.message);
                    msgInput.value = '';
                } else if (data.error) {
                    alert(data.error);
                }
            } catch (err) {
                alert('Gagal mengirim balasan. Coba lagi.');
            } finally {
                isSending = false;
                submitBtn.disabled = false;
                submitBtn.textContent = 'Kirim';
                submitBtn.classList.remove('opacity-60', 'cursor-not-allowed');
                msgInput.focus();
            }
        });
    }

    let activeStatus = '{{ $activeSesi->status }}';
    let isPollingMessages = false;

    setInterval(async () => {
        if (isPollingMessages) return;
        isPollingMessages = true;
        try {
            const res = await fetch(`{{ route('konselor.sesi.messages', $activeSesi->id_sesi) }}?after=${lastMsgId}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.messages) {
                data.messages.forEach(appendMessage);
            }
            remainingSeconds = data.remaining_seconds;
            if (data.status && data.status !== activeStatus && (data.status === 'selesai' || data.status === 'dirujuk')) {
                window.location.reload();
            }
        } catch (err) {} finally {
            isPollingMessages = false;
        }
    }, 3500);
</script>
@endif
<script>
    const activeSesiId = {{ $activeSesi?->id_sesi ?? 0 }};

    function escapeSessionHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatSessionSubtitle(sesi) {
        if (sesi.status === 'menunggu') return 'Menunggu balasan';
        if (sesi.status === 'aktif') return `Aktif · ${sesi.durasi_menit} menit`;
        if (sesi.status === 'dirujuk') return 'Dirujuk ke BK';
        return `Selesai · ${sesi.ended_time}`;
    }

    let isPollingList = false;
    setInterval(async () => {
        if (isPollingList) return;
        isPollingList = true;
        try {
            const res = await fetch('{{ route('konselor.sesi.list') }}', {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            const countLabel = document.getElementById('session-count-label');
            const badge = document.getElementById('new-session-badge');
            const listContainer = document.getElementById('session-list-container');
            if (!listContainer) return;

            countLabel.textContent = `${data.total_count} sesi terbaru`;
            if (data.new_count > 0) {
                badge.textContent = `${data.new_count} baru`;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }

            if (!data.sessions.length) {
                listContainer.innerHTML = `<div class="rounded-2xl border border-dashed border-slate-200 p-6 text-center text-xs text-slate-400">Belum ada sesi masuk saat ini.</div>`;
                return;
            }

            listContainer.innerHTML = data.sessions.map((sesi) => {
                const isSelected = activeSesiId === sesi.id_sesi;
                const rowClass = isSelected ? 'bg-blue-50/90 ring-1 ring-blue-100' : 'hover:bg-slate-50';
                return `
                    <a href="${sesi.url}" class="flex items-center gap-3 rounded-2xl p-3 transition ${rowClass}">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">${escapeSessionHtml(sesi.initial)}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold text-slate-800">${escapeSessionHtml(sesi.nama_samaran)}</p>
                            <p class="truncate text-[11px] text-slate-500">${formatSessionSubtitle(sesi)}</p>
                        </div>
                    </a>
                `;
            }).join('');
        } catch (err) {} finally {
            isPollingList = false;
        }
    }, 5000);
</script>
@endpush
