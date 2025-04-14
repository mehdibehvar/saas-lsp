<?php

namespace App\Core\BPMS\Tests\Integration;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\General\Utilities\DBUtilities;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Services\EntitiesMapService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class RegisterTaskPaymentInfoTest extends TestCase
{
    /** @test */
    public function the_case_the_payment_not_paid()
    {
        // Arrange
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $cart = Cart::factory()
            ->state([
                        'user_id' => $user->id,
                        'status' => CartStatus::PENDING,
                    ])
            ->hasItems(
                1,
                [
                    'entity_type' => $product->getMorphClass(),
                    'entity_id' => $product->id,
                ]
            )
            ->has(
                Payment::factory()
                    ->forGateway()
                    ->state([
                                'status' => PaymentStatus::UNPAID,
                                'verified_at' => now()->subDay(),
                            ]),
            )
            ->create();
        $workflow = Workflow::factory()
            ->state(['type' => WorkflowType::SALES])
            ->hasStates(1, ['position' => StatePosition::Start])
            ->hasStates(1, ['position' => StatePosition::FinalSuccess])
            ->forManager()
            ->forCreator()
            ->create();
        $state = $workflow->states
            ->where('position', '=', StatePosition::Start)
            ->first();

        $task = Task::factory()
            ->state([
                        'workflow_id' => $workflow->id,
                        'user_id' => $user->id,
                        'state_id' => $state->id,
                        'current_state_position' => $state->position,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'owner_id' => $owner->id,
                    ])
            ->forCreator()
            ->create();

        Followup::factory()
            ->state([
                        'task_id' => $task->id,
                        'created_by' => $owner->id,
                        'before_state_id'  => $state->id,
                        'type' => Arr::random([FollowupType::Followup, FollowupType::Refer, FollowupType::Notice]),
                    ])
            ->count($followupCount = 2)
            ->create();

        // Action
        event(
            new SalesFlowCompleted(
                cart: $cart,
                payment: $cart->payments->first(),
                user: $user,
            )
        );

        $task->refresh();

        // Assert
        $this->assertEquals($followupCount, $task->followups()->count());
        $this->assertEquals(0, $task->followups()->where('type', '=', FollowupType::AutoAction)->count());

        $this->assertFalse($task->under_review);
        $this->assertEquals($state->position, $task->current_state_position);
        $this->assertEquals($state->id, $task->state_id);
        $this->assertEquals(null, $task->payment_id);
        $this->assertEquals(null, $task->paid_at);
    }

    /** @test */
    public function the_case_does_not_exist_any_task_for_the_buyer_user()
    {
        // Arrange
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $cart = Cart::factory()
            ->state([
                        'user_id' => $user->id,
                        'status' => CartStatus::PAID,
                    ])
            ->hasItems(
                1,
                [
                    'entity_type' => $product->getMorphClass(),
                    'entity_id' => $product->id,
                ]
            )
            ->has(
                Payment::factory()
                    ->forGateway()
                    ->state([
                                'status' => PaymentStatus::PAID,
                                'verified_at' => now()->subDay(),
                            ]),
            )
            ->create();
        $workflow = Workflow::factory()
            ->state(['type' => WorkflowType::SALES])
            ->hasStates(1, ['position' => StatePosition::Start])
            ->hasStates(1, ['position' => StatePosition::FinalSuccess])
            ->forManager()
            ->forCreator()
            ->create();
        $state = $workflow->states
            ->where('position', '=', StatePosition::Start)
            ->first();
        $tasks = Task::factory()
            ->state([
                        'workflow_id' => $workflow->id,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'current_state_position' => $state->position,
                        'state_id' => $state->id,
                    ])
            ->forUser()
            ->forOwner()
            ->forCreator()
            ->count(3)
            ->create();

        // Action
        event(
            new SalesFlowCompleted(
                cart: $cart,
                payment: $cart->payments->first(),
                user: $user,
            )
        );

        foreach ($tasks as $task) {
            /** @var Task $task */
            $task->refresh();

            $this->assertFalse($task->under_review);
            $this->assertEquals(0, $task->followups()->count());
            $this->assertEquals($state->id, $task->state_id);
            $this->assertEquals($state->position, $task->current_state_position);
            $this->assertEquals(null, $task->payment_id);
            $this->assertEquals(null, $task->paid_at);
        }
    }

