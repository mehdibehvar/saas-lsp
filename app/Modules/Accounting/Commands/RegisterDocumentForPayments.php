<?php

namespace App\Modules\Accounting\Commands;

use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Listeners\RegisterAccountingDocument;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class RegisterDocumentForPayments extends Command
{
    protected $signature = 'payment:register-document';

    protected $description = 'Register accounting document for payments that do not have documents';

    private ProgressBar $progressBar;

    public function __construct()
    {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');

        // check accounts exists.
        if (AccountingAccount::query()->count() <= 0) {
            $this->warn('accounting_accounts table is empty!');
            $this->warn('Ended!');

            return;
        }

        $baseQuery = Cart::query()
            ->whereHas('payments', function (Builder $query) {
                $query->where('status', '=', PaymentStatus::PAID)
                    ->doesntHave('documents');
            })
            ->where('status', '=', CartStatus::PAID)
            ->where('final_price', '>', 0);

        $total = $baseQuery->count();

        if ($total == 0) {
            $this->warn('There is no cart that does not have a document.');
            return;
        }

        $this->progressBar->start($total);
        $baseQuery
            ->with([
                'items' => function ($query) {
                    $query->with(['cart', 'entity', 'cart.payments', 'cart.payments.gateway']);
                },
                'user'
            ])
            ->chunkById(
                10,
                function ($results) {

                    /** @var Cart $cart */
                    foreach ($results as $cart) {
                        RegisterAccountingDocument::registerDocuments(
                            $cart->items,
                            $cart->user
                        );
                        $this->progressBar->advance();
                    }

                },
                'id'
            );

        $this->progressBar->finish();
        $this->info('');
        $this->info('DONE!');
    }
}
