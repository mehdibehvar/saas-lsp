<?php

namespace App\Core\Access\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property-read string name
 * @property-read string name_fa
 * @property-read \Illuminate\Support\Carbon created_at
 * @property-read \Illuminate\Support\Carbon updated_at
 * */
class Permission extends BaseModel
{
//SoftDeletes
    use HasFactory;

    public $table = 'user_permissions';
    public $primaryKey = 'name_en';
    public $incrementing = false;

    public function getRouteKeyName()
    {
        return 'name_en';
    }
}
