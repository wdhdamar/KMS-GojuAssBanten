<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartisiVideo extends Model
{
    protected $table = 'tbl_partisi_video';

    protected $primaryKey = 'id_partisi';

    public $timestamps = false;

    protected $fillable = [
        'id_video',
        'judul_partisi',
        'waktu_mulai',
        'waktu_selesai',
        'deskripsi',
        'urutan',
    ];

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class, 'id_video', 'id_video');
    }
}
