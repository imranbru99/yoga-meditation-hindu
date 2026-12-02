<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YogaSit extends Model
{
    protected $table = 'yoga_sits';

    protected $fillable = ['practice_name', 'sat_on', 'teacher_name', 'minutes', 'breath_even', 'style', 'note'];

    protected $casts = ['sat_on' => 'date', 'breath_even' => 'boolean'];
}
