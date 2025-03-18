<?php

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use App\Core\BPMS\Entities\FailureReason;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Services\FollowupNoticeSender;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationType;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Tests\WebTestBase;

class CRMCreateTaskWebTest extends WebTestBase
{
    use WorkflowProvider;
    use WithFaker;

    public static function taskData(): array
    {
        return [
            'task_pinned' => [
                'pinned' => true,
            ],
            'task_not_pinned' => [
                'pinned' => false,
            ],
            'without_user' => [
                'pinned' => false,
                'withoutUser' => true,
            ],
        ];
    }

    /**
     * @dataProvider taskData
     */
    public function test_create_task_successfully(bool $pinned, bool $withoutUser = false): void
    {
        // Arrange
        $actor = $this->createOwner('crm_manager');
        $workflow = $this->provideWorkflow(
            stateCount  : 1,
            workflowData: ['type' => WorkflowType::CARE],
            taskData    : ['owner_id' => $actor->id],
        );
        $state = $workflow->states->first();
        $data = $this->getDefaultTaskData($state, $pinned);
        if (!$withoutUser) {
            $data = $this->setUser($data);
        }

        // Act
        $response = $this->actingAsClient($actor)
            ->post($this->getRoute($workflow), $data);

        // Asserts
        $response->assertOk();
        $data['owner_id'] = $data['owner'];
        $data['user_id'] = $data['user'] ?? null;
        $data['state_id'] = $data['state'];
        $data['pinned'] = $data['pinned'] ? 1 : 0;
        unset($data['user'], $data['owner'], $data['state'], $data['pinned']);
        $this->assertDatabaseHas((new Task)->getTable(), $data);
    }

    private function getRoute(Workflow $workflow): string
    {
        return route(
            'bpms.workflow.task.store',
            [
                'workflow' => $workflow->id,
            ]
        );
    }

    private function getDefaultTaskData(WorkflowState $state, bool $pinned): array
    {
        $owner = $this->createOwner();
        $product = Product::factory()->create();

        return [
            'owner' => $owner->id,
            'priority' => Arr::random(
                array_column(TaskPriority::cases(), 'value')
            ),
            'next_followup_date' => now()->addMinute(),
            'description' => $this->faker->sentence(),
            'entity_type' => $product->getTable(),
            'entity_id' => $product->id,
            'full_name' => $this->faker()->name(),
            'mobile' => $this->faker('fa_IR')->mobileNumber(),
            'email' => $this->faker->email(),
            'state' => $state->id,
            'pinned' => $pinned ? 'on' : null,
        ];
    }

    private function setUser(array $data): array
    {
        $user = User::factory()->create();
        $data['user'] = $user->id;
        $data['full_name'] = $user->full_name;
        $data['mobile'] = $user->mobile;
        $data['email'] = $user->email;

        return $data;
    }
}
