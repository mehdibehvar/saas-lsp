<?php

namespace App\Modules\Marketing\UtmLog\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\Marketing\UtmLog\Http\Transformers\V3\Client\UtmLogTransformer;
use App\Modules\Marketing\Campaign\Http\Transformers\V3\Client\CampaignTransformer;

class UtmLogTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'entity',
		'campaign',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'entity_type',
		'entity_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'entity_type',
		'entity_id',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'entity_type',
		'entity_id',
	];*/

    public function includeUser(UtmLog $utmLog): Item
    {
        $user = $utmLog->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeEntity(UtmLog $utmLog): Item
    {
        $entity = $utmLog->entity;

        return $this->item($entity, new UtmLogTransformer($this->request), 'entity');
    }
    public function includeCampaign(UtmLog $utmLog): Item
    {
        $campaign = $utmLog->campaign;

        return $this->item($campaign, new CampaignTransformer($this->request), 'campaign');
    }

}
