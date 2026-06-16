<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForumDiskusi extends Model
{
    protected $table = 'tbl_forum_diskusi';

    protected $primaryKey = 'id_forum';

    protected $fillable = [
        'id_user',
        'id_kategori_forum',
        'judul_topik',
        'isi_topik',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(UserAccount::class, 'id_user', 'id_user');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriForum::class, 'id_kategori_forum', 'id_kategori_forum');
    }

    public function tanggapanDiskusi(): HasMany
    {
        return $this->hasMany(TanggapanDiskusi::class, 'id_forum', 'id_forum');
    }
}
