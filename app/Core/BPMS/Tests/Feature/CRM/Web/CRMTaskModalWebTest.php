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
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class CRMTaskModalWebTest extends WebTestBase
{
    use WorkflowProvider;

    public function testForDisplayingTheTaskModalInTheCRM(): void
    {
        // Arrange
        $workflow = $this->provideWorkflow(
            stateCount   : 1,
            taskCount    : 1,
            followupCount: 4,
            workflowData : [
                               'type' => WorkflowType::CARE,
                           ],
        );
        $task = $workflow->tasks->first();

        // Act
        $response = $this->actingAsAdmin()
            ->post($this->getRoute($task));

        // Asserts
        $response->assertOk();
        self::assertTrue($response->json('success'));
        $html = $response->json('data.html');
        self::assertNotEmpty($html);
        self::assertTrue(
            str_contains($html, (string) $task->id),
        );
        self::assertTrue(
            str_contains($html, $task->mobile),
        );
        self::assertTrue(
            str_contains($html, $task->full_name),
        );
    }

    private function getRoute(Task $task): string
    {
        return route(
            'bpms.workflow.followup.modal',
            [
                'task' => $task->id,
            ]
        );
    }
}
