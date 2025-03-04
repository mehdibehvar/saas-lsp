<?php

namespace App\Core\BPMS\Tests\Feature\Workflow\Web;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\WebTestBase;

class CreateWorkflowActionWebTest extends WebTestBase
{
    use WithFaker;

    public function test_create_workflow_works_correctly(): void
    {
        // Arrange
        $initiators = Position::factory()->count(2)->create();

        // Act
        $response = $this->actingAsAdmin()
            ->post(
                $this->getRoute(),
                [
                    'name_fa' => $nameFa = $this->faker->word(),
                    'name_en' => $nameEn = $this->faker->unique()->word(),
                    'max_duration' => $this->faker->randomDigit(),
                    'type' => $type = $this->faker->randomElement(WorkflowType::cases())->value,
                    'allowed_initiators' => $initiatorsIds = $initiators->pluck('id')->toArray(),
                    'workflow_manager' => $this->user->id,
                    'merge_finals_in_one_column' => $mergeFinals = $this->faker->boolean() ? 'on' : null,
                    'duplicates_possible' => $duplicatePossible = $this->faker->boolean() ? 'on' : null,
                ]
            );

        // Asserts
        $response->assertOk();
        $this->assertDatabaseHas((new Workflow())->getTable(), [
            'name_fa' => $nameFa,
            'name_en' => $nameEn,
            'type' => $type,
            'workflow_manager' => $this->user->id,
            'merge_finals_in_one_column' => $mergeFinals === null ? 0 : 1,
            'prevent_duplicates' => $duplicatePossible !== null ? 0 : 1,
        ]);
        $workflow = Workflow::query()->whereNameEn($nameEn)->first();
        $this->assertEquals(
            $workflow->allowedInitiators->pluck('id')->toArray(),
            $initiatorsIds
        );
    }

    private function getRoute(): string
    {
        return route('bpms.workflow.store');
    }
}
