<?php

namespace Modules\LMS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LMS\Enums\ProductType;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $casts = [
        'type' => ProductType::class,
    ];

    public function scopeCourses($query)
    {
        return $query->whereIn('type', [ProductType::ExpertCourse, ProductType::MiniCourse, ProductType::Webinar, ProductType::Channel]);
    }
}
