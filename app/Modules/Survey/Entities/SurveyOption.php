<?php

namespace App\Modules\Survey\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SurveyOption extends BaseModel
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'candidates_values' => 'array',

    ];


    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }
}
