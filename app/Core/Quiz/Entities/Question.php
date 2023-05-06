<?php

namespace App\Core\Quiz\Entities;

use App\Core\Quiz\Database\Factories\QuestionFactory;
use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuestionType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property integer $quiz_id
 * @property string $group
 * @property string $question
 * @property string $media
 * @property string $answer_description
 * @property integer $max_point
 *
 * @property array $payload
 * @property boolean $is_active
 * @property QuestionType $type
 * @property DifficultyLevel $difficulty_level
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read Quiz $quiz
 */
class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'quiz_questions';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => QuestionType::class,
        'difficulty_level' => DifficultyLevel::class,
        'is_active' => 'boolean',
        'payload' => 'array',
    ];

    protected static function newFactory()
    {
        return QuestionFactory::new();
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }
}
