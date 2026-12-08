<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model feedback anonim dari siswa setelah sesi chat selesai.
 */
class FeedbackSesi extends Model
{
    protected $table = 'feedback_sesis';

    protected $primaryKey = 'id_feedback';

    protected $fillable = [
        'id_sesi',
        'rating',
        'perasaan',
        'komentar',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    public function sesiChat(): BelongsTo
    {
        return $this->belongsTo(SesiChat::class, 'id_sesi', 'id_sesi');
    }
}
