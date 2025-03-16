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

    public static function actors(): iterable
    {
        return [
            'crm_expert' => [
                'position' => 'crm_expert',
            ],
            'crm_manager' => [
                'position' => 'crm_manager',
            ],
        ];
    }

    /**
     * @dataProvider actors
     */
    public function test_followup_creation_with_type_followup(string $positionName): void
    {
        // Arrange
        $owner = $this->createOwner($positionName);
        $workflow = $this->createWorkflow($owner);
        $task = $workflow->tasks->first();
        $followupData = $this->getFollowupData();

        // Act
        $response = $this->actingAsClient($owner)
            ->post(
                $this->getRoute($task),
                array_merge(
                    $followupData,
                    [
                        'state' => $workflow->states->random()->id,
                        'refer_to_id' => $owner->id,
                    ]
                )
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
                'channel' => $followupData['channel'],
                'success_probability' => $followupData['success_probability'],
                'type' => FollowupType::Followup,
            ]
        );
        self::assertDatabaseHas(
            $task->getTable(),
            [
                'id' => $task->id,
                'next_followup_date' => $followupData['next_followup_date'],
                'priority' => $followupData['priority'],
                'owner_id' => $owner->id,
            ]
        );
    }

    /**
     * @dataProvider actors
     */
    public function test_followup_creation_with_type_refer(string $positionName): void
    {
        // Arrange
        $owner = $this->createOwner($positionName);
        $referTo = $this->createOwner('crm_expert');
        $workflow = $this->createWorkflow($owner);
        $task = $workflow->tasks->first();
        $followupData = $this->getFollowupData();

        // Act
        $response = $this->actingAsClient($owner)
            ->post(
                $this->getRoute($task),
                array_merge(
                    $followupData,
                    [
                        'state' => $workflow->states->random()->id,
                        'refer_to_id' => $referTo->id,
                    ]
                )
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
                'channel' => $followupData['channel'],
                'success_probability' => $followupData['success_probability'],
                'type' => FollowupType::Refer,
            ]
        );
        self::assertDatabaseHas(
            $task->getTable(),
            [
                'id' => $task->id,
                'next_followup_date' => $followupData['next_followup_date'],
                'priority' => $followupData['priority'],
                'owner_id' => $referTo->id,
            ]
        );
    }

    /**
     * @dataProvider actors
     */
    public function test_followup_creation_with_failure_reason(string $positionName): void
    {
        // Arrange
        $owner = $this->createOwner($positionName);
        $workflow = $this->createWorkflow($owner);
        $failureReason = FailureReason::factory()
            ->state(['workflow_id' => $workflow->id])
            ->create();
        $failedState = WorkflowState::factory()
            ->state(['workflow_id' => $workflow->id])
            ->withFailedPosition()
            ->create();
        $task = $workflow->tasks->first();
        $followupData = $this->getFollowupData();
        $followupData['success_probability'] = SuccessProbability::Low->value;
        $followupData['priority'] = TaskPriority::Low->value;

        // Act
        $response = $this->actingAsClient($owner)
            ->post(
                $this->getRoute($task),
                array_merge(
                    $followupData,
                    [
                        'state' => $failedState->id,
                        'refer_to_id' => $owner->id,
                        'failureReason' => $failureReason->id,
                    ]
                )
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
                'channel' => $followupData['channel'],
                'success_probability' => $followupData['success_probability'],
                'type' => FollowupType::Followup,
            ]
        );
        self::assertDatabaseHas(
            $task->getTable(),
            [
                'id' => $task->id,
                'next_followup_date' => $followupData['next_followup_date'],
                'priority' => $followupData['priority'],
                'owner_id' => $owner->id,
                'failure_reason_id' => $failureReason->id,
            ]
        );
    }

    /**
     * @dataProvider actors
     */
    public function test_followup_creation_with_notice_message(string $positionName): void
    {
        // Arrange
        config()->set('services.sms.provider', 'fake_sms');
        Mail::fake();
        $owner = $this->createOwner($positionName);
        $workflow = $this->createWorkflow($owner);
        $task = $workflow->tasks->first();
        $followupData = $this->getFollowupData();
        $noticeChannel = 'sms';
        $noticeContent = 'تست ارسال پیام';

        // Act
        $response = $this->actingAsClient($owner)
            ->post(
                $this->getRoute($task),
                array_merge(
                    $followupData,
                    [
                        'state' => $workflow->states->random()->id,
                        'refer_to_id' => $owner->id,
                        'notice_toggle' => 'on',
                        'notice_channel' => $noticeChannel,
                        'notice_content' => $noticeContent,
                    ]
                )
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
                'channel' => $followupData['channel'],
                'success_probability' => $followupData['success_probability'],
                'type' => FollowupType::Followup,
            ]
        );
        self::assertDatabaseHas(
            $task->getTable(),
            [
                'id' => $task->id,
                'next_followup_date' => $followupData['next_followup_date'],
                'priority' => $followupData['priority'],
                'owner_id' => $owner->id,
            ]
        );
        self::assertDatabaseHas(
            (new Followup)->getTable(),
            [
                'task_id' => $task->id,
                'type' => FollowupType::Notice,
                'created_by' => $owner->id,
                'result' => null,
            ]
        );
        self::assertDatabaseHas(
            (new Notification)->getTable(),
            [
                'title' => FollowupNoticeSender::FOLLOWUP_NOTIFICATION_TITLE,
                'type' => NotificationType::Followup,
            ]
        );
    }

    public function test_task_cannot_be_referred_by_non_owner(): void
    {
        // Arrange
        $owner = $this->createOwner('crm_manager');
        $actor = $this->createOwner('crm_manager');
        $referTo = $this->createOwner('crm_expert');
        $workflow = $this->createWorkflow($owner);
        $task = $workflow->tasks->first();
        $followupData = $this->getFollowupData();

        // Act
        $response = $this->actingAsClient($actor)
            ->post(
                $this->getRoute($task),
                array_merge(
                    $followupData,
                    [
                        'state' => $workflow->states->random()->id,
                        'refer_to_id' => $referTo->id,
                    ]
                )
            );

        // Asserts
        $response->assertForbidden();
        $this->assertEquals(
            trans('bpms::error-messages.cannot_change_follower'),
            $response->json('message'),
        );
    }

    private function getRoute(Task $task): string
    {
        return route(
            'bpms.workflow.followup.store',
            ['task' => $task->id]
        );
    }

    private function createWorkflow(User $owner): Workflow
    {
        return $this->provideWorkflow(
            stateCount  : 1,
            taskCount   : 1,
            workflowData: ['type' => WorkflowType::CARE],
            taskData    : ['owner_id' => $owner->id],
            stateData   : fn() => [
                'position' => Arr::random([StatePosition::Start, StatePosition::Middle]),
            ],
        );
    }

    private function getFollowupData(): array
    {
        return [
            'channel' => $this->faker->randomElement(FollowupChannel::cases())->value,
            'success_probability' => $this->faker->randomElement(SuccessProbability::cases())->value,
            'priority' => $this->faker->randomElement(TaskPriority::cases())->value,
            'result' => $this->faker->word,
            'next_followup_date' => now()->addSeconds(random_int(9999, 99999))->format('Y-m-d H:i:s'),
        ];
    }
}
