<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SchoolLife extends Model
{
    protected $fillable = [
        'profession','industry', 'organization', 'designation', 'location'
    ];
}
