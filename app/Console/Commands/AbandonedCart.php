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

namespace App\Console\Commands;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\BPMS\Services\TaskDispatcher\AutomaticTaskDispatcher;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use App\Criteria\JsonContainsCriteria;
use App\Modules\HLMS\Repositories\CourseRepository;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\Shop\Repositories\ProductRepository as ShopProductRespository;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class AbandonedCart extends Command
{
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
        private CartRepository $cartRepo,
        private ProductRepository $productRepo,
        private ShopProductRespository $shopProductRepo,
        private CourseRepository $hlmsProductRepo,
        private WorkflowRepository $workflowRepo,
        private TaskRepository $taskRepo,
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

        $this->cartRepo->whereNot('status', CartStatus::PAID->value)
            ->where(
                'created_at',
                Carbon::now()->addHours(-1 * ($from + $for)),
                '>='
            )
            ->where(
                'created_at',
                Carbon::now()->addHours(-1 * $from),
                '<='
            )
        ;

        $this->progressBar->start($this->cartRepo->count());

        $this->cartRepo->with([
            'user',
            'items',
            'payments',
        ]);

        $workflow = $this->workflowRepo
            ->where('type', WorkflowType::Sale)
            ->where('name_en', 'abandoned-cart')
            ->first()
        ;

        if (null === $workflow) {
            $this->error('Workflow not found!');

            return Command::FAILURE;
        }

        $this->cartRepo
            ->chunk(15, function ($results, $page) use ($workflow): void {
                foreach ($results as $cart) {
                    if (null === $cart->user->mobile) {
                        $this->warn(
                            $cart->user->id .
                            ' has not mobile. tasks need mobile'
                        );

                        continue;
                    }

                    if ($this->taskExists($cart)) {
                        continue;
                    }

                    $task = $this->generateTask($cart, $workflow);
                    if (null !== $task) {
                        $this->progressBar->advance();
                    }
                }
            })
        ;

        $this->info('');

        return Command::SUCCESS;
    }

    private function taskExists(Cart $cart): bool
    {
        $this->taskRepo->newQuery();
        $old = $this->taskRepo->pushCriteria(
            resolve(JsonContainsCriteria::class, [
                'column' => 'payload',
                'expr'   => [
                    'source' => 'cart:' . $cart->id,
                ],
            ])
        )->first();

        return null !== $old;
    }

    private function generateTask(Cart $cart, Workflow $workflow): ?Task
    {
        $expenProduct = $this->getExpensiveCartProduct($cart);
        if (null === $expenProduct) {
            return null;
        }

        $desc     = $this->generateTaskDescription($cart);
        $taskData = new TaskDTO($cart->user->full_name, $cart->user->mobile);
        $taskData->email = $cart->user->email;
        $taskData->userId = $cart->user->id;
        $taskData->entityType = $cart->items->first()->entity_type;
        $taskData->entityId = $expenProduct->id;
        $taskData->description = $desc;
        $taskData->variableValues = ['source' => 'cart'];
        $taskData->payload = ['timeToCall' => null, 'source' => "cart:{$cart->id}"];

        $task = resolve(TaskManager::class, ['task' => new Task()])
            ->prepare($workflow, $taskData);
        $task->save();
        event(new CreatedTask($task));
        AutomaticTaskDispatcher::dispatch($task);

        return $task;
    }

    private function getExpensiveCartProduct(Cart $cart): ?Model
    {
        $productID = $cart->items->sortByDesc('price')
            ->first()->entity_id
        ;

        return match ($cart->items->first()->entity_type) {
            'lms_products' => $this->productRepo->newQuery()
                ->where('id', $productID)
                ->first(),
            'shop_products' => $this->shopProductRepo->newQuery()
                ->where('id', $productID)
                ->first(),
            'hlms_products' => $this->hlmsProductRepo->newQuery()
                ->where('id', $productID)
                ->first(),
            default => null
        };
    }

    private function generateTaskDescription(Cart $cart): string
    {
        $desc = 'این سبد در ' . to_jalali_date($cart->created_at, '%A، %d %B %Y ساعت H:i') . ' شامل آیتم‌های زیر ایجاد شده است:';
        foreach ($cart->items as $key => $value) {
            $desc .= '<br /> ' . ($key + 1) . '- ';
            $desc .= match ($cart->items->first()->entity_type) {
                'lms_products'  => $value->entity->title,
                'shop_products' => $value->entity->title_fa,
                'hlms_products' => $value->entity->name_fa,
            };
            $desc .= ' به قیمت ' . nice_price($value->price);
        }
        if (!empty($cart->payments)) {
            $desc .= '<br />';
            foreach ($cart->payments as $payment) {
                $desc .= '<br /> در تاریخ '
                    . to_jalali_date($cart->created_at, '%A، %d %B %Y ساعت H:i')
                    . ' برای پرداخت اقدام '
                    . ($payment->status == PaymentStatus::UNPAID ? ' ناموفق ' : ' موفق ')
                    . ' کرده است.'
                    . ' شناسه پرداخت:'. $payment->id;
            }
        }

        return $desc;
    }
}
