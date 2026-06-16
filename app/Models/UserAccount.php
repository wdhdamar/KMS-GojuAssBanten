<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserAccount extends Model
{
    protected $table = 'tbl_user';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'id_role',
        'nama',
        'email',
        'password',
        'no_hp',
        'alamat',
        'status_akun',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class, 'id_user', 'id_user');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class, 'id_user', 'id_user');
    }

    public function forumDiskusis(): HasMany
    {
        return $this->hasMany(ForumDiskusi::class, 'id_user', 'id_user');
    }

    public function tanggapanDiskusis(): HasMany
    {
        return $this->hasMany(TanggapanDiskusi::class, 'id_user', 'id_user');
    }

    public function verifikasiPengetahuans(): HasMany
    {
        return $this->hasMany(VerifikasiPengetahuan::class, 'id_user', 'id_user');
    }
}
