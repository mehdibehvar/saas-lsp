<?php

namespace App\Modules\Shop\Entities;

use App\Core\Attribute\Entities\Attribute;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\Term\Entities\Term;
use App\Modules\Organization\Entities\Organization;
use App\Modules\Shop\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Product extends Model
{
    protected $table = 'shop_products';
    protected $guarded = ['id'];
    protected $perPage = 20;
    protected $casts = [
        'recommended_products' => 'array'
    ];
    protected $appends = [
        'main_image',
    ];

    public function scopeOnSale($query)
    {
        return $query->where('status', ProductStatus::OnSale->value);
    }

    public function galleryImages()
    {
        return $this->morphMany(GalleryImage::class, 'entity');
    }

    public function images()
    {
        return $this->morphMany(GalleryImage::class, 'entity');
    }

    public function getMainImageAttribute()
    {
        return $this->images()->where('is_main', true)->first();
    }

    public function otherImages()
    {
        return $this->images()->where('is_main', false);
    }

    public function category()
    {
        return $this->belongsTo(Term::class, 'category_id');
    }

    public function brand()
    {
        return $this->belongsTo(Organization::class, 'brand_id');
    }

    public function attributes()
    {
        return $this->morphToMany(Attribute::class, 'entity', 'core_entity_attribute_values')->withPivot([
            'value_id',
        ]);
    }

    public function variants()
    {
        return $this->hasMany(Variant::class);
    }

}
