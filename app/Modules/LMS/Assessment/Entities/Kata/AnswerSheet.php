<?php

namespace App\Modules\LMS\Assessment\Entities\Kata;

use App\Core\User\Entities\User;
use App\Modules\LMS\Assessment\Enums\KataAnswerSheetStatus;
use App\Modules\LMS\Assessment\Exceptions\Business\AnswerExceptionApplication;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property-read int $kata_id
 * @property-read int $user_id
 * @property-read array $answers
 * @property-read int $xp
 * @property-read int $max_xp
 * @property int status
 * @property-read string $repo_url
 * @property-read int|null $score
 * @property-read Carbon|null $scored_at
 * @property-read int|null $scored_by
 * @property-read string|null $score_note
 * @property-read Carbon|null $answered_at
 * @property-read int $is_time_up
 * @property-read Carbon $started_at
 * @property Carbon $finished_at
 * @property-read Carbon $updated_at
 * @property-read Carbon $created_at
 *
 * relations
 * @property-read User $user
 * @property-read Question $question
 * @property-read User $scorer
 *
 * accessor
 */
class AnswerSheet extends Model
{
    public $timestamps = false;
    protected $table = 'lms_kata_answer_sheets';
    protected $dates = ['scored_at', 'started_at'];
    protected $casts = [
        'status' => KataAnswerSheetStatus::class,
    ];
    protected $guarded = [];

    public static function new(
        Question $question,
        User     $user
    ): AnswerSheet
    {
        $answer = new self;
        $answer->question()->associate($question);
        $answer->user()->associate($user);
        $answer->answers = '';
        $answer->started_at = Carbon::now();
        $answer->max_xp = $question->getMaxXp();
        $answer->status = KataAnswerSheetStatus::Pending;
        return $answer;
    }

    /**
     * @throws AnswerExceptionApplication
     */
    public function answer(array $answer, string $repo): AnswerSheet
    {
        if ($this->isTimeUp()) {
            throw AnswerExceptionApplication::timeIsUp();
        }
        if ($this->isScored()) {
            throw AnswerExceptionApplication::canNotAnswerScoredQuestion();
        }
        $this->answers = $answer;
        $this->repo_url = $repo;
        return $this;
    }

    private function isScored(): bool
    {
        return !is_null($this->scored_at);
    }

    public function remainedAnswerTime(): Carbon
    {
        return $this->started_at->addMinutes($this->question->answer_time);
    }

    public function isTimeUp(): bool
    {
        return $this->started_at->addMinutes($this->question->answer_time)->isPast();
    }

    /**
     * @throws AnswerExceptionApplication
     */
    public function score(User $scorer, int $score, ?string $scoreNote = null): AnswerSheet
    {
        if ($this->isScored()) {
            throw AnswerExceptionApplication::alreadyScored();
        }
        if (!is_null($this->question->max_score) && $score > $this->question->max_score) {
            throw AnswerExceptionApplication::maxScoreViolation();
        }
        $this->score = $score;
        $this->scorer()->associate($scorer);
        $this->scored_at = Carbon::now();
        $this->score_note = $scoreNote;
        return $this;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scorer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scored_by');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'kata_id');
    }

    public function completelyAnswered(): bool
    {
        return count($this->answers) == count($this->question->questions);
    }

    public function getWrongAnswersCount(): int
    {
        $answered = $this->answers_object;

        $wrongAnswerCount = 0;
        foreach ($answered as $item) {
            if (!$item->isCorrect()) {
                $wrongAnswerCount++;
            }
        }

        return $wrongAnswerCount;
    }

    public function getRightAnswersCount(): int
    {
        $answered = $this->answers_object;

        $rightAnswerCount = 0;
        foreach ($answered as $item) {
            if ($item->isCorrect()) {
                $rightAnswerCount++;
            }
        }

        return $rightAnswerCount;
    }

    /*Accessors*/
    public function setAnswersAttribute($value)
    {
        if ($value != '') {
            $answersAsArray = json_decode($this->attributes['answers'] ?? '', true);

            $answersAsArray[$value['questionNumber']] = [
                'answers' => $value['answers'],
                'answered_at' => $value['answered_at'],
            ];

            $this->attributes['answers'] = json_encode($answersAsArray);
        } else {
            $this->attributes['answers'] = json_encode([]);
        }
    }

    public function getAnswersAttribute(): array
    {
        return json_decode($this->attributes['answers'] ?? '', true);
    }

    public function getAnswersObjectAttribute()
    {
        $answersAsArray = json_decode($this->attributes['answers'] ?? '', true);
        $answers = [];
        foreach ($answersAsArray as $answer) {
            $answers[] = new Answer($answer['answers'], Carbon::parse($answer['answered_at']), isset($answer['is_correct']) ? $answer['is_correct'] : false);
        }

        return $answers;
    }
}
