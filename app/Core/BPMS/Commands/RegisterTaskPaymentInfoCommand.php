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

namespace App\Core\BPMS\Commands;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use Illuminate\Console\Command;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Command\Command as SymfonyCommand;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class RegisterTaskPaymentInfoCommand extends Command
{
    protected $signature = 'task:register-payment-info';

    protected $description = 'Recording the payment information of the tasks that led to the purchase';

    private ProgressBar $progressBar;

    public function __construct()
    {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle(): int
    {
        $this->info(' ');
        $this->info('Starting ...');

        $baseQuery = $this->getBaseQuery();
        $total = $baseQuery->count();
        if (0 === $total) {
            $this->warn('There is no tasks that led to the purchase.');

            return SymfonyCommand::SUCCESS;
        }

        $this->progressBar->start($total);

        $baseQuery
            ->chunkById(50, function ($results): void {
                foreach ($results as $item) {
                    /** @var Task $task */
                    $task = Task::query()->find($item->task_id);
                    if (null === $task) {
                        continue;
                    }

                    /** @var WorkflowState $stateSuccess */
                    $stateSuccess = WorkflowState::query()
                        ->where('workflow_id', '=', $task->workflow_id)
                        ->where('position', '=', StatePosition::FinalSuccess)
                        ->first()
                    ;

                    $task->update([
                        'payment_id'             => $item->payment_id,
                        'paid_at'                => $item->payment_verified_at,
                        'income'                 => $item->payment_amount,
                        'state_id'               => $stateSuccess->id                     ?? $task->state_id,
                        'current_state_position' => $stateSuccess->position ?? $task->current_state_position,
                    ]);

                    $this->progressBar->advance();
                }
            }, 'task_id')
        ;

        $this->progressBar->finish();

        $this->info(' ');
        $this->info($total . ' task was updated.');
        $this->info('DONE!');

        return SymfonyCommand::SUCCESS;
    }

    private function getBaseQuery(): Builder
    {
        $paymentTable = (new Payment())->getTable();
        $taskTable = (new Task())->getTable();
        $cartItemTable = (new CartItem())->getTable();
        $cartTable = (new Cart())->getTable();
        $userTable = (new User())->getTable();

        return DB::table($cartItemTable)
            ->select([
                         "{$taskTable}.id as task_id",
                         "{$paymentTable}.id as payment_id",
                         "{$paymentTable}.verified_at as payment_verified_at",
                         "{$paymentTable}.amount as payment_amount",
                     ])
            ->join($taskTable, static function ($join) use ($taskTable, $cartItemTable): void {
                $join->on("{$taskTable}.entity_type", '=', "{$cartItemTable}.entity_type")
                    ->on("{$taskTable}.entity_id", '=', "{$cartItemTable}.entity_id");
            })
            ->join($paymentTable, "{$cartItemTable}.cart_id", '=', "{$paymentTable}.cart_id")
            ->join($cartTable, "{$cartTable}.id", '=', "{$cartItemTable}.cart_id")
            ->join($userTable, "{$userTable}.id", '=', "{$cartTable}.user_id")
            ->where(static function (Builder $query) use ($taskTable, $cartTable, $userTable): void {
                $query
                    ->where(static function (Builder $query) use ($taskTable, $cartTable): void {
                        $query->whereNotNull("{$taskTable}.user_id")
                            ->whereRaw("`{$taskTable}`.`user_id` = `{$cartTable}`.`user_id`");
                    })
                    ->orWhere(static function (Builder $query) use ($taskTable, $userTable): void {
                        $query->whereNull("{$taskTable}.user_id")
                            ->where(static function (Builder $query) use ($taskTable, $userTable): void {
                                $query
                                    ->whereRaw("`{$userTable}`.`mobile` = `{$taskTable}`.`mobile`")
                                    ->orWhereRaw("`{$userTable}`.`email` = `{$taskTable}`.`email`");
                            });
                    });
            })
            ->where(static function (Builder $query) use ($cartTable): void {
                $query->where("{$cartTable}.status", '=', CartStatus::PAID->value)
                    ->whereNull("{$cartTable}.deleted_at");
            })
            ->whereNull("{$taskTable}.payment_id");
    }
}
