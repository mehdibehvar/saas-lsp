<?php

namespace App\Modules\Calendar\Entities;

use App\Modules\Calendar\Enums\OccasionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Occasion extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $table = "calendar_occasions";
    protected $casts = [
        'date' => 'date',
        'type' => OccasionType::class,
    ];
}
