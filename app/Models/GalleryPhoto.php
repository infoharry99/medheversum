<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryPhoto extends Model
{
    protected $fillable = [
        'title',
        'category',
        'caption',
        'image_path',
        'is_featured',
    ];
}
