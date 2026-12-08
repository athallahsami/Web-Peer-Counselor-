<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model catatan pribadi dan tindak lanjut konselor untuk suatu sesi.
 */
class CatatanKonselor extends Model
{
    protected $table = 'catatan_konselors';

    protected $primaryKey = 'id_catatan';

    protected $fillable = [
        'id_sesi',
        'id_konselor',
        'isi_catatan',
        'tindak_lanjut',
    ];

    public function sesiChat(): BelongsTo
    {
        return $this->belongsTo(SesiChat::class, 'id_sesi', 'id_sesi');
    }

    public function konselor(): BelongsTo
    {
        return $this->belongsTo(PeerCounselor::class, 'id_konselor', 'id_konselor');
    }
}
