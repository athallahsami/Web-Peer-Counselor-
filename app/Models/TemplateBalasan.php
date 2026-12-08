<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model template balasan cepat (Quick Replies) untuk Peer Counselor.
 */
class TemplateBalasan extends Model
{
    protected $table = 'template_balasans';

    protected $primaryKey = 'id_template';

    protected $fillable = [
        'id_konselor',
        'judul',
        'isi_template',
        'kategori',
    ];

    public function konselor(): BelongsTo
    {
        return $this->belongsTo(PeerCounselor::class, 'id_konselor', 'id_konselor');
    }
}
