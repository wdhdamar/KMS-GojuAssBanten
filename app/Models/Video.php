<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\VerifikasiPengetahuan;

class Video extends Model
{
    protected $table = 'tbl_video';

    protected $primaryKey = 'id_video';

    protected $fillable = [
        'id_user',
        'id_kategori_video',
        'judul_video',
        'deskripsi',
        'file_video',
        'tautan_video',
        'tipe_video',
        'status_verifikasi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(UserAccount::class, 'id_user', 'id_user');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriVideo::class, 'id_kategori_video', 'id_kategori_video');
    }

    public function kategoriVideo(): BelongsTo
    {
        return $this->belongsTo(KategoriVideo::class, 'id_kategori_video', 'id_kategori_video');
    }

    public function partisiVideo(): HasMany
    {
        return $this->hasMany(PartisiVideo::class, 'id_video', 'id_video')
            ->orderBy('urutan')
            ->orderBy('waktu_mulai');
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(VerifikasiPengetahuan::class, 'id_video', 'id_video');
    }
}
