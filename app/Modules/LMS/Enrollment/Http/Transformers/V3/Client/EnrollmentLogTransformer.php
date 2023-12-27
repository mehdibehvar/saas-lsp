<?php

namespace App\Modules\LMS\Enrollment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;

class EnrollmentLogTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'productItem',
		'enrollment',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'product_item_id',
		'user_id',
		'visit_count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'product_item_id',
		'user_id',
		'visit_count',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'product_item_id',
		'user_id',
		'visit_count',
	];*/

    public function includeProductItem(EnrollmentLog $enrollmentLog): Item
    {
        $productItem = $enrollmentLog->productItem;

        return $this->item($productItem, new ProductItemTransformer($this->request), 'productItem');
    }
    public function includeEnrollment(EnrollmentLog $enrollmentLog): Item
    {
        $enrollment = $enrollmentLog->enrollment;

        return $this->item($enrollment, new EnrollmentTransformer($this->request), 'enrollment');
    }

}
