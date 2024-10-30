<?php

namespace App\Core\Quiz\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Quiz\Database\Factories\AnswerFactory;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\User\Entities\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Qirolab\Laravel\Reactions\Contracts\ReactableInterface;
use Qirolab\Laravel\Reactions\Traits\Reactable;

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
 * @property HasMany $logs
 */
class Answer extends BaseModel implements ReactableInterface, HasCoreMedia
{
    use HasFactory;
    use SoftDeletes;
    use Reactable;
    use HasAttachment;
    use InteractsWithCoreMedia;

    protected $table = 'quiz_answers';

    protected $guarded = ['id'];

    protected $casts = [
        'answer' => 'array',
        'corrected_answer' => 'array',
        'status' => AnswerStatus::class,
    ];

    protected $appends = [
        'show_answer'
    ];

    private const MIN_PERCENT_CORRECT = 80;
    private const MIN_PERCENT_SEMI_CORRECT = 40;

    public static function reactionOptions(): array
    {
        return [
            'like' => [
                'aggression'      => false,
                'aggression_type' => 'count',
            ],
            'dislike' => [
                'aggression'      => false,
                'aggression_type' => 'count',
            ],
        ];
    }

    protected static function newFactory()
    {
        return AnswerFactory::new();
    }

    public function setStatusAfterCorrection($point = null): void
    {
        if ($this->question->type->isMultiChoice()) {
            $this->status = $this->question->isAnswerCorrect($this->answer) ?
                AnswerStatus::Correct : AnswerStatus::Incorrect;

            return;
        }

        if (!is_null($point) && $this->question->type->needToBeCorrection()) {
            $earnPercent = $point > 0 ? ($point * 100) / $this->question->max_point : 0;

            if ($earnPercent >= $this::MIN_PERCENT_CORRECT) {
                $this->status = AnswerStatus::Correct;
            } elseif ($earnPercent >= $this::MIN_PERCENT_SEMI_CORRECT) {
                $this->status = AnswerStatus::SemiCorrect;
            } else {
                $this->status = AnswerStatus::Incorrect;
            }

            return;
        }

        $this->status = AnswerStatus::Survey;
    }

    public function getEarnPercent(): int|float
    {
        // If point zero or null
        if (!$this->point) {
            return 0;
        }

        return ($this->point * 100) / $this->question->max_point;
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

    public function showAnswer(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->question && isset($this->question->payload['correct_answer_display_time']) &&
                $this->question->do_shared &&
                Carbon::parse($this->created_at)
                    ->addSeconds($this->question->payload['correct_answer_display_time'])
                    ->isPast(),
        );
    }

    public function answer(): Attribute
    {
        return Attribute::make(
            get: function (string|null $value = null) {
                if (empty($value)) {
                    return [];
                }
                $answer = [];
                foreach (json_decode($value, true) as $item) {
                    $answer[] = html_anti_xss($item);
                }
                return $answer;
            },
        );
    }

    public function correctedAnswer(): Attribute
    {
        return Attribute::make(
            get: function (string|null $value = null) {
                if (empty($value)) {
                    return [];
                }
                $answer = [];
                $decodedValue = json_decode($value, true);
                if (!is_array($decodedValue)) {
                    return [];
                }
                foreach (json_decode($value, true) as $item) {
                    $answer[] = html_anti_xss($item);
                }
                return $answer;
            },
        );
    }

    public function getOwnerId(): ?int
    {
        return $this->user_id;
    }
}
