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

namespace App\Modules\SalesFlow\Receivable\Tests\Feature\API\Admin\V3;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Receivable\Tests\Feature\ReceivableTestBase;
use Carbon\Carbon;

/**
 * @internal
 *
 * @coversNothing
 */
final class InvoiceListAPITest extends ReceivableTestBase
{
    public static function provideGetInvoiceListCases(): iterable
    {
        return [
            'cash' => [
                'price'            => 6_512_000,
                'expiresAt'        => now()->addDays(3),
                'is_installment'   => false,
                'installmentCount' => 0,
            ],
            'installment' => [
                'price'            => 10_000_000,
                'expiresAt'        => now()->subDays(3),
                'is_installment'   => true,
                'installmentCount' => 3,
            ],
        ];
    }

    /**
     * @dataProvider provideGetInvoiceListCases
     */
    public function testGetInvoiceList(
        int $price,
        Carbon $expiresAt,
        bool $isInstallment,
        int $installmentCount,
    ): void {
        // Arrange
        $user = User::factory()
            ->verified()
            ->create()
        ;
        $this->provideCart(
            user: $user,
            price: $price,
            isInstallment: $isInstallment,
            installmentCount: $installmentCount,
            expiresAt: $expiresAt
        );

        // Act
        $response = $this->actingAsAdmin()
            ->getJson($this->getRoute()."?search=type:2,3;user.mobile:{$user->mobile}&searchFields=type:in&searchJoin=and&withCount=payments&orderBy=created_at&sortedBy=desc&includes=creator")
        ;

        // Asserts
        $this->assertSuccessAPIResponse($response);
        $result = $response->json('result');
        self::assertCount(1, $result);
        self::assertNotEmpty($result[0]['creator']['full_name']);
        self::assertNotEmpty($result[0]['creator']['avatar_url']);
        self::assertSame($price, $result[0]['final_price']['main']);
        self::assertSame((string) $expiresAt, $result[0]['expires_at']['main']);
        self::assertSame($isInstallment, (bool) $result[0]['is_installment']);
        if ($isInstallment) {
            self::assertSame($installmentCount, $result[0]['payments_count']);
        }
    }

    private function getRoute(): string
    {
        return route(
            'salesflow.receivable.api.admin.v3.cart.index'
        );
    }
}
