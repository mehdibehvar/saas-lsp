<?php

use App\Modules\Accounting\Utilities\UpdateColumnParentIdFromAccountTable;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up()
    {
        Schema::table('accounting_records', function (Blueprint $table) {
            $table->dropForeign(['account_id']);
        });

        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->dropPrimary('code');
            $table->unique('code');
        });

        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->id()->first();
        });

        Schema::table('accounting_records', function (Blueprint $table) {
            $table->unsignedBigInteger('account_id')->nullable()->change();
            $table->foreign('account_id')
                ->on('accounting_accounts')
                ->references('id')
                ->noActionOnDelete();
        });

        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_code')->index()->nullable()->change();
        });

        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->renameColumn('parent_code', 'parent_id');
        });

        UpdateColumnParentIdFromAccountTable::toNew();
    }

    public function down()
    {
        UpdateColumnParentIdFromAccountTable::toOld();

        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->renameColumn('parent_id', 'parent_code');
        });

        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->string('parent_code', 23)->nullable()->change();
            $table->dropIndex('accounting_accounts_parent_code_index');
        });

        Schema::table('accounting_records', function (Blueprint $table) {
            $table->dropForeign(['account_id']);
        });

        Schema::table('accounting_records', function (Blueprint $table) {
            $table->string('account_id', 32)->nullable()->change();
        });

        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->dropPrimary();
            $table->unsignedInteger('id')->change();
            $table->dropColumn('id');
        });

        Schema::table('accounting_accounts', function (Blueprint $table) {
            $table->dropUnique('accounting_accounts_code_unique');
            $table->string('code', 32)->primary()->change();
        });

        Schema::table('accounting_records', function (Blueprint $table) {
            $table->foreign('account_id')
                ->on('accounting_accounts')
                ->references('code')
                ->noActionOnDelete();
        });
    }
};
