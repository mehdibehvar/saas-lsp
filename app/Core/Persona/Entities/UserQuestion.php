<?php

namespace App\Core\Persona\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use App\Core\Persona\Enums\UserQuestionCategory;
use App\Core\Persona\Entities\Casts\QuestionOptions;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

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
    use EntityHasMetadataTrait;

    protected $guarded = ['id'];

    protected $casts = [
        'category' => UserQuestionCategory::class,
        'options' => QuestionOptions::class,
        'is_descriptive' => 'boolean',
        'is_active' => 'boolean',
    ];


    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('User question', 'سوالات کاربران');
	}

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
}
