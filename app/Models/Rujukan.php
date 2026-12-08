<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model rujukan/eskalasi sesi konseling ke Guru BK.
 */
class Rujukan extends Model
{
    protected $table = 'rujukans';

    protected $primaryKey = 'id_rujukan';

    protected $fillable = [
        'id_sesi',
        'id_konselor',
        'kategori_masalah',
        'tingkat_urgensi',
        'alasan_rujukan',
        'persetujuan_siswa',
        'nama_guru_bk',
        'status',
        'catatan_guru_bk',
    ];

    protected function casts(): array
    {
        return [
            'persetujuan_siswa' => 'boolean',
        ];
    }

    public function sesiChat(): BelongsTo
    {
        return $this->belongsTo(SesiChat::class, 'id_sesi', 'id_sesi');
    }

    public function konselor(): BelongsTo
    {
        return $this->belongsTo(PeerCounselor::class, 'id_konselor', 'id_konselor');
    }
}
