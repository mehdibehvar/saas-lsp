<?php

namespace App\Modules\LMS\Enrollment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;

class ChapterEnrollmentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'item',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'chapter_id',
		'category_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'chapter_id',
		'category_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'chapter_id',
		'category_id',
	];*/

    public function includeItem(ChapterEnrollment $chapterEnrollment): Item
    {
        $item = $chapterEnrollment->item;

        return $this->item($item, new ProductItemTransformer($this->request), 'item');
    }

}
