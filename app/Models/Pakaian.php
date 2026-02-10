<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pakaian extends Model
{
    use HasFactory;

    protected $table = 'pakaians';

    // ⬇️ INI WAJIB
    protected $fillable = [
        'model_pakaian',
        'nama_pakaian',
        'gambar',
        'jumlah_pakaian',
        'durasi_tambahan',
    ];
}
    