    /** @test */
    public function the_case_where_there_is_no_successful_final_state_for_the_workflow()
    {
        // Arrange
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $cart = Cart::factory()
            ->state([
                        'user_id' => $user->id,
                        'status' => CartStatus::PAID,
                    ])
            ->hasItems(
                1,
                [
                    'entity_type' => $product->getMorphClass(),
                    'entity_id' => $product->id,
                ]
            )
            ->has(
                Payment::factory()
                    ->forGateway()
                    ->state([
                                'status' => PaymentStatus::PAID,
                                'verified_at' => now()->subDay(),
                            ]),
            )
            ->create();
        $workflow = Workflow::factory()
            ->state(['type' => WorkflowType::SALES])
            ->hasStates(1, ['position' => StatePosition::Start])
            ->hasStates(1, ['position' => StatePosition::FinalFailed])
            ->hasStates(1, ['position' => StatePosition::FinalClosed])
            ->forManager()
            ->forCreator()
            ->create();
        $state = $workflow->states
            ->where('position', '=', StatePosition::Start)
            ->first();
        $task = Task::factory()
            ->state([
                        'workflow_id' => $workflow->id,
                        'user_id' => $user->id,
                        'state_id' => $state->id,
                        'current_state_position' => $state->position,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'owner_id' => $owner->id,
                    ])
            ->forCreator()
            ->create();

        // Action
        event(
            new SalesFlowCompleted(
                cart: $cart,
                payment: $cart->payments->first(),
                user: $user,
            )
        );

        $task->refresh();

        $this->assertFalse($task->under_review);
        $this->assertEquals(0, $task->followups()->count());
        $this->assertEquals($state->id, $task->state_id);
        $this->assertEquals($state->position, $task->current_state_position);
        $this->assertEquals(null, $task->payment_id);
        $this->assertEquals(null, $task->paid_at);
    }

    /** @test */
    public function the_case_no_follow_up_has_been_registered_by_owners()
    {
        // Arrange
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $cart = Cart::factory()
            ->state([
                        'user_id' => $user->id,
                        'status' => CartStatus::PAID,
                    ])
            ->hasItems(
                1,
                [
                    'entity_type' => $product->getMorphClass(),
                    'entity_id' => $product->id,
                ]
            )
            ->has(
                Payment::factory()
                    ->forGateway()
                    ->state([
                                'status' => PaymentStatus::PAID,
                                'verified_at' => now()->subDay(),
                            ]),
            )
            ->create();
        $workflow = Workflow::factory()
            ->state(['type' => WorkflowType::SALES])
            ->hasStates(1, ['position' => StatePosition::Start])
            ->hasStates(1, ['position' => StatePosition::FinalSuccess])
            ->forManager()
            ->forCreator()
            ->create();
        $state = $workflow->states
            ->where('position', '=', StatePosition::Start)
            ->first();

        $task = Task::factory()
            ->state([
                        'workflow_id' => $workflow->id,
                        'user_id' => $user->id,
                        'before_state_id' => $state->id,
                        'current_state_position' => $state->position,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'owner_id' => $owner->id,
                    ])
            ->forCreator()
            ->create();

        Followup::factory()
            ->state([
                        'task_id' => $task->id,
                        'created_by' => null,
                        'before_state_id' => $state->id,
                        'type' => FollowupType::AutoAction,
                    ])
            ->count($followupCount = 2)
            ->create();

        // Action
        event(
            new SalesFlowCompleted(
                cart: $cart,
                payment: $cart->payments->first(),
                user: $user,
            )
        );

        $task->refresh();
        $finalSuccessState = WorkflowState::query()
            ->where('workflow_id', '=', $task->workflow_id)
            ->where('position', '=', StatePosition::FinalSuccess)
            ->first();
        $successPayment = $cart->payments()
            ->where('status', '=', PaymentStatus::PAID)
            ->first();

        // Assert
        $this->assertEquals($followupCount + 2, $task->followups()->count());
        $this->assertEquals(1, $task->followups()->where('type', '=', FollowupType::Refer)->count());
        $this->assertEquals($followupCount + 1, $task->followups()
            ->where('type', '=', FollowupType::AutoAction)
            ->count());

        $this->assertFalse($task->under_review);
        $this->assertEquals(null, $task->owner_id);
        $this->assertEquals($finalSuccessState->position, $task->current_state_position);
        $this->assertEquals($finalSuccessState->id, $task->state_id);
        $this->assertEquals($successPayment->id, $task->payment_id);
        $this->assertEquals($successPayment->verified_at, $task->paid_at);
    }

