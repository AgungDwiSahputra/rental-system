<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    protected $table = 'trans_sewa';

    protected $primaryKey = 'id_sewa';

    protected $fillable = [
        'id_titip',
        'tgl_awal',
        'tgl_berakhir',
    ];

    public function penitipan()
    {
        return $this->belongsTo(Penitipan::class, 'id_titip', 'id_titip');
    }

    public function scopeAktif($query)
    {
        $today = Carbon::today()->toDateString();

        return $query->where('tgl_awal', '<=', $today)
            ->where('tgl_berakhir', '>=', $today);
    }
}
