<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseSection extends Model
{
    protected $fillable = [
        'heading',
        'sub_heading',
        'note',
        'title',
        'subtitle',
        'apply_link',
        'status'
    ];

    public function courses()
    {
        return $this->hasMany(Course::class, 'section_id');
    }
}
