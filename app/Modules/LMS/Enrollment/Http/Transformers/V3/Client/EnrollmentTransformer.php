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

namespace App\Modules\LMS\Enrollment\Http\Transformers\V3\Client;

use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\Marketing\Campaign\Http\Transformers\V3\Client\CampaignTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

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
        'completedEnrollmentLogs',
    ];

    protected array $defaultIncludes = [
        'entity',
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

        return $this->collection($gifts, new self($this->request), 'gifts');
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

    public function includeEntity(Enrollment $enrollment): ?Item
    {
        $entity = $enrollment->entity;

        // TODO some enrollment type is product_item. maybe remove that
        if ($entity instanceof ProductItem) {
            return null;
        }

        return $this->item($entity, new ProductTransformer($this->request), 'entity');
    }

    public function includeUser(Enrollment $enrollment): Item
    {
        $user = $enrollment->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

    public function includeCreator(Enrollment $enrollment): Item
    {
        $creator = $enrollment->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeAffiliateAgent(Enrollment $enrollment): Item
    {
        $affiliateAgent = $enrollment->affiliateAgent;

        return $this->item($affiliateAgent, new SafeUserTransformer($this->request), 'affiliateAgent');
    }

    public function includeEnrollmentLogs(Enrollment $enrollment): Collection
    {
        $enrollmentLogs = $enrollment->enrollmentLogs;

        return $this->collection($enrollmentLogs, new EnrollmentLogTransformer($this->request), 'enrollmentLogs');
    }

    public function includeCompletedEnrollmentLogs(Enrollment $enrollment): Collection
    {
        $completedEnrollmentLogs = $enrollment->completedEnrollmentLogs;

        return $this->collection($completedEnrollmentLogs, new EnrollmentLogTransformer($this->request), 'completedEnrollmentLogs');
    }
}