    /** @test */
    public function the_case_task_state_was_final_failed()
    {
        // Arrange
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $cart = Cart::factory()
            ->state([
                        'user_id' => $user->id,
                        'status' => CartStatus::PAID,
                    ])
            ->hasItems(
                1,
                [
                    'entity_type' => $product->getMorphClass(),
                    'entity_id' => $product->id,
                ]
            )
            ->has(
                Payment::factory()
                    ->forGateway()
                    ->state([
                                'status' => PaymentStatus::PAID,
                                'verified_at' => now()->subDay(),
                            ]),
            )
            ->create();
        $workflow = Workflow::factory()
            ->state(['type' => WorkflowType::SALES])
            ->hasStates(1, ['position' => StatePosition::Start])
            ->hasStates(1, ['position' => StatePosition::FinalSuccess])
            ->hasStates(1, ['position' => StatePosition::FinalFailed])
            ->forManager()
            ->forCreator()
            ->create();
        $state = $workflow->states
            ->where('position', '=', StatePosition::FinalFailed)
            ->first();

        $task = Task::factory()
            ->state([
                        'workflow_id' => $workflow->id,
                        'user_id' => $user->id,
                        'state_id' => $state->id,
                        'current_state_position' => $state->position,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'owner_id' => $owner->id,
                    ])
            ->forCreator()
            ->create();

        Followup::factory()
            ->state([
                        'task_id' => $task->id,
                        'created_by' => $owner->id,
                        'before_state_id' => $state->id,
                        'type' => Arr::random([FollowupType::Followup, FollowupType::Notice]),
                    ])
            ->count($followupCount = 2)
            ->create();

        // Action
        event(
            new SalesFlowCompleted(
                cart: $cart,
                payment: $cart->payments->first(),
                user: $user,
            )
        );

        $task->refresh();
        $finalSuccessState = WorkflowState::query()
            ->where('workflow_id', '=', $task->workflow_id)
            ->where('position', '=', StatePosition::FinalSuccess)
            ->first();
        $successPayment = $cart->payments()
            ->where('status', '=', PaymentStatus::PAID)
            ->first();

        // Assert
        $this->assertEquals($followupCount + 2, $task->followups()->count());
        $this->assertEquals(1, $task->followups()->where('type', '=', FollowupType::Refer)->count());
        $this->assertEquals(1, $task->followups()->where('type', '=', FollowupType::AutoAction)->count());

        $this->assertFalse($task->under_review);
        $this->assertEquals(null, $task->owner_id);
        $this->assertEquals($finalSuccessState->position, $task->current_state_position);
        $this->assertEquals($finalSuccessState->id, $task->state_id);
        $this->assertEquals($successPayment->id, $task->payment_id);
        $this->assertEquals($successPayment->verified_at, $task->paid_at);
    }

