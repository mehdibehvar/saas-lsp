<?php

namespace App\Modules\LMS\Product\Entities;

use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class CareerPath extends Model
{
    public $table = 'lms_career_paths';

    protected $guarded = [];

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


    /*Accessors*/
    public function getFunctionalProductsCountAttribute()
    {
        return $this->products->where('tsf', 'f')->count();
    }

    public function getTechnicalProductsCountAttribute()
    {
        return $this->products->where('tsf', 't')->count();
    }

    public function getSoftSkillProductsCountAttribute()
    {
        return $this->products->where('tsf', 's')->count();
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
