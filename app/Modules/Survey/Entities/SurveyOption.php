<?php

namespace App\Modules\Survey\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyOption extends Model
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
