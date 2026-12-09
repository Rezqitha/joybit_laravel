<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_pembeli',
        'no_telepon',
        'alamat_pengiriman',
        'metode_pembayaran',
        'total_harga',
        'biaya_pengiriman',
        'status',
        'tanggal',
    ];

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }
}
