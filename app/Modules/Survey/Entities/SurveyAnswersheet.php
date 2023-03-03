<?php

namespace App\Modules\Survey\Entities;

use App\Core\General\Utilities\DateTime;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyAnswersheet extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $casts = [
        'answers' => 'array',
        'last_answer_at' => 'timestamp',
        'starts_at' => 'timestamp',
        'ends_at' => 'timestamp',
    ];

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
