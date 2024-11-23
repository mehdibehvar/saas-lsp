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

namespace App\Core\BPMS\Policies;

use App\Core\BPMS\Entities\Workflow;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;

class WorkflowPolicy extends Policy
{
    protected string $module = 'bpms';

    public function canImportTasks(User $user, Workflow $workflow): AccessResponse
    {
        return $user->id === $workflow->workflow_manager
            || \in_array($user->id, $workflow->authorizedImporters->pluck('id')->toArray(), true)
            || $user->hasPosition(['platform_owner', 'sales_manager', 'bpms_manager'])
            ? AccessResponse::allow() : AccessResponse::deny(parent::forbiddenMessage);
    }

    public function distributionTasks(User $user, Workflow $workflow): AccessResponse
    {
        return \in_array($user->id, $workflow->distributionManagers->pluck('id')->toArray(), true)
            || $user->hasPosition(['platform_owner', 'sales_manager', 'bpms_manager'])
            ? AccessResponse::allow() : AccessResponse::deny(parent::forbiddenMessage);
    }

    public function manualBulkAction(User $user, Workflow $workflow): bool
    {
        return $user->hasPosition(['platform_owner', 'sales_manager', 'bpms_manager']);
    }

    protected function isOwner(User $user, BaseModelContract $entity): bool
    {
        return $entity->workflow_manager === $user->id;
    }
}
