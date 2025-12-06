<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable = [
        'judul',
        'category_id',
        'penulis',
        'penerbit',
        'stok',
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function loans(){
        return $this->hasMany(Loan::class);
    }
}
