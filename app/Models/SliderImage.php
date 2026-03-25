<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SliderImage extends Model
{
    protected $fillable = [
        'image_path',
        'uploaded_by',
    ];

    protected $casts = [
        'uploaded_by' => 'integer',
    ];
}
