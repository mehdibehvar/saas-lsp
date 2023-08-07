<?php

namespace App\Modules\Accounting\Enums;

use App\Core\Bank\Entities\BankAccount;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course as HlmsCourse;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use Illuminate\Database\Eloquent\Builder;

enum AccountRelatedEntity: string
{
    case User = 'users';
    case LmsProduct = 'lms_products';
    case HlmsCourse = 'hlms_courses';
    case ShopProduct = 'shop_products';
    case Employees = 'employees';
    case Slanderer = 'slanderer';
    case Gateways = 'gateway';
    case Teachers = 'teachers';
    case BankingAccount = 'banking_account';

    public function toPersian()
    {
        return match ($this) {
            self::User => 'کاربران سایت',
            self::LmsProduct => 'دوره‌های آموزشی',
            self::HlmsCourse => 'دوره‌های آموزشی (HLMS)',
            self::ShopProduct => 'محصولات فروشگاه',
            self::Employees => 'کارمندان',
            self::Slanderer => 'مسئول تنخواه گردان',
            self::Gateways => 'درگاه ها',
            self::Teachers => 'مدرسین',
            self::BankingAccount => 'حساب بانکی',
        };
    }

    public function toTableName()
    {
        return match ($this) {
            self::User, self::Employees, self::Slanderer, self::Teachers => 'users',
            self::LmsProduct => 'lms_products',
            self::HlmsCourse => 'hlms_courses',
            self::ShopProduct => 'shop_products',
            self::Gateways => 'salesflow_payment_gateways',
            self::BankingAccount => 'banking_accounts',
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
            self::HlmsCourse => function (?string $searchKey) {
                return HlmsCourse::getForSelect($searchKey);
            },
            self::ShopProduct => [],
            self::Employees => function (?string $searchKey) {
                return User::query()
                    ->whereHas('employee', function (Builder $query) {
                        $query->whereHas('position', function (Builder $query) {
                            $query->where('name_en', '=', 'employee');
                        });
                    })
                    ->search($searchKey)
                    ->paginate(config('pagination.default_per_page'))->toArray();
            },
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
            self::Gateways => function (?string $searchKey) {
                return Gateway::query()->search($searchKey)
                    ->paginate(config('pagination.default_per_page'))->toArray();
            },
            self::Teachers => function (?string $searchKey) {
                return User::query()
                    ->whereHas('employee', function (Builder $query) {
                        $query->whereHas('position', function (Builder $query) {
                            $query->where('name_en', '=', 'teacher');
                        });
                    })
                    ->search($searchKey)
                    ->paginate(config('pagination.default_per_page'))->toArray();
            },
            self::BankingAccount => function (?string $searchKey) {
                return BankAccount::query()
                    ->search($searchKey)
                    ->paginate(config('pagination.default_per_page'))->toArray();
            },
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
