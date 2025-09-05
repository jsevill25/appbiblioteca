<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadingHistory extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'last_page_read',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'last_page_read' => 'integer',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
