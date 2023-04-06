<?php

namespace App\Modules\Accounting\Database\Seeders;

use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Enums\AccountSide;
use App\Modules\Accounting\Enums\AccountType;
use Illuminate\Database\Seeder;

class AccountingAccountsTableSeeder extends Seeder
{
    public function run()
    {
        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => '11'],
                [
                    'title' => 'دارایی‌های جاری',
                    'editable' => 1,
                    'type' => AccountType::GROUP,
                    'side' => AccountSide::DEBTOR,
                ]
            );

        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => '12'],
                [
                    'title' => 'دارایی‌های غیرجاری',
                    'editable' => 1,
                    'type' => AccountType::GROUP,
                    'side' => AccountSide::DEBTOR,
                ]
            );

        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => '13'],
                [
                    'title' => 'بدهی‌های غیرجاری',
                    'editable' => 1,
                    'type' => AccountType::GROUP,
                    'side' => AccountSide::CREDITOR,
                ]
            );

        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => '31'],
                [
                    'title' => 'حقوق صاحبان سهام',
                    'editable' => 1,
                    'type' => AccountType::GROUP,
                    'side' => AccountSide::CREDITOR,
                ]
            );

        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => '41'],
                [
                    'title' => 'درآمدها',
                    'editable' => 1,
                    'type' => AccountType::GROUP,
                    'side' => AccountSide::CREDITOR,
                ]
            );

        AccountingAccount::query()
            ->firstOrCreate(
                ['code' => '61'],
                [
                    'title' => 'هزینه‌ها',
                    'editable' => 1,
                    'type' => AccountType::GROUP,
                    'side' => AccountSide::DEBTOR,
                ]
            );
    }
}
