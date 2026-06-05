<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class institute extends Model
{
    protected $table = 'participating_institutes';

    protected $fillable = [
        'institute_name',
        'university',
        'state',
        'district',
        'pincode',
        'institute_type',
        'aggradation_type',
       'extra',
        'status'
    ];
}
