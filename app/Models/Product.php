<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [

        'title',
        'slug',

        'category',

        'image',
        'short_discription',

        'description',

        'sort_order',

        'status'

    ];
}