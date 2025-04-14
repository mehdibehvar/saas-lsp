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

namespace App\Modules\SalesFlow\Cart\Commands;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\BPMS\Services\CreateTask;
use App\Core\BPMS\Services\DistributionTask\Exceptions\DispatchException;
use App\Core\BPMS\Services\DistributionTask\TaskDispatcher;
use App\Models\Contracts\BaseModelContract;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\Console\Command\Command as SymfonyCommand;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class RegisterTaskAbandonedCart extends Command
{
    private const ABANDONED_CART = 'abandoned-cart';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'abandoned-cart:task-it {from=6} {for=6}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    private ProgressBar $progressBar;

    public function __construct(
        private readonly CartRepository $cartRepo,
        private readonly WorkflowRepository $workflowRepo,
        private readonly TaskRepository $taskRepo,
        private readonly Dispatcher $dispatcher,
        private readonly CreateTask $createTask,
        private readonly TaskDispatcher $taskDispatcher,
    ) {
        parent::__construct();
        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $from = (int) $this->argument('from');
        $for  = (int) $this->argument('for');
        $this->applyCartQuery($from, $for);

        $this->progressBar->start($this->cartRepo->count());

        $this->cartRelationsInjection();

        $workflow = $this->findAbandonedCartWorkflow();
        if (null === $workflow) {
            $this->error('Abandoned cart workflow not found!');

            return SymfonyCommand::FAILURE;
        }

        $this->cartRepo
            ->chunkById(15, function ($results, $page) use ($workflow): void {
                foreach ($results as $cart) {
                    if (!$this->createTaskForAbandonedCart($cart, $workflow)) {
                        continue;
                    }

                    $this->progressBar->advance();
                }
            })
        ;

        $this->info('');

        return SymfonyCommand::SUCCESS;
    }

    private function findMostExpensiveCartProduct(Cart $cart): ?Model
    {
        $mainItem = $cart->items
            ->sortByDesc('price')
            ->first()
        ;

        return $mainItem?->entity;
    }

    private function generateTaskDescription(Cart $cart): string
    {
        $desc = sprintf(
            'این سبد در %s شامل آیتم‌های زیر ایجاد شده است:',
            to_jalali_date($cart->created_at, '%A، %d %B %Y ساعت H:i')
        );

        /** @var CartItem $value */
        foreach ($cart->items as $key => $value) {
            $desc .= '<br /> ' . ($key + 1) . '- ';
            $desc .= sprintf(
                '%s به قیمت %s',
                $value->entity_title,
                nice_price($value->price),
            );
        }
        if (!empty($cart->payments)) {
            $desc .= '<br />';
            foreach ($cart->payments as $payment) {
                $desc .= '<br />';
                $desc .= sprintf(
                    'در تاریخ %s برای پرداخت اقدام %s کرده است. شناسه پرداخت: %d',
                    to_jalali_date($cart->created_at, '%A، %d %B %Y ساعت H:i'),
                    $payment->status->toPersian(),
                    $payment->id,
                );
            }
        }

        return $desc;
    }

    private function applyCartQuery(int $from, int $for): void
    {
        $this->cartRepo
            ->whereNot('status', CartStatus::PAID->value)
            ->where(
                'created_at',
                '>=',
                Carbon::now()->addHours(-1 * ($from + $for))
            )
            ->where(
                'created_at',
                '<=',
                Carbon::now()->addHours(-1 * $from)
            )
        ;
    }

    private function cartRelationsInjection(): void
    {
        $this->cartRepo
            ->with([
                'user',
                'items',
                'payments',
            ])
        ;
    }

    private function findAbandonedCartWorkflow(): ?BaseModelContract
    {
        return $this->workflowRepo
            ->where('type', WorkflowType::SALES)
            ->where('name_en', self::ABANDONED_CART)
            ->first()
        ;
    }

    private function createTaskForAbandonedCart(Cart $cart, Workflow $workflow): bool
    {
        if (null === $cart->user->mobile) {
            $this->warn(
                $cart->user->id .
                ' has not mobile. tasks need mobile'
            );

            return false;
        }

        $mostExpensiveProduct = $this->findMostExpensiveCartProduct($cart);
        if (null === $mostExpensiveProduct) {
            return false;
        }

        try {
            $taskData = $this->getTaskData($workflow, $cart, $mostExpensiveProduct);
            $taskData->followupDescription = trans('bpms::followup-messages.created_task_for_abandoned_cart');
            $task = $this->createTask->execute($taskData);
        } catch (\RuntimeException $exception) {
            return false;
        }

        try {
            $this->taskDispatcher->dispatch($task);
        } catch (DispatchException $exception) {
            $this->warn($exception->getMessage());
        }

        return true;
    }

    private function getTaskData(
        Workflow $workflow,
        Cart $cart,
        BaseModelContract $targetModel
    ): TaskDTO {
        $taskData = new TaskDTO(
            workflow: $workflow,
            mobile: $cart->user->mobile,
            fullName: $cart->user->full_name,
        );
        $taskData->email       = $cart->user->email;
        $taskData->userId      = $cart->user->id;
        $taskData->entityType  = $targetModel->getMorphClass();
        $taskData->entityId    = $targetModel->getKey();
        $taskData->description = $this->generateTaskDescription($cart);
        $taskData->sourceTitle = 'سبد رها شده';
        $taskData->sourceType  = $cart->getMorphClass();
        $taskData->sourceId    = $cart->id;

        return $taskData;
    }
}
