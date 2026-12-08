<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model sesi obrolan anonim 1-on-1 antara siswa dan Peer Counselor.
 */
class SesiChat extends Model
{
    protected $table = 'sesi_chats';

    protected $primaryKey = 'id_sesi';

    protected $fillable = [
        'id_konselor',
        'nama_samaran',
        'session_token',
        'tanggal_sesi',
        'durasi_menit',
        'status',
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sesi' => 'date',
            'durasi_menit' => 'integer',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function konselor(): BelongsTo
    {
        return $this->belongsTo(PeerCounselor::class, 'id_konselor', 'id_konselor');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'id_sesi', 'id_sesi');
    }

    public function rujukan(): HasOne
    {
        return $this->hasOne(Rujukan::class, 'id_sesi', 'id_sesi');
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(FeedbackSesi::class, 'id_sesi', 'id_sesi');
    }

    public function catatanKonselors(): HasMany
    {
        return $this->hasMany(CatatanKonselor::class, 'id_sesi', 'id_sesi');
    }
}
