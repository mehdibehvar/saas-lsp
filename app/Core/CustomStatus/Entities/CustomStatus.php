<?php

namespace App\Core\CustomStatus\Entities;

use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Models\BaseModel;
use App\Modules\Shop\Entities\Order as ShopOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomStatus extends BaseModel
{
    use HasFactory;

    protected $table = 'core_custom_statuses';
    protected $perPage = 20;
    protected $guarded = [];

    protected $casts = [
        'entity_type' => CustomStatusEntity::class,
        'position' => CustomStatusPosition::class,
    ];

    public function orders()
    {
        return $this->hasMany(ShopOrder::class, 'current_status_id');
    }
}
