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

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Criteria\RelatedTaskCriteria;
use App\Core\BPMS\DTOs\FollowupDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\TaskManager\TaskManager;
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
        private TaskRepository $taskRepository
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
            ->first()
        ;

        if (null === $payment || CartStatus::PAID !== $cart->status) {
            return;
        }

        /** @var CartItem $item */
        foreach ($cart->items()->get() as $item) {
            /** @var Task $task */
            $tasks = $this->getRelatedTasks($user, $item);
            if (0 === $tasks->count()) {
                continue;
            }

            // Remove duplicated task and register auto action followup if cart item belonged to more than one task.
            if ($tasks->count() > 1) {
                $primaryTask = $this->getPrimaryTaskAndDeleteDuplicateTasks($tasks);
                // TODO: if state of task is final success.
                $finalSuccessState = $this->getFinalSuccessState($primaryTask);
                if (null === $finalSuccessState) {
                    Log::error("Workflow {$task->workflow->name_en} does not have a final success state.");

                    continue;
                }
                $this->taskToUnderReview(
                    $primaryTask,
                    'این تسک بعد از خرید کاربر به این دلیل که چند تسک تکراری مشابه این تسک وجود داشت در دست بررسی قرار گرفت.'
                );
                $this->referTaskToManager($primaryTask, $finalSuccessState);
                $this->updateTaskStateToSucceed($primaryTask, $finalSuccessState, $payment);

                continue;
            }
            $task = $tasks->first();
            // TODO: if state of task is final success.

            /** @var ?WorkflowState $finalSuccessState */
            $finalSuccessState = $this->getFinalSuccessState($task);
            if (null === $finalSuccessState) {
                Log::error("Workflow {$task->workflow->name_en} does not have a final success state.");

                continue;
            }

            $ownerFollowups = $task->followups->whereNotNull('created_by');

            DB::beginTransaction();

            // Refer task to system if no follow-up has been registered by owners.
            if (0 === $ownerFollowups->count()) {
                $this->referTaskToSystem(
                    $task,
                    $finalSuccessState,
                    'با توجه به اینکه در زمان خرید کاربر، برای تسک هیچ پیگیری ثبت نشده بود تسک به سیستم ارجاع داده شد.'
                );
                $this->updateTaskStateToSucceed($task, $finalSuccessState, $payment);
                DB::commit();

                continue;
            }

            // Refer task to system if the task state was final-failed or final-closed.
            if ($task->state->position->isFinalFailed()) {
                $this->referTaskToSystem(
                    $task,
                    $finalSuccessState,
                    'با توجه به اینکه تسک در زمان خرید کاربر، در وضعیت پایانی ناموفق/بسته بود تسک به سیستم ارجاع داده شد.'
                );
                $this->updateTaskStateToSucceed($task, $finalSuccessState, $payment);
                DB::commit();

                continue;
            }

            // If non-systemic task follow-ups belonged to more than one employee.
            if ($ownerFollowups->groupBy('created_by')->count() > 1) {
                $this->taskToUnderReview(
                    $task,
                    'این تسک بعد از خرید کاربر به این دلیل که بیش از یک کارمند تسک را پیگیری کرده بودند، در دست بررسی قرار گرفت.'
                );
                $this->referTaskToManager($task, $finalSuccessState);
                $this->updateTaskStateToSucceed($task, $finalSuccessState, $payment);
                DB::commit();

                continue;
            }

            // If all non-systemic task follow-ups belonged to one employee.
            $this->updateTaskStateToSucceed($task, $finalSuccessState, $payment);
            DB::commit();
        }
    }

    private function getRelatedTasks(User $user, CartItem $item): Collection
    {
        return $this->taskRepository
            ->pushCriteria(new RelatedTaskCriteria($user->id, $user->mobile, $user->email))
            ->with(['workflow', 'owner'])
            ->where('entity_type', $item->entity_type)
            ->where('entity_id', $item->entity_id)
            ->whereHas('workflow', static function (Builder $query): void {
                $query->where('type', '=', WorkflowType::Sale);
            })
            ->get()
        ;
    }

    private function getPrimaryTaskAndDeleteDuplicateTasks(Collection $tasks): Task
    {
        /** @var Task $primaryTask */
        $primaryTask = $tasks->sortBy('created_at')->first();
        foreach ($tasks->except($primaryTask->id) as $duplicatedTask) {
            DB::beginTransaction();

            /** @var Task $duplicatedTask */
            $followupDTO = (new FollowupDTO(FollowupType::AutoAction))
                ->setPayload([
                    'duplicated_request_data' => array_filter(
                        resolve(TaskManager::class, [
                            'task' => $duplicatedTask,
                        ])->customToArray()
                    ),
                ])
                ->setResult('یک تسک با مشخصات زیر بعد از خرید کاربر به دلیل تکراری بودن حذف شد.')
            ;
            $followup = $primaryTask->prepareFollowup($followupDTO);
            $followup->save();
            $duplicatedTask->delete();
            DB::commit();
        }

        return $primaryTask;
    }

    private function getFinalSuccessState(Task $task): ?WorkflowState
    {
        return WorkflowState::query()
            ->where('workflow_id', '=', $task->workflow_id)
            ->where('position', '=', StatePosition::FinalSuccess)
            ->first()
        ;
    }

    private function referTaskToSystem(Task $task, WorkflowState $finalSuccessState, string $description): void
    {
        $followupDTO = (new FollowupDTO(FollowupType::Refer))
            ->setResult($description)
            ->setStateId($finalSuccessState->id)
        ;
        $followup = $task->prepareFollowup($followupDTO);
        $followup->save();
        $task->owner_id = null;
        $task->save();
    }

    private function updateTaskStateToSucceed(
        Task $task,
        WorkflowState $finalSuccessState,
        Payment $payment
    ): void {
        $followupDTO = (new FollowupDTO(FollowupType::AutoAction))
            ->setResult('با توجه به خرید دوره توسط کاربر وضعیت این تسک به پایانی موفق تغییر پیدا کرد.')
            ->setStateId($finalSuccessState->id)
        ;
        $followup = $task->prepareFollowup($followupDTO);
        $followup->save();

        $task->update([
            'payment_id'             => $payment->id,
            'paid_at'                => $payment->verified_at,
            'income'                 => $payment->amount,
            'state_id'               => $finalSuccessState->id                     ?? $task->state_id,
            'current_state_position' => $finalSuccessState->position ?? $task->current_state_position,
        ]);
    }

    private function taskToUnderReview(Task $task, string $description): void
    {
        $followupDTO = (new FollowupDTO(FollowupType::AutoAction))
            ->setResult($description)
        ;
        $followup = $task->prepareFollowup($followupDTO);
        $followup->save();
        $task->under_review = true;
        $task->save();
    }

    private function referTaskToManager(Task $task, WorkflowState $finalSuccessState): void
    {
        $followupDTO = (new FollowupDTO(FollowupType::Refer))
            ->setReferToId($task->workflow->workflow_manager)
            ->setResult(
                sprintf(
                    'این تسک برای بررسی عامل موفق به %s ارجاع داده شد.',
                    $task->workflow->manager->full_name
                )
            )
            ->setStateId($finalSuccessState->id)
        ;
        $followup = $task->prepareFollowup($followupDTO);
        $followup->save();
        $task->owner_id = $task->workflow->workflow_manager;
        $task->save();
    }
}
