<?php

namespace App\Modules\SalesFlow\Payment\Commands;

use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayFlowManager;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayHasher;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class ReverifyUnpaidPayments extends Command
{
    protected $signature = 'payment:reverify';

    protected $description = 'Reverify unpaid payments.';
    private ProgressBar $progressBar;

    public function __construct(
        private PayHasher $hasher
    ) {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle(): void
    {
        $this->info(' ');
        $this->info('Starting ...');

        $baseQuery = Payment::query()
            ->whereDate('created_at', '=', now())
            ->where('status', '!=', PaymentStatus::PAID)
            ->whereHas('cart', function (Builder $query) {
                $query->where('status', '!=', CartStatus::PAID);
            })
        ;
        $this->progressBar->start($baseQuery->count());
        $baseQuery->chunkById(
            10,
            function ($payments) {
                foreach ($payments as $payment) {
                    /** @var Payment $payment */
                    resolve(PayFlowManager::class, compact('payment'))
                        ->verify($this->hasher->makeHash($payment), $payment->params ?? [])
                    ;
                    $this->progressBar->advance();
                }
            }
        );

        $this->progressBar->finish();
        $this->info('Done.');
    }
}
