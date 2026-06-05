<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{

 protected $table = 'contacts';

    protected $fillable = [
        'heading',
        'sub_heading',
        'title',
        'description',
        'extra',
        'follw',
        'status',
    ];

}
