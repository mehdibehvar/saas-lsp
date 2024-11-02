<?php

declare(strict_types = 1);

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

namespace App\Core\Term\Entities;

use App\Core\Attribute\Entities\Attribute;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\Term\Database\Factories\TermFactory;
use App\Core\Term\Enums\TermModule;
use App\Models\BaseModel;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Shop\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Term extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use InteractsWithCoreMedia;
    use SoftDeletes;

    protected $table = 'core_terms';

    protected $perPage = 20;

    protected $guarded = [];

    protected $casts = [
        'module' => TermModule::class,
    ];

    public function getModuleName(): string
    {
        return 'term';
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }

    public function childrenNodes(): HasMany
    {
        return $this->children()->with('childrenNodes');
    }

    public function posts(): MorphToMany
    {
        return $this->morphedByMany(Post::class, 'entity', 'termmables');
    }

    public function hooks(): MorphToMany
    {
        return $this->morphedByMany(Hook::class, 'entity', 'termmables');
    }

    public function portfolios(): MorphToMany
    {
        return $this->morphedByMany(Portfolio::class, 'entity', 'termmables');
    }

    public function products(): MorphToMany
    {
        return $this->morphedByMany(Product::class, 'entity', 'termmables');
    }

    public function shopProducts(): HasMany
    {
        return $this->hasMany(ShopProduct::class, 'category_id');
    }

    public function onSaleShopProducts(): HasMany
    {
        return $this->hasMany(ShopProduct::class, 'category_id')
            ->where('status', ProductStatus::OnSale->value)
        ;
    }

    public function onSaleShopProductsWithLimit()
    {
        return $this->onSaleShopProducts()->limit(config('pagination.default_per_page'));
    }

    public function attributes(): MorphToMany
    {
        return $this->morphedByMany(Attribute::class, 'entity', 'termmables');
    }

    // relation for term children
    public function terms(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }

    // relation for term parent
    public function term(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    protected static function newFactory()
    {
        return TermFactory::new();
    }

    protected function thumbnail(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: function () {
                return MediaTransformUtility::handle($this, MediaCollectionEnum::IMAGE, MediaTransformTypeEnum::IMAGE);
            }
        );
    }
}
