<?php

namespace Core\Access\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property-read string name
 * @property-read string name_fa
 * @property-read Carbon created_at
 * @property-read Carbon updated_at
 * */
class Permission extends Model
{
    use HasFactory;

    public $table = 'user_permissions';
    public $primaryKey = 'name';
    public $incrementing = false;

}
