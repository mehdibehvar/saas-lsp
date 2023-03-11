<?php

namespace App\Modules\LMS\Product\Entities;

use App\Core\User\Entities\User;
use App\Core\General\Utilities\Lang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class CareerPath extends Model
{
    use EntityHasMetadataTrait;

    public $table = 'lms_career_paths';

    protected $guarded = [];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Career path', 'مسیر شغلی');
	}

    /*Relations*/
    public function careerPaths(): HasMany
    {
        return $this->hasMany(CareerPathProduct::class);
    }

    public function products(): HasManyThrough
    {
        return $this->HasManyThrough(Product::class, CareerPathProduct::class, 'career_path_id', 'id', 'id', 'product_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(BelongsTo::class);
    }

    public function technicalProducts()
    {
        return $this->products->where('tsf', 't');
    }

    public function softSkillProducts()
    {
        return $this->products->where('tsf', 's');
    }

    public function functionalProducts()
    {
        return $this->products->where('tsf', 'f');
    }

    /*Accessors*/
    public function getFunctionalProductsCountAttribute()
    {
        return $this->functionalProducts()->count();
    }

    public function getTechnicalProductsCountAttribute()
    {
        return $this->technicalProducts()->count();
    }

    public function getSoftSkillProductsCountAttribute()
    {
        return $this->softSkillProducts()->count();
    }

    public function getFunctionalProductsCountInPersianAttribute(): string
    {
        return Lang::toPersian($this->getFunctionalProductsCountAttribute());
    }

    public function getTechnicalProductsCountInPersianAttribute(): string
    {
        return Lang::toPersian($this->getTechnicalProductsCountAttribute());
    }

    public function getSoftSkillProductsCountInPersianAttribute(): string
    {
        return Lang::toPersian($this->getSoftSkillProductsCountAttribute());
    }
}
