<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $table = 'tbl_role';

    protected $primaryKey = 'id_role';

    public $timestamps = false;

    protected $fillable = [
        'nama_role',
        'deskripsi',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(UserAccount::class, 'id_role', 'id_role');
    }
}
