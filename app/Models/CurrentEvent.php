<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrentEvent extends Model
{
    protected $table = 'current-events';
    protected $fillable = [
        'heading',
        'title',
        'gif',
        'document',
        'content',
        'extra',
        'modal_content',
        'btn_txt',
        'btn_link',
        'is_modal',
        'status'
    ];

}
