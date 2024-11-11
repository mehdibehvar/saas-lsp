<?php

namespace App\Core\Quiz\Entities;

use App\Core\Quiz\Database\Factories\QuizFactory;
use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuizType;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\ProductItem;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

/**
 * @property-read integer $id
 * @property integer $product_item_id
 * @property integer $created_by
 *
 * @property integer $max_duration
 * @property integer $max_point
 * @property integer $passing_percent
 *
 * @property boolean $is_wrapper
 * @property boolean $is_active
 *
 * @property QuizType $type
 * @property DifficultyLevel $difficulty_level
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User $creator
 * @property-read BaseModel $productItem
 * @property-read Collection|Question[] $questions
 * @property-read Collection $answersheets
 */
class Quiz extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'quiz_quizzes';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => QuizType::class,
        'difficulty_level' => DifficultyLevel::class,
        'is_wrapper' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function newFactory()
    {
        return QuizFactory::new();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function answersheets(): HasMany
    {
        return $this->hasMany(Answersheet::class);
    }

    public function currentUserAnswersheet(): HasOne
    {
        return $this->hasOne(Answersheet::class)
            ->where('user_id', Auth::id())
            ->getWithRowNumber();
    }

    public function isUserParticipated($userId)
    {
        return (bool)$this->answersheets->where('user_id', '=', $userId)->first();
    }
}
