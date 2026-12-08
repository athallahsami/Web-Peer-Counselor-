<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model pesan teks atau gambar di dalam satu sesi chat.
 */
class ChatMessage extends Model
{
    protected $table = 'chat_messages';

    protected $primaryKey = 'id_message';

    protected $fillable = [
        'id_sesi',
        'tipe_pengirim',
        'id_pengirim',
        'isi',
        'media_url',
        'tipe_pesan',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function sesiChat(): BelongsTo
    {
        return $this->belongsTo(SesiChat::class, 'id_sesi', 'id_sesi');
    }
}
