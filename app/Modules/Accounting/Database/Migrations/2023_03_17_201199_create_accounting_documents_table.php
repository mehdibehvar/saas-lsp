<?php

use App\Modules\Accounting\Enums\DocumentType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('accounting_documents', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('doc_id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')
                ->on('accounting_documents')
                ->references('id')
                ->onDelete('no action');

            $table->unsignedBigInteger('payment_id')->nullable();
            $table->foreign('payment_id')
                ->on('payments')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('user_id')->nullable()
                ->comment('کاربری که بر اساس نوع سند مرتبط است');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->string('entity_type', 191)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->index(['entity_type', 'entity_id'], 'accounting_records_entity_type_entity_id_index');

            $table->enum('type', array_column(DocumentType::cases(), 'value'));
            $table->boolean('is_temporary')->default(true);
            $table->bigInteger('sum_amount')->nullable()->comment('کانترکش، تراز رکوردها');

            $table->string('description1', 2048)->nullable();
            $table->string('description2', 2048)->nullable();

            $table->timestamp('paid_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accounting_documents');
    }
};
