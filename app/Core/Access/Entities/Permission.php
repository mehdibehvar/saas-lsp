<?php

namespace App\Core\Access\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

/**
 * @property-read string name
 * @property-read string name_fa
 * @property-read \Illuminate\Support\Carbon created_at
 * @property-read \Illuminate\Support\Carbon updated_at
 * */
class Permission extends Model
{
//SoftDeletes
    use HasFactory;
    use EntityHasMetadataTrait;

    public $table = 'user_permissions';
    public $primaryKey = 'name_en';
    public $incrementing = false;

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Permission', 'سطح دسترسی');
	}

    public function getRouteKeyName()
    {
        return 'name_en';
    }
}
