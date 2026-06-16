<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriDokumen extends Model
{
    protected $table = 'tbl_kategori_dokumen';

    protected $primaryKey = 'id_kategori_dokumen';

    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class, 'id_kategori_dokumen', 'id_kategori_dokumen');
    }
}
