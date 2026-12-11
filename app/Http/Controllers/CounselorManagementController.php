<?php

namespace App\Http\Controllers;

use App\Models\FeedbackSesi;
use App\Models\PeerCounselor;
use App\Models\Rujukan;
use App\Models\SesiChat;
use App\Models\TemplateBalasan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Mengelola fitur manajemen admin: Quick Replies, Rujukan BK, Rekap Feedback, dan Profil.
 */
class CounselorManagementController extends Controller
{
    public function quickReplies(): View
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        $templates = TemplateBalasan::whereNull('id_konselor')
            ->orWhere('id_konselor', $konselor->id_konselor)
            ->latest('id_template')
            ->get();

        return view('counselor.quick_replies', [
            'templates' => $templates,
            'categories' => ['pembuka', 'empati', 'eksplorasi', 'rujukan', 'penutup'],
        ]);
    }

    public function storeQuickReply(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'isi_template' => ['required', 'string', 'max:1000'],
            'kategori' => ['nullable', 'string', 'max:50'],
        ], [
            'judul.required' => 'Judul template wajib diisi.',
            'isi_template.required' => 'Isi template balasan wajib diisi.',
        ]);

        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        TemplateBalasan::create([
            'id_konselor' => $konselor->id_konselor,
            'judul' => trim($validated['judul']),
            'isi_template' => trim($validated['isi_template']),
            'kategori' => $validated['kategori'] ?: 'umum',
        ]);

        return back()->with('success', 'Quick Reply baru berhasil ditambahkan.');
    }

    public function updateQuickReply(Request $request, TemplateBalasan $template): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'isi_template' => ['required', 'string', 'max:1000'],
            'kategori' => ['nullable', 'string', 'max:50'],
        ]);

        $template->update([
            'judul' => trim($validated['judul']),
            'isi_template' => trim($validated['isi_template']),
            'kategori' => $validated['kategori'] ?: 'umum',
        ]);

        return back()->with('success', 'Quick Reply berhasil diperbarui.');
    }

    public function destroyQuickReply(TemplateBalasan $template): RedirectResponse
    {
        $template->delete();

        return back()->with('success', 'Quick Reply berhasil dihapus.');
    }

    public function rujukanList(Request $request): View
    {
        $statusFilter = $request->query('status');
        $urgensiFilter = $request->query('urgensi');

        $query = Rujukan::with('sesiChat');
        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }
        if ($urgensiFilter) {
            $query->where('tingkat_urgensi', $urgensiFilter);
        }

        $rujukans = $query
            ->orderByRaw("CASE tingkat_urgensi WHEN 'tinggi' THEN 1 WHEN 'sedang' THEN 2 WHEN 'rendah' THEN 3 ELSE 4 END")
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('counselor.rujukan_list', [
            'rujukans' => $rujukans,
            'statusFilter' => $statusFilter,
            'urgensiFilter' => $urgensiFilter,
        ]);
    }

    public function updateRujukanStatus(Request $request, Rujukan $rujukan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,selesai'],
            'catatan_guru_bk' => ['nullable', 'string', 'max:2000'],
        ]);

        $rujukan->update([
            'status' => $validated['status'],
            'catatan_guru_bk' => $validated['catatan_guru_bk'],
        ]);

        return back()->with('success', 'Status rujukan berhasil diperbarui.');
    }

    public function feedbackList(): View
    {
        $feedbacks = FeedbackSesi::with('sesiChat')
            ->latest('created_at')
            ->get();

        $totalFeedback = $feedbacks->count();
        $avgRating = $totalFeedback > 0 ? round((float) $feedbacks->avg('rating'), 1) : 0;

        $feelingCounts = $feedbacks
            ->pluck('perasaan')
            ->filter()
            ->countBy()
            ->sortDesc();

        return view('counselor.feedback_list', [
            'feedbacks' => $feedbacks,
            'totalFeedback' => $totalFeedback,
            'avgRating' => $avgRating,
            'feelingCounts' => $feelingCounts,
        ]);
    }

    public function laporan(Request $request): View
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        $bulanInput = $request->query('bulan', now()->format('Y-m'));
        try {
            $periode = Carbon::createFromFormat('Y-m', $bulanInput)->startOfMonth();
        } catch (\Throwable) {
            $periode = now()->startOfMonth();
            $bulanInput = $periode->format('Y-m');
        }

        $startDate = $periode->copy()->startOfMonth()->toDateString();
        $endDate = $periode->copy()->endOfMonth()->toDateString();

        $sessions = SesiChat::with(['rujukan', 'feedback'])
            ->where('id_konselor', $konselor->id_konselor)
            ->whereBetween('tanggal_sesi', [$startDate, $endDate])
            ->orderBy('tanggal_sesi')
            ->orderBy('id_sesi')
            ->get();

        $rujukans = $sessions->pluck('rujukan')->filter();
        $ratings = $sessions->pluck('feedback.rating')->filter();

        return view('counselor.laporan', [
            'konselor' => $konselor,
            'bulanInput' => $bulanInput,
            'periodeLabel' => $periode->translatedFormat('F Y'),
            'sessions' => $sessions,
            'rujukans' => $rujukans,
            'totalSesi' => $sessions->count(),
            'totalSelesai' => $sessions->where('status', 'selesai')->count(),
            'totalDirujuk' => $sessions->where('status', 'dirujuk')->count(),
            'avgRating' => $ratings->count() > 0 ? round((float) $ratings->avg(), 1) : 0,
        ]);
    }

    public function profil(): View
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        return view('counselor.profil', [
            'konselor' => $konselor,
        ]);
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        /** @var PeerCounselor $konselor */
        $konselor = Auth::guard('konselor')->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kelas' => ['nullable', 'string', 'max:20'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'current_password' => ['nullable', 'string'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'nama.required' => 'Nama tampilan wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $data = [
            'nama' => trim($validated['nama']),
            'kelas' => $validated['kelas'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
        ];

        if (! empty($validated['new_password'])) {
            if (empty($validated['current_password']) || ! Hash::check($validated['current_password'], $konselor->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
            }
            $data['password'] = $validated['new_password'];
        }

        $konselor->update($data);

        return back()->with('success', 'Profil admin berhasil diperbarui.');
    }
}
