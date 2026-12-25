<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'bukus';

    protected $fillable = [
        'isbn',
        'judul',
        'penulis',
        'tahun',
        'jumlah_eksemplar',
        'bahasa',
    ];

    public function scopeBerbahasa($query, string $bahasa)
    {
        return $query->where('bahasa', $bahasa);
    }
}