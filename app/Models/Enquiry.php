<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
   protected $table = 'enquirys';

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'subject',
        'message',
        'others',
        'status'
    ];


}
