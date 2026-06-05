<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPageSection extends Model
{
    protected $table = 'about_page_sections';

    protected $fillable = [
        'title',
        'description',
        'sub_description',
        'status'
    ];
}
