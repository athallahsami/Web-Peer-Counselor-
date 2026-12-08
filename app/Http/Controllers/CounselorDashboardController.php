<?php

namespace App\Http\Controllers;

use App\Models\CatatanKonselor;
use App\Models\ChatMessage;
use App\Models\PeerCounselor;
use App\Models\Rujukan;
use App\Models\SesiChat;
use App\Models\TemplateBalasan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Mengelola dashboard, chat, riwayat, catatan, dan rujukan untuk Peer Counselor.
 */
class CounselorDashboardController extends Controller
{
    public function dashboard(Request $request): View
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        $sessions = $this->getRecentSessions($konselor);

        $activeSesiId = (int) $request->query('sesi', 0);
        $activeSesi = $activeSesiId > 0
            ? $sessions->firstWhere('id_sesi', $activeSesiId)
            : $sessions->first();

        if ($activeSesi) {
            $activeSesi->load([
                'messages' => function ($query) {
                    $query->orderBy('created_at');
                },
            ]);
        }

        $quickReplies = TemplateBalasan::whereNull('id_konselor')
            ->orWhere('id_konselor', $konselor->id_konselor)
            ->orderBy('id_template')
            ->get();

        $newCount = $sessions->where('status', 'menunggu')->count();

        return view('counselor.dashboard', [
            'konselor' => $konselor,
            'sessions' => $sessions,
            'activeSesi' => $activeSesi,
            'quickReplies' => $quickReplies,
            'newCount' => $newCount,
            'remainingSeconds' => $activeSesi ? $this->calculateRemainingSeconds($activeSesi) : 0,
        ]);
    }

    public function sessionsList(): JsonResponse
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        $sessions = $this->getRecentSessions($konselor);

        $formattedSessions = [];
        foreach ($sessions as $sesi) {
            $formattedSessions[] = [
                'id_sesi' => $sesi->id_sesi,
                'nama_samaran' => $sesi->nama_samaran,
                'initial' => strtoupper(substr($sesi->nama_samaran, 0, 1)),
                'status' => $sesi->status,
                'durasi_menit' => $sesi->durasi_menit,
                'ended_time' => $sesi->ended_at ? $sesi->ended_at->format('H:i') : '-',
                'url' => route('konselor.dashboard', ['sesi' => $sesi->id_sesi]),
            ];
        }

        return response()->json([
            'new_count' => $sessions->where('status', 'menunggu')->count(),
            'total_count' => $sessions->count(),
            'sessions' => $formattedSessions,
        ]);
    }

    public function updateStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'status_aktif' => ['required', 'in:online,offline,sibuk'],
        ]);

        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();
        $konselor->update(['status_aktif' => $validated['status_aktif']]);

        return back();
    }

    public function messages(Request $request, SesiChat $sesi): JsonResponse
    {
        $remaining = $this->calculateRemainingSeconds($sesi);
        if ($sesi->status === 'aktif' && $sesi->started_at && $remaining <= 0) {
            $sesi->update([
                'status' => 'selesai',
                'ended_at' => now(),
            ]);
            ChatMessage::create([
                'id_sesi' => $sesi->id_sesi,
                'tipe_pengirim' => 'sistem',
                'isi' => 'Waktu sesi telah berakhir.',
                'tipe_pesan' => 'teks',
                'is_read' => true,
            ]);
        }

        $afterId = (int) $request->query('after', 0);

        $query = $sesi->messages()->orderBy('id_message');
        if ($afterId > 0) {
            $query->where('id_message', '>', $afterId);
        }

        $messages = [];
        foreach ($query->get() as $msg) {
            $messages[] = [
                'id_message' => $msg->id_message,
                'tipe_pengirim' => $msg->tipe_pengirim,
                'isi' => $msg->isi,
                'media_url' => $msg->media_url ? route('chat.media', $msg->id_message) : null,
                'tipe_pesan' => $msg->tipe_pesan,
                'time' => $msg->created_at ? $msg->created_at->format('H:i') : null,
            ];
        }

        return response()->json([
            'status' => $sesi->status,
            'remaining_seconds' => $remaining,
            'messages' => $messages,
        ]);
    }

    public function claimSesi(SesiChat $sesi): RedirectResponse
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        if ($sesi->status === 'menunggu') {
            $sesi->update([
                'id_konselor' => $konselor->id_konselor,
                'status' => 'aktif',
                'started_at' => now(),
            ]);

            ChatMessage::create([
                'id_sesi' => $sesi->id_sesi,
                'tipe_pengirim' => 'sistem',
                'isi' => "{$konselor->nama} telah bergabung ke ruang obrolan.",
                'tipe_pesan' => 'teks',
                'is_read' => true,
            ]);
        }

        return redirect()->route('konselor.dashboard', ['sesi' => $sesi->id_sesi]);
    }

    public function extendTimer(SesiChat $sesi): RedirectResponse
    {
        if ($sesi->status === 'aktif') {
            $sesi->increment('durasi_menit', 10);

            ChatMessage::create([
                'id_sesi' => $sesi->id_sesi,
                'tipe_pengirim' => 'sistem',
                'isi' => 'Konselor memperpanjang durasi sesi +10 menit.',
                'tipe_pesan' => 'teks',
                'is_read' => true,
            ]);
        }

        return back();
    }

    public function sendMessage(Request $request, SesiChat $sesi): JsonResponse
    {
        if (! in_array($sesi->status, ['menunggu', 'aktif'], true)) {
            return response()->json(['error' => 'Sesi sudah berakhir.'], 422);
        }

        $validated = $request->validate([
            'isi' => ['required', 'string', 'max:2000'],
        ], [
            'isi.required' => 'Pesan balasan tidak boleh kosong.',
        ]);

        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        if ($sesi->status === 'menunggu') {
            $sesi->update([
                'id_konselor' => $konselor->id_konselor,
                'status' => 'aktif',
                'started_at' => $sesi->started_at ?? now(),
            ]);
        }

        $message = ChatMessage::create([
            'id_sesi' => $sesi->id_sesi,
            'tipe_pengirim' => 'konselor',
            'id_pengirim' => $konselor->id_konselor,
            'isi' => trim($validated['isi']),
            'tipe_pesan' => 'teks',
            'is_read' => false,
        ]);

        return response()->json([
            'message' => [
                'id_message' => $message->id_message,
                'tipe_pengirim' => $message->tipe_pengirim,
                'isi' => $message->isi,
                'media_url' => null,
                'tipe_pesan' => $message->tipe_pesan,
                'time' => $message->created_at?->format('H:i'),
            ],
        ]);
    }

    public function finishSesi(SesiChat $sesi): RedirectResponse
    {
        if (in_array($sesi->status, ['menunggu', 'aktif'], true)) {
            $sesi->update([
                'status' => 'selesai',
                'ended_at' => now(),
            ]);

            ChatMessage::create([
                'id_sesi' => $sesi->id_sesi,
                'tipe_pengirim' => 'sistem',
                'isi' => 'Konselor menutup sesi chat.',
                'tipe_pesan' => 'teks',
                'is_read' => true,
            ]);
        }

        return redirect()->route('konselor.dashboard');
    }

    public function riwayat(): View
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        $sessions = SesiChat::with(['rujukan', 'feedback'])
            ->where('id_konselor', $konselor->id_konselor)
            ->latest('tanggal_sesi')
            ->latest('id_sesi')
            ->get();

        $sesiHariIni = $sessions->filter(
            fn (SesiChat $s) => $s->tanggal_sesi?->isToday()
        )->count();

        $sesiBulanIni = $sessions->filter(
            fn (SesiChat $s) => $s->tanggal_sesi?->isCurrentMonth()
        )->count();

        $totalDirujuk = $sessions->where('status', 'dirujuk')->count();

        return view('counselor.riwayat', [
            'konselor' => $konselor,
            'sessions' => $sessions,
            'sesiHariIni' => $sesiHariIni,
            'sesiBulanIni' => $sesiBulanIni,
            'totalDirujuk' => $totalDirujuk,
        ]);
    }

    public function catatan(SesiChat $sesi): View
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        $sesi->load(['feedback', 'catatanKonselors.konselor']);

        $previousNotes = CatatanKonselor::with('konselor')
            ->where('id_sesi', $sesi->id_sesi)
            ->latest('created_at')
            ->get();

        return view('counselor.catatan', [
            'konselor' => $konselor,
            'sesi' => $sesi,
            'previousNotes' => $previousNotes,
        ]);
    }

    public function storeCatatan(Request $request, SesiChat $sesi): RedirectResponse
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        if ($sesi->id_konselor && $sesi->id_konselor !== $konselor->id_konselor) {
            abort(403, 'Hanya konselor yang menangani sesi ini yang dapat menulis catatan.');
        }

        $validated = $request->validate([
            'isi_catatan' => ['required', 'string', 'max:2000'],
            'tindak_lanjut' => ['required', 'in:tidak_perlu,pantau_lagi,rujuk_guru_bk'],
        ], [
            'isi_catatan.required' => 'Isi catatan tidak boleh kosong.',
        ]);

        CatatanKonselor::create([
            'id_sesi' => $sesi->id_sesi,
            'id_konselor' => $konselor->id_konselor,
            'isi_catatan' => trim($validated['isi_catatan']),
            'tindak_lanjut' => $validated['tindak_lanjut'],
        ]);

        if ($validated['tindak_lanjut'] === 'rujuk_guru_bk' && ! $sesi->rujukan) {
            return redirect()->route('konselor.rujukan', $sesi->id_sesi)
                ->with('info', 'Catatan tersimpan. Silakan lengkapi formulir rujukan ke Guru BK.');
        }

        return back()->with('success', 'Catatan konselor berhasil disimpan.');
    }

    public function rujukan(SesiChat $sesi): View
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        $sesi->load('rujukan');

        return view('counselor.rujukan', [
            'konselor' => $konselor,
            'sesi' => $sesi,
        ]);
    }

    public function storeRujukan(Request $request, SesiChat $sesi): RedirectResponse
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        $validated = $request->validate([
            'tingkat_urgensi' => ['required', 'in:rendah,sedang,tinggi'],
            'kategori_masalah' => ['nullable', 'string', 'max:100'],
            'alasan_rujukan' => ['required', 'string', 'max:2000'],
            'persetujuan_siswa' => ['accepted'],
            'nama_guru_bk' => ['nullable', 'string', 'max:100'],
        ], [
            'tingkat_urgensi.required' => 'Tingkat urgensi wajib dipilih.',
            'alasan_rujukan.required' => 'Alasan rujukan wajib diisi.',
            'persetujuan_siswa.accepted' => 'Persetujuan siswa harus dicentang sebelum rujukan dikirim.',
        ]);

        Rujukan::updateOrCreate(
            ['id_sesi' => $sesi->id_sesi],
            [
                'id_konselor' => $konselor->id_konselor,
                'kategori_masalah' => $validated['kategori_masalah'] ?? 'Umum',
                'tingkat_urgensi' => $validated['tingkat_urgensi'],
                'alasan_rujukan' => trim($validated['alasan_rujukan']),
                'persetujuan_siswa' => true,
                'nama_guru_bk' => ($validated['nama_guru_bk'] ?? null) ?: 'Bu Rina, S.Pd.',
                'status' => 'menunggu',
            ]
        );

        $sesi->update([
            'status' => 'dirujuk',
            'ended_at' => $sesi->ended_at ?? now(),
        ]);

        ChatMessage::create([
            'id_sesi' => $sesi->id_sesi,
            'tipe_pengirim' => 'sistem',
            'isi' => 'Sesi ini telah dirujuk ke Guru BK dengan persetujuanmu.',
            'tipe_pesan' => 'teks',
            'is_read' => true,
        ]);

        return redirect()->route('konselor.riwayat')
            ->with('success', 'Rujukan ke Guru BK berhasil dikirim.');
    }

    private function getRecentSessions(PeerCounselor $konselor)
    {
        return SesiChat::with([
            'messages' => function ($query) {
                $query->latest('id_message')->limit(1);
            },
        ])
            ->where(function ($query) use ($konselor) {
                $query->where('id_konselor', $konselor->id_konselor)
                    ->orWhere(function ($subQuery) {
                        $subQuery->whereNull('id_konselor')->where('status', 'menunggu');
                    });
            })
            ->whereDate('tanggal_sesi', '>=', now()->subDay()->toDateString())
            ->orderByRaw("CASE status WHEN 'menunggu' THEN 1 WHEN 'aktif' THEN 2 WHEN 'dirujuk' THEN 3 WHEN 'selesai' THEN 4 ELSE 5 END")
            ->latest('updated_at')
            ->get();
    }

    private function calculateRemainingSeconds(SesiChat $sesi): int
    {
        if (! $sesi->started_at) {
            return $sesi->durasi_menit * 60;
        }

        $endAt = $sesi->started_at->copy()->addMinutes($sesi->durasi_menit);

        return max(0, (int) now()->diffInSeconds($endAt, false));
    }
}
