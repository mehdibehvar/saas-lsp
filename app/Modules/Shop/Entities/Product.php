<?php

namespace App\Modules\Shop\Entities;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'shop_products';
    protected $guarded = [];
    protected $perPage = 20;

}
