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

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Services\CouponService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class CouponGenerator extends Command
{
    protected $signature = 'generate:coupons {--creator=}
    {--count=} {--type=} {--value=} {--prefix=} {--min_cart_price=0} {--max_label_len=}';

    protected $description = 'Coupon generator';

    private ProgressBar $progressBar;

    public function __construct()
    {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle(): void
    {
        $this->info(' ');
        $this->info('Starting ...');

        try {
            app('translator')->setLocale('en');
            $options = $this->getCommandOptions();
            $this->validateArguments($options);
        } catch (\InvalidArgumentException $e) {
            $this->error($e->getMessage());

            return;
        }

        $count   = $options['count'];
        $creator = $this->getCreator($options['creator']);
        $this->progressBar->start($count);
        while ($count > 0) {
            resolve(CouponService::class)->create(
                $this->getCouponData($options, $creator->id)
            );
            --$count;
            $this->progressBar->advance();
        }
        $this->progressBar->finish();
        $this->info('Done.');
    }

    protected function getCommandOptions(): array
    {
        return [
            'count'          => (int) $this->option('count'),
            'value'          => (int) $this->option('value'),
            'min_cart_price' => (int) $this->option('min_cart_price'),
            'max_label_len'  => $this->option('max_label_len'),
            'creator'        => (string) $this->option('creator'),
            'prefix'         => (string) $this->option('prefix'),
            'type'           => (string) $this->option('type'),
        ];
    }

    protected function getRules(): array
    {
        return [
            'creator' => 'required|email|exists:users,email',
            'count'   => 'required|numeric|min:1',
            'prefix'  => [
                'nullable',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $maxLabelLen = $this->option('max_label_len');
                    $maxLabelLen ??= config('coupon.max_label_len');
                    if (\strlen($value) >= $maxLabelLen) {
                        $fail('The prefix string size cannot be greater than or equal to max label len.');
                    }
                },
            ],
            'type'           => 'required|in:' . implode(',', array_column(CouponType::cases(), 'value')),
            'value'          => 'required|numeric|min:1',
            'min_cart_price' => 'nullable|numeric|min:0',
            'max_label_len'  => 'nullable|numeric|min:3',
        ];
    }

    protected function validateArguments(array $arguments): void
    {
        $validation = Validator::make($arguments, $this->getRules());

        if ($validation->fails()) {
            $messages = $validation->errors()->messages();

            throw new \InvalidArgumentException(implode(PHP_EOL, reset($messages)));
        }
    }

    protected function getCouponData(array $arguments, int $creatorId): CouponData
    {
        $type = CouponType::from($arguments['type']);
        $data = new CouponData(
            creatorId: $creatorId,
            label: Coupon::newLabel(
                           $arguments['prefix'],
                           $arguments['max_label_len'] ?? null
                       ),
            type: $type,
            value: (int) $arguments['value'],
            capacity: 1,
        );

        return $data->setMinCartPrice($arguments['min_cart_price'] ?? 0);
    }

    protected function getCreator(string $email): User
    {
        return User::query()
            ->where('email', '=', $email)
            ->first()
        ;
    }
}
