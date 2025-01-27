<?php

namespace App\Modules\SalesFlow\Receivable\Listeners;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Receivable\Events\CashInvoicePaid;
use App\Modules\SalesFlow\Receivable\Events\InvoiceInstallmentPaid;
use App\Modules\SalesFlow\Receivable\Events\InvoiceInstallmentsTotallyPaid;
use Illuminate\Contracts\Events\Dispatcher;

class InvoiceEventDispatcher
{
    public function __construct(
        private readonly Dispatcher $dispatcher,
    ) {
    }

    public function handle(PaymentPaid $event): void
    {
        $cart = $event->payment->cart;
        if ($cart->type->isCart()) {
            return;
        }

        if (! $cart->is_installment) {
            $this->dispatcher->dispatch(
                new CashInvoicePaid(
                    invoice: $cart,
                    payment: $event->payment,
                    user   : $event->user,
                )
            );

            return;
        }

        $this->dispatcher->dispatch(
            new InvoiceInstallmentPaid(
                invoice: $cart,
                payment: $event->payment,
                user   : $event->user,
            )
        );

        if ($this->invoiceIsFullyPaid($cart)) {
            $this->dispatcher->dispatch(
                new InvoiceInstallmentsTotallyPaid(
                    invoice: $cart,
                    user: $event->user,
                )
            );
        }
    }

    public function invoiceIsFullyPaid(Cart $invoice): bool
    {
        return $invoice->final_price === (int) $invoice->payments()
                ->where('status', '=', PaymentStatus::PAID)
                ->sum('amount');
    }
}
