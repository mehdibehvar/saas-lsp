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

namespace App\Modules\SalesFlow\Receivable\Services\Proforma;

use App\Modules\SalesFlow\Cart\DTOs\CartItemDTO;
use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\DTOs\CouponEntitiesDTO;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplier;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Cart\Services\CreateCartItem;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Receivable\DTOs\ProformaDTO;
use App\Modules\SalesFlow\Receivable\Exceptions\ProformaException;
use App\Modules\SalesFlow\Receivable\Mappers\ProformaMapper;
use App\Services\EntitiesMapService;
use Illuminate\Support\Collection;

class CreateProforma
{
    public function __construct(
        private readonly CreateCartItem $createCartItem,
    ) {
    }

    /**
     * @throws CouponApplierException
     * @throws ProformaException
     */
    public function execute(ProformaDTO $data): Cart
    {
        $proforma = ProformaMapper::entityMap(new Cart(), $data);
        $proforma->save();

        foreach ($data->items as $item) {
            $this->createItem($proforma, $item);
        }

        $coupon = $this->createCoupon($data);
        if (null !== $coupon) {
            (new CouponApplier($proforma, $coupon->label, $data->user))->apply();
        }

        $proforma->refresh();
        $payments = $this->registerInstallments($proforma, $data);

        return $proforma;
    }

    private function createCoupon(ProformaDTO $data): ?Coupon
    {
        if (null === $data->discountPercentage) {
            return null;
        }

        $couponData = new CouponData(
            creatorId     : $data->creator->id,
            label         : Coupon::newLabel(),
            type          : CouponType::PERCENT,
            value         : $data->discountPercentage,
            capacity      : 1,
            availableCount: 1,
        );

        $coupon = (new Coupon())->prepareCoupon($couponData);
        $coupon->save();
        $couponEntitiesData = new CouponEntitiesDTO($coupon->id, [$data->user->id], []);
        CouponEntity::sync($coupon, $couponEntitiesData);

        return $coupon;
    }

    /**
     * @throws ProformaException
     */
    private function createItem(Cart $cart, array $item): void
    {
        $entity = EntitiesMapService::getEntity($item['entity_type'], $item['entity_id']);
        if (null === $entity) {
            throw ProformaException::selectedEntityNotFound();
        }
        $this->createCartItem->execute(
            new CartItemDTO(
                cart    : $cart,
                entity  : $entity,
                quantity: $item['quantity'],
            )
        );
    }

    /**
     * @throws ProformaException
     */
    private function registerInstallments(Cart $proforma, ProformaDTO $data): Collection
    {
        $payments = collect();
        if (empty($data->installments)) {
            return $payments;
        }
        $installmentsAmount = array_sum(
            array_column($data->installments, 'amount')
        );
        if ($proforma->final_price !== $installmentsAmount) {
            throw ProformaException::totalInstallmentsMismatch();
        }
        foreach ($data->installments as $installmentData) {
            $payment = new Payment();
            $payment->cart()->associate($proforma);
            $payment->gateway()->associate($this->getDefaultGateway());
            $payment->amount = $installmentData['amount'];
            $payment->ip     = 'None';
            // TODO: redirect user to proforma page in client
            $payment->redirect_url   = client_url('payment/###payment_id###');
            $payment->is_installment = true;
            $payment->due_date       = $installmentData['due_date'];
            $payment->save();
            $payments->push($payment);
        }

        return $payments;
    }

    /**
     * @throws ProformaException
     */
    private function getDefaultGateway(): Gateway
    {
        $defaultGateway = Gateway::query()
            ->where('is_default', '=', true)
            ->where('is_active', '=', true)
            ->where('driver', '!=', 'snappay')
            ->first()
        ;

        if (null === $defaultGateway) {
            throw ProformaException::defaultGatewayNotFound();
        }

        return $defaultGateway;
    }
}
