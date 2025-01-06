<?php

declare(strict_types=1);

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

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Core\User\Entities\User;
use Illuminate\Support\Arr;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class CRMManualDispatchedWebTest extends WebTestBase
{
    use WorkflowProvider;

    public static function manualDispatcherDataProvider(): array
    {
        return [
            'pinned' => [
                'ownerSelector' => Arr::random(OwnerSelectorMap::forManualDispatcher())->value,
                'datetimeSelector' => Arr::random(DatetimeSelectorMap::cases())->value,
                'pinned' => 'on',
            ],
            'unpinned' => [
                'ownerSelector' => Arr::random(OwnerSelectorMap::forManualDispatcher())->value,
                'datetimeSelector' => Arr::random(DatetimeSelectorMap::cases())->value,
                'pinned' => null,
            ],
            'random_owner_selector' => [
                'ownerSelector' => OwnerSelectorMap::Random->value,
                'datetimeSelector' => Arr::random(DatetimeSelectorMap::cases())->value,
                'pinned' => random_int(0, 1) == 0 ? 'on' : null,
            ],
            'balance_owner_selector' => [
                'ownerSelector' => OwnerSelectorMap::Balance->value,
                'datetimeSelector' => Arr::random(DatetimeSelectorMap::cases())->value,
                'pinned' => random_int(0, 1) == 0 ? 'on' : null,
            ],
            'most_idle_owner_selector' => [
                'ownerSelector' => OwnerSelectorMap::MostIdle->value,
                'datetimeSelector' => Arr::random(DatetimeSelectorMap::cases())->value,
                'pinned' => random_int(0, 1) == 0 ? 'on' : null,
            ],
            'least_lead_owner_selector' => [
                'ownerSelector' => OwnerSelectorMap::LeastLead->value,
                'datetimeSelector' => Arr::random(DatetimeSelectorMap::cases())->value,
                'pinned' => random_int(0, 1) == 0 ? 'on' : null,
            ],
            'last_follower_owner_selector' => [
                'ownerSelector' => OwnerSelectorMap::LastFollower->value,
                'datetimeSelector' => Arr::random(DatetimeSelectorMap::cases())->value,
                'pinned' => random_int(0, 1) == 0 ? 'on' : null,
            ],
            'in_the_moment_datetime_selector' => [
                'ownerSelector' => Arr::random(OwnerSelectorMap::forManualDispatcher())->value,
                'datetimeSelector' => DatetimeSelectorMap::InTheMoment->value,
                'pinned' => random_int(0, 1) == 0 ? 'on' : null,
            ],
            'most_idle_datetime_selector' => [
                'ownerSelector' => Arr::random(OwnerSelectorMap::forManualDispatcher())->value,
                'datetimeSelector' => DatetimeSelectorMap::MostIdle->value,
                'pinned' => random_int(0, 1) == 0 ? 'on' : null,
            ],
            'after_one_hour_datetime_selector' => [
                'ownerSelector' => Arr::random(OwnerSelectorMap::forManualDispatcher())->value,
                'datetimeSelector' => DatetimeSelectorMap::AfterOneHour->value,
                'pinned' => random_int(0, 1) == 0 ? 'on' : null,
            ],
            'after_on_day_datetime_selector' => [
                'ownerSelector' => Arr::random(OwnerSelectorMap::forManualDispatcher())->value,
                'datetimeSelector' => DatetimeSelectorMap::AfterOneDay->value,
                'pinned' => random_int(0, 1) == 0 ? 'on' : null,
            ],
        ];
    }

    /**
     * @dataProvider manualDispatcherDataProvider
     */
    public function test_manual_dispatching_action(
        string      $ownerSelector,
        string      $datetimeSelector,
        null|string $pinned,
    ): void {
        // Arrange
        $workflow = $this->provideWorkflow(
            workflowData: ['type' => WorkflowType::Crm],
        );
        $this->setDistributionPlan($workflow);
        $workflow->save();
        $states = WorkflowState::factory()
            ->state(fn() => [
                'workflow_id' => $workflow->id,
                'position' => Arr::random([StatePosition::Start, StatePosition::Middle]),
            ])
            ->count(1)
            ->create();
        /** @var Task $undistributedTask */
        $undistributedTask = Task::factory()
            ->state(fn() => [
                'workflow_id' => $workflow->id,
                'next_followup_date' => null,
                'owner_id' => null,
                'state_id' => $states->random()->getKey(),
            ])
            ->create();
        $selectedOwner = User::factory()
            ->verified()
            ->withPosition('crm_expert')
            ->create();

        // Act
        $response = $this->actingAsAdmin()
            ->post(
                $this->getRoute($workflow),
                [
                    'task_ids' => "{$undistributedTask->id},",
                    'owners' => [$selectedOwner->id],
                    'verify' => 'on',
                    'pinned' => $pinned,
                    'owner_selector' => $ownerSelector,
                    'datetime_selector' => $datetimeSelector,
                ]
            );

        // Asserts
        $response->assertOk();
        $undistributedTask->refresh();
        $this->assertEquals($selectedOwner->id, $undistributedTask->owner_id);
        $this->assertNotNull($undistributedTask->next_followup_date);
    }

    private function getRoute(Workflow $workflow): string
    {
        return route(
            'bpms.workflow.manualDistribution',
            [
                'workflow' => $workflow->id,
            ]
        );
    }
}
