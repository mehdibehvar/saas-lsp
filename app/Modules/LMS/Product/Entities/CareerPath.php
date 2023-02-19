<?php

namespace App\Modules\LMS\Product\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CareerPath extends Model
{
    public $table = 'lms_career_paths';

    protected $guarded = [];

    public function products(): HasMany
    {
        return $this->hasMany(CareerPathProduct::class);
    }
}
