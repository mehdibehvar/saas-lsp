<?php

declare(strict_types=1);

namespace App\Core\Attribute\Entities;

use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Attribute\Enums\AttributeType;
use App\Core\Term\Entities\HasTerm;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property AttributeEntity $entity
 * @property string $name_fa
 * @property string $name_en
 * @property AttributeType $type
 * @property bool $is_filterable
 * @property bool $is_active
 * @property string $icon
 * @property bool $is_important
 * @property string $template
 * @property bool $is_effective_in_price
 * @property int $sort_order
 *
 * */
class Attribute extends BaseModel
{
    use SoftDeletes;
    use HasFactory;
    use HasTerm;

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

    public function value(): HasOne
    {
        return $this->hasOne(AttributeValue::class);
    }
}
