<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\VerifikasiPengetahuan;

class TanggapanDiskusi extends Model
{
    protected $table = 'tbl_tanggapan_diskusi';

    protected $primaryKey = 'id_tanggapan';

    protected $fillable = [
        'id_forum',
        'id_user',
        'isi_tanggapan',
        'status_verifikasi',
    ];

    public function forum(): BelongsTo
    {
        return $this->belongsTo(ForumDiskusi::class, 'id_forum', 'id_forum');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(UserAccount::class, 'id_user', 'id_user');
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(VerifikasiPengetahuan::class, 'id_tanggapan', 'id_tanggapan');
    }
}
