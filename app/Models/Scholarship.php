<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
     protected $table = 'scholrships';
    protected $fillable = [
        'heading',
        'sub_heading',
        'title',
        'subtitle',
        'description',
        'rank',
        'benefit_title',
        'benefit_description',
        'amount',
        'status'
    ];
}
