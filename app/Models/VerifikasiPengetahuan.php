<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiPengetahuan extends Model
{
    protected $table = 'tbl_verifikasi_pengetahuan';

    protected $primaryKey = 'id_verifikasi';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_dokumen',
        'id_video',
        'id_tanggapan',
        'tanggal_verifikasi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_verifikasi' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(UserAccount::class, 'id_user', 'id_user');
    }

    public function dokumen(): BelongsTo
    {
        return $this->belongsTo(Dokumen::class, 'id_dokumen', 'id_dokumen');
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class, 'id_video', 'id_video');
    }

    public function tanggapanDiskusi(): BelongsTo
    {
        return $this->belongsTo(TanggapanDiskusi::class, 'id_tanggapan', 'id_tanggapan');
    }
}
