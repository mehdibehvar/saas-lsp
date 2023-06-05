<?php

namespace App\Core\Quiz\Entities;

use App\Core\Quiz\Database\Factories\AnswerFactory;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\User\Entities\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
 * @property array $corrected_answer
 * @property AnswerStatus $status
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property Question $question
 * @property Answersheet $answersheet
 * @property User $user
 * @property Quiz $quiz
 * @property \Illuminate\Database\Eloquent\Collection $logs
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

    public function normalizeAnswer()
    {
        $answer = $this->answer;
        if (is_array($answer)) {
            return implode(', ', $answer);
        }

        return $answer;
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function answersheet(): BelongsTo
    {
        return $this->belongsTo(Answersheet::class, 'answersheet_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(AnswerLog::class, 'answer_id');
    }
}
