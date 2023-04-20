<?php

namespace App\Modules\LMS\Assessment\Entities\Quiz;

use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Modules\LMS\Assessment\Enums\QuizDifficultyLevel;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property-read int $product_item_id
 * @property-read int $product_id
 * @property-read string $question
 * @property-read Option[] $options
 * @property-read string|null $correct_answer_description
 * @property-read QuizDifficultyLevel $difficulty_level
 * @property-read bool $is_active
 * @property-read \Illuminate\Support\Carbon created_at
 * @property-read \Illuminate\Support\Carbon updated_at
 *
 * relations
 * @property-read Product $product
 * @property-read ProductItem $productItem
 *
 * accessor
 */
class Question extends Model
{
    use EntityHasMetadataTrait;

    protected $table = 'lms_quiz_questions';
    protected $casts = [
        'is_active' => 'boolean',
        'difficulty_level' => QuizDifficultyLevel::class,
        'options' => Option::class
    ];

    public static function new(
        ProductItem     $productItem,
        string          $question,
        array           $options = [],
        string          $correctAnswerDescription,
        QuizDifficultyLevel $difficultyLevel
    ): Question
    {
        $questionInstance = new self;
        $questionInstance->product()->associate($productItem->product);
        $questionInstance->productItem()->associate($productItem);
        $questionInstance->question = $question;
        $questionInstance->options = $options;
        $questionInstance->correct_answer_description = $correctAnswerDescription;
        $questionInstance->difficulty_level = $difficultyLevel;
        $questionInstance->is_active = true;
        return $questionInstance;
    }

    public static function exists(ProductItem $productItem)
    {
        return self::where([
            ['product_item_id', '=', $productItem->id],
            ['product_id', '=', $productItem->product->id],
        ])->first();
    }

    public function getUriAttribute(): string
    {
        return "/app/quiz/{$this->product_item_id}/question/$this->id";
    }

    public function getUrlAttribute()
    {
        return site_url($this->uri);
    }

    public function getOptionsAttribute()
    {
        $options = [];

        $currentOptions = json_decode($this->attributes['options'] ?? [], true);
        if(empty($currentOptions)){
            return [];
        }

        foreach ($currentOptions as $id => $option) {
            $options[] = new Option($id, $option['text'], $option['is_correct']);
        }

        return $options;
    }

    public function setOptionsAttribute($value)
    {
        $options = json_decode($this->attributes['options'] ?? '', true) ?? [];

        foreach ($value as $id => $option){
            $options[$id] = $option;
        }

        $this->attributes['options'] = json_encode($options);
    }

    public function getDifficultyLevelAttribute()
    {
        return QuizDifficultyLevel::from($this->attributes['difficulty_level']);
//        return $this->attributes['difficulty_level'];
    }

    public function setDifficultyLevelAttribute($value)
    {
        $this->attributes['difficulty_level'] = $value;
    }

    public function inactivate(): Question
    {
        $this->is_active = false;
        return $this;
    }

    public function activate(): Question
    {
        $this->is_active = true;
        return $this;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'product_item_id');
    }

    public function answerSheet(): BelongsTo
    {
        return $this->belongsTo(AnswerSheet::class, 'quiz_id');
    }

    public function metadata(): EntityMetadata
    {
       return new EntityMetadata('Quiz question', 'سوال کوییز');
    }
}
