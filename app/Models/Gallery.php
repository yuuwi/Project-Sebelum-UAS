<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['judul', 'keterangan', 'gambar'];

    public function getGambarUrlAttribute(): string
    {
        return asset($this->gambar);
    }
}
