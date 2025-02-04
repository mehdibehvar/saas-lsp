<?php

namespace App\Modules\SalesFlow\Payment\Commands;

use App\Modules\SalesFlow\Cart\Events\SalesFlowCompleted;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentErrorCode;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Actions\GetStatusPayment;
use App\Modules\SalesFlow\Payment\Gateways\Snap\SnapPay;
use App\Modules\SalesFlow\Payment\Services\PayFlow\PayFlowUtils;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class CheckSnapPayments extends Command
{
    protected $signature = 'payment:check-snap-payments';

    protected $description = 'Checked SnapPay payments';

    private ProgressBar $progressBar;

    private int $updateToPaidPaymentCount = 0;

    public function __construct(
        private readonly GetStatusPayment  $getStatusPayment,
        private readonly PayFlowUtils      $payFlowUtils,
    ) {
        parent::__construct();
        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle(): void
    {
        $this->info(' ');
        $this->info('Starting ...');

        $baseQuery = Payment::query()
            ->whereHas('gateway', function (Builder $query) {
                $query->where('driver', '=', SnapPay::DRIVER_NAME);
            })
            ->where('status', '=', PaymentStatus::UNPAID)
        ;

        $this->progressBar->start($baseQuery->count());

        $baseQuery->chunk(
            25,
            function ($payments) {
                foreach ($payments as $payment) {
                    $this->handlePayment($payment);
                    $this->progressBar->advance();
                }
            }
        );

        $this->info(' ');
        $this->info("{$this->updateToPaidPaymentCount} payments updated to paid.");
    }

    private function handlePayment(Payment $payment): void
    {
        try {
            $response = $this->getStatusPayment->sendRequest($payment);
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return;
        }

        if ($response['response']['transactionId'] !== $payment->ref_id) {
            return;
        }

        if ($response['response']['status'] !== config('payment.drivers.snappay.settle_status')) {
            return;
        }

        try {
            DB::beginTransaction();
            $payment->verified_at = now();
            $payment->status = PaymentStatus::PAID;
            $payment->save();
            $user = $payment->cart->user;
            event(new PaymentPaid($payment, $user));
            event(new SalesFlowCompleted($payment->cart, $payment, $user));
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
            $this->payFlowUtils->storeError(PaymentErrorCode::TECHNICAL_FAILED, $exception->getMessage());

            return;
        }

        ++$this->updateToPaidPaymentCount;
    }
}
