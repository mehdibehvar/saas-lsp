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
use Illuminate\Database\Eloquent\SoftDeletes;

class CareerPath extends Model
{
    use SoftDeletes;

    public $table = 'lms_career_paths';

    protected $casts = [
        'notes' => 'array',
        'meta' => 'array',
    ];

    protected $guarded = [];

    /*Relations*/
    public function careerPathItems(): HasMany
    {
        return $this->hasMany(CareerPathItem::class);
    }

    public function products(): HasManyThrough
    {
        return $this->HasManyThrough(Product::class, CareerPathItem::class, 'career_path_id', 'id', 'id', 'product_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

/*    public function technicalProducts()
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
    }*/

    /*Accessors*/
    /*public function getFunctionalProductsCountAttribute()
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
    }*/
}
