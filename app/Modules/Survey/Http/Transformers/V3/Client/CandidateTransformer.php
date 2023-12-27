<?php

namespace App\Modules\Survey\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Survey\Entities\Candidate;
use App\Modules\Survey\Http\Transformers\V3\Client\CandidateTransformer;
use App\Modules\Survey\Http\Transformers\V3\Client\SurveyTransformer;
use App\Modules\Shop\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\HLMS\Http\Transformers\V3\Client\CourseTransformer;

class CandidateTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
		'surveys',
		'shopProducts',
		'lmsProducts',
		'hlmsCourses',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'title',
		'content',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'title',
		'content',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'title',
		'content',
	];*/

    public function includeEntity(Candidate $candidate): Item
    {
        $entity = $candidate->entity;

        return $this->item($entity, new CandidateTransformer($this->request), 'entity');
    }
    public function includeSurveys(Candidate $candidate): Collection
    {
        $surveys = $candidate->surveys;

        return $this->collection($surveys, new SurveyTransformer($this->request), 'surveys');
    }
    public function includeShopProducts(Candidate $candidate): Collection
    {
        $shopProducts = $candidate->shopProducts;

        return $this->collection($shopProducts, new ProductTransformer($this->request), 'shopProducts');
    }
    public function includeLmsProducts(Candidate $candidate): Collection
    {
        $lmsProducts = $candidate->lmsProducts;

        return $this->collection($lmsProducts, new ProductTransformer($this->request), 'lmsProducts');
    }
    public function includeHlmsCourses(Candidate $candidate): Collection
    {
        $hlmsCourses = $candidate->hlmsCourses;

        return $this->collection($hlmsCourses, new CourseTransformer($this->request), 'hlmsCourses');
    }

}
