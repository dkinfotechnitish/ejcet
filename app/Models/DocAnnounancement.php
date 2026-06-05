<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocAnnounancement extends Model
{
     protected $table = 'doc_announcements';
    protected $fillable = [
        'title',
        'url',
        'gif',
        'syllabus_docs',
        'info_bulltin_docs',
        'status'
    ];
}
