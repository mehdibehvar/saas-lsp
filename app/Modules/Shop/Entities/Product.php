<?php

namespace App\Modules\Shop\Entities;

use App\Core\GalleryImage\Entities\GalleryImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Product extends Model
{
    protected $table = 'shop_products';
    protected $guarded = [];
    protected $perPage = 20;

    public function images(): MorphMany
    {
        return $this->morphMany(GalleryImage::class, 'entity');
    }

}
