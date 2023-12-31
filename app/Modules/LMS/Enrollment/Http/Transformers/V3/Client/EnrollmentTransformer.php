<?php

namespace App\Modules\LMS\Enrollment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;
use App\Modules\Marketing\Campaign\Http\Transformers\V3\Client\CampaignTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentLogTransformer;

class EnrollmentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'gifts',
		'campaign',
		'cart',
		'entity',
		'user',
		'creator',
		'affiliateAgent',
		'enrollmentLogs',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'entity_type',
		'entity_id',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'entity_type',
		'entity_id',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'entity_type',
		'entity_id',
		'is_active',
	];*/

    public function includeGifts(Enrollment $enrollment): Collection
    {
        $gifts = $enrollment->gifts;

        return $this->collection($gifts, new EnrollmentTransformer($this->request), 'gifts');
    }
    public function includeCampaign(Enrollment $enrollment): Item
    {
        $campaign = $enrollment->campaign;

        return $this->item($campaign, new CampaignTransformer($this->request), 'campaign');
    }
    public function includeCart(Enrollment $enrollment): Item
    {
        $cart = $enrollment->cart;

        return $this->item($cart, new CartTransformer($this->request), 'cart');
    }
    public function includeEntity(Enrollment $enrollment): Item
    {
        $entity = $enrollment->entity;

        return $this->item($entity, new EnrollmentTransformer($this->request), 'entity');
    }
    public function includeUser(Enrollment $enrollment): Item
    {
        $user = $enrollment->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeCreator(Enrollment $enrollment): Item
    {
        $creator = $enrollment->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }
    public function includeAffiliateAgent(Enrollment $enrollment): Item
    {
        $affiliateAgent = $enrollment->affiliateAgent;

        return $this->item($affiliateAgent, new UserTransformer($this->request), 'affiliateAgent');
    }
    public function includeEnrollmentLogs(Enrollment $enrollment): Collection
    {
        $enrollmentLogs = $enrollment->enrollmentLogs;

        return $this->collection($enrollmentLogs, new EnrollmentLogTransformer($this->request), 'enrollmentLogs');
    }

}
