<?php

namespace App\Modules\Shop\Entities;

use App\Core\Attribute\Entities\Attribute;
use App\Core\Attribute\Entities\AttributeValue;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\Term\Entities\Term;
use App\Modules\Organization\Entities\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Variant extends Model
{
    use SoftDeletes;

    protected $table = 'shop_product_variants';
    protected $guarded = ['id'];
    protected $perPage = 20;

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class, 'attribute_id', 'id');
    }

    public function value()
    {
        return $this->belongsTo(AttributeValue::class, 'attribute_value_id', 'id');
    }
}
