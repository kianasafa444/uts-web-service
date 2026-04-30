<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'judul','penulis','stok','tahun','cover'
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