    /** @test */
    public function the_case_task_state_was_final_closed()
    {
        // Arrange
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $cart = Cart::factory()
            ->state([
                        'user_id' => $user->id,
                        'status' => CartStatus::PAID,
                    ])
            ->hasItems(
                1,
                [
                    'entity_type' => $product->getMorphClass(),
                    'entity_id' => $product->id,
                ]
            )
            ->has(
                Payment::factory()
                    ->forGateway()
                    ->state([
                                'status' => PaymentStatus::PAID,
                                'verified_at' => now()->subDay(),
                            ]),
            )
            ->create();
        $workflow = Workflow::factory()
            ->state(['type' => WorkflowType::SALES])
            ->hasStates(1, ['position' => StatePosition::Start])
            ->hasStates(1, ['position' => StatePosition::FinalSuccess])
            ->hasStates(1, ['position' => StatePosition::FinalClosed])
            ->forManager()
            ->forCreator()
            ->create();
        $state = $workflow->states
            ->where('position', '=', StatePosition::FinalClosed)
            ->first();

        $task = Task::factory()
            ->state([
                        'workflow_id' => $workflow->id,
                        'user_id' => $user->id,
                        'state_id' => $state->id,
                        'current_state_position' => $state->position,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'owner_id' => $owner->id,
                    ])
            ->forCreator()
            ->create();

        Followup::factory()
            ->state([
                        'task_id' => $task->id,
                        'created_by' => $owner->id,
                        'before_state_id' => $state->id,
                        'type' => Arr::random([FollowupType::Followup, FollowupType::Notice]),
                    ])
            ->count($followupCount = 2)
            ->create();

        // Action
        event(
            new SalesFlowCompleted(
                cart: $cart,
                payment: $cart->payments->first(),
                user: $user,
            )
        );

        $task->refresh();
        $finalSuccessState = WorkflowState::query()
            ->where('workflow_id', '=', $task->workflow_id)
            ->where('position', '=', StatePosition::FinalSuccess)
            ->first();
        $successPayment = $cart->payments()
            ->where('status', '=', PaymentStatus::PAID)
            ->first();

        // Assert
        $this->assertEquals($followupCount + 2, $task->followups()->count());
        $this->assertEquals(1, $task->followups()->where('type', '=', FollowupType::Refer)->count());
        $this->assertEquals(1, $task->followups()->where('type', '=', FollowupType::AutoAction)->count());

        $this->assertFalse($task->under_review);
        $this->assertEquals(null, $task->owner_id);
        $this->assertEquals($finalSuccessState->position, $task->current_state_position);
        $this->assertEquals($finalSuccessState->id, $task->state_id);
        $this->assertEquals($successPayment->id, $task->payment_id);
        $this->assertEquals($successPayment->verified_at, $task->paid_at);
    }

    /** @test */
    public function the_case_non_systemic_task_follow_ups_belonged_to_more_than_one_employee()
    {
        // Arrange
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $cart = Cart::factory()
            ->state([
                        'user_id' => $user->id,
                        'status' => CartStatus::PAID,
                    ])
            ->hasItems(
                1,
                [
                    'entity_type' => $product->getMorphClass(),
                    'entity_id' => $product->id,
                ]
            )
            ->has(
                Payment::factory()
                    ->forGateway()
                    ->state([
                                'status' => PaymentStatus::PAID,
                                'verified_at' => now()->subDay(),
                            ]),
            )
            ->create();
        $workflow = Workflow::factory()
            ->state(['type' => WorkflowType::SALES])
            ->hasStates(1, ['position' => StatePosition::Start])
            ->hasStates(1, ['position' => StatePosition::FinalSuccess])
            ->hasStates(1, ['position' => StatePosition::FinalClosed])
            ->forManager()
            ->forCreator()
            ->create();
        $state = $workflow->states
            ->where('position', '=', StatePosition::Start)
            ->first();

        /** @var Task $task */
        $task = Task::factory()
            ->state([
                        'workflow_id' => $workflow->id,
                        'user_id' => $user->id,
                        'state_id' => $state->id,
                        'current_state_position' => $state->position,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'owner_id' => $owner->id,
                    ])
            ->forCreator()
            ->create();

        $ownerFollowups = Followup::factory()
            ->state([
                        'task_id' => $task->id,
                        'before_state_id' => $state->id,
                        'created_by' => $owner->id,
                        'type' => Arr::random([FollowupType::Followup, FollowupType::Notice]),
                    ])
            ->count(2)
            ->create();

        $otherFollowups = Followup::factory()
            ->state([
                        'task_id' => $task->id,
                        'before_state_id' => $state->id,
                        'type' => Arr::random([FollowupType::Followup, FollowupType::Notice]),
                    ])
            ->forCreator()
            ->count(rand(1, 3))
            ->create();
        $followupCount = $ownerFollowups->count() + $otherFollowups->count();

        // Action
        event(
            new SalesFlowCompleted(
                cart: $cart,
                payment: $cart->payments->first(),
                user: $user,
            )
        );

        $task->refresh();
        $finalSuccessState = WorkflowState::query()
            ->where('workflow_id', '=', $task->workflow_id)
            ->where('position', '=', StatePosition::FinalSuccess)
            ->first();
        $successPayment = $cart->payments()
            ->where('status', '=', PaymentStatus::PAID)
            ->first();

        // Assert
        $this->assertEquals($followupCount + 3, $task->followups()->count());
        $this->assertEquals(1, $task->followups()->where('type', '=', FollowupType::Refer)->count());
        $this->assertEquals(2, $task->followups()->where('type', '=', FollowupType::AutoAction)->count());

        $this->assertTrue($task->under_review);
        $this->assertEquals($workflow->workflow_manager, $task->owner_id);
        $this->assertEquals($finalSuccessState->position, $task->current_state_position);
        $this->assertEquals($finalSuccessState->id, $task->state_id);
        $this->assertEquals($successPayment->id, $task->payment_id);
        $this->assertEquals($successPayment->verified_at, $task->paid_at);
    }

