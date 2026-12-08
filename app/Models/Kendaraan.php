<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    protected $fillable = [
        'nama_kendaraan',
        'jenis',
        'nomor_polisi',
        'harga_sewa',
        'status',
    ];

    public function penyewaans(): HasMany
    {
        return $this->hasMany(Penyewaan::class);
    }
}