<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Quiz\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Utilities\DateTime;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MimeTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Services\MediaLibrary\MediaCustomRule;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Quiz\Database\Factories\QuestionFactory;
use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuestionType;
use App\Models\BaseModel;
use App\Traits\CacheableModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

/**
 * @property int             $id
 * @property int             $quiz_id
 * @property string          $group
 * @property string          $question
 * @property string          $answer_description
 * @property int             $max_point
 * @property bool            $is_survey
 * @property bool            $do_shared
 * @property array           $payload
 * @property QuestionType    $type
 * @property DifficultyLevel $difficulty_level
 * @property Carbon          $created_at
 * @property Carbon          $updated_at
 * @property Quiz            $quiz
 * @property HasMany         $answers
 */
class Question extends BaseModel implements HasCoreMedia
{
    use CacheableModel;
    use HasAttachment;
    use HasFactory;
    use InteractsWithCoreMedia;
    use SoftDeletes;

    public static array $cacheKey = [
        [
            'key'           => 'answer_count',
            'relatedEntity' => Answer::class,
            'cast'          => 'int',
        ],
    ];

    protected $table = 'quiz_questions';

    protected $guarded = ['id'];

    protected $casts = [
        'type'             => QuestionType::class,
        'difficulty_level' => DifficultyLevel::class,
        'payload'          => 'array',
        'is_survey'        => 'boolean',
        'do_shared'        => 'boolean',
    ];

    public function getMultiChoiceDataChart()
    {
        $options = $this->payload['options'] ?? null;
        if (!$options) {
            return [];
        }
        $stats       = [];
        $optionsText = array_column($options, 'text');
        foreach ($optionsText as $option) {
            $stats[$option] = 0;
        }
        foreach ($this->answers->pluck('answer')->toArray() as $answers) {
            $answers = (array) $answers;
            foreach ($answers as $answer) {
                isset($stats[$answer]) && ++$stats[$answer];
            }
        }
        $totalAnswers = $this->answers->count();

        foreach ($stats as $answer => $count) {
            if (0 === $totalAnswers) {
                $stats[$answer] = 0;

                continue;
            }

            $stats[$answer] = ($count * 100) / $totalAnswers;
        }

        return $stats;
    }

    public function getLikertDataChart()
    {
        $stats   = [];
        $maxRang = $this->payload['max_range'] ?? 10;
        $i       = 0;
        while ($i <= (int) $maxRang) {
            $stats[$i] = 0;
            ++$i;
        }
        foreach ($this->answers->pluck('answer')->toArray() as $answer) {
            isset($stats[$answer]) && ++$stats[(int) $answer];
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
            if (isset($option['is_correct']) && 1 === $option['is_correct']) {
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
            if (isset($option['is_correct']) && 1 === $option['is_correct']) {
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
            $isOptionCorrect = isset($option['is_correct']) && 1 === $option['is_correct'];
            // If the correct option is not in the answers
            if ($isOptionCorrect && !\in_array($option['text'], (array) $answer, true)) {
                return false;
            }
            // If the wrong option was in the answers
            if (!$isOptionCorrect && \in_array($option['text'], (array) $answer, true)) {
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
            set: static fn ($value) => html_anti_xss($value),
        );
    }

    public function answerDescription(): Attribute
    {
        return Attribute::make(
            set: static fn ($value) => html_anti_xss($value),
        );
    }

    public function getMediaCustomRule(?MediaCollectionEnum $collectionEnum): ?MediaCustomRule
    {
        return new MediaCustomRule(
            size: (int) $this->payload['max_file_size'],
            mimeTypes: MimeTypeEnum::getMimeTypeByExtension($this->payload['allowed_file_formats'])
        );
    }

    protected static function newFactory()
    {
        return QuestionFactory::new();
    }
}
