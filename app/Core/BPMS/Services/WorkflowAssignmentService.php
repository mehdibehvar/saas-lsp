<?php

namespace App\Core\BPMS\Services;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Exceptions\WorkflowAssignmentException;
use App\Core\BPMS\Services\OwnerOrdination\DedicatedOwnerOrdination;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use Illuminate\Support\Facades\Auth;

class WorkflowAssignmentService
{
    public function __construct(
        private readonly WorkflowOrdinationService $assignment,
        private readonly DedicatedOwnerOrdination  $ownerOrdination,
    ) {
    }

    /**
     * @throws WorkflowAssignmentException
     */
    public function assignment(
        Workflow $workflow,
        array    $ownerCandidates,
        array    $distributionManagers,
        array    $authorizedImporters,
        array    $dedicatedOwners,
    ): bool {
        if (! empty($ownerCandidates)) {
            $this->assignment->assignOwnerCandidates($workflow, $ownerCandidates);
        }

        if (! empty($distributionManagers)) {
            $this->assignment->assignDistributionManagers($workflow, $distributionManagers);
        }

        if (! empty($authorizedImporters)) {
            $this->assignment->assignAuthorizedImporters($workflow, $authorizedImporters);
        }

        $assignStatus = $this->assignDedicatedOwners($dedicatedOwners, $workflow);
        if (! $assignStatus) {
            throw WorkflowAssignmentException::assignmentFailed();
        }

        return true;
    }

    private function assignDedicatedOwners(array $dedicatedOwners, Workflow $workflow): bool
    {
        if (empty($dedicatedOwners)) {
            return true;
        }

        return $this->ownerOrdination->assign(
            $workflow,
            Auth::guard(AuthConfig::$authGuard)->user(),
            $dedicatedOwners,
        );
    }
}
