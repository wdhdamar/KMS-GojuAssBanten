<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriVideo extends Model
{
    protected $table = 'tbl_kategori_video';

    protected $primaryKey = 'id_kategori_video';

    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class, 'id_kategori_video', 'id_kategori_video');
    }
}
