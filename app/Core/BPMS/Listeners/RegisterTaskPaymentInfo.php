<?php

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegisterTaskPaymentInfo implements ShouldQueue
{
    public function handle($event)
    {
        /** @var Cart $cart */
        $cart = $event->cart;
        /** @var User $user */
        $user = $event->user;
        /** @var Payment $payment */
        $payment = $cart->payments()
            ->where('status', '=', PaymentStatus::PAID)
            ->first();

        if (is_null($payment) || CartStatus::PAID != $cart->status) {
            return;
        }

        DB::beginTransaction();
        try {

            /** @var CartItem $item */
            foreach ($cart->items()->get() as $item) {
                /** @var Task $task */
                $task = Task::relatedTask($user->id, $user->mobile, $user->email)
                    ->where('entity_type', '=', $item->entity_type)
                    ->where('entity_id', '=', $item->entity_id)
                    ->first();
                if (is_null($task)) {
                    continue;
                }
                /** @var WorkflowState $stateSuccess */
                $stateSuccess = WorkflowState::query()
                    ->where('workflow_id', '=', $task->workflow_id)
                    ->where('position', '=', StatePosition::FinalSuccess)
                    ->first();

                $task->update([
                    'payment_id' => $payment->id,
                    'paid_at' => $payment->verified_at,
                    'income' => $payment->amount,
                    'state_id' => $stateSuccess->id ?? $task->state_id,
                    'current_state_position' => $stateSuccess->position ?? $task->current_state_position,
                ]);
            }

        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
        }
        DB::commit();
    }
}
