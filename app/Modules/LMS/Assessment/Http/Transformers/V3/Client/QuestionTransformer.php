<?php

namespace App\Modules\LMS\Assessment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Assessment\Entities\Question;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Modules\LMS\Assessment\Http\Transformers\V3\Client\AnswerSheetTransformer;

class QuestionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'product',
		'productItem',
		'answerSheet',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'question',
		'options',
		'difficulty_level',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'question',
		'options',
		'difficulty_level',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'question',
		'options',
		'difficulty_level',
		'is_active',
	];*/

    public function includeProduct(Question $question): Item
    {
        $product = $question->product;

        return $this->item($product, new ProductTransformer($this->request), 'product');
    }
    public function includeProductItem(Question $question): Item
    {
        $productItem = $question->productItem;

        return $this->item($productItem, new ProductItemTransformer($this->request), 'productItem');
    }
    public function includeAnswerSheet(Question $question): Item
    {
        $answerSheet = $question->answerSheet;

        return $this->item($answerSheet, new AnswerSheetTransformer($this->request), 'answerSheet');
    }

}
