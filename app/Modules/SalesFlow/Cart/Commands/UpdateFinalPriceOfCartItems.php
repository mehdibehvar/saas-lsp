<?php

namespace App\Modules\SalesFlow\Cart\Commands;

use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Utilities\CartItemPriceUtility;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class UpdateFinalPriceOfCartItems extends Command
{
    protected $signature = 'update:final-price-of-cart-items';

    protected $description = 'Update final price of cart items.';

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

        $baseQuery = CartItem::query()
            ->with(['coupon', 'cart', 'cart.coupon'])
            ->has('cart');

        $total = $baseQuery->count();
        if ($total == 0) {
            $this->warn('There is no cart items.');
            return;
        }

        $this->progressBar->start($total);
        $baseQuery
            ->chunkById(
                35,
                function ($results) {

                    /** @var CartItem $item */
                    foreach ($results as $item) {
                        $item->final_price = CartItemPriceUtility::calculateFinalPrice(
                            $item->price,
                            $item->cart,
                            $item->coupon
                        );
                        $item->save();

                        $this->progressBar->advance();
                    }

                }
            );

        $this->info(' ');
        $this->progressBar->finish();
        $this->info('DONE!');
    }

}
