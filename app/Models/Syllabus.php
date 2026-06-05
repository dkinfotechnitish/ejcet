<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Syllabus extends Model
{
      protected $table = 'syllabus';
    protected $fillable = [
        'heading',
        'sub_heading',
        'title',
        'subtitle',
        'description',
        'status'
    ];
}
