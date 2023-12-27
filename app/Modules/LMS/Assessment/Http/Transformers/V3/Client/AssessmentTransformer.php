<?php

namespace App\Modules\LMS\Assessment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Assessment\Entities\Assessment;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\LMS\Assessment\Http\Transformers\V3\Client\AssessmentStepTransformer;

class AssessmentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'enrollment',
		'product',
		'assessmentSteps',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'subscription_id',
		'product_id',
		'type',
		'step',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'subscription_id',
		'product_id',
		'type',
		'step',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'subscription_id',
		'product_id',
		'type',
		'step',
	];*/

    public function includeUser(Assessment $assessment): Item
    {
        $user = $assessment->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeEnrollment(Assessment $assessment): Item
    {
        $enrollment = $assessment->enrollment;

        return $this->item($enrollment, new EnrollmentTransformer($this->request), 'enrollment');
    }
    public function includeProduct(Assessment $assessment): Item
    {
        $product = $assessment->product;

        return $this->item($product, new ProductTransformer($this->request), 'product');
    }
    public function includeAssessmentSteps(Assessment $assessment): Collection
    {
        $assessmentSteps = $assessment->assessmentSteps;

        return $this->collection($assessmentSteps, new AssessmentStepTransformer($this->request), 'assessmentSteps');
    }

}
