<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriForum extends Model
{
    protected $table = 'tbl_kategori_forum';

    protected $primaryKey = 'id_kategori_forum';

    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function forumDiskusis(): HasMany
    {
        return $this->hasMany(ForumDiskusi::class, 'id_kategori_forum', 'id_kategori_forum');
    }
}
