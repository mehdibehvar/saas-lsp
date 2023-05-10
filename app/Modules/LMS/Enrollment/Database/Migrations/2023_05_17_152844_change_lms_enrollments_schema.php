<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lms_assessments', function (Blueprint $table) {
            $table->dropForeign('lms_assessments_subscription_id_foreign');
        });

        Schema::dropIfExists('lms_subscriptions');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('lms_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('gifted_because_of')->nullable();
            $table->string('hash')->unique()->nullable();
            $table->unsignedBigInteger('category_id');
            $table->dateTime('expiration_date')->nullable();
            $table->dateTime('support_expiration_date');
            $table->unsignedBigInteger('type');
            $table->unsignedBigInteger('payment_type')->nullable();
            $table->unsignedBigInteger('payment_plan_id')->nullable();
            $table->unsignedBigInteger('campaign_id')->nullable();
            $table->unsignedBigInteger('main_price');
            $table->unsignedBigInteger('must_paid');
            $table->unsignedBigInteger('current_paid');
            $table->boolean('is_active');
            $table->text('inactivation_description')->nullable();
            $table->unsignedBigInteger('cart_id')->nullable();
            $table->text('licence')->nullable();
            $table->unsignedInteger('access_percent');
            $table->unsignedInteger('visited_count');
            $table->unsignedInteger('started_count');
            $table->unsignedInteger('completed_count');
            $table->unsignedInteger('main_items_count')->default(0);
            $table->string('description', 512)->nullable();
            $table->unsignedTinyInteger('is_installment')->nullable();
            $table->dateTime('refunded_at')->nullable();
            $table->dateTime('settled_at')->nullable();
            $table->dateTime('demoed_at')->nullable();
            $table->timestamps();
        });
    }
};
