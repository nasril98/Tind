<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'age',
        'location',
        'like_count',
    ];

    protected $casts = [
        'age' => 'integer',
        'like_count' => 'integer',
    ];

    public function pictures()
    {
        return $this->hasMany(Picture::class)->orderBy('order');
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function likeCount()
    {
        return $this->likes()->count();
    }
}
