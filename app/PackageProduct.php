<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PackageProduct extends Model
{
    protected $fillable = [
        'product_id',
        'name',          // 1KG / 3KG / etc
        'price',
        'sale_price',
        'out_qty',    // how many product units
        'status',
    ];
}
