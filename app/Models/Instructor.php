<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    protected $fillable = [
        'image',
        'sosmed',
        'sosmed_urls',
        'name',
        'major',
    ];

    protected $casts = [
        'sosmed' => 'array',
        'sosmed_urls' => 'array',
    ];
}
