<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class notice extends Model
{
    protected $table = 'notices';
    protected $fillable = [
        'title',
        'heading',
        'content',
        'gif',
        'document',
        'extra',
        'modal_content',
        'btn_txt',
        'btn_link',
        'is_modal',
        'status'
    ];

}
