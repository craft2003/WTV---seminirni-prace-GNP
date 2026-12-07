<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Champion extends Model
{
    protected $fillable = [
        'name', 'gender', 'positions', 'species', 'resource',
        'range_type', 'regions', 'release_year', 'image_path',
    ];
}
