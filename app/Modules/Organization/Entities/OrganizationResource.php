<?php

namespace App\Modules\Organization\Entities;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property-read int $id
 * @property int $organization_id
 * @property string $entity_type
 * @property int $entity_id
 *
 * @property json $payload
 *
 * @property Carbon $expired_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read MorphTo $entity
 */
class OrganizationResource extends Model
{
    protected $guarded = ['id'];

    public static function typeToPersian($class): string
    {
        return match ($class) {
            User::class => 'کاربر',
            Topic::class => 'تاپیک پشتیبانی',
            Product::class => 'محصول',
        };
    }

    public static function typeName($class): string
    {
        return match ($class) {
            User::class => 'users',
            Topic::class => 'topics',
            Product::class => 'products',
        };
    }

    public static function typeClass($type): string
    {
        return match ($type) {
            'users' => User::class,
            'topics' => Topic::class,
            'products' => Product::class,
        };
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function getPersianTypeAttribute()
    {
        return self::typeToPersian($this->entity_type);
    }
}
