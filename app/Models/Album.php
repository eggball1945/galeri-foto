<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description'
    ];

    // Relasi album dimiliki oleh user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi album memiliki banyak foto
    public function photos()
    {
        return $this->hasMany(Photo::class);
    }
}
