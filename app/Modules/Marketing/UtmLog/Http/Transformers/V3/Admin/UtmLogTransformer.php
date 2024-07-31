<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Marketing\UtmLog\Http\Transformers\V3\Admin;

use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Modules\Marketing\Campaign\Http\Transformers\V3\Admin\CampaignTransformer;
use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class UtmLogTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'user',
        'entity',
        'campaign',
    ];

    /** You can un-comment fields that want never present:
     * 'entity_id',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'entity_id',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'entity_id',
     * ];*/
    public function includeUser(UtmLog $utmLog): Item
    {
        $user = $utmLog->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    public function includeEntity(UtmLog $utmLog): Item
    {
        $entity = $utmLog->entity;

        return $this->item($entity, new self($this->request), 'entity');
    }

    public function includeCampaign(UtmLog $utmLog): Item
    {
        $campaign = $utmLog->campaign;

        return $this->item($campaign, new CampaignTransformer($this->request), 'campaign');
    }
}
