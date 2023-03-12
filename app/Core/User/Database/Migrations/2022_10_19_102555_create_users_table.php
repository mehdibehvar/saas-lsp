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
        Schema::create('users', function (Blueprint $table) {
            $table->id()->comment('کاربر اقدام کننده');
            $table->string('email')->unique()->nullable();
            $table->string('password', 128)->nullable();
            $table->string('mobile', 16)->unique()->nullable();
            $table->string('slug')->nullable()->unique();
            $table->string('code', 32)->unique()->nullable();
            $table->string('real_name')->nullable();
            $table->string('display_name')->nullable();
            $table->json('roles')->nullable();
            $table->boolean('is_blocked')->default(0);
            $table->enum('funnel_status', ['awarded', 'interested', 'desired', 'buyer'])->default('awarded');
            $table->json('funnel_meta')->nullable();
            $table->json('badges')->nullable();
            $table->json('user_answers')->nullable();
            $table->json('persona_match')->nullable();
            $table->unsignedBigInteger('wallet_balance')->default(0);
            $table->enum('gender', ['m', 'f', 'n'])->nullable();
            $table->date('birth_date')->nullable();
            $table->unsignedSmallInteger('city')->nullable();
            $table->json('permissions')->nullable();
            $table->string('activation_key')->nullable();
            $table->json('meta')->nullable();
            $table->unsignedSmallInteger('payment_count')->default(0);
            $table->bigInteger('payment_sum')->default(0);
            $table->bigInteger('payment_avg')->default(0);
            $table->dateTime('last_payment_at')->nullable();
            $table->dateTime('last_enrollment_at')->nullable();
            $table->dateTime('last_login_at')->nullable();
            $table->dateTime('created_at_fa')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
