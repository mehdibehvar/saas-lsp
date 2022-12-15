<?php

namespace Core\Access\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read string name
 * @property-read string name_fa
 * @property-read Carbon created_at
 * @property-read Carbon updated_at
 * */
class Permission extends Model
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
