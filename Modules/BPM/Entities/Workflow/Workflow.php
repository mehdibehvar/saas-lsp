<?php

namespace Modules\BPM\Entities\Workflow;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property-read string $name_en
 * @property-read string $name_fa
 * @property-read Properties[] $properties
 * @property-read AllowedRoles[] $allowed_roles
 * @property-read int $created_by
 * @property-read Carbon $created_at
 * @property-read Carbon $updated_at
 * */
class Workflow extends Model
{
    use HasFactory;

    public $table = 'bpm_workflows';

    protected static function newFactory()
    {

    }

    public function states(): HasMany
    {
        return $this->hasMany(WorkflowState::class);
    }

    public static function sale()
    {
        return self::find(1);
    }

    /*Accessors*/
    public function getPropertiesAttribute(): ?Properties
    {
        $propertiesAsArray = json_decode($this->attributes['properties'] ?? '', true);

        return new Properties($propertiesAsArray);
    }

    public function getIsSaleAttribute(): bool
    {
        return json_decode($this->attributes['properties'] ?? '', true)['is_sale'] ?? false;
    }
}
