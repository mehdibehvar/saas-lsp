<?php

namespace App\Modules\LMS\Assessment\Entities\Quiz;

use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\User\Entities\User;
use App\Modules\LMS\Assessment\Enums\QuizAnswerSheetStatus;
use App\Modules\LMS\Assessment\Enums\QuizDifficultyLevel;
use App\Modules\LMS\Assessment\Exceptions\Business\AnswerExceptionApplication;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property-read int $quiz_id
 * @property-read int $user_id
 * @property-read int $quiz_question_id
 * @property-read Answer[]|null $answers
 * @property-read int|null $xp
 * @property-read int|null $max_xp
 * @property QuizAnswerSheetStatus $status
 * @property-read boolean $is_time_up
 * @property-read Carbon $started_at
 * @property-read Carbon $terminated_at
 * @property Carbon|null $finished_at
 * @property-read Carbon $modified_at
 *
 * relations
 * @property-read User $user
 * @property-read ProductItem $quiz
 * @property-read Question[]|Collection $questions
 */
class AnswerSheet extends Model
{
    use EntityHasMetadataTrait;

    public $timestamps = false;
    protected $table = 'lms_quiz_answer_sheets';
    protected $dates = ['started_at', 'terminated_at', 'finished_at', 'modified_at'];
    protected $casts = [
        'answers' => AnswersCast::class,
        'status' => QuizAnswerSheetStatus::class
    ];

    public static function new(ProductItem $quiz, User $user, Carbon $totalQuizTime, int $mapXp, int $quizQuestionId = null): AnswerSheet
    {
        $answer = new self;
        $answer->quiz()->associate($quiz);
        $answer->user()->associate($user);
        $answer->max_xp = $mapXp;
        $answer->terminated_at = $totalQuizTime;
        $answer->started_at = Carbon::now();
        $answer->status = QuizAnswerSheetStatus::Pending;
        if (!is_null($quizQuestionId)) {
            $answer->quiz_question_id = $quizQuestionId;
        }
        return $answer;
    }

    /**
     * @throws AnswerException
     */
    public function answer(int $questionId, array $selectedOptionsIds, int $questionXp = 0): AnswerSheet
    {
        // check time
        if ($this->status->isNot(QuizAnswerSheetStatus::Pending)) {
            throw AnswerExceptionApplication::answerIsMarked();
        }
        if ($this->isQuestionAlreadyAnswered($questionId)) {
            throw AnswerExceptionApplication::questionAlreadyAnswered();
        }
        $areOptionsSelectedCorrectly = $this->areOptionsSelectedCorrectly($questionId, $selectedOptionsIds);
        $this->addAnswer(
            new Answer($questionId, $selectedOptionsIds, $areOptionsSelectedCorrectly, $questionXp)
        );
        if ($areOptionsSelectedCorrectly) {
            $this->addXP($questionId);
        }
        if ($this->isCertificationQuestionAnswered() or $this->isAllQuestionsAnswered()) {
            $this->mark();
            $this->markTimeUp();
        }
        return $this;
    }

    public function updateIsTimeUp($is_time_up)
    {
        $this->is_time_up = $is_time_up;
        $this->save();
    }

    public function nextUnansweredQuestion(): ?Question
    {
        return $this->questions->first(function (Question $question) {
            foreach ($this->answers as $answer) {
                if ($answer->getQuestionId() == $question->id) {
                    return false;
                }
            }
            return true;
        });
    }

    public function isAllQuestionsAnswered(): bool
    {
        return $this->questions->count() == count($this->answers);
    }

    public function getWrongAnswersCount(): int
    {
        $answered = $this->answers;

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
        $answered = $this->answers;

        $rightAnswerCount = 0;
        foreach ($answered as $item) {
            if ($item->isCorrect()) {
                $rightAnswerCount++;
            }
        }

        return $rightAnswerCount;
    }

    public function checkIfQuizIsTerminated(): bool
    {
        return Carbon::parse($this->terminated_at)->lt(Carbon::now());
    }

