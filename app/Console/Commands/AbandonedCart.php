<?php

namespace App\Console\Commands;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\BPMS\Services\TaskDispatcher\AutomaticTaskDispatcher;
use App\Criteria\JsonContainsCriteria;
use App\Modules\HLMS\Repositories\CourseRepository;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\Shop\Repositories\ProductRepository as ShopProductRespository;
use Carbon\Carbon;
use Illuminate\Console\Command;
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

    private ProgressBar $progressBar;

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
                Carbon::now()->addHours(-1 * ($from)),
                '<='
            );

        $this->progressBar->start($this->cartRepo->count());

        $this->cartRepo->with([
            'user',
            'items',
            'payments',
        ]);

        $workflow = $this->workflowRepo->where('type', WorkflowType::Sale)->first();

        $this->cartRepo
            ->chunk(15, function ($results, $page) use ($workflow) {

                foreach ($results as $cart) {
                    if(is_null($cart->user->mobile)) {
                        $this->warn(
                            $cart->user->id.
                            ' has not mobile. tasks need mobile'
                        );
                        continue;
                    }

                    $this->taskRepo->newQuery();
                    $old = $this->taskRepo->pushCriteria(
                        resolve(JsonContainsCriteria::class, [
                            'column' => 'payload',
                            'expr'   => [
                                'source' => 'cart:' . $cart->id,
                            ],
                        ])
                    )->first();
                    
                    if (!is_null($old)) {
                        continue;
                    }

                    $task = new Task();

                    $productIDs   = $cart->items->pluck('entity_id')
                        ->toArray();
                        
                    $expenProduct = match ($cart->items->first()->entity_type) {
                        'lms_products' =>
                        $this->productRepo->newQuery()
                            ->orderBy('price', 'DESC')
                            ->whereIn('id', $productIDs)
                            ->first(),
                        'shop_products' =>
                        $this->shopProductRepo->newQuery()
                            ->orderBy('price', 'DESC')
                            ->whereIn('id', $productIDs)
                            ->first(),
                        'hlms_products' =>
                        $this->hlmsProductRepo->newQuery()
                            ->orderBy('price', 'DESC')
                            ->whereIn('id', $productIDs)
                            ->first(),
                        default         => null
                    };

                    if (is_null($expenProduct)) {
                        continue;
                    }

                    $desc = 'کاربر این سبد خرید را ' . nice_remaining_time($cart->created_at) . ' ایجاد کرده است.';
                    $desc .= '\n\n آیتم‌های سبد ایشان عبارت است از:';
                    foreach ($cart->items as $key => $value) {
                        $desc .= '\n -' . $key . ': ';
                        $desc .= $value->title;
                    }
                    if (!empty($cart->payments)) {
                        foreach ($cart->payments as $payment) {
                            $desc .= '\n\n ایشان یکبار برای پرداخت ' . nice_remaining_time($payment->created_at) . ' اقدام کرده است.';
                            $desc .= '\n --- وضعیت پرداخت: ' . $payment->status->toPersian();
                        }
                    }

                    $taskData = (new TaskDTO($cart->user->fullname, $cart->user->mobile))
                        ->setEmail($cart->user->email)
                        ->setUserId($cart->user->id)
                        ->setEntityType($cart->items->first()->entity_type)
                        ->setEntityId($expenProduct->id)
                        ->setDescription($desc)
                        ->setVariableValues([
                            'target' => 'cart',
                            'source' => 'cart',
                        ])
                        ->setPayload([
                            'timeToCall' => null,
                            'source'     => 'cart:' . $cart->id,
                        ])
                    ;

                    $task->prepareTask($workflow, $taskData)->save();
                    event(new CreatedTask($task));
                    AutomaticTaskDispatcher::dispatch($task);

                    $this->progressBar->advance();
                }

            });

        $this->info('');

        return Command::SUCCESS;
    }
}
