<?php

namespace App\Modules\Survey\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class SurveyOption extends Model
{
    use HasFactory;
    use EntityHasMetadataTrait;

    protected $guarded = ['id'];

    protected $casts = [
        'candidates_values' => 'array',

    ];


    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Survey option', 'گزینه ارزیابی');
	}

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }
}
