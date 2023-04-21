<?php

namespace App\Modules\Accounting\Database\Seeders;

use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Enums\AccountRelatedEntity;
use App\Modules\Accounting\Enums\AccountSide;
use App\Modules\Accounting\Enums\AccountType;
use Illuminate\Database\Seeder;

class AccountingAccountsTableSeeder extends Seeder
{
    public function run()
    {
        AccountingAccount::unguard();
        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => '11'],
                [
                    'title' => 'دارایی‌های جاری',
                    'editable' => 1,
                    'type' => AccountType::Group,
                    'side' => AccountSide::Debtor,
                ]
            );

        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => '12'],
                [
                    'title' => 'دارایی‌های غیرجاری',
                    'editable' => 1,
                    'type' => AccountType::Group,
                    'side' => AccountSide::Debtor,
                ]
            );

        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => '13'],
                [
                    'title' => 'بدهی‌های غیرجاری',
                    'editable' => 1,
                    'type' => AccountType::Group,
                    'side' => AccountSide::Creditor,
                ]
            );

        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => '31'],
                [
                    'title' => 'حقوق صاحبان سهام',
                    'editable' => 1,
                    'type' => AccountType::Group,
                    'side' => AccountSide::Creditor,
                ]
            );

        $income = AccountingAccount::query()
            ->firstOrCreate(
                ['code' => 41],
                [
                    'title' => 'درآمدها',
                    'editable' => 1,
                    'type' => AccountType::Group,
                    'side' => AccountSide::Creditor,
                ]
            );

        $income2 = AccountingAccount::query()
            ->firstOrCreate(
                ['code' => 4101],
                [
                    'title' => 'درآمد فروش',
                    'editable' => 1,
                    'parent_code' => 41,
                    'type' => AccountType::Kol,
                    'side' => AccountSide::Creditor,
                ]
            );

        $income3 = AccountingAccount::query()
            ->firstOrCreate(
                ['code' => 410101],
                [
                    'title' => 'درآمد فروش دوره',
                    'editable' => 1,
                    'parent_code' => 4101,
                    'account_related_entity' => AccountRelatedEntity::LmsProduct,
                    'type' => AccountType::Moein,
                    'side' => AccountSide::Creditor,
                ]
            );

        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => 41010101],
                [
                    'title' => 'درآمد فروش دوره تفصیلی',
                    'editable' => 1,
                    'parent_code' => 410101,
                    'account_related_entity' => AccountRelatedEntity::LmsProduct,
                    'type' => AccountType::Tafsili,
                    'side' => AccountSide::Creditor,
                ]
            );

        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => 61],
                [
                    'title' => 'هزینه‌ها',
                    'editable' => 1,
                    'type' => AccountType::Group,
                    'side' => AccountSide::Debtor,
                ]
            );
        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => 6101],
                [
                    'title' => 'هزینه‌ها کل',
                    'editable' => 1,
                    'parent_code' => 61,
                    'type' => AccountType::Kol,
                    'side' => AccountSide::Debtor,
                ]
            );
        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => 610101],
                [
                    'title' => 'هزینه‌ها معین',
                    'editable' => 1,
                    'parent_code' => 6101,
                    'account_related_entity' => AccountRelatedEntity::User,
                    'type' => AccountType::Moein,
                    'side' => AccountSide::Debtor,
                ]
            );
    }
}
