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

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Arr;
use Tests\WebTestBase;

/**
 * @internal
 *
 * @coversNothing
 */
final class CRMCreateCouponFollowupWebTest extends WebTestBase
{
    use WithFaker;
    use WorkflowProvider;

    public static function provideCouponFollowupCreationCases(): iterable
    {
        return [
            'percent_coupon' => [
                'type'  => CouponType::PERCENT->value,
                'value' => 50,
                'capacity' => 145,
            ],
            'amount_coupon' => [
                'type'  => CouponType::AMOUNT->value,
                'value' => 2_000_000,
                'capacity' => 15,
            ],
            'string_value' => [
                'type'  => CouponType::PERCENT->value,
                'value' => '50',
                'capacity' => '12',
            ],
        ];
    }

    /**
     * @dataProvider provideCouponFollowupCreationCases
     */
    public function testCouponFollowupCreation(
        string $type,
        int|string $value,
        int|string $capacity
    ): void {
        // Arrange
        $owner = User::factory()
            ->verified()
            ->withPosition('crm_expert')
            ->create()
        ;
        $workflow = $this->provideWorkflow(
            stateCount  : 1,
            taskCount   : 1,
            workflowData: [
                'type' => WorkflowType::CARE,
            ],
            taskData    : [
                'owner_id' => $owner->id,
            ],
            stateData   : fn () => [
                'position' => Arr::random([StatePosition::Start, StatePosition::Middle]),
            ],
        );
        $task         = $workflow->tasks->first();
        $label        = $this->faker->word;
        $limitPerUser = 1;
        $minCartPrice = 1_000_000;
        $expiresAt    = $this->faker->dateTimeBetween('+1 day', '+30 days')
            ->format('Y-m-d H:i:s')
        ;

        // Act
        $response = $this->actingAsAdmin($owner)
            ->post(
                $this->getRoute($task),
                [
                    'label'               => $label,
                    'type'                => $type,
                    'value'               => $value,
                    'capacity'            => $capacity,
                    'limit_per_user'      => $limitPerUser,
                    'min_cart_price'      => $minCartPrice,
                    'expires_at'          => $expiresAt,
                    'applicable_entities' => [
                        "{$task->entity->getMorphClass()},{$task->entity->getKey()}",
                    ],
                    'applicable_users' => [
                        $owner->id,
                    ],
                ]
            )
        ;

        // Asserts
        $response->assertOk();
        self::assertTrue($response->json('success'));
        self::assertSame(
            trans('bpms::success-messages.followup_created'),
            $response->json('message')
        );
        self::assertDatabaseHas(
            (new Followup())->getTable(),
            [
                'task_id'    => $task->id,
                'type'       => FollowupType::Coupon,
                'created_by' => $owner->id,
                'result'     => trans(
                    'bpms::followup-messages.coupon_followup_registered',
                    [
                        'label' => $label,
                    ]
                ),
            ]
        );
        self::assertDatabaseHas(
            (new Followup())->getTable(),
            [
                'task_id'    => $task->id,
                'type'       => FollowupType::Notice,
                'created_by' => $owner->id,
                'result'     => trans(
                    'bpms::followup-messages.coupon_followup_notice_message',
                    [
                        'full_name' => $task->full_name ?? $task->user->full_name ?? '',
                        'label'     => $label,
                        'product'   => $task->entity_title,
                    ]
                ),
            ]
        );
        self::assertDatabaseHas(
            (new Coupon())->getTable(),
            [
                'creator_id'     => $owner->id,
                'label'          => $label,
                'type'           => $type,
                'value'          => $value,
                'capacity'       => $capacity,
                'limit_per_user' => $limitPerUser,
                'min_cart_price' => $minCartPrice,
                'expires_at'     => $expiresAt,
            ]
        );
    }

    private function getRoute(Task $task): string
    {
        return route(
            'bpms.workflow.followup.coupon',
            [
                'task' => $task->id,
            ]
        );
    }
}
