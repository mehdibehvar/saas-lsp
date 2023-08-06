<?php

namespace App\Modules\Accounting\Enums;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use Illuminate\Database\Eloquent\Builder;

enum AccountRelatedEntity: string
{
    case User = 'users';
    case LmsProduct = 'lms_products';
    case ShopProduct = 'shop_products';
    case Employees = 'employees';
    case Slanderer = 'slanderer';
    case Gateways = 'gateway';
    case Teachers = 'teachers';
    case BankingAccount = 'banking_account'; // on table banking account

    public function toPersian()
    {
        return match ($this) {
            self::User => 'کاربران سایت',
            self::LmsProduct => 'دوره‌های آموزشی',
            self::ShopProduct => 'محصولات فروشگاه',
            self::Employees => 'کارمندان',
            self::Slanderer => 'مسئول تنخواه گردان',
            self::Gateways => 'درگاه ها',
            self::Teachers => 'مدرسین',
            self::BankingAccount => 'حساب بانکی',
        };
    }

    public function getRelatedEntities()
    {
        return match ($this) {
            self::User => function (?string $searchKey) {
                return User::getForSelect($searchKey);
            },
            self::LmsProduct => function (?string $searchKey) {
                return LmsProduct::getForSelect($searchKey);
            },
            self::ShopProduct => [],
            self::Employees => 'کارمندان',
            self::Slanderer => function (?string $searchKey) {
                return User::query()
                    ->whereHas('employee', function (Builder $query) {
                        $query->whereHas('position', function (Builder $query) {
                            $query->where('name_en', '=', 'slanderer');
                        });
                    })
                    ->search($searchKey)
                    ->paginate(config('pagination.default_per_page'))->toArray();
            },
            self::Gateways => 'درگاه ها',
            self::Teachers => 'مدرسین',
            self::BankingAccount => 'حساب بانکی',
        };
    }

    public function isUser()
    {
        return $this == self::User;
    }

    public function isLmsProduct()
    {
        return $this == self::LmsProduct;
    }

    public function isShopProduct()
    {
        return $this == self::ShopProduct;
    }

    public function isEmployee()
    {
        return $this == self::Employees;
    }
}
