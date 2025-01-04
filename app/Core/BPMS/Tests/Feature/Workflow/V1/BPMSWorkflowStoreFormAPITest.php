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

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\APITestBase;
use Tests\APITestInterface;

/**
 * @internal
 *
 * @coversNothing
 */
final class BPMSWorkflowStoreFormAPITest extends APITestBase implements APITestInterface
{
    use WithFaker;
    use WorkflowProvider;

    public function testStoreUserRequestViaWorkflowForm(): void
    {
        // Arrange
        setting()->set([
            'crm_has_email_field' => false,
        ]);
        $taskCount            = Task::query()->count();
        $lmsProduct           = Product::factory()->create();
        $clientVariablesCount = 2;
        $workflow             = $this->provideWorkflow(clientVariablesCount: $clientVariablesCount);
        $userRequestData      = [
            'full_name'   => $this->faker->name,
            'mobile'      => $this->faker('fa_IR')->mobileNumber,
            'entity_type' => $lmsProduct->getMorphClass(),
            'entity_id'   => $lmsProduct->id,
            'source_title' => 'فرم فرایند در سایت',
        ];

        // Act
        $response = $this->actingAsGuess()
            ->postJson($this->getRoute($workflow->name_en), $userRequestData)
        ;

        // Assert
        $response->assertOk();
        self::assertSame(
            trans('bpms::success-messages.consultation_request_successfully_registered'),
            $response->json('message'),
        );
        self::assertSame($taskCount + 1, Task::query()->count());
    }

    private function getRoute(string $workflowNameEn): string
    {
        return route(
            'api.workflow.form.store',
            [
                'workflow' => $workflowNameEn,
            ]
        );
    }
}
