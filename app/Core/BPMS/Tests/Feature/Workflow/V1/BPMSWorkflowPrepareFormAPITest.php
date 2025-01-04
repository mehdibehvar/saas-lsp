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

namespace App\Core\BPMS\Tests\Feature\Workflow\V1;

use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\APITestBase;
use Tests\APITestInterface;

/**
 * @internal
 *
 * @coversNothing
 */
final class BPMSWorkflowPrepareFormAPITest extends APITestBase implements APITestInterface
{
    use WorkflowProvider;

    public function testPrepareWorkflowFormData(): void
    {
        // Arrange
        $clientVariablesCount = 4;
        $workflow             = $this->provideWorkflow(clientVariablesCount: $clientVariablesCount);

        // Act
        $response = $this->actingAsGuess()
            ->getJson($this->getRoute($workflow->name_en))
        ;

        // Assert
        $data = $response->json('data');
        $response->assertOk();
        self::assertSame(
            ['id', 'name_en', 'name_fa', 'welcome_message', 'variables'],
            array_keys($data)
        );
        self::assertSame($workflow->id, $data['id']);
        self::assertSame($workflow->name_en, $data['name_en']);
        self::assertCount($clientVariablesCount, $data['variables']);
    }

    private function getRoute(string $workflowNameEn): string
    {
        return route(
            'api.workflow.form',
            [
                'workflow' => $workflowNameEn,
            ]
        );
    }
}
