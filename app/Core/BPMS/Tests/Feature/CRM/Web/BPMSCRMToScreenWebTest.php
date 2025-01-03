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

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Tests\WorkflowProvider;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class BPMSCRMToScreenWebTest extends WebTestBase
{
    use WorkflowProvider;

    public function testRedirectToCrmPageSuccessfully(): void
    {
        // Arrange
        $type            = WorkflowType::Sale;
        $menu            = 'crm';
        $defaultWorkflow = $this->provideData($type);

        // Act
        $response = $this->actingAsAdmin()
            ->get($this->getRoute($type, $menu))
        ;

        // Assert
        $response->assertStatus(302);
        $response->assertRedirect($this->getRedirectedRoute($defaultWorkflow, $menu));
    }

    private function getRoute(
        WorkflowType $type,
        string $menu
    ): string {
        return route(
            'bpms.workflow.toScreen',
            [
                'type' => $type->value,
                'menu' => $menu,
            ]
        );
    }

    private function getRedirectedRoute(
        Workflow $workflow,
        string $menu
    ): string {
        return route(
            'bpms.workflow.screen',
            [
                'workflow' => $workflow->id,
                'menu'     => $menu,
            ]
        );
    }

    private function provideData(WorkflowType $type): Workflow
    {
        $defaultWorkflow = $this->provideWorkflow(
            0,
            0,
            0,
            ['type' => $type, 'is_default' => true]
        );
        $this->provideWorkflow(
            0,
            0,
            0,
            ['type' => $type]
        );
        $this->provideWorkflow(
            0,
            0,
            0,
            ['type' => WorkflowType::Task, 'is_default' => true]
        );

        return $defaultWorkflow;
    }
}
