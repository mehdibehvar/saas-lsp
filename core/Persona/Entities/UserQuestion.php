<?php

namespace Core\Persona\Entities;

use Core\Persona\Enums\UserQuestionCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $category
 * @property int $is_descriptive Zero or One
 * @property string $question
 * @property json $options
 * @property int $point Form 0 to 10
 */
class UserQuestion extends Model
{
    protected $fillable = ['id'];

    protected $casts = [
        'category' => UserQuestionCategory::class,
        'is_descriptive' => 'boolean',
    ];

    public static function getPersonaQuestions(): Collection|array
    {
        return self::query()
            ->where('category', '=', UserQuestionCategory::PERSONA)
            ->get();
    }

    public function isDescriptive(): bool
    {
        return (bool) $this->is_descriptive;
    }

    public function setOptionsAttribute($value)
    {
        $this->attributes['options'] = json_encode($value);
    }

    public function getOptionsAttribute()
    {
        return json_decode($this->getAttribute('options'), true);
    }
}
