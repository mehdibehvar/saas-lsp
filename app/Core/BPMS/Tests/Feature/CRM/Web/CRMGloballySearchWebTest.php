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

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class CRMGloballySearchWebTest extends WebTestBase
{
    use WorkflowProvider;

    public static function searchParamsProvider(): array
    {
        return [
            'search_id' => [
                'type'      => WorkflowType::GENERAL,
                'column'    => 'id',
                'searchKey' => '1123123',
            ],
            'search_user_id' => [
                'type'      => WorkflowType::CARE,
                'column'    => 'user_id',
                'searchKey' => '5123123',
            ],
            'search_email' => [
                'type'      => WorkflowType::SALES,
                'column'    => 'email',
                'searchKey' => 'test@gmail.com',
            ],
            'search_mobile' => [
                'type'      => WorkflowType::REQUEST,
                'column'    => 'mobile',
                'searchKey' => '0987654321',
            ],
            'search_name' => [
                'type'      => WorkflowType::SALES,
                'column'    => 'full_name',
                'searchKey' => 'تستر',
            ],
        ];
    }

    /**
     * @dataProvider searchParamsProvider
     */
    public function test_globally_search_with_different_param(
        WorkflowType $workflowType,
        string $column,
        string $searchKey,
    ): void {
        // Arrange
        $workflow = $this->provideWorkflow(
            stateCount: 1,
            taskCount: 3,
            workflowData: [
                'type' => $workflowType,
            ]
        );
        $task = $this->createTask($workflow, $column, $searchKey);

        // Act
        $response = $this->actingAsAdmin()
            ->post(
                $this->getRoute(),
                [
                    'type' => $workflowType->value,
                    's'    => $searchKey,
                ]
            )
        ;

        // Asserts
        $response->assertOk();
        self::assertTrue($response->json('success'));
        $html = $response->json('data.html');
        self::assertNotEmpty($html);
        self::assertTrue(
            str_contains($html, (string) $task->id),
        );
    }

    private function getRoute(): string
    {
        return route('bpms.workflow.globallySearch');
    }

    private function createTask(Workflow $workflow, string $column, string $searchKey): Task
    {
        if ('user_id' === $column) {
            return Task::factory()
                ->state([
                    'workflow_id' => $workflow->id,
                ])
                ->forUser([
                    'id' => $searchKey,
                ])
                ->create()
            ;
        }

        return Task::factory()
            ->state(
                [
                    'workflow_id' => $workflow->id,
                    $column       => $searchKey,
                ]
            )
            ->create()
        ;
    }
}
