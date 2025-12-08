<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class NewsAndEvents extends Model
{
    protected $fillable = [
      'name', 'short_description', 'long_description', 'slug', 'image', 'image2', 'image3', 'sort_order', 'status'
    ];
/*
    protected $casts = [
        'sort_order' => 'int',
        'status' => 'int'
    ];*/
}
