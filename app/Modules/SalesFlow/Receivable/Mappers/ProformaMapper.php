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

namespace App\Modules\SalesFlow\Receivable\Mappers;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Receivable\DTOs\ProformaDTO;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ProformaMapper
{
    /**
     * @throws \App\Modules\SalesFlow\Receivable\Exceptions\ProformaException
     */
    public static function requestMap(
        Collection $request,
        User $creator,
    ): ProformaDTO {
        return new ProformaDTO(
            creator       : $creator,
            mobile        : $request->get('mobile'),
            items         : $request->get('entities'),
            isInstallment : (bool) $request->get('is_installment'),
            totalPrice    : (int) $request->get('total_price'),
            finalPrice    : (int) $request->get('final_price'),
            installments  : $request->get('installments') ?? [],
            discountAmount: (int) $request->get('discount_amount'),
            dueDate       : Carbon::parse($request->get('due_date'))->endOfDay(),
            expiresAt     : null !== $request->get('expires_at')
                                ? Carbon::parse($request->get('expires_at'))->endOfDay()
                                : null,
        );
    }

    public static function entityMap(Cart $cart, User $user, ProformaDTO $data): Cart
    {
        $cart->creator()->associate($data->creator);
        $cart->user()->associate($user);
        $cart->type           = CartType::PROFORMA;
        $cart->status         = CartStatus::DRAFT;
        $cart->ip             = $data->userIp;
        $cart->expires_at     = $data->expiresAt;
        $cart->is_installment = $data->isInstallment;

        return $cart;
    }
}
