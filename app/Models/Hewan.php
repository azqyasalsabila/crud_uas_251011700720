<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    protected $table = 'hewans';
    protected $primaryKey = 'id_hewan';

    protected $fillable = [
        'gambar', 'nama_hewan', 'jenis', 'usia', 'pemilik', 'ras_spesies',
    ];
}
