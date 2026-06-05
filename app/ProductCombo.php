<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductCombo extends Model
{
    protected $fillable = [
        'parent_id',
        'product_id',
        'sale_price',
        'discount_price',
        'out_qty',
    ];

    /**
     * Combo Owner Product (Parent)
     */
    public function parentProduct()
    {
        return $this->belongsTo(Product::class, 'parent_id');
    }

    /**
     * Combo Child Product (Included item)
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}