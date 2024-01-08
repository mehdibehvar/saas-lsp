<?php

namespace App\Modules\Calendar\Entities;

use App\Modules\Calendar\Enums\OccasionType;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Occasion extends BaseModel
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $table = "calendar_occasions";
    protected $casts = [
        'date' => 'date',
        'type' => OccasionType::class,
    ];
}
