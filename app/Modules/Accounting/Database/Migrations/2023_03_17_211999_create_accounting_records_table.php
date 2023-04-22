<?php

use App\Modules\Accounting\Enums\AccountRelatedEntity;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('accounting_records', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('document_id');
            $table->foreign('document_id')
                ->on('accounting_documents')
                ->references('id')
                ->onDelete('cascade');

            $table->string('account_id', 32)->nullable()
                ->comment('معین');
            $table->foreign('account_id')
                ->on('accounting_accounts')
                ->references('code')
                ->onDelete('no action');

            $table->enum('related_entity', array_column(AccountRelatedEntity::cases(), 'value'))->nullable();
            $table->unsignedBigInteger('related_id')->nullable();

            $table->unsignedBigInteger('user_id')->nullable()
                ->comment('اگر مربوط به کاربری بود مثلا مدرس کاربر');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->string('description', 4096)->nullable();
            $table->unsignedBigInteger('creditor_amount');
            $table->unsignedBigInteger('debtor_amount');
            $table->unsignedInteger('row_order');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accounting_records');
    }
};
