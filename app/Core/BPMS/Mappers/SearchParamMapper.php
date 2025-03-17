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

namespace App\Core\BPMS\Mappers;

use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Services\TaskSearch\CRMSearchParams;
use App\Core\BPMS\Utilities\TaskScopeFilterUtility;
use App\Core\General\Utilities\OrNull;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;

class SearchParamMapper
{
    public static function requestMap(User $user, Request $request): CRMSearchParams
    {
        $params                = new CRMSearchParams($user);
        $params->searchKey     = OrNull::stringOrNull($request->get('s'));
        $params->showAny       = (bool) $request->get('showAny');
        $params->entityType    = $request->get('entity_type');
        $params->entityId      = OrNull::intOrNull($request->get('entity_id'));
        $params->fromDate      = $request->get('from_date');
        $params->toDate        = $request->get('to_date');
        $params->failureReason = OrNull::intOrNull($request->get('failureReason'));
        $params->owner         = OrNull::intOrNull($request->get('owner'));
        $type                  = $request->get('type');
        $params->type          = null !== $type ? WorkflowType::from($type) : null;
        $params->scope         = TaskScopeFilterUtility::getValue($request);
        $successProbability    = $request->get('successProbability');
        $params->successProbability = null !== $successProbability
            ? SuccessProbability::from((int) $successProbability)
            : null;
        $priority               = $request->get('priority');
        $params->priority = null !== $priority
            ? TaskPriority::from($priority)
            : null;
        $params->userRequestCount = OrNull::intOrNull($request->get('userRequestCount'));

        return $params;
    }
}
