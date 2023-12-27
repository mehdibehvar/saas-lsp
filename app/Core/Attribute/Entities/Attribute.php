<?php

namespace App\Core\Attribute\Entities;

use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Attribute\Enums\AttributeType;
use App\Core\Term\Entities\Term;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attribute extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'core_attributes';
    protected $perPage = 20;
    protected $guarded = [];

    protected $casts = [
        'type' => AttributeType::class,
        'entity' => AttributeEntity::class,
    ];

    public function values(): HasMany
    {
        return $this->hasMany(AttributeValue::class);
    }

    public function categories(): MorphToMany
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables');
    }

    public function value(): HasOne
    {
        return $this->hasOne(AttributeValue::class);
    }
}
