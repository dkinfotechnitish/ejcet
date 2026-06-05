<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'section_id',
        'name',
        'duration',
        'eligibility'
    ];

    public function section()
    {
        return $this->belongsTo(CourseSection::class, 'section_id');
    }
}
