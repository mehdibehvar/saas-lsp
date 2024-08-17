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

namespace App\Core\BPMS\Http\Responses;

use App\Core\BPMS\Entities\Workflow;
use App\Core\General\Services\ResponseFactory\JsonResponse;

class WorkflowStateResponses
{
    public static function stored(Workflow $workflow)
    {
        return JsonResponse::success(
            'ذخیره شد',
            [
                'backUrl' => self::getWorkflowEditRoute($workflow),
            ]
        );
    }

    public static function deleted(Workflow $workflow)
    {
        return JsonResponse::success(
            'حذف شد',
            [
                'backUrl' => self::getWorkflowEditRoute($workflow),
            ]
        );
    }

    private static function getWorkflowEditRoute(Workflow $workflow): string
    {
        return route(
            'bpms.workflow.edit',
            [
                'workflow' => $workflow->id,
                'tab'      => 'states',
            ]
        );
    }
}