    /** @test */
    public function the_case_only_one_person_has_followed_up_and_task_state_is_start()
    {
        // Arrange
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $cart = Cart::factory()
            ->state([
                        'user_id' => $user->id,
                        'status' => CartStatus::PAID,
                    ])
            ->hasItems(
                1,
                [
                    'entity_type' => $product->getMorphClass(),
                    'entity_id' => $product->id,
                ]
            )
            ->has(
                Payment::factory()
                    ->forGateway()
                    ->state([
                                'status' => PaymentStatus::PAID,
                                'verified_at' => now()->subDay(),
                            ]),
            )
            ->create();
        $workflow = Workflow::factory()
            ->state(['type' => WorkflowType::SALES])
            ->hasStates(1, ['position' => StatePosition::Start])
            ->hasStates(1, ['position' => StatePosition::FinalSuccess])
            ->forManager()
            ->forCreator()
            ->create();
        $state = $workflow->states
            ->where('position', '=', StatePosition::Start)
            ->first();

        $task = Task::factory()
            ->state([
                        'workflow_id' => $workflow->id,
                        'user_id' => $user->id,
                        'state_id' => $state->id,
                        'current_state_position' => $state->position,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'owner_id' => $owner->id,
                    ])
            ->forCreator()
            ->create();

        Followup::factory()
            ->state([
                        'task_id' => $task->id,
                        'created_by' => $owner->id,
                        'before_state_id' => $state->id,
                        'type' => Arr::random([FollowupType::Followup, FollowupType::Refer, FollowupType::Notice]),
                    ])
            ->count($followupCount = 2)
            ->create();

        // Action
        event(
            new SalesFlowCompleted(
                cart: $cart,
                payment: $cart->payments->first(),
                user: $user,
            )
        );

        $task->refresh();
        $finalSuccessState = WorkflowState::query()
            ->where('workflow_id', '=', $task->workflow_id)
            ->where('position', '=', StatePosition::FinalSuccess)
            ->first();
        $successPayment = $cart->payments()
            ->where('status', '=', PaymentStatus::PAID)
            ->first();

        // Assert
        $this->assertEquals($followupCount + 1, $task->followups()->count());
        $this->assertEquals(1, $task->followups()->where('type', '=', FollowupType::AutoAction)->count());

        $this->assertFalse($task->under_review);
        $this->assertEquals($finalSuccessState->position, $task->current_state_position);
        $this->assertEquals($finalSuccessState->id, $task->state_id);
        $this->assertEquals($successPayment->id, $task->payment_id);
        $this->assertEquals($successPayment->verified_at, $task->paid_at);
    }

