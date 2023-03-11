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
        Schema::create('lms_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('type');
            $table->string('lms_product_supertype')->nullable();
            $table->enum('age_range', ['all', 'kids', 'adult']);
            $table->enum('support_type', ['no-support', 'forum', 'ticketing', 'ticketing-and-forum']);
            $table->string('slug', 100);
            $table->string('title', 150);
            $table->string('stream_service', 50)->nullable();
            $table->string('stream_id')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('sale_starts_at')->nullable();
            $table->unsignedTinyInteger('access_type');
            $table->unsignedBigInteger('category_id');
            $table->text('pre_reqs');
            $table->text('tags');
            $table->text('gift_products')->nullable();
            $table->json('teachers')->nullable();
            $table->json('mentors')->nullable();
            $table->unsignedInteger('estimated_time');
            $table->json('faculty')->nullable();
            $table->unsignedBigInteger('price');
            $table->unsignedTinyInteger('max_discount_percent')->default(40);
            $table->unsignedTinyInteger('status');
            $table->unsignedInteger('demo_items')->default(0);
            $table->string('banner_url')->nullable();
            $table->string('catalogue_url')->nullable();
            $table->boolean('is_on_sale')->default(1);
            $table->json('interviewer_ids')->nullable();
            $table->unsignedTinyInteger('requires_crm')->default(0);
            $table->unsignedTinyInteger('period_months')->default(0);
            $table->unsignedBigInteger('creator_id');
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
        Schema::dropIfExists('products');
    }
};
