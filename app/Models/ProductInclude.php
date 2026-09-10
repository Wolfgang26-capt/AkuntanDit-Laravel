<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductInclude extends Model
{
    protected $fillable = [
        'product_id',
        'included_product_id',
    ];
}
