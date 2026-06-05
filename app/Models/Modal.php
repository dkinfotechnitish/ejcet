<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modal extends Model
{

    protected $table = 'modals';
    protected $fillable = [
        'modalable_id',
        'modalable_type',
        'title',
        'sub_title',
        'image_url',
        'description',
        'btn_txt',
        'btn_link',
        'is_active'
    ];

    public function modalable()
    {
        return $this->morphTo();
    }
}
