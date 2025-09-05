<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyBook extends Model
{
    protected $table = 'my_books';
    protected $fillable = ['user_id', 'book_id'];
}
