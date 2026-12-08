<?php

namespace Database\Seeders;

use App\Models\PeerCounselor;
use App\Models\TemplateBalasan;
use Illuminate\Database\Seeder;

/**
 * Mengisi 1 akun admin/konselor khusus dan template Quick Replies awal.
 */
class PeerCounselorSeeder extends Seeder
{
    public const ADMIN_EMAIL = 'admin.counselor@sekolah.sch.id';

    public const ADMIN_USERNAME = 'admin_pc';

    public function run(): void
    {
        // Pastikan hanya ada 1 akun admin khusus yang terdaftar.
        PeerCounselor::where('email', '!=', self::ADMIN_EMAIL)->delete();

        PeerCounselor::updateOrCreate(
            ['email' => self::ADMIN_EMAIL],
            [
                'nama' => 'Admin Peer Counselor',
                'username' => self::ADMIN_USERNAME,
                'kelas' => 'Admin BK',
                'password' => 'PeerAdmin#2026!',
                'no_hp' => '081234567890',
                'status_aktif' => 'online',
            ]
        );

        $quickReplies = [
            [
                'judul' => 'Sapaan hangat',
                'isi_template' => 'Halo, terima kasih sudah mau cerita. Aku di sini mendengarkan.',
                'kategori' => 'pembuka',
            ],
            [
                'judul' => 'Validasi perasaan',
                'isi_template' => 'Perasaanmu wajar dan valid. Pelan-pelan saja ya ceritanya.',
                'kategori' => 'empati',
            ],
            [
                'judul' => 'Gali lebih dalam',
                'isi_template' => 'Boleh ceritakan lebih lanjut bagian mana yang paling membuatmu berat?',
                'kategori' => 'eksplorasi',
            ],
            [
                'judul' => 'Tawarkan Guru BK',
                'isi_template' => 'Kalau kamu merasa butuh pendampingan lebih lanjut, aku bisa bantu hubungkan ke Guru BK.',
                'kategori' => 'rujukan',
            ],
        ];

        foreach ($quickReplies as $reply) {
            TemplateBalasan::updateOrCreate(
                ['id_konselor' => null, 'judul' => $reply['judul']],
                [
                    'isi_template' => $reply['isi_template'],
                    'kategori' => $reply['kategori'],
                ]
            );
        }
    }
}
