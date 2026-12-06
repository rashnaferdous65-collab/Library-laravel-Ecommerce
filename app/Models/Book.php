<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = [
        'title',
        'auther_name',
        'price',
        'description',
        'quantity',
        'category_id',  // foreign key to categories table
        'book_img',
        'auther_img',
    ];

    /**
     * Define the relationship with Category.
     * Each Book belongs to one Category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
