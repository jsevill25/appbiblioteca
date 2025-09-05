<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'description',
        'isbn',
        'category',
        'pdf_path',
        'cover_path',
        'views',
        'times_read'
    ];

    protected $casts = [
        'times_read' => 'integer',
        'times_searched' => 'integer',
    ];

    public function readingHistories()
    {
        return $this->hasMany(ReadingHistory::class);
    }

    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    // Usuarios que guardaron este libro
    public function users()
    {
        return $this->belongsToMany(\App\Models\User::class, 'my_books')->withTimestamps();
    }
}
