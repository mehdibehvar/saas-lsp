<?php

namespace App\Core\Term\Entities;

use App\Core\Attribute\Entities\Attribute;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Utilities\TermUtility;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Portfolio\Entities\Portfolio;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Shop\Enums\ProductStatus;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Core\Term\Database\Factories\TermFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Term extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'core_terms';
    protected $perPage = 20;
    protected $guarded = [];
    protected $casts = [
        'module' => TermModule::class,
    ];

    protected static function newFactory()
    {
        return TermFactory::new();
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
            ->where('status', ProductStatus::OnSale->value);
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
        return $this->hasMany(Term::class, 'parent_id', 'id');
    }

    // relation for term parent
    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class, 'parent_id', 'id');
    }
}
