<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shoe extends Model
{
    protected $fillable = ['name',
            'brand',
            'category',
            'size',
            'color',
            'stock',
           'quantity',
            'price',
            'description',
            ];
    


}
