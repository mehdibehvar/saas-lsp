<?php

use App\Modules\Accounting\Enums\AccountRelatedEntity;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // Add employees, slanderer, gateway, teachers and banking_account to enum values
        $values = implode("', '", array_column(AccountRelatedEntity::cases(), 'value'));
        DB::statement("
                ALTER TABLE `accounting_accounts` CHANGE `account_related_entity` `account_related_entity` ENUM('$values')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;
            ");

        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->text('description')->nullable()->after('parent_code');
        });
    }

    public function down()
    {
        $values = array_column(AccountRelatedEntity::cases(), 'value');
        // remove employees, slanderer, gateway, hlms_courses, teachers and banking_account to enum values
        $removeTypes = [
            AccountRelatedEntity::Employees, AccountRelatedEntity::Slanderer,
            AccountRelatedEntity::Gateways, AccountRelatedEntity::Teachers,
            AccountRelatedEntity::BankingAccount, AccountRelatedEntity::HlmsCourse
        ];
        DB::table('accounting_accounts')
            ->whereIn('account_related_entity', $removeTypes)
            ->update(['account_related_entity' => null]);
        $values = array_filter($values, function ($elm) {
            return !in_array($elm, array_column([
                AccountRelatedEntity::Employees, AccountRelatedEntity::Slanderer,
                AccountRelatedEntity::Gateways, AccountRelatedEntity::Teachers,
                AccountRelatedEntity::BankingAccount, AccountRelatedEntity::HlmsCourse
            ], 'value'));
        });
        $values = implode("', '", $values);
        DB::statement("
                ALTER TABLE `accounting_accounts` CHANGE `account_related_entity` `account_related_entity` ENUM('$values')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;
            ");

        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
