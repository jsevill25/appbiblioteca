<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Profile;
use App\Models\Book;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function readingHistories()
    {
        return $this->hasMany(ReadingHistory::class);
    }

    // Relación 1:1 con profile
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }
    
    // Relación many-to-many para "Mis libros"
    public function books()
    {
        return $this->belongsToMany(Book::class, 'my_books')->withTimestamps();
    }

    // Nueva relación: libros que el usuario ha visto
    public function viewedBooks()
    {
        return $this->belongsToMany(Book::class, 'viewed_books')->withTimestamps();
    }

    /**
     * Accesor para avatar.
     * Devuelve users.avatar si existe (por compatibilidad) o el avatar de profile.
     */
    public function getAvatarAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }

        // Evitar warnings accediendo directamente a relations array.
        // Si la relación ya está cargada, usarla; si no, cargarla de forma segura.
        if ($this->relationLoaded('profile')) {
            $profile = $this->getRelation('profile');
        } else {
            $profile = $this->profile()->first();
        }

        return $profile ? ($profile->avatar ?? null) : null;
    }
}
