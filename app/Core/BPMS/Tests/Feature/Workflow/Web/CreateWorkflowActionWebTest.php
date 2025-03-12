<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\Web;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

class CreateWorkflowActionWebTest extends WebTestBase
{
    use WithFaker;

    public function test_create_workflow_works_correctly(): void
    {
        // Arrange
        $user = $this->createPlatformOwner();
        $initiators = Position::factory()->count(2)->create();
        $initiatorsIds = $initiators->pluck('id')->toArray();
        $data = $this->provideWorkflowData($user, $initiatorsIds);

        // Act
        $response = $this->actingAsAdmin($user)
            ->post($this->getRoute(), $data);

        // Asserts
        $response->assertOk();
        $this->assertCreatedWorkflow($data);
        $workflow = Workflow::query()->whereNameEn($data['name_en'])->first();
        $this->assertEquals(
            $workflow->allowedInitiators->pluck('id')->toArray(),
            $initiatorsIds
        );
    }

    public function test_create_workflow_failed_when_initiators_dose_not_exists(): void
    {
        // Arrange
        $user = $this->createPlatformOwner();
        $data = $this->provideWorkflowData($user, null);

        // Act
        $response = $this->actingAsAdmin($user)
            ->post($this->getRoute(), $data);

        // Asserts
        $response->assertUnprocessable();
        $this->assertNotEmpty($response->json('errors'));
        $this->assertNotFalse(
            array_search(
                'allowed_initiators',
                data_get($response->json('errors'), '*.field')
            )
        );
    }

    private function getRoute(): string
    {
        return route('bpms.workflow.store');
    }

    private function assertCreatedWorkflow(array $data): void
    {
        $this->assertDatabaseHas((new Workflow)->getTable(), [
            'name_fa' => $data['name_fa'],
            'name_en' => $data['name_en'],
            'type' => $data['type'],
            'workflow_manager' => $this->user->id,
            'merge_finals_in_one_column' => $data['merge_finals_in_one_column'] === null ? 0 : 1,
            'prevent_duplicates' => $data['duplicates_possible'] !== null ? 0 : 1,
        ]);
    }

    private function provideWorkflowData(User $user, ?array $initiatorsIds): array
    {
        return [
            'name_fa' => $this->faker->word(),
            'name_en' => $this->faker->unique()->word(),
            'max_duration' => $this->faker->randomDigit(),
            'type' => $this->faker->randomElement(WorkflowType::cases())->value,
            'allowed_initiators' => $initiatorsIds,
            'workflow_manager' => $user->id,
            'merge_finals_in_one_column' => $this->faker->boolean() ? 'on' : null,
            'duplicates_possible' => $this->faker->boolean() ? 'on' : null,
        ];
    }
}
