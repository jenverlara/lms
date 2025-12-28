<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    protected $table = 'books';

    protected $fillable = [
        'book_id',
        'title',
        'author',
        'isbn',
        'category_id',
        'published_year',
        'quantity',
    ];

    public function category()
        {
    return $this->belongsTo(Category::class);
}

}
