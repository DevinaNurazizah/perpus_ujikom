<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
   protected $fillable = [
   
    'category_id',
    'judul',
    'penulis',
    'penerbit',
    'tahun',
    'stok',
    'gambar',
    'deskripsi'
];

public function kategori()
{
    return $this->belongsTo(Category::class, 'category_id');
}

}
