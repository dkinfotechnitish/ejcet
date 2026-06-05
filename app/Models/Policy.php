<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $table = 'policies';
    protected $fillable = [
        'heading',
        'Sub_heading',
        'description',
        'page_name',
        'status'
    ];

}
