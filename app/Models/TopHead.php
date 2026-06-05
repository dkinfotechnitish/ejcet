<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopHead extends Model
{
    protected $table = 'top_heads';
    protected $fillable = [
        'logo',
        'head_btn',
        'hero_images',
        'hero_title',
        'hero_description',
        'head_btn_link',
        'navbar',
        'navbar_order',
        'status'
    ];

    protected $casts = [
        'hero_images' => 'array',
    ];
}
