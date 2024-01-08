<?php

namespace App\Core\CustomStatus\Entities;

use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomStatus extends BaseModel
{
    use HasFactory;

    protected $table = 'core_custom_statuses';
    protected $perPage = 20;
    protected $guarded = [];

    protected $casts = [
      'entity_type'=> CustomStatusEntity::class,
    ];
}
