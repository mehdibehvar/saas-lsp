<?php

namespace App\Core\Persona\Entities;

use App\Core\Persona\Entities\Casts\QuestionOptions;
use App\Core\Persona\Enums\UserQuestionCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $category
 * @property int $is_descriptive Zero or One
 * @property int $is_active
 * @property string $question
 * @property json $options
 * @property int $point Form 0 to 10
 */
class UserQuestion extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'category' => UserQuestionCategory::class,
        'options' => QuestionOptions::class,
        'is_descriptive' => 'boolean',
        'is_active' => 'boolean',
    ];

    public static function getPersonaQuestions(): Collection|array
    {
        return self::query()
            ->where('category', '=', UserQuestionCategory::PERSONA)
            ->get();
    }

    public static function getMbtiQuestions(): Collection|array
    {
        return self::query()
            ->where('category', '=', UserQuestionCategory::MBTI)
            ->get();
    }

    public static function getCountPersonaQuestions(): int
    {
        return self::query()
            ->where('category', '=', UserQuestionCategory::PERSONA)
            ->count();
    }

    public static function getCountMbtiQuestions(): int
    {
        return self::query()
            ->where('category', '=', UserQuestionCategory::MBTI)
            ->count();
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function isDescriptive(): bool
    {
        return (bool) $this->is_descriptive;
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}
