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
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Tests\WebTestBase;

class CRMCreateFollowupWebTest extends WebTestBase
{
    use WorkflowProvider;
    use WithFaker;

    public function test_followup_creation_with_type_followup(): void
    {
        // Arrange
        $owner = $this->createOwner();
        $workflow = $this->createWorkflow($owner);
        $task = $workflow->tasks->first();
        $channel = $this->faker->randomElement(FollowupChannel::cases())->value;
        $successProbability = $this->faker->randomElement(SuccessProbability::cases())->value;
        $priority = $this->faker->randomElement(TaskPriority::cases())->value;
        $result = $this->faker->word;
        $nextFollowupDate = $this->faker->date;
        // Act
        $response = $this->actingAsAdmin($owner)
            ->post(
                $this->getRoute($task),
                [
                    'channel' => $channel,
                    'state' => $workflow->states->random()->id,
                    'result' => $result,
                    'refer_to_id' => $owner->id,
                    'success_probability' => $successProbability,
                    'priority' => $priority,
                    'next_followup_date' => $nextFollowupDate,
                ]
            );

        // Asserts
        $response->assertOk();
        self::assertTrue($response->json('success'));
        self::assertEquals(
            trans('bpms::success-messages.followup_created'),
            $response->json('message')
        );
        self::assertDatabaseHas(
            (new Followup)->getTable(),
            [
                'task_id' => $task->id,
                'channel' => $channel,
                'success_probability' => $successProbability,
                'type' => FollowupType::Followup,
            ]
        );
        self::assertDatabaseHas(
            $task->getTable(),
            [
                'id' => $task->id,
                'next_followup_date' => $nextFollowupDate,
                'priority' => $priority,
                'owner_id' => $owner->id,
            ]
        );
    }

    public function test_followup_creation_with_type_refer(): void
    {
        // Arrange
        $owner = $this->createOwner();
        $referTo = $this->createOwner();
        $workflow = $this->createWorkflow($owner);
        $task = $workflow->tasks->first();
        $channel = $this->faker->randomElement(FollowupChannel::cases())->value;
        $successProbability = $this->faker->randomElement(SuccessProbability::cases())->value;
        $priority = $this->faker->randomElement(TaskPriority::cases())->value;
        $result = $this->faker->word;
        $nextFollowupDate = $this->faker->date;
        // Act
        $response = $this->actingAsAdmin($owner)
            ->post(
                $this->getRoute($task),
                [
                    'channel' => $channel,
                    'state' => $workflow->states->random()->id,
                    'result' => $result,
                    'refer_to_id' => $referTo->id,
                    'success_probability' => $successProbability,
                    'priority' => $priority,
                    'next_followup_date' => $nextFollowupDate,
                ]
            );

        // Asserts
        $response->assertOk();
        self::assertTrue($response->json('success'));
        self::assertEquals(
            trans('bpms::success-messages.followup_created'),
            $response->json('message')
        );
        self::assertDatabaseHas(
            (new Followup)->getTable(),
            [
                'task_id' => $task->id,
                'channel' => $channel,
                'success_probability' => $successProbability,
                'type' => FollowupType::Refer,
            ]
        );
        self::assertDatabaseHas(
            $task->getTable(),
            [
                'id' => $task->id,
                'next_followup_date' => $nextFollowupDate,
                'priority' => $priority,
                'owner_id' => $referTo->id,
            ]
        );
    }

