<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bulletin extends Model
{
     protected $table = 'bulletin';
    protected $fillable = [
        'heading',
        'subheading',
        'title',
        'description',
        'subtitle',
        'status'
    ];
}
