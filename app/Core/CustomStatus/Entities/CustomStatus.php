<?php

namespace App\Core\CustomStatus\Entities;

use App\Core\Attachment\Entities\Attachment;
use App\Core\CustomStatus\Enums\CustomStatusEntity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomStatus extends Model
{
    use HasFactory;

    protected $table = 'core_custom_statuses';
    protected $perPage = 20;
    protected $guarded = [];

    protected $casts = [
      'entity_type'=> CustomStatusEntity::class,
    ];
}
