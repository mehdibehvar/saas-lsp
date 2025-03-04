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

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class CRMGetAvailableOwnersWebTest extends WebTestBase
{
    use WorkflowProvider;

    public function test_get_available_owners_data(): void
    {
        // Arrange
        $actor = $this->createOwner();
        $workflow = $this->provideWorkflow();
        $initiators = Position::factory()
            ->hasEmployees(config('pagination.default_per_page'))
            ->count(5)
            ->create();
        $this->setAllowedInitiators(
            $workflow,
            $initiators->pluck('id')->toArray()
        );

        // Act
        $response = $this->actingAsClient($actor)
            ->get($this->getRoute($workflow));

        // Asserts
        $response->assertOk();
        self::assertNotEmpty($response->json('data'));
        self::assertEmpty($response->json('message'));
    }

    private function getRoute(Workflow $workflow): string
    {
        return route(
            'bpms.workflow.task.available.owners',
            [
                'workflow' => $workflow->id,
            ]
        );
    }
}
