<?php

use App\Modules\Accounting\Enums\AccountRelatedEntity;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Modules\Accounting\Enums\AccountType;
use App\Modules\Accounting\Enums\AccountSide;

return new class extends Migration{
    public function up()
    {
        Schema::create('accounting_accounts', function (Blueprint $table) {
            $table->string('code', 32)->primary();

            $table->enum('type', array_column(AccountType::cases(), 'value'));
            $table->enum('account_related_entity', array_column(AccountRelatedEntity::cases(), 'value'))->nullable();
            $table->string('title', 256);
            $table->enum('side', array_column(AccountSide::cases(), 'value'))->nullable();
            $table->boolean('editable')->default(0);
            $table->string('parent_code', 23)->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accounting_accounts');
    }
};
