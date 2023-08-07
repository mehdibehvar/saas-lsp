<?php

use App\Modules\Accounting\Enums\AccountRelatedEntity;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('accounting_records', function (Blueprint $table) {
            $table->dropColumn('related_entity');
            $table->string('entity_type', 191)->nullable()->after('account_id');

            $table->renameColumn('related_id', 'entity_id');
        });
    }

    public function down()
    {
        Schema::table('accounting_records', function (Blueprint $table) {
            $table->renameColumn('entity_id', 'related_id');

            $table->dropColumn('entity_type');
            $table->enum('related_entity', array_column(AccountRelatedEntity::cases(), 'value'))
                ->nullable()->after('account_id');
        });
    }
};