    public function test_followup_creation_with_failure_reason(): void
    {
        // Arrange
        $owner = $this->createOwner();
        $workflow = $this->createWorkflow($owner);
        $failureReason = FailureReason::factory()
            ->state(['workflow_id' => $workflow->id])
            ->create();
        $failedState = WorkflowState::factory()
            ->state(['workflow_id' => $workflow->id])
            ->withFailedPosition()
            ->create();
        $task = $workflow->tasks->first();
        $channel = $this->faker->randomElement(FollowupChannel::cases())->value;
        $successProbability = SuccessProbability::Low->value;
        $priority = TaskPriority::Low->value;
        $result = $this->faker->word;
        $nextFollowupDate = $this->faker->date;
        // Act
        $response = $this->actingAsAdmin($owner)
            ->post(
                $this->getRoute($task),
                [
                    'channel' => $channel,
                    'state' => $failedState->id,
                    'result' => $result,
                    'refer_to_id' => $owner->id,
                    'success_probability' => $successProbability,
                    'priority' => $priority,
                    'next_followup_date' => $nextFollowupDate,
                    'failureReason' => $failureReason->id,
                ]
            );

        // Asserts
        $response->assertOk();
        self::assertTrue($response->json('success'));
        self::assertEquals(
            trans('bpms::success-messages.followup_created'),
            $response->json('message')
        );
        self::assertDatabaseHas(
            (new Followup)->getTable(),
            [
                'task_id' => $task->id,
                'channel' => $channel,
                'success_probability' => $successProbability,
                'type' => FollowupType::Followup,
            ]
        );
        self::assertDatabaseHas(
            $task->getTable(),
            [
                'id' => $task->id,
                'next_followup_date' => $nextFollowupDate,
                'priority' => $priority,
                'owner_id' => $owner->id,
                'failure_reason_id' => $failureReason->id,
            ]
        );
    }

    public function test_followup_creation_with_notice_message(): void
    {
        // Arrange
        config()->set('services.sms.provider', 'fake_sms');
        Mail::fake();
        $owner = $this->createOwner();
        $workflow = $this->createWorkflow($owner);
        $task = $workflow->tasks->first();
        $channel = $this->faker->randomElement(FollowupChannel::cases())->value;
        $successProbability = $this->faker->randomElement(SuccessProbability::cases())->value;
        $priority = $this->faker->randomElement(TaskPriority::cases())->value;
        $result = $this->faker->word;
        $nextFollowupDate = $this->faker->date;
        $noticeChannel = 'sms';
        $noticeContent = 'تست ارسال پیام';

        // Act
        $response = $this->actingAsAdmin($owner)
            ->post(
                $this->getRoute($task),
                [
                    'channel' => $channel,
                    'state' => $workflow->states->random()->id,
                    'result' => $result,
                    'refer_to_id' => $owner->id,
                    'success_probability' => $successProbability,
                    'priority' => $priority,
                    'next_followup_date' => $nextFollowupDate,
                    'notice_toggle' => 'on',
                    'notice_channel' => $noticeChannel,
                    'notice_content' => $noticeContent,
                ]
            );

        // Asserts
        $response->assertOk();
        self::assertTrue($response->json('success'));
        self::assertEquals(
            trans('bpms::success-messages.followup_created'),
            $response->json('message')
        );
        self::assertDatabaseHas(
            (new Followup)->getTable(),
            [
                'task_id' => $task->id,
                'channel' => $channel,
                'success_probability' => $successProbability,
                'type' => FollowupType::Followup,
            ]
        );
        self::assertDatabaseHas(
            $task->getTable(),
            [
                'id' => $task->id,
                'next_followup_date' => $nextFollowupDate,
                'priority' => $priority,
                'owner_id' => $owner->id,
            ]
        );
        self::assertDatabaseHas(
            (new Followup())->getTable(),
            [
                'task_id' => $task->id,
                'type' => FollowupType::Notice,
                'created_by' => $owner->id,
                'result' => null,
            ]
        );
        self::assertDatabaseHas(
            (new Notification())->getTable(),
            [
                'title' => FollowupNoticeSender::FOLLOWUP_NOTIFICATION_TITLE,
                'type' => NotificationType::Followup,
            ]
        );
    }

    private function getRoute(Task $task): string
    {
        return route(
            'bpms.workflow.followup.store',
            ['task' => $task->id]
        );
    }

    private function createOwner(): User
    {
        return User::factory()
            ->verified()
            ->withPosition('crm_expert')
            ->create();
    }

    private function createWorkflow(User $owner): Workflow
    {
        return $this->provideWorkflow(
            stateCount  : 1,
            taskCount   : 1,
            workflowData: ['type' => WorkflowType::Crm],
            taskData    : ['owner_id' => $owner->id],
            stateData   : fn() => [
                'position' => Arr::random([StatePosition::Start, StatePosition::Middle]),
            ],
        );
    }
}
