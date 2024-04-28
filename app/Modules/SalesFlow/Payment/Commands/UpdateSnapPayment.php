<?php

namespace App\Modules\SalesFlow\Payment\Commands;

use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Actions\UpdatePayment;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Console\Command;

class UpdateSnapPayment extends Command
{
    protected $signature = 'snap:update {payment_id}';

    protected $description = 'Update snap payment';

    public function handle(): void
    {
        $this->info(' ');
        $payment = Payment::query()->find($this->argument('payment_id'));
        $payment->amount = $payment->amount - 1000;
        if (null === $payment) {
            $this->warn('Your payment not found!');
            return;
        }

        if ('snappay' !== $payment->gateway->driver) {
            $this->warn('Your payment gateway is not Snap pay!');
            return;
        }

        try {
            resolve(UpdatePayment::class)->sendRequest($payment);
        } catch (Exception|GuzzleException $e) {
            $this->warn($e->getMessage());
            return;
        }

        $this->info('Your payment has been successfully updated.');
    }
}
