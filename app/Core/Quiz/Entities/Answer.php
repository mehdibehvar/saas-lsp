<?php

namespace App\Core\Quiz\Entities;

use App\Core\Quiz\Database\Factories\AnswerFactory;
use App\Core\Quiz\Enums\AnswerStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read integer $id
 * @property integer $user_id
 * @property integer $quiz_id
 * @property integer $answersheet_id
 * @property integer $question_id
 * @property integer $point
 *
 * @property array $answer
 * @property AnswerStatus $status
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property Question $question
 */
class Answer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'quiz_answers';

    protected $guarded = ['id'];

    protected $casts = [
        'answer' => 'array',
        'status' => AnswerStatus::class,
    ];

    protected static function newFactory()
    {
        return AnswerFactory::new();
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
