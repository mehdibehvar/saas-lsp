<?php

namespace App\Core\BPMS\Tests\Feature\CRM\Web;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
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

class CRMCreateNoticeFollowupWebTest extends WebTestBase
{
    use WorkflowProvider;
    use WithFaker;

    public static function followupNoticeDataProvider(): iterable
    {
        return [
            'send_sms_notice' => [
                'channel' => FollowupChannel::Sms->value,
                'message' => 'شماره #user.mobile# که اسمت رو هم نمی دونم، خرید دوره های ما لیاقت می خواد، می فهمی لیاقت',
                'email_title' => null,
            ],
            'send_email_notice' => [
                'channel' => FollowupChannel::Email->value,
                'message' => 'آقای #user.full_name#، بفرما تخفیف هم گذاشتیم روی دوره دیگه چی می خوای؟',
                'email_title' => 'برای آخرین بار، دیگه چونه نزن',
            ],
        ];
    }

    /**
     * @dataProvider followupNoticeDataProvider
     */
    public function test_notice_followup_creation_for_task_with_user(
        string $channel,
        string $message,
        ?string $emailTitle
    ): void {
        // Arrange
        config()->set('services.sms.provider', 'fake_sms');
        Mail::fake();
        $owner = $this->createOwner();
        $workflow = $this->provideWorkflow(
            stateCount  : 1,
            taskCount   : 1,
            workflowData: ['type' => WorkflowType::Crm],
            taskData    : ['owner_id' => $owner->id],
            stateData   : fn() => [
                'position' => Arr::random([StatePosition::Start, StatePosition::Middle]),
            ],
        );
        $task = $workflow->tasks->first();

        // Act
        $response = $this->actingAsAdmin($owner)
            ->post(
                $this->getRoute($task),
                [
                    'channel' => $channel,
                    'content' => $message,
                    'email_title' => $emailTitle,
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
                'type' => FollowupType::Notice,
                'created_by' => $owner->id,
                'result' => null,
            ]
        );
        self::assertDatabaseHas(
            (new Notification())->getTable(),
            [
                'title' => FollowupNoticeSender::FOLLOWUP_NOTIFICATION_TITLE,
                'subject' => $emailTitle,
                'type' => NotificationType::Followup,
            ]
        );
    }

    /**
     * @dataProvider followupNoticeDataProvider
     */
    public function test_notice_followup_creation_for_task_without_user(
        string $channel,
        string $message,
        ?string $emailTitle
    ): void {
        // Arrange
        config()->set('services.sms.provider', 'fake_sms');
        Mail::fake();
        $owner = $this->createOwner();
        $workflow = $this->provideWorkflow(
            stateCount  : 1,
            taskCount   : 1,
            workflowData: ['type' => WorkflowType::Crm],
            taskData    : ['owner_id' => $owner->id, 'user_id' => null],
            stateData   : fn() => [
                'position' => Arr::random([StatePosition::Start, StatePosition::Middle]),
            ],
        );
        $task = $workflow->tasks->first();

        // Act
        $response = $this->actingAsAdmin($owner)
            ->post(
                $this->getRoute($task),
                [
                    'channel' => $channel,
                    'content' => $message,
                    'email_title' => $emailTitle,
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
                'type' => FollowupType::Notice,
                'created_by' => $owner->id,
                'result' => null,
            ]
        );
        self::assertDatabaseHas(
            (new Notification())->getTable(),
            [
                'title' => FollowupNoticeSender::FOLLOWUP_NOTIFICATION_TITLE,
                'subject' => $emailTitle,
                'type' => NotificationType::Followup,
            ]
        );
    }

    private function getRoute(Task $task): string
    {
        return route(
            'bpms.workflow.followup.sendMessage',
            ['task' => $task->id]
        );
    }
}
