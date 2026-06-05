<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateProfile extends Model
{

    protected $table = 'candidate_profiles';
    protected $fillable = [
        'title',
        'subtitle',
        'url',
        'emoji',
        'newtitle',
        'newsubtitle',
    ];
}
