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

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Criteria\RelatedTaskCriteria;
use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\CreateFollowup;
use App\Core\BPMS\Services\ReferTaskToManager;
use App\Core\BPMS\Services\ReferTaskToSystem;
use App\Core\BPMS\Utilities\TaskUtility;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegisterTaskPaymentInfo implements ShouldQueue
{
    public function __construct(
        private readonly TaskRepository     $taskRepository,
        private readonly CreateFollowup     $createFollowup,
        private readonly ReferTaskToManager $referTaskToManager,
        private readonly ReferTaskToSystem  $referTaskToSystem
    ) {
    }

    public function handle($event): void
    {
        /** @var Cart $cart */
        $cart = $event->cart;

        /** @var User $user */
        $user = $event->user;

        /** @var Payment $payment */
        $payment = $cart->payments()
            ->where('status', '=', PaymentStatus::PAID)
            ->first();

        if (null === $payment || CartStatus::PAID !== $cart->status) {
            return;
        }

        foreach ($cart->items()->get() as $item) {
            $this->processCartItem($item, $user, $payment);
        }
    }

    private function processCartItem(CartItem $item, User $user, Payment $payment): void
    {
        $tasks = $this->getRelatedTasks($user, $item);
        if (0 === $tasks->count()) {
            return;
        }

        if ($tasks->count() > 1) {
            $primaryTask = $this->getPrimaryTaskAndDeleteDuplicateTasks($tasks);
            $this->handleMultipleTasks($primaryTask, $payment);

            return;
        }

        $task = $tasks->first();
        $this->handleSingleTask($task, $payment);
    }

    private function getRelatedTasks(User $user, CartItem $item): Collection
    {
        return $this->taskRepository
            ->pushCriteria(new RelatedTaskCriteria($user->id, $user->mobile, $user->email))
            ->with(['workflow', 'owner'])
            ->where('entity_type', $item->entity_type)
            ->where('entity_id', $item->entity_id)
            ->where('payment_id', '=', null)
            ->whereHas('workflow', static function (Builder $query): void {
                $query->where('type', '=', WorkflowType::SALES);
            })
            ->get();
    }

    private function getPrimaryTaskAndDeleteDuplicateTasks(Collection $tasks): Task
    {
        $primaryTask = $tasks->sortBy('created_at')->first();

        foreach ($tasks->except($primaryTask->id) as $duplicatedTask) {
            DB::beginTransaction();
            $this->deleteDuplicateTask($duplicatedTask, $primaryTask);
            DB::commit();
        }

        return $primaryTask;
    }

    private function deleteDuplicateTask(Task $duplicatedTask, Task $primaryTask): void
    {
        $followupDTO = new FollowupDTO($primaryTask, FollowupType::AutoAction);
        $followupDTO->payload->duplicatedRequestData = array_filter(
            TaskUtility::toArray($duplicatedTask)
        );
        $followupDTO->result = trans('bpms::task-payment-info.duplicate_task_deleted_description');
        $this->createFollowup->execute($followupDTO);

        $duplicatedTask->delete();
    }

    private function handleMultipleTasks(Task $primaryTask, Payment $payment): void
    {
        $finalSuccessState = $this->getFinalSuccessState($primaryTask);
        if (null === $finalSuccessState) {
            Log::error(
                trans('bpms::task-payment-info.error_no_final_success_state', [
                    'workflow' => $primaryTask->workflow->name_en,
                ])
            );

            return;
        }

        $this->taskToUnderReview($primaryTask, trans('bpms::task-payment-info.multiple_tasks_description'));
        $this->referTaskToManager->refer(
            $primaryTask,
            trans(
                'bpms::task-payment-info.refer_under_review_task_to_manager',
                [
                    'owner' => $primaryTask->workflow->manager->full_name,
                ]
            ),
            $finalSuccessState,
        );
        $this->updateTaskStateToSucceed($primaryTask, $finalSuccessState, $payment);
    }

    private function getFinalSuccessState(Task $task): ?WorkflowState
    {
        return WorkflowState::query()
            ->where('workflow_id', '=', $task->workflow_id)
            ->where('position', '=', StatePosition::FinalSuccess)
            ->first();
    }

    private function taskToUnderReview(Task $task, string $description): void
    {
        $followupDTO = new FollowupDTO($task, FollowupType::AutoAction);
        $followupDTO->result = $description;
        $this->createFollowup->execute($followupDTO);

        $task->under_review = true;
        $task->save();
    }

    private function updateTaskStateToSucceed(Task $task, WorkflowState $finalSuccessState, Payment $payment): void
    {
        $followupDTO = new FollowupDTO($task, FollowupType::AutoAction);
        $followupDTO->result = trans('bpms::task-payment-info.task_success_description');
        $followupDTO->stateId = $finalSuccessState->id;
        $this->createFollowup->execute($followupDTO);

        $task->update([
                          'payment_id' => $payment->id,
                          'paid_at' => $payment->verified_at,
                          'income' => $payment->amount,
                          'state_id' => $finalSuccessState->id ?? $task->state_id,
                          'current_state_position' => $finalSuccessState->position ?? $task->current_state_position,
                      ]);
    }

    private function handleSingleTask(Task $task, Payment $payment): void
    {
        $finalSuccessState = $this->getFinalSuccessState($task);
        if (null === $finalSuccessState) {
            Log::error(sprintf(
                trans('bpms::task-payment-info.error_no_final_success_state'),
                $task->workflow->name_en
            ));

            return;
        }

        DB::beginTransaction();
        $ownerFollowups = $task->followups
            ->whereNotNull('created_by')
            ->whereIn('type', FollowupType::getCriticalFollowupTypes())
        ;

        if ($ownerFollowups->isEmpty()) {
            $this->referTaskToSystem->refer(
                $task,
                trans('bpms::task-payment-info.single_task_no_followup_description'),
                $finalSuccessState,
            );
        } elseif ($task->state->position->isFinalFailed()) {
            $this->referTaskToSystem->refer(
                $task,
                trans('bpms::task-payment-info.single_task_final_failed_description'),
                $finalSuccessState,
            );
        } elseif ($ownerFollowups->groupBy('created_by')->count() > 1) {
            $this->taskToUnderReview(
                $task,
                trans('bpms::task-payment-info.single_task_multiple_employees_description')
            );
            $this->referTaskToManager->refer(
                $task,
                trans(
                    'bpms::task-payment-info.refer_under_review_task_to_manager',
                    [
                        'owner' => $task->workflow->manager->full_name,
                    ]
                ),
                $finalSuccessState,
            );
        }
        $this->updateTaskStateToSucceed($task, $finalSuccessState, $payment);

        DB::commit();
    }
}
