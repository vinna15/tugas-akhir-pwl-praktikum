<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'year',
        'publisher',
        'city',
        'cover',
        'bookshelf_id'
    ];

    // relasi many to one dengan model Bookshelf
    // banyak buku berada di 1 rak
    // belongsTo -> inverse dari hasMany
    public function bookshelf() : BelongsTo
    {
        return $this->belongsTo(Bookshelf::class, 'bookshelf_id', 'id');
    }

    public static function getDataBooks(){
        $books = Book::all();

        $books_filter = [];
        
        $no = 1;
        for ($i=0; $i < $books->count(); $i++){
            $books_filter[$i]['no'] = $no++;
            $books_filter[$i]['title'] = $books[$i]->title;
            $books_filter[$i]['author'] = $books[$i]->author;
            $books_filter[$i]['year'] = $books[$i]->year;
            $books_filter[$i]['publisher'] = $books[$i]->publisher;
        }
        return $books_filter;
    }
}
