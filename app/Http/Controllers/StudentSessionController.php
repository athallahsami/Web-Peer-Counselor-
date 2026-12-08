<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\FeedbackSesi;
use App\Models\PeerCounselor;
use App\Models\SesiChat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Mengelola alur konsultasi anonim dari sisi siswa.
 */
class StudentSessionController extends Controller
{
    private const SESSION_COOKIE = 'peer_counselor_token';

    public function home(Request $request): View
    {
        $activeSesi = $this->resolveStudentSession($request);
        if ($activeSesi && in_array($activeSesi->status, ['selesai', 'dirujuk'], true)) {
            $activeSesi = null;
        }

        $onlineCount = PeerCounselor::where('status_aktif', 'online')->count();

        return view('student.home', [
            'activeSesi' => $activeSesi,
            'onlineCount' => $onlineCount,
            'suggestions' => ['Awan Biru', 'Bintang Kecil', 'Senja', 'Pelangi'],
        ]);
    }

    public function start(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_samaran' => ['required', 'string', 'min:2', 'max:50'],
        ], [
            'nama_samaran.required' => 'Nama samaran wajib diisi sebelum memulai sesi.',
            'nama_samaran.min' => 'Nama samaran minimal 2 karakter.',
            'nama_samaran.max' => 'Nama samaran maksimal 50 karakter.',
        ]);

        // Jika sudah ada sesi aktif di browser ini, arahkan langsung ke room.
        $existing = $this->resolveStudentSession($request);
        if ($existing && in_array($existing->status, ['menunggu', 'aktif'], true)) {
            return redirect()->route('sesi.room');
        }

        $rawToken = Str::random(40);
        $tokenHash = hash('sha256', $rawToken);

        $onlineCounselor = PeerCounselor::where('status_aktif', 'online')
            ->inRandomOrder()
            ->first();

        $sesi = SesiChat::create([
            'id_konselor' => $onlineCounselor?->id_konselor,
            'nama_samaran' => trim($validated['nama_samaran']),
            'session_token' => $tokenHash,
            'tanggal_sesi' => now()->toDateString(),
            'durasi_menit' => 30,
            'status' => $onlineCounselor ? 'aktif' : 'menunggu',
            'started_at' => $onlineCounselor ? now() : null,
        ]);

        ChatMessage::create([
            'id_sesi' => $sesi->id_sesi,
            'tipe_pengirim' => 'sistem',
            'isi' => $onlineCounselor
                ? "Sesi dimulai — hanya kamu dan {$onlineCounselor->nama} yang melihat pesan ini."
                : 'Sesi dibuat — menunggu Peer Counselor yang tersedia bergabung.',
            'tipe_pesan' => 'teks',
            'is_read' => true,
        ]);

        $request->session()->put(self::SESSION_COOKIE, $rawToken);
        Cookie::queue(self::SESSION_COOKIE, $rawToken, 180);

        return redirect()->route('sesi.room');
    }

    public function room(Request $request): View|RedirectResponse
    {
        $sesi = $this->resolveStudentSession($request);

        if (! $sesi) {
            return redirect()->route('home')
                ->with('info', 'Silakan masukkan nama samaran untuk memulai sesi.');
        }

        if (in_array($sesi->status, ['selesai', 'dirujuk'], true)) {
            $request->session()->put('feedback_sesi_id', $sesi->id_sesi);
            $this->clearStudentToken($request);

            return redirect()->route('sesi.feedback');
        }

        $sesi->load([
            'konselor',
            'messages' => function ($query) {
                $query->orderBy('created_at');
            },
        ]);

        return view('student.room', [
            'sesi' => $sesi,
            'remainingSeconds' => $this->calculateRemainingSeconds($sesi),
        ]);
    }

    public function messages(Request $request): JsonResponse
    {
        $sesi = $this->resolveStudentSession($request);

        if (! $sesi) {
            return response()->json(['error' => 'Sesi tidak ditemukan'], 404);
        }

        // Otomatis tutup sesi jika timer sudah habis.
        $remaining = $this->calculateRemainingSeconds($sesi);
        if ($sesi->status === 'aktif' && $sesi->started_at && $remaining <= 0) {
            $sesi->update([
                'status' => 'selesai',
                'ended_at' => now(),
            ]);
            ChatMessage::create([
                'id_sesi' => $sesi->id_sesi,
                'tipe_pengirim' => 'sistem',
                'isi' => 'Waktu sesi telah berakhir. Terima kasih sudah bercerita.',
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

        $sesi->load('konselor');

        return response()->json([
            'status' => $sesi->status,
            'konselor_nama' => $sesi->konselor?->nama ?? 'Menunggu Konselor',
            'konselor_status' => $sesi->konselor?->status_aktif ?? 'offline',
            'remaining_seconds' => $this->calculateRemainingSeconds($sesi),
            'durasi_menit' => $sesi->durasi_menit,
            'messages' => $messages,
        ]);
    }

    public function sendMessage(Request $request): JsonResponse
    {
        $sesi = $this->resolveStudentSession($request);

        if (! $sesi || ! in_array($sesi->status, ['menunggu', 'aktif'], true)) {
            return response()->json(['error' => 'Sesi sudah berakhir atau tidak valid.'], 422);
        }

        $request->validate([
            'isi' => ['nullable', 'string', 'max:2000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'gambar.image' => 'File harus berupa gambar yang valid.',
            'gambar.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 3 MB.',
        ]);

        $text = trim((string) $request->input('isi', ''));
        $hasImage = $request->hasFile('gambar');

        if ($text === '' && ! $hasImage) {
            return response()->json(['error' => 'Pesan tidak boleh kosong.'], 422);
        }

        $mediaPath = null;
        if ($hasImage) {
            $mediaPath = $request->file('gambar')->store("chat_media/{$sesi->id_sesi}", 'local');
        }

        if ($text !== '' && $hasImage) {
            $tipePesan = 'teks_gambar';
        } elseif ($hasImage) {
            $tipePesan = 'gambar';
        } else {
            $tipePesan = 'teks';
        }

        $message = ChatMessage::create([
            'id_sesi' => $sesi->id_sesi,
            'tipe_pengirim' => 'siswa',
            'isi' => $text !== '' ? $text : null,
            'media_url' => $mediaPath,
            'tipe_pesan' => $tipePesan,
            'is_read' => false,
        ]);

        return response()->json([
            'message' => [
                'id_message' => $message->id_message,
                'tipe_pengirim' => $message->tipe_pengirim,
                'isi' => $message->isi,
                'media_url' => $message->media_url ? route('chat.media', $message->id_message) : null,
                'tipe_pesan' => $message->tipe_pesan,
                'time' => $message->created_at?->format('H:i'),
            ],
        ]);
    }

    public function finish(Request $request): RedirectResponse
    {
        $sesi = $this->resolveStudentSession($request);

        if ($sesi) {
            if (in_array($sesi->status, ['menunggu', 'aktif'], true)) {
                $sesi->update([
                    'status' => 'selesai',
                    'ended_at' => now(),
                ]);

                ChatMessage::create([
                    'id_sesi' => $sesi->id_sesi,
                    'tipe_pengirim' => 'sistem',
                    'isi' => 'Siswa mengakhiri sesi chat.',
                    'tipe_pesan' => 'teks',
                    'is_read' => true,
                ]);
            }

            $request->session()->put('feedback_sesi_id', $sesi->id_sesi);
        }

        $this->clearStudentToken($request);

        return redirect()->route('sesi.feedback');
    }

    public function quickExit(Request $request): RedirectResponse
    {
        $this->clearStudentToken($request);
        $request->session()->forget('feedback_sesi_id');

        return redirect()->away('https://www.google.com');
    }

    public function feedbackForm(Request $request): View|RedirectResponse
    {
        $sesiId = $request->session()->get('feedback_sesi_id');
        if (! $sesiId) {
            return redirect()->route('home');
        }

        $sesi = SesiChat::with(['konselor', 'feedback'])->find($sesiId);
        if (! $sesi || $sesi->feedback) {
            $request->session()->forget('feedback_sesi_id');

            return redirect()->route('home')
                ->with('success', 'Terima kasih, riwayat chat telah dibersihkan dari browsermu.');
        }

        $durasiAktual = $sesi->durasi_menit;
        if ($sesi->started_at && $sesi->ended_at) {
            $durasiAktual = max(1, (int) $sesi->started_at->diffInMinutes($sesi->ended_at));
        }

        return view('student.feedback', [
            'sesi' => $sesi,
            'durasiAktual' => $durasiAktual,
            'feelings' => ['Didengarkan', 'Merasa lega', 'Nyaman', 'Butuh lanjutan'],
        ]);
    }

    public function storeFeedback(Request $request): RedirectResponse
    {
        $sesiId = $request->session()->get('feedback_sesi_id');
        if (! $sesiId) {
            return redirect()->route('home');
        }

        $sesi = SesiChat::with('feedback')->find($sesiId);
        if (! $sesi || $sesi->feedback) {
            $request->session()->forget('feedback_sesi_id');

            return redirect()->route('home');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'perasaan' => ['nullable', 'string', 'max:150'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating 1 sampai 5 bintang terlebih dahulu.',
        ]);

        FeedbackSesi::create([
            'id_sesi' => $sesi->id_sesi,
            'rating' => $validated['rating'],
            'perasaan' => $validated['perasaan'] ?? null,
            'komentar' => $validated['komentar'] ?? null,
        ]);

        $request->session()->forget('feedback_sesi_id');

        return redirect()->route('home')
            ->with('success', 'Terima kasih atas masukanmu! Riwayat chat tetap terhapus dari browsermu.');
    }

    public function showMedia(Request $request, ChatMessage $message): BinaryFileResponse
    {
        if (! $message->media_url || ! Storage::disk('local')->exists($message->media_url)) {
            abort(404);
        }

        $isCounselor = Auth::guard('konselor')->check();
        $studentSesi = $this->resolveStudentSession($request);
        $isSessionOwner = $studentSesi && $studentSesi->id_sesi === $message->id_sesi;

        if (! $isCounselor && ! $isSessionOwner) {
            abort(403, 'Akses ditolak.');
        }

        return response()->file(Storage::disk('local')->path($message->media_url));
    }

    private function resolveStudentSession(Request $request): ?SesiChat
    {
        $rawToken = $request->session()->get(self::SESSION_COOKIE)
            ?? $request->cookie(self::SESSION_COOKIE);

        if (! $rawToken || ! is_string($rawToken)) {
            return null;
        }

        return SesiChat::where('session_token', hash('sha256', $rawToken))->first();
    }

    private function clearStudentToken(Request $request): void
    {
        $request->session()->forget(self::SESSION_COOKIE);
        Cookie::queue(Cookie::forget(self::SESSION_COOKIE));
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
