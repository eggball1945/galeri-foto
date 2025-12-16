<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'album_id',
        'title',
        'description',
        'image'
    ];

    // Relasi foto dimiliki oleh user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi foto milik album
    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    // Relasi foto memiliki banyak komentar
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relasi foto memiliki banyak likes
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}
