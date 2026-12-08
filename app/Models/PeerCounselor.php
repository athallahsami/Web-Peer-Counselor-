<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model akun Peer Counselor yang menangani sesi konseling siswa.
 */
class PeerCounselor extends Authenticatable
{
    use Notifiable;

    protected $table = 'peer_counselors';

    protected $primaryKey = 'id_konselor';

    protected $fillable = [
        'nama',
        'username',
        'kelas',
        'email',
        'password',
        'no_hp',
        'foto',
        'status_aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function sesiChats(): HasMany
    {
        return $this->hasMany(SesiChat::class, 'id_konselor', 'id_konselor');
    }

    public function templateBalasans(): HasMany
    {
        return $this->hasMany(TemplateBalasan::class, 'id_konselor', 'id_konselor');
    }

    public function rujukans(): HasMany
    {
        return $this->hasMany(Rujukan::class, 'id_konselor', 'id_konselor');
    }

    public function catatanKonselors(): HasMany
    {
        return $this->hasMany(CatatanKonselor::class, 'id_konselor', 'id_konselor');
    }
}
