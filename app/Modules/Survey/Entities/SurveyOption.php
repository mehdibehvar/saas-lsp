<?php

namespace App\Modules\Survey\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyOption extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }
}
