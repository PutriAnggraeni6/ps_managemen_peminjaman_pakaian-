<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    protected $fillable = [
        'pakaian_id',
        'nama_penyewa',
        'tanggal_mulai',
        'durasi_sewa',
        'tanggal_selesai',
        'total_hari',
    ];

    public function pakaian()
    {
        return $this->belongsTo(Pakaian::class);
    }
}

