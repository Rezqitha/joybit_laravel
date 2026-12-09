<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Toko extends Model
{
    protected $table = 'toko';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'nama_toko',
        'alamat_toko',
        'no_telepon',
        'deskripsi',
    ];

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'toko_id');
    }
}
