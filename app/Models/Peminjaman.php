<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'nama_peminjam','book_id','tanggal_pinjam','tanggal_kembali'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
