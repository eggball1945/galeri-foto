<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Like extends Model
{
    use HasFactory;

    protected $fillable = [
        'photo_id',
        'user_id'
    ];

    // Relasi like milik user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi like milik foto
    public function photo()
    {
        return $this->belongsTo(Photo::class);
    }
}
    