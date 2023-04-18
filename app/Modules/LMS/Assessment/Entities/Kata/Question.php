<?php

namespace App\Modules\LMS\Assessment\Entities\Kata;

use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\User\Entities\User;
use App\Modules\LMS\Assessment\Enums\KataDifficultyLevel;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property-read int $product_item_id
 * @property-read int $product_id
 * @property-read int $answer_time
 * @property-read Questions[] $questions
 * @property-read bool $has_score
 * @property-read int|null $max_score
 * @property-read int created_by
 * @property-read \Illuminate\Support\Carbon updated_at
 * @property-read \Illuminate\Support\Carbon created_at
 *
 * relations
 * @property-read User $creator
 * @property-read Product $product
 * @property-read ProductItem $productItem
 *
 * accessor
 */
class Question extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'lms_kata_questions';
    protected $casts = [
        'is_active' => 'boolean',
        'has_score' => 'boolean',
        'difficulty_level' => KataDifficultyLevel::class
    ];
    protected $guarded = [''];

    public static function new(
        ProductItem $productItem,
        User        $creator,
        array       $questions,
        int         $answerTime,
        int         $hasScore,
        int         $maxScore
    ): Question
    {
        $questionInstance = new self;
        $questionInstance->product()->associate($productItem->product);
        $questionInstance->productItem()->associate($productItem);
        $questionInstance->questions = $questions;
        $questionInstance->answer_time = $answerTime;
        $questionInstance->creator()->associate($creator);
        $questionInstance->has_score = $hasScore;
        $questionInstance->max_score = $maxScore;
        return $questionInstance;
    }

    /*Relations*/
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'product_item_id');
    }

    public function answer(User $user): AnswerSheet
    {
        return AnswerSheet::new($this, $user);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AnswerSheet::class, 'kata_id');
    }

    public function answerForUser(User $user): ?AnswerSheet
    {
        return $this->answers()->where('user_id', $user->id)->first();
    }

    /*Accessors*/
    public function setQuestionsAttribute(array $value)
    {
        $questions = json_decode($this->attributes['questions'] ?? '', true) ?? [];

        $startKey = array_key_last($questions);
        foreach ($value as $key => $question) {
            $questions[$startKey + ($key + 1)] = $question;
        }
        $this->attributes['max_score'] = array_sum(array_column($questions, 'xp'));
        $this->attributes['questions'] = json_encode($questions);
    }

    public function getQuestionsAttribute(): array
    {
        $questionsAsArray = json_decode($this->attributes['questions'] ?? '', true);

        $questions = [];
        foreach ($questionsAsArray as $key => $question) {
            $questions[] = new Questions($key, $question['question'], $question['correct_answer'], $question['difficulty_level'], $question['xp']);
        }

        return $questions;
    }

    public function getMaxXp(): int
    {
        $questions = json_decode($this->attributes['questions'] ?? '', true);

        $maxXp = 0;
        foreach ($questions as $questionNum => $question) {
            $maxXp += $question['xp'] ?? 0;
        }

        return $maxXp;
    }

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Kata question', 'سوال کاتا');
    }
}
