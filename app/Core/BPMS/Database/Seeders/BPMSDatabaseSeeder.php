<?php

namespace App\Core\BPMS\Database\Seeders;

ini_set('memory_limit', '-1');

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\BPMS\Services\StateOrdinationService;
use App\Core\BPMS\Services\WorkflowOrdinationService;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class BPMSDatabaseSeeder extends Seeder
{
    public function __construct(
        private readonly StateOrdinationService $stateOrdinationService,
        private readonly WorkflowOrdinationService $workflowOrdinationService
    ) {}

    public function run(): void
    {
        $ownerId = SevenGuysSeeder::getOwner()->id;
        $availablePositions = Position::query()->limit(10)->pluck('id')->toArray();

        $this->seedLeaveRequestWorkflow($ownerId, $availablePositions);
        $this->seedSaleWorkflow($ownerId, $availablePositions);
    }

    private function seedLeaveRequestWorkflow(int $ownerId, array $availablePositions): void
    {
        $leaveRequestWorkflow = $this->createWorkflow(
            'leave request',
            'درخواست مرخصی',
            $ownerId,
            WorkflowType::REQUEST,
            14400
        );

        $allowedPositions = $this->getRandomPositions($availablePositions);
        $this->assignAllowedInitiators($leaveRequestWorkflow, $allowedPositions);

        $this->createLeaveRequestStates($leaveRequestWorkflow, $allowedPositions);

        $this->createLeaveRequestVariables($leaveRequestWorkflow);
    }

    private function createLeaveRequestStates(Workflow $workflow, array $allowedPositions): void
    {
        $leadState = $this->createWorkflowState(
            workflowId: $workflow->id,
            nameEn: 'lead',
            nameFa: 'سرنخ',
            position: StatePosition::Start,
            order: 1,
            payload: ['color' => 'rgb(205,224,238)']
        );
        $this->assignAllowedOwners($leadState, $allowedPositions);

        $negotiationState = $this->createWorkflowState(
            workflowId: $workflow->id,
            nameEn: 'negotiation',
            nameFa: 'در حال مذاکره',
            position: StatePosition::Middle,
            order: 2,
            payload: ['color' => 'rgb(209,205,238)']
        );
        $this->assignAllowedOwners($negotiationState, $allowedPositions);

        $successState = $this->createWorkflowState(
            workflowId: $workflow->id,
            nameEn: 'success',
            nameFa: 'موفق',
            position: StatePosition::FinalSuccess,
            order: 3,
            payload: ['color' => 'rgb(205,238,222)']
        );
        $this->assignAllowedOwners($successState, $allowedPositions);

        $failedState = $this->createWorkflowState(
            workflowId: $workflow->id,
            nameEn: 'failed',
            nameFa: 'ناموفق',
            position: StatePosition::FinalFailed,
            order: 3,
            payload: ['color' => 'rgb(241, 188, 188)']
        );
        $this->assignAllowedOwners($failedState, $allowedPositions);
    }

    private function createLeaveRequestVariables(Workflow $workflow): void
    {
        $this->createWorkflowVariable(
            workflowId: $workflow->id,
            nameEn: 'Leave date',
            nameFa: 'تاریخ مرخصی',
            type: WorkflowVariablesType::Datetime,
            validation: 'required|date'
        );

        $this->createWorkflowVariable(
            workflowId: $workflow->id,
            nameEn: 'Duration of leave',
            nameFa: 'مدت زمان مرخصی (ساعت)',
            type: WorkflowVariablesType::Integer,
            validation: 'required|numeric',
            description: 'مدت زمان مرخصی بر حسب ساعت'
        );
    }

    private function seedSaleWorkflow(int $ownerId, array $availablePositions): void
    {
        $saleWorkflow = $this->createWorkflow(
            nameEn: 'sale',
            nameFa: 'فروش',
            createdBy: $ownerId,
            type: WorkflowType::SALES,
            maxDuration: 9000
        );

        $allowedPositions = $this->getRandomPositions($availablePositions);
        $this->assignAllowedInitiators($saleWorkflow, $allowedPositions);

        $this->createSaleWorkflowStates($saleWorkflow, $allowedPositions);

        $this->createSaleWorkflowVariables($saleWorkflow);
    }

    /**
     * Create states for Sale workflow
     *
     * @param Workflow $workflow
     * @param array $allowedPositions
     * @return void
     */
    private function createSaleWorkflowStates(Workflow $workflow, array $allowedPositions): void
    {

        $clueState = $this->createWorkflowState(
            workflowId: $workflow->id,
            nameEn: 'clue',
            nameFa: 'سرنخ',
            position: StatePosition::Start,
            order: 1,
            payload: ['color' => 'rgb(233, 233, 233)'],
            maxDuration: 10800
        );
        $this->assignAllowedOwners($clueState, $allowedPositions);

        $negotiationState = $this->createWorkflowState(
            workflowId: $workflow->id,
            nameEn: 'under negotiation',
            nameFa: 'درحال مذاکره',
            position: StatePosition::Middle,
            order: 2,
            payload: ['color' => 'rgb(205,224,238)'],
            maxDuration: 10800
        );
        $this->assignAllowedOwners($negotiationState, $allowedPositions);

        $offerState = $this->createWorkflowState(
            workflowId: $workflow->id,
            nameEn: 'send an offer',
            nameFa: 'ارسال آفر',
            position: StatePosition::Middle,
            order: 3,
            payload: ['color' => 'rgb(226,238,205)'],
            maxDuration: 10800
        );
        $this->assignAllowedOwners($offerState, $allowedPositions);

        $successState = $this->createWorkflowState(
            workflowId: $workflow->id,
            nameEn: 'successful',
            nameFa: 'موفق',
            position: StatePosition::FinalSuccess,
            order: 4,
            payload: ['color' => 'rgb(205,238,222)'],
            maxDuration: 10800
        );
        $this->assignAllowedOwners($successState, $allowedPositions);

        $unsuccessfulState = $this->createWorkflowState(
            workflowId: $workflow->id,
            nameEn: 'unsuccessful',
            nameFa: 'ناموفق',
            position: StatePosition::FinalFailed,
            order: 5,
            payload: ['color' => 'rgb(241, 188, 188)'],
            maxDuration: 10800
        );
        $this->assignAllowedOwners($unsuccessfulState, $allowedPositions);
    }

    private function createSaleWorkflowVariables(Workflow $workflow): void
    {
        $this->createWorkflowVariable(
            $workflow->id,
            'Instagram account ID',
            'آی دی اکانت اینستاگرام',
            WorkflowVariablesType::Integer,
            'required|numeric'
        );

        $this->createWorkflowVariable(
            $workflow->id,
            'User goal',
            'هدف کاربر',
            WorkflowVariablesType::Select,
            'required|string|in:',
            null,
            ['choices' => ['fun' => 'سرگرمی', 'job' => 'کسب درآمد']]
        );
    }

    /**
     * Create a workflow
     *
     * @param string $nameEn
     * @param string $nameFa
     * @param int $createdBy
     * @param WorkflowType $type
     * @param int $maxDuration
     * @return Workflow
     */
    private function createWorkflow(
        string $nameEn,
        string $nameFa,
        int $createdBy,
        WorkflowType $type,
        int $maxDuration
    ): Workflow {
        return Workflow::query()->firstOrCreate(
            ['name_en' => $nameEn],
            [
                'created_by' => $createdBy,
                'name_fa' => $nameFa,
                'max_duration' => $maxDuration,
                'type' => $type->value,
                'is_default' => true,
                'workflow_manager' => SevenGuysSeeder::getRandomUserId(),
                'welcome_message' => ''
            ]
        );
    }

    /**
     * Create a workflow state
     *
     * @param int $workflowId
     * @param string $nameEn
     * @param string $nameFa
     * @param StatePosition $position
     * @param int $order
     * @param array $payload
     * @param int|null $maxDuration
     * @return WorkflowState
     */
    private function createWorkflowState(
        int $workflowId,
        string $nameEn,
        string $nameFa,
        StatePosition $position,
        int $order,
        array $payload,
        ?int $maxDuration = null
    ): WorkflowState {
        $data = [
            'name_fa' => $nameFa,
            'position' => $position->value,
            'order' => $order,
            'is_active' => 1,
            'payload' => $payload,
        ];

        if ($maxDuration !== null) {
            $data['max_duration'] = $maxDuration;
        }

        return WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $workflowId, 'name_en' => $nameEn],
            $data
        );
    }

    /**
     * Create a workflow variable
     *
     * @param int $workflowId
     * @param string $nameEn
     * @param string $nameFa
     * @param WorkflowVariablesType $type
     * @param string $validation
     * @param string|null $description
     * @param array|null $payload
     * @return WorkflowVariable
     */
    private function createWorkflowVariable(
        int $workflowId,
        string $nameEn,
        string $nameFa,
        WorkflowVariablesType $type,
        string $validation,
        ?string $description = null,
        ?array $payload = null
    ): WorkflowVariable {
        $data = [
            'type' => $type->value,
            'name_fa' => $nameFa,
            'validation' => $validation,
        ];

        if ($description !== null) {
            $data['description'] = $description;
        }

        if ($payload !== null) {
            $data['payload'] = $payload;
        }

        return WorkflowVariable::query()->firstOrCreate(
            ['workflow_id' => $workflowId, 'name_en' => $nameEn],
            $data
        );
    }

    /**
     * Get random positions from available positions
     *
     * @param array $availablePositions
     * @param int|null $count
     * @return array
     */
    private function getRandomPositions(array $availablePositions): array
    {
        return (array)Arr::random($availablePositions, rand(1, 3));
    }

    /**
     * Assign allowed initiators to a workflow
     *
     * @param Workflow $workflow
     * @param array $allowedPositions
     * @return void
     */
    private function assignAllowedInitiators(Workflow $workflow, array $allowedPositions): void
    {
        $this->workflowOrdinationService->assignAllowedInitiators($workflow, $allowedPositions);
    }

    /**
     * Assign allowed owners to a workflow state
     *
     * @param WorkflowState $state
     * @param array $allowedPositions
     * @return void
     */
    private function assignAllowedOwners(WorkflowState $state, array $allowedPositions): void
    {
        $this->stateOrdinationService->assignAllowedOwners($state, $allowedPositions);
    }
}
