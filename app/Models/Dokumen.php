<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\VerifikasiPengetahuan;

class Dokumen extends Model
{
    protected $table = 'tbl_dokumen';

    protected $primaryKey = 'id_dokumen';

    protected $fillable = [
        'id_user',
        'id_kategori_dokumen',
        'judul_dokumen',
        'deskripsi',
        'file_dokumen',
        'tipe_file',
        'ukuran_file',
        'status_verifikasi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(UserAccount::class, 'id_user', 'id_user');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriDokumen::class, 'id_kategori_dokumen', 'id_kategori_dokumen');
    }

    public function kategoriDokumen(): BelongsTo
    {
        return $this->belongsTo(KategoriDokumen::class, 'id_kategori_dokumen', 'id_kategori_dokumen');
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(VerifikasiPengetahuan::class, 'id_dokumen', 'id_dokumen');
    }
}
