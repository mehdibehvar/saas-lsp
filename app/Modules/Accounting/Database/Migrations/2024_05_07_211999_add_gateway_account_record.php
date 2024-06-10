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

use App\Modules\Accounting\Entities\AccountingAccount;
use App\Modules\Accounting\Enums\AccountRelatedEntity;
use App\Modules\Accounting\Enums\AccountSide;
use App\Modules\Accounting\Enums\AccountType;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    public function up(): void
    {
        if (AccountingAccount::query()->find(86) === null || AccountingAccount::query()->find(124) !== null) {
            return;
        }
        AccountingAccount::unguard();
        // Disabled foreign keys for foreign creator id.
        // because users table is empty.
        Schema::disableForeignKeyConstraints();

        AccountingAccount::query()
            ->firstOrCreate(
                [
                    'id' => 124,
                ],
                [
                    'created_by'             => 1,
                    'code'                   => 610224,
                    'parent_id'              => 86,
                    'title'                  => 'هزینه درگاه اینترنتی',
                    'description'            => '',
                    'type'                   => AccountType::Moein,
                    'editable'               => true,
                    'side'                   => AccountSide::Debtor,
                    'account_related_entity' => AccountRelatedEntity::Gateways,
                ]
            )
        ;

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        AccountingAccount::query()
            ->where('id', '=', 124)
            ->delete()
        ;
    }
};
