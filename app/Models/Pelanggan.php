<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggans'; // ⬅️ penting jika tabel bukan plural

    protected $fillable = [
        'nama',
        'alamat',
        'email',
    ];
}
