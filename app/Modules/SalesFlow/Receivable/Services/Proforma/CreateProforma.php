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

use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\Comment\DTOs\CommentDTO;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Services\CommentService;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\DTOs\CartItemDTO;
use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Exceptions\Business\CouponException;
use App\Modules\SalesFlow\Cart\Services\CartService;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplier;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Cart\Services\CouponService;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Gateways\Snap\SnapPay;
use App\Modules\SalesFlow\Receivable\DTOs\ProformaDTO;
use App\Modules\SalesFlow\Receivable\Events\ProformaApproved;
use App\Modules\SalesFlow\Receivable\Events\ProformaCreated;
use App\Modules\SalesFlow\Receivable\Exceptions\ProformaException;
use App\Modules\SalesFlow\Receivable\Mappers\ProformaMapper;
use App\Services\EntitiesMapService;
use Carbon\Carbon;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateProforma
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly Dispatcher $dispatcher,
        private readonly CommentService $commentService,
    ) {
    }

    /**
     * @throws ProformaException
     * @throws CouponApplierException
     * @throws CouponException
     */
    public function create(ProformaDTO $data): Cart
    {
        if ($this->hasDuplicateEntity($data->items)) {
            throw ProformaException::existsDuplicatedEntity();
        }
        $user  = $this->getUserByMobile($data->mobile);
        $items = $this->normalizeItems($data->items);
        $this->checkHaveAlreadyEnrolled($user, $items);
        $this->cancelCartsOfUser($user);

        $proforma = ProformaMapper::entityMap(new Cart(), $user, $data);
        $proforma->save();

        $this->itemsAddToCart($items, $proforma);
        $coupon = $this->createCoupon($proforma, $data->discountAmount);
        $proforma->refresh();
        $payments = $this->registerPayments($data, $proforma);
        $this->dispatcher->dispatch(
            new ProformaCreated($proforma, $proforma->user)
        );

        if ($this->autoApprovedIsEnabled()) {
            if (! $this->approvedProforma($proforma)) {
                throw ProformaException::autoApprovedFailed();
            }
        }

        return $proforma;
    }

    /**
     * @throws CouponApplierException
     * @throws CouponException
     */
    private function createCoupon(Cart $proforma, int $discountAmount): ?Coupon
    {
        if (0 === $discountAmount) {
            return null;
        }

        $couponData = new CouponData(
            creatorId     : $proforma->creator->id,
            label         : Coupon::newLabel(),
            type          : CouponType::AMOUNT,
            value         : $discountAmount,
            capacity      : 1,
        );
        $couponData->applicableUsers = [$proforma->user->id];
        $coupon                      = resolve(CouponService::class)->create($couponData);
        (new CouponApplier($proforma, $coupon->label, $proforma->user))->apply();

        return $coupon;
    }

    /**
     * @throws ProformaException
     */
    private function registerPayments(ProformaDTO $data, Cart $proforma): Collection
    {
        if ($data->isInstallment && !empty($data->installments)) {
            return $this->registerInstallments($proforma, $data);
        }

        return collect($this->registerCashPayment($proforma, $data));
    }

    /**
     * @throws ProformaException
     */
    private function registerCashPayment(Cart $proforma, ProformaDTO $data): Payment
    {
        if ((int) $proforma->final_price !== $data->finalPrice) {
            throw ProformaException::totalPriceMismatch();
        }
        $payment = new Payment();
        $payment->cart()->associate($proforma);
        $payment->gateway()->associate($this->getDefaultGateway());
        $payment->status = PaymentStatus::UNPAID;
        $payment->amount = $data->finalPrice;
        $payment->ip     = $data->userIp;
        $payment->redirect_url   = client_url("inv/{$proforma->hash_id}");
        $payment->is_installment = $proforma->is_installment;
        $payment->due_date       = $data->dueDate;
        $payment->save();

        return $payment;
    }

    /**
     * @throws ProformaException
     */
    private function registerInstallments(Cart $proforma, ProformaDTO $data): Collection
    {
        $payments           = collect();
        $installmentsAmount = array_sum(
            array_column($data->installments, 'amount')
        );
        if ((int) $proforma->final_price !== (int) $installmentsAmount) {
            throw ProformaException::totalInstallmentsMismatch();
        }
        foreach ($data->installments as $installmentData) {
            $payment = new Payment();
            $payment->cart()->associate($proforma);
            $payment->gateway()->associate($this->getDefaultGateway());
            $payment->status = PaymentStatus::UNPAID;
            $payment->amount = $installmentData['amount'];
            $payment->ip     = $data->userIp;
            $payment->redirect_url   = client_url("inv/{$proforma->hash_id}");
            $payment->is_installment = $proforma->is_installment;
            $payment->due_date       = Carbon::parse($installmentData['date'])->endOfDay();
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
            ->where('driver', '!=', SnapPay::DRIVER_NAME)
            ->first()
        ;

        if (null === $defaultGateway) {
            throw ProformaException::defaultGatewayNotFound();
        }

        return $defaultGateway;
    }

    private function getUserByMobile(string $mobile): User
    {
        if (!is_valid_mobile($mobile)) {
            throw ProformaException::invalidMobile();
        }

        $userRepository = resolve(UserRepository::class);

        $user = $userRepository->findByMobile($mobile);
        if (!$user) {
            $task = resolve(TaskRepository::class)
                ->where('mobile', $mobile)
                ->first()
            ;

            $fullName = null;
            if ($task) {
                $fullName = $task->full_name;
            }
            $user = $userRepository->create([
                'mobile'       => $mobile,
                'display_name' => $fullName,
                'real_name'    => $fullName,
                'meta'         => [
                    'mobile_verified' => true,
                ],
            ]);
        }

        return $user;
    }

    private function hasDuplicateEntity(array $entities): bool
    {
        $seen = [];

        foreach ($entities as $entity) {
            $key = $entity['entity_type'] . '-' . $entity['entity_id'];
            if (isset($seen[$key])) {
                return true;
            }
            $seen[$key] = true;
        }

        return false;
    }

    private function normalizeItems(array $items): array
    {
        $data = [];
        foreach ($items as $item) {
            $entity = EntitiesMapService::getEntity($item['entity_type'], $item['entity_id']);
            if (null === $entity) {
                throw ProformaException::selectedEntityNotFound();
            }
            $item['entity'] = $entity;
            $item['quantity'] ??= 1;
            $data[] = $item;
        }

        return $data;
    }

    private function itemsAddToCart(array $items, Cart $proforma): Collection
    {
        $data = collect();
        foreach ($items as $item) {
            $data->push(
                $this->cartService->addItem(
                    new CartItemDTO(
                        cart    : $proforma,
                        entity  : $item['entity'],
                        quantity: $item['quantity'],
                    )
                )
            );
        }

        return $data;
    }

    /**
     * @throws ProformaException
     */
    private function checkHaveAlreadyEnrolled(User $user, array $items): void
    {
        foreach ($items as $item) {
            if (Enrollment::haveAlreadyEnrolled($item['entity'], $user)) {
                throw ProformaException::userHaveAlreadyEnrolled($item['entity']);
            }
        }
    }

    private function cancelCartsOfUser(User $user): void
    {
        $this->cartService->cancel(
            $user,
            [CartType::CART],
            [CartStatus::DRAFT, CartStatus::PENDING]
        );
    }

    private function autoApprovedIsEnabled(): mixed
    {
        return setting('auto_approve_proforma', false);
    }

    private function approvedProforma(Cart $proforma): bool
    {
        DB::beginTransaction();
        try {
            $proforma->status = CartStatus::PENDING;
            $proforma->checked_at = now();
            $proforma->save();

            if (! $this->registerAutoApprovedComment($proforma)) {
                return false;
            }

            $this->dispatcher->dispatch(
                new ProformaApproved($proforma, $proforma->user)
            );
        } catch (\Throwable $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), compact('exception'));

            return false;
        }
        DB::commit();

        return true;
    }

    private function registerAutoApprovedComment(Cart $proforma): bool
    {
        try {
            $dto = new CommentDTO(
                'auto.approved@lsp.com',
                'system',
                $proforma,
                trans(
                    'receivable::messages.auto_approved_comment',
                    ['date' => nice_date(now())]
                ),
                CommentStatus::Approved,
            );
            $dto->authorId = null;
            $dto->ip = request()->ip();

            $this->commentService->create($dto);
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return false;
        }

        return true;
    }
}
