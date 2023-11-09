<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('marketing_campaigns', function (Blueprint $table) {
            $table->id();

            $table->string('title', 256);
            $table->string('slug', 191)->unique();
            $table->string('landing_url', 512);
            $table->boolean('is_active')->default(false);

            $table->timestamp('starts_at');
            $table->timestamp('ends_at');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('marketing_campaigns');
    }
};
