<?php

namespace App\Core\SuperType\Entities;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\SuperType\Database\Factories\SuperTypeFactory;

/**
 * @property int $id
 * @property int $creator_id
 * @property string $name_en
 * @property string $name_fa
 * @property string $entity
 * @property string $description
 * @property json $payload
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property User $creator
 */
class SuperType extends Model
{
    use HasFactory;

    protected $table = 'super_types';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    public static function lms()
    {
        return self::where('entity', Product::class)->get();
    }

    public static function newFactory()
    {
        return SuperTypeFactory::new();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function getEntityNameAttribute()
    {
        $map = config('superType.model_map', []);

        return array_search($this->entity, $map);
    }
}
