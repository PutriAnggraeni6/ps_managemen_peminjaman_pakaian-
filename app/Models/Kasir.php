<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Kasir extends Model
{
    /**
     * Nama tabel (penting jika tidak plural)
     */
    protected $table = 'kasirs';

    /**
     * Kolom yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'nama_kasir',
        'username',
        
    ];



    /**
     * Method sesuai class diagram
     */
    public function verifikasiData()
    {
        return true;
    }

    public function serahTerima()
    {
        return true;
    }

    public function konfirmasiPakaian()
    {
        return true;
    }

    public function cekBarang()
    {
        return true;
    }
}
