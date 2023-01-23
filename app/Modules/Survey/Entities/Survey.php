<?php

namespace App\Modules\Survey\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Survey extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function items(): HasMany
    {
        return $this->hasMany(SurveyItem::class);
    }

    public function answersheets(): HasMany
    {
        return $this->hasMany(SurveyAnswersheet::class);
    }
}
