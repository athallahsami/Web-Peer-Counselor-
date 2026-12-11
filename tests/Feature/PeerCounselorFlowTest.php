<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\PeerCounselor;
use App\Models\Rujukan;
use App\Models\SesiChat;
use App\Models\TemplateBalasan;
use Database\Seeders\PeerCounselorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PeerCounselorFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_start_anonymous_session_chat_finish_and_submit_feedback(): void
    {
        $this->seed(PeerCounselorSeeder::class);

        $this->get('/')->assertOk()->assertSee('Mulai dengan nama samaran');

        $startResponse = $this->post(route('sesi.start'), [
            'nama_samaran' => 'Awan Biru',
        ]);
        $startResponse->assertRedirect(route('sesi.room'));

        $sesi = SesiChat::first();
        $this->assertNotNull($sesi);
        $this->assertSame('Awan Biru', $sesi->nama_samaran);
        $this->assertSame('menunggu', $sesi->status);
        $this->assertNull($sesi->started_at);

        $this->get(route('sesi.room'))
            ->assertOk()
            ->assertSee('Awan Biru')
            ->assertSee('--:--')
            ->assertSee('Menunggu persetujuan konselor');

        // Konselor menyetujui (claim) sesi, barulah status aktif dan timer mulai berjalan.
        $admin = PeerCounselor::firstOrFail();
        $this->actingAs($admin, 'konselor')
            ->post(route('konselor.sesi.claim', $sesi->id_sesi))
            ->assertRedirect();

        $this->assertSame('aktif', $sesi->fresh()->status);
        $this->assertNotNull($sesi->fresh()->started_at);

        $msgResponse = $this->postJson(route('sesi.send'), [
            'isi' => 'Aku capek banget sama tugas.',
        ]);
        $msgResponse->assertOk()->assertJsonPath('message.isi', 'Aku capek banget sama tugas.');

        $finishResponse = $this->post(route('sesi.finish'));
        $finishResponse->assertRedirect(route('sesi.feedback'));

        $this->assertSame('selesai', $sesi->fresh()->status);

        $this->get(route('sesi.feedback'))->assertOk();

        $feedbackResponse = $this->post(route('sesi.feedback.store'), [
            'rating' => 5,
            'perasaan' => 'Merasa lega',
            'komentar' => 'Terima kasih sudah mendengarkan.',
        ]);
        $feedbackResponse->assertRedirect(route('home'));

        $this->assertDatabaseHas('feedback_sesis', [
            'id_sesi' => $sesi->id_sesi,
            'rating' => 5,
            'perasaan' => 'Merasa lega',
        ]);
    }

    public function test_student_quick_exit_clears_token_and_redirects_externally(): void
    {
        $this->seed(PeerCounselorSeeder::class);

        $this->post(route('sesi.start'), ['nama_samaran' => 'Senja']);

        $response = $this->post(route('sesi.quick_exit'));
        $response->assertRedirect('https://www.google.com');
        $this->assertFalse(session()->has('peer_counselor_token'));
    }

    public function test_private_chat_media_is_protected_from_outsiders(): void
    {
        Storage::fake('local');
        $this->seed(PeerCounselorSeeder::class);

        $this->post(route('sesi.start'), ['nama_samaran' => 'Bintang Kecil']);

        $file = UploadedFile::fake()->image('screenshot.png', 200, 200);
        $res = $this->post(route('sesi.send'), [
            'isi' => 'Ini screenshot-nya kak',
            'gambar' => $file,
        ]);
        $res->assertOk();

        $message = ChatMessage::where('tipe_pengirim', 'siswa')->firstOrFail();
        $this->assertNotNull($message->media_url);

        // Pemilik sesi bisa akses media.
        $this->get(route('chat.media', $message->id_message))->assertOk();

        // Tamu tanpa token sesi tidak bisa akses media.
        $this->flushSession();
        $this->withCookie('peer_counselor_token', '');
        $this->get(route('chat.media', $message->id_message))->assertForbidden();

        // Admin konselor yang login bisa akses media.
        $admin = PeerCounselor::firstOrFail();
        $this->actingAs($admin, 'konselor')
            ->get(route('chat.media', $message->id_message))
            ->assertOk();
    }

    public function test_only_registered_admin_can_login_and_hides_student_nav(): void
    {
        $this->seed(PeerCounselorSeeder::class);

        $this->post(route('konselor.login.submit'), [
            'identity' => 'bukan_admin@sekolah.sch.id',
            'password' => 'PeerAdmin#2026!',
        ])->assertSessionHasErrors('identity');

        $this->post(route('konselor.login.submit'), [
            'identity' => 'admin_pc',
            'password' => 'salah_password',
        ])->assertSessionHasErrors('identity');

        $loginRes = $this->post(route('konselor.login.submit'), [
            'identity' => 'admin_pc',
            'password' => 'PeerAdmin#2026!',
        ]);
        $loginRes->assertRedirect(route('konselor.dashboard'));

        $this->get(route('konselor.dashboard'))
            ->assertOk()
            ->assertSee('Rujukan BK')
            ->assertSee('Quick Replies')
            ->assertDontSee('Private Room');
    }

    public function test_admin_management_features_work_end_to_end(): void
    {
        $this->seed(PeerCounselorSeeder::class);
        $admin = PeerCounselor::firstOrFail();

        $sesi = SesiChat::create([
            'id_konselor' => $admin->id_konselor,
            'nama_samaran' => 'Pelangi',
            'session_token' => hash('sha256', 'dummy-token'),
            'tanggal_sesi' => now()->toDateString(),
            'durasi_menit' => 30,
            'status' => 'aktif',
            'started_at' => now(),
        ]);

        $this->actingAs($admin, 'konselor');

        // Kirim balasan & perpanjang timer
        $this->postJson(route('konselor.sesi.send', $sesi->id_sesi), [
            'isi' => 'Halo Pelangi, aku siap mendengarkan.',
        ])->assertOk();

        $this->post(route('konselor.sesi.extend', $sesi->id_sesi))->assertRedirect();
        $this->assertSame(40, $sesi->fresh()->durasi_menit);

        // Quick Replies CRUD
        $this->post(route('konselor.quick_replies.store'), [
            'judul' => 'Penutup',
            'kategori' => 'penutup',
            'isi_template' => 'Jaga diri baik-baik ya!',
        ])->assertRedirect();

        $tpl = TemplateBalasan::where('judul', 'Penutup')->firstOrFail();
        $this->put(route('konselor.quick_replies.update', $tpl->id_template), [
            'judul' => 'Penutup Hangat',
            'kategori' => 'penutup',
            'isi_template' => 'Terima kasih sudah kuat hari ini!',
        ])->assertRedirect();
        $this->assertDatabaseHas('template_balasans', ['judul' => 'Penutup Hangat']);

        // Catatan Konselor
        $this->post(route('konselor.catatan.store', $sesi->id_sesi), [
            'isi_catatan' => 'Siswa mengalami tekanan tugas sekolah.',
            'tindak_lanjut' => 'pantau_lagi',
        ])->assertRedirect();
        $this->assertDatabaseHas('catatan_konselors', ['id_sesi' => $sesi->id_sesi]);

        // Rujukan ke Guru BK & update status
        $this->post(route('konselor.rujukan.store', $sesi->id_sesi), [
            'tingkat_urgensi' => 'sedang',
            'kategori_masalah' => 'Akademik',
            'alasan_rujukan' => 'Butuh pendampingan manajemen stres.',
            'persetujuan_siswa' => '1',
        ])->assertRedirect(route('konselor.riwayat'));

        $rujukan = Rujukan::where('id_sesi', $sesi->id_sesi)->firstOrFail();
        $this->get(route('konselor.rujukan_list'))->assertOk()->assertSee('Pelangi');
        $this->patch(route('konselor.rujukan_list.update', $rujukan->id_rujukan), [
            'status' => 'diproses',
            'catatan_guru_bk' => 'Dijadwalkan konseling lanjutan.',
        ])->assertRedirect();
        $this->assertSame('diproses', $rujukan->fresh()->status);

        // Halaman rekap feedback, laporan bulanan, & update profil
        $this->get(route('konselor.feedback_list'))->assertOk();
        $this->get(route('konselor.laporan'))->assertOk()->assertSee('Laporan Layanan Peer Counselor');
        $this->put(route('konselor.profil.update'), [
            'nama' => 'Kak Nadia',
            'kelas' => 'Admin BK',
            'no_hp' => '081234567890',
        ])->assertRedirect();
        $this->assertSame('Kak Nadia', $admin->fresh()->nama);
    }
}
