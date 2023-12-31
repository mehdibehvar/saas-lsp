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

namespace App\Modules\Shop\Entities;

use App\Core\CustomStatus\Entities\CustomStatus;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\Shop\Enums\OrderPaymentStatus;
use App\Modules\Shop\Enums\OrderShipmentMethod;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'shop_orders';

    protected $guarded = ['id'];

    protected $perPage = 20;

    protected $casts = [
        'shipment_method' => OrderShipmentMethod::class,
        'payment_status'  => OrderPaymentStatus::class,
        'address'         => 'array',
        'status_logs'     => 'array',
        'payload'         => 'array',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function status()
    {
        return $this->belongsTo(CustomStatus::class, 'current_status_id');
    }

    public static function direct(CartItem $item, User $user, Payment $payment)
    {
        $order = new self();
        $order->where('user_id', $user->id)
            ->where('cart_id', $item->cart_id)
            ->where('payment_id', $payment->id)
        ;

        return $order->first();
    }

    public function generateRandomCode(): void
    {
        $this->code = random_int(100000, 999999);
        $this->save();
    }

    protected static function booted(): void
    {
        static::created(static function ($model): void {
            $model->generateRandomCode();
        });
        static::saved(static function (Model $model): void {
            if ($model->isDirty('current_status_id')) {
                $status = $model->status;

                $statusLogs   = $model->status_logs ?? [];
                $statusLogs[] = [
                    'id'    => $status->id,
                    'value' => $status->name_fa,
                ];
                $model->updateQuietly([
                    'status_logs' => collect($statusLogs)->unique('id')->toArray(),
                ]);
            }
        });
    }
}
