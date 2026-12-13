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

    // Gambar bisa berupa data base64 (baru) atau path file lama
    public function getGambarSrcAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }
        if (str_starts_with($this->gambar, 'data:')) {
            return $this->gambar;
        }
        return asset('storage/'.$this->gambar);
    }
}
