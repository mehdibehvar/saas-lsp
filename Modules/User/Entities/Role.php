<?php

namespace Modules\User\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property-read string name
 * @property-read string name_fa
 * @property-read array permissions
 * @property-read Carbon created_at
 * @property-read Carbon updated_at
 * */
class Role extends Model
{
    use HasFactory;

    public $table = 'user_roles';

    protected static function newFactory()
    {

    }

    public function getPermissionsAttribute(): array
    {
        return json_decode($this->attributes['permissions'] ?? '', true) ?? [];
    }
}