    /** @test */
    public function the_case_exists_duplicated_task()
    {
        // Arrange
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $owner = User::factory()->create();
        $owner2 = User::factory()->create();
        $cart = Cart::factory()
            ->state([
                        'user_id' => $user->id,
                        'status' => CartStatus::PAID,
                    ])
            ->hasItems(
                1,
                [
                    'entity_type' => $product->getMorphClass(),
                    'entity_id' => $product->id,
                ]
            )
            ->has(
                Payment::factory()
                    ->forGateway()
                    ->state([
                                'status' => PaymentStatus::PAID,
                                'verified_at' => now()->subDay(),
                            ]),
            )
            ->create();
        $workflow = Workflow::factory()
            ->state(['type' => WorkflowType::SALES])
            ->hasStates(1, ['position' => StatePosition::Start])
            ->hasStates(1, ['position' => StatePosition::Middle])
            ->hasStates(1, ['position' => StatePosition::FinalSuccess])
            ->forManager()
            ->forCreator()
            ->create();
        $state = $workflow->states
            ->where('position', '=', StatePosition::Start)
            ->first();
        $state2 = $workflow->states
            ->where('position', '=', StatePosition::Middle)
            ->first();

        $task = Task::factory()
            ->state([
                        'workflow_id' => $workflow->id,
                        'user_id' => $user->id,
                        'state_id' => $state->id,
                        'current_state_position' => $state->position,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'owner_id' => $owner->id,
                        'created_at' => now()->subDay()
                    ])
            ->forCreator()
            ->create();

        $task2 = Task::factory()
            ->state([
                        'workflow_id' => $workflow->id,
                        'user_id' => $user->id,
                        'state_id' => $state2->id,
                        'current_state_position' => $state2->position,
                        'entity_type' => $product->getMorphClass(),
                        'entity_id' => $product->id,
                        'owner_id' => $owner2->id,
                        'created_at' => now()
                    ])
            ->forCreator()
            ->create();

        Followup::factory()
            ->state([
                        'task_id' => $task->id,
                        'created_by' => $owner->id,
                        'before_state_id' => $state->id,
                        'type' => Arr::random([FollowupType::Followup, FollowupType::Notice]),
                    ])
            ->count($followupCount = 2)
            ->create();

        Followup::factory()
            ->state([
                        'task_id' => $task2->id,
                        'created_by' => $owner2->id,
                        'before_state_id' => $state->id,
                        'type' => Arr::random([FollowupType::Followup, FollowupType::Notice]),
                    ])
            ->count(2)
            ->create();

        // Action
        event(
            new SalesFlowCompleted(
                cart: $cart,
                payment: $cart->payments->first(),
                user: $user,
            )
        );

        $task->refresh();
        $finalSuccessState = WorkflowState::query()
            ->where('workflow_id', '=', $task->workflow_id)
            ->where('position', '=', StatePosition::FinalSuccess)
            ->first();
        $successPayment = $cart->payments()
            ->where('status', '=', PaymentStatus::PAID)
            ->first();

        // Assert
        $this->assertEquals($followupCount + 4, $task->followups()->count());
        $this->assertEquals(3, $task->followups()->where('type', '=', FollowupType::AutoAction)->count());
        $this->assertEquals(1, $task->followups()->where('type', '=', FollowupType::Refer)->count());

        $this->assertNull(Task::query()->find($task2->id));
        $this->assertTrue($task->under_review);

        $this->assertEquals($finalSuccessState->position, $task->current_state_position);
        $this->assertEquals($finalSuccessState->id, $task->state_id);
        $this->assertEquals($successPayment->id, $task->payment_id);
        $this->assertEquals($successPayment->verified_at, $task->paid_at);
    }

    protected function setUp(): void
    {
        parent::setUp();
        if (!DBUtilities::isPlatformLoaded()) {
            Artisan::call('init:project');
        }
        EntitiesMapService::enforceMorphMap();
    }
}
