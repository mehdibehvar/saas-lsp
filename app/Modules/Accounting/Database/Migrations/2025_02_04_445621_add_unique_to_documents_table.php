<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class () extends Migration {
    public function up()
    {
        Schema::table('accounting_documents', function (Blueprint $table) {
            $table->unique(
                [
                    'entity_type',
                    'entity_id',
                    'payment_id',
                ],
                'unique_accounting_documents'
            );
        });
    }

    public function down()
    {
        Schema::table('accounting_documents', function (Blueprint $table) {
            $table->dropUnique('unique_accounting_documents');
        });
    }
};
