<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penitipan extends Model
{
    protected $table = 'trans_titip';

    protected $primaryKey = 'id_titip';

    protected $fillable = [
        'id_kendaraan',
        'tgl_titip',
        'harga_sewa',
        'tgl_berakhir',
    ];

    protected $casts = [
        'harga_sewa' => 'decimal:2',
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan', 'id_kendaraan');
    }

    public function penyewaans()
    {
        return $this->hasMany(Penyewaan::class, 'id_titip', 'id_titip');
    }

    public function scopeAktif($query)
    {
        return $query->whereNull('tgl_berakhir');
    }
}
