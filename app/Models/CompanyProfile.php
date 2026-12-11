<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'nama_usaha', 'tagline', 'deskripsi', 'visi', 'misi',
        'alamat', 'telepon', 'email', 'jam_operasional',
    ];
}
