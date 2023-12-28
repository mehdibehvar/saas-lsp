<?php

namespace App\Modules\LMS\Assessment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Assessment\Entities\InterviewAnswerSheet;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;

class InterviewAnswerSheetTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'productItem',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
	];*/

    public function includeUser(InterviewAnswerSheet $interviewAnswerSheet): Item
    {
        $user = $interviewAnswerSheet->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeProductItem(InterviewAnswerSheet $interviewAnswerSheet): Item
    {
        $productItem = $interviewAnswerSheet->productItem;

        return $this->item($productItem, new ProductItemTransformer($this->request), 'productItem');
    }

}
