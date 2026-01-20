<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    //add property to Book entity
    protected $fillable = [
        'title',
        'director',
        'published_date',
        'isan',
        'description',
        'cover_image',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}