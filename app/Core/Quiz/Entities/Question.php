<?php

namespace App\Core\Quiz\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Utilities\DateTime;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\Quiz\Database\Factories\QuestionFactory;
use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuestionType;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

/**
 * @property-read integer $id
 * @property integer $quiz_id
 * @property string $group
 * @property string $question
 * @property string $answer_description
 * @property integer $max_point
 * @property boolean $is_survey
 * @property boolean $do_shared
 *
 * @property array $payload
 * @property QuestionType $type
 * @property DifficultyLevel $difficulty_level
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read Quiz $quiz
 * @property-read HasMany $answers
 */
class Question extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use SoftDeletes;
    use HasAttachment;
    use InteractsWithCoreMedia;
    use AppendsAttributesToArray;

    protected $table = 'quiz_questions';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => QuestionType::class,
        'difficulty_level' => DifficultyLevel::class,
        'payload' => 'array',
        'is_survey' => 'boolean',
        'do_shared' => 'boolean',
    ];

    public function getAppendToArray(): array
    {
        return ['document'];
    }

    protected static function newFactory()
    {
        return QuestionFactory::new();
    }

    public function getMultiChoiceDataChart()
    {
        $options = $this->payload['options'] ?? null;
        if (!$options) {
            return [];
        }
        $stats = [];
        $optionsText = array_column($options, 'text');
        foreach ($optionsText as $option) {
            $stats[$option] = 0;
        }
        foreach ($this->answers->pluck('answer')->toArray() as $answers) {
            $answers = (array)$answers;
            foreach ($answers as $answer) {
                isset($stats[$answer]) && ++$stats[$answer];
            }
        }
        $totalAnswers = $this->answers->count();

        foreach ($stats as $answer => $count) {
            if ($totalAnswers == 0) {
                $stats[$answer] = 0;
                continue;
            }

            $stats[$answer] = ($count * 100) / $totalAnswers;
        }

        return $stats;
    }

    public function getLikertDataChart()
    {
        $stats = [];
        $maxRang = $this->payload['max_range'] ?? 10;
        $i = 0;
        while ($i <= (int)$maxRang) {
            $stats[$i] = 0;
            ++$i;
        }
        foreach ($this->answers->pluck('answer')->toArray() as $answer) {
            isset($stats[$answer]) && ++$stats[intval($answer)];
        }

        return $stats;
    }

    public function correctOptions(): array
    {
        if (!isset($this->payload['options'])) {
            return [];
        }

        $correctOptions = [];
        foreach ($this->payload['options'] as $option) {
            if (isset($option['is_correct']) && $option['is_correct'] == 1) {
                $correctOptions[] = $option['text'];
            }
        }

        return $correctOptions;
    }

    public function hasSeveralCorrectOptions(): bool
    {
        if (!isset($this->payload['options'])) {
            return false;
        }
        $correctOptionCount = 0;
        foreach ($this->payload['options'] as $option) {
            if (isset($option['is_correct']) && $option['is_correct'] == 1) {
                if (++$correctOptionCount > 1) {
                    return true;
                }
            }
        }

        return false;
    }

    public function isAnswerCorrect($answer)
    {
        if (!$this->type->isMultiChoice()) {
            return false;
        }

        $options = $this->payload['options'] ?? [];
        foreach ($options as $option) {
            $isOptionCorrect = isset($option['is_correct']) && $option['is_correct'] == 1;
            // If the correct option is not in the answers
            if ($isOptionCorrect && !in_array($option['text'], (array)$answer)) {
                return false;
            }
            // If the wrong option was in the answers
            if (!$isOptionCorrect && in_array($option['text'], (array)$answer)) {
                return false;
            }
        }

        return true;
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'question_id');
    }

    public function currentUserAnswer(): HasOne
    {
        return $this->hasOne(Answer::class, 'question_id')->where('user_id', Auth::id());
    }

    public function createdAtInPersian(): Attribute
    {
        return new Attribute(
            get: fn () => DateTime::toPersianDate($this->created_at, '%d %B %Y، H:i')
        );
    }

    public function questionShort(): Attribute
    {
        return new Attribute(
            get: fn () => str(strip_tags($this->question))->words(5)->value()
        );
    }

    public function question(): Attribute
    {
        return Attribute::make(
            get: fn (string|null $value = null) => $value ? html_anti_xss($value) : null,
        );
    }

    public function answerDescription(): Attribute
    {
        return Attribute::make(
            get: fn (string|null $value = null) => $value ? html_anti_xss($value) : null,
        );
    }

    public function getDocumentAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::DOCUMENT);
    }
}
