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
            $table->id();
            $table->string('email')->unique()->nullable();
            $table->string('password', 128);
            $table->string('mobile', 16)->unique();
            $table->string('slug');
            $table->string('hash', 32)->unique();
            $table->string('real_name');
            $table->string('display_name');
            $table->json('rules')->nullable();
            $table->tinyInteger('status');
            $table->json('persona_answers')->nullable();
            $table->json('persona_ids');
            $table->unsignedBigInteger('wallet_balance');
            $table->enum('gender', ['m', 'f', 'n'])->nullable();
            $table->date('birth_date')->nullable();
            $table->unsignedSmallInteger('city')->nullable();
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
