<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentRequest extends Model
{
    protected $fillable = [
        'parent_name',
        'child_age',
        'phone',
        'program',
    ];
}
