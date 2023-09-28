<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use \App\Core\Location\Database\Seeders\CountrySeeder;
return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('country_id')->nullable();
            $table->foreignId('bank_id')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('card_number',16)->nullable();
            $table->string('sheba_number',24)->nullable();
            $table->string('account_number')->nullable();
            // Iban Or Wallet
            $table->tinyInteger('iban')->nullable();
            // Draft , Verified Or Banned
            $table->tinyInteger('status')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->foreign('country_id')
                ->on('location_countries')
                ->references('id')
                ->nullOnDelete();

            $table->foreign('bank_id')
                ->on('bank_banks')
                ->references('id')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bank_accounts');
    }
};
