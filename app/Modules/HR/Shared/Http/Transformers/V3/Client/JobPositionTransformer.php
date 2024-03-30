<?php

namespace App\Modules\HR\Shared\Http\Transformers\V3\Client;

use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use App\Modules\HR\Shared\Entities\JobPosition;

class JobPositionTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'terms',
	];

    public function includeTerms(JobPosition $jobPosition): Collection
    {
        $terms = $jobPosition->terms;

        return $this->collection($terms, new TermTransformer($this->request), 'terms');
    }
}
