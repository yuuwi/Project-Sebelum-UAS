<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = ['judul', 'penulis', 'isi', 'gambar'];

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset($this->gambar) : null;
    }
}
