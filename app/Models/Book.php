<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'author_id',
        'genre',
        'publication_date',
        'available'
    ];



    protected $casts = [
        'publication_date' => 'date',
        'available' => 'boolean',
    ];


    public function author()
    {
        return $this->belongsTo(Author::class);
    }
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }


    public function isAvailable()
    {
    
        return !$this->is_borrowed;
    }
}