    private function isCertificationQuestionAnswered(): bool
    {
        return !is_null($this->attributes['quiz_question_id']);
    }

    private function addAnswer(Answer $answer): void
    {
        $answers = $this->answers;
        $answers[] = $answer;
        $this->modified_at = Carbon::now();
        $this->answers = $answers;
    }

    private function areOptionsSelectedCorrectly(int $questionId, array $selectedOptions): bool
    {
        /**
         * @var $question Question
         */
        $question = $this->questions->find($questionId);
        /*if (count($question->options) != count($selectedOptions)) {
            return false;
        }*/
        $correctOptions = [];
        foreach ($question->options as $option) {
            if ($option->isCorrect()) {
                $correctOptions[] = $option;
            }
        }
        foreach ($correctOptions as $option) {
            if (!in_array($option->getId(), $selectedOptions)) {
                return false;
            }
        }

        return true;
    }

    private function addXP($questionId)
    {
        $question = $this->questions->find($questionId);

        $xp = QuizDifficultyLevel::from($question->difficulty_level)->mark();

        $this->xp += $xp;
    }

    private function isQuestionAlreadyAnswered(int $questionId): bool
    {
        foreach ($this->answers as $answer) {
            if ($answer->getQuestionId() == $questionId) {
                return true;
            }
        }
        return false;
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'product_item_id', 'quiz_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'quiz_id');
    }

    public function mark($currentQuestionId = null): void
    {
        // check time
        if (!is_null($currentQuestionId)) {
            $earnedXp = 0;
            $question = Question::find($currentQuestionId);
            $totalXps = $question->difficulty_level->mark();
            if ($this->isCertificationQuestionAnswered()) {
                if ($this->answers[0]->isCorrect()) {
                    $earnedXp += $question->find($this->answers[0]->getQuestionId())->difficulty_level->mark();
                }
            }
        } else {
            $earnedXp = 0;
            $totalXps = $this->questions->reduce(function ($mark, Question $question) {
                return $question->difficulty_level->mark();
            }, 0);
            if ($this->isAllQuestionsAnswered()) {
                foreach ($this->answers as $answer) {
                    if ($answer->isCorrect()) {
                        $earnedXp += $this->questions->find($answer->getQuestionId())->difficulty_level->mark();
                    }
                }
            }
        }
        $this->xp = $earnedXp;
        $correctlyAnsweredPercentage = ($earnedXp * 100) / $totalXps;
        $this->status = $correctlyAnsweredPercentage >= 70 ? QuizAnswerSheetStatus::Passed : QuizAnswerSheetStatus::Failed;
    }

    private function markTimeUp()
    {
        if($this->terminated_at->gt(Carbon::now())){
            $this->is_time_up = 0;
        }
    }

    public function setAnswersAttribute($value)
    {
        if ($value != '') {
            $currentAnswers = json_decode($this->attributes['answers'], true);

            if (is_null($currentAnswers))
                $currentAnswers = [];
            foreach ($value as $id => $answer) {
                $currentAnswers[$answer->getQuestionId()] = [
                    'options' => $answer->getSelectedOptions(),
                    'correct' => ($answer->isCorrect() == true ? 1 : 0),
                    'xp' => $answer->getXp(),
                ];
            }
            $this->attributes['answers'] = json_encode($currentAnswers);
        } else {
            $this->attributes['answers'] = json_encode([]);
        }
    }

    public function getAnswersAttribute()
    {
        $answers = [];
        $currentAnswers = json_decode($this->attributes['answers'], true);
        if (is_null($currentAnswers))
            $currentAnswers = [];
        foreach ($currentAnswers as $id => $option) {
            $answers[] = new Answer($id, $option['options'], $option['correct'], $option['xp'] ?? 0);
        }

        return $answers;
    }

    public function getStatusAttribute()
    {
        return QuizAnswerSheetStatus::from(strtoupper($this->attributes['status']));
    }

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Quiz answer sheet', 'پاسخنامه سوال');
    }
}
