<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Shop\Entities;

use App\Core\Attribute\Entities\Attribute;
use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaDefaultsEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\Term\Entities\Term;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use App\Modules\Organization\Entities\Organization;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\Shop\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Product extends BaseModel implements HasCoreMedia
{
    use SoftDeletes, InteractsWithCoreMedia, AppendsAttributesToArray;

    protected $table = 'shop_products';

    protected $guarded = ['id'];

    protected $perPage = 20;

    public function getAppendToArray(): array
    {
        return [
            'main_image',
        ];
    }

    public function scopeOnSale($query)
    {
        return $query->where('status', ProductStatus::OnSale->value);
    }

    public function getMainImageAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::IMAGE, MediaTransformTypeEnum::IMAGE);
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
            'value_id', 'template',
        ])->wherePivot('template', AttributeTemplate::Attribute->value);
    }

    public function additives()
    {
        return $this->morphToMany(Attribute::class, 'entity', 'core_entity_attribute_values')
            ->withPivot('template', 'value_id')
            ->wherePivot('template', AttributeTemplate::Additive->value);
    }

    public function variants()
    {
        return $this->hasMany(Variant::class);
    }

    public function cartItems()
    {
        return $this->morphMany(CartItem::class, 'entity');
    }

    public function cartItemsPaid()
    {
        return $this->morphMany(CartItem::class, 'entity')->whereHas('cart', static function ($query) {
            return $query->where('status', CartStatus::PAID);
        });
    }

    public function recommendedProducts()
    {
        return $this->belongsToMany(Product::class, 'shop_recommended_products', 'product_id', 'recommend_product_id');
    }

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false)
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query
            ->where(static function (Builder $query) use ($searchKey, $inClient): void {
                $query
                    ->when(!$inClient, static function (Builder $query) use ($searchKey): void {
                        $query->orWhere('id', '=', $searchKey);
                    })
                    ->orWhere('title_fa', 'LIKE', "%{$searchKey}%")
                    ->orWhere('title_en', 'LIKE', "%{$searchKey}%")
                    ->orWhere('short_description', 'LIKE', "%{$searchKey}%")
                    ->orWhere('long_description', 'LIKE', "%{$searchKey}%");
            });
    }

    public function getMediaDefaultReplacements(): array
    {
        return [
            MediaCollectionEnum::IMAGE->value => MediaDefaultsEnum::SHOP_PRODUCT->value,
        ];
    }

//    public function getModuleName(): string
//    {
//        return 'shop';
//    }
}